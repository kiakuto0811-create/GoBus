<?php
namespace Api\Controllers;

use Api\Core\Response;
use Api\Core\JWTHandler;
use Api\Core\Messages;
use Api\Core\Database;
use PDO;

class UserBookingController {
    private $userEmail;
    private $db;

    public function __construct() {
        // Authenticate request
        $user = JWTHandler::verifyBearerToken();
        $this->userEmail = $user->email;
        $this->db = Database::getConnection();
    }

    /**
     * POST /api/user/booking
     */
    public function book() {
        $data = json_decode(file_get_contents("php://input"));
        
        $pid = isset($data->packageId) ? intval($data->packageId) : 0;
        $departureDate = trim($data->departureDate ?? '');
        $numberofpeople = isset($data->numberOfPeople) ? intval($data->numberOfPeople) : 1;
        $comment = trim($data->comment ?? '');

        if ($pid <= 0) {
            Response::error(Messages::TOUR_NOT_FOUND, null, 400);
        }

        if (empty($departureDate)) {
            Response::error(Messages::ERROR_MISSING_INFO, null, 400);
        }

        if ($numberofpeople < 1 || $numberofpeople > 100) {
            Response::error(Messages::ERROR_INVALID_DATA, null, 400);
        }

        $departureTimestamp = strtotime($departureDate);
        $todayTimestamp = strtotime('today');

        if ($departureTimestamp === false) {
            Response::error(Messages::ERROR_INVALID_DATA, null, 400);
        }

        if ($departureTimestamp < $todayTimestamp) {
            Response::error(Messages::ERROR_INVALID_DATA, null, 400);
        }

        $routeDestinations = [
            201 => 'Thanh Hóa',
            202 => 'Thành phố Hồ Chí Minh',
            203 => 'Nghệ An',
            204 => 'Bắc Ninh',
            205 => 'Nam Định'
        ];
        if (!isset($routeDestinations[$pid])) {
            Response::error(Messages::TOUR_NOT_FOUND, null, 404);
        }

        $stmt = $this->db->prepare("SELECT PackagePrice FROM tbltourpackages WHERE PackageId = ?");
        $stmt->execute([$pid]);
        $package = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$package) {
            Response::error(Messages::TOUR_NOT_FOUND, null, 404);
        }

        $totalprice = $package['PackagePrice'] * $numberofpeople;

        try {
            $userStmt = $this->db->prepare("SELECT id, FullName, MobileNumber FROM tblusers WHERE EmailId = ? LIMIT 1");
            $userStmt->execute([$this->userEmail]);
            $user = $userStmt->fetch(PDO::FETCH_ASSOC);
            if (!$user) {
                Response::error(Messages::ERROR_INVALID_DATA, null, 400);
            }

            $routeStmt = $this->db->prepare("SELECT route_id FROM bus_routes WHERE origin = ? AND destination = ? AND is_active = 1 LIMIT 1");
            $routeStmt->execute(['Hà Nội', $routeDestinations[$pid]]);
            $routeId = $routeStmt->fetchColumn();
            if (!$routeId) {
                Response::error('Tuyến xe chưa được cấu hình. Vui lòng liên hệ quản trị viên.', null, 409);
            }

            $departureAt = $departureDate . ' 00:00:00';
            $this->db->beginTransaction();

            $legacyStmt = $this->db->prepare("INSERT INTO tblbooking (PackageId, UserEmail, FromDate, ToDate, Comment, NumberOfPeople, TotalPrice, status) VALUES (?, ?, ?, ?, ?, ?, ?, 0)");
            $legacyStmt->execute([
                $pid,
                $this->userEmail,
                $departureDate,
                $departureDate,
                $comment,
                $numberofpeople,
                $totalprice
            ]);
            $legacyBookingId = (int)$this->db->lastInsertId();

            $bookingCode = 'GB' . date('ymd') . strtoupper(bin2hex(random_bytes(4)));
            $busStmt = $this->db->prepare(
                "INSERT INTO bus_bookings
                    (booking_code, user_id, route_id, departure_at, passenger_count, legacy_booking_id,
                     contact_name, contact_phone, contact_email, total_amount, status)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')"
            );
            $busStmt->execute([
                $bookingCode,
                $user['id'],
                $routeId,
                $departureAt,
                $numberofpeople,
                $legacyBookingId,
                $user['FullName'],
                $user['MobileNumber'],
                $this->userEmail,
                $totalprice
            ]);
            $busBookingId = (int)$this->db->lastInsertId();
            $this->db->commit();

            Response::success([
                'bookingId' => $legacyBookingId,
                'busBookingId' => $busBookingId,
                'bookingCode' => $bookingCode
            ], Messages::BOOKING_SUCCESS);
        } catch (\Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            Response::error(Messages::ERROR_DATABASE, null, 500);
        }
    }

    /**
     * DELETE /api/user/booking/{id}
     */
    public function cancel($id) {
        $bookingId = intval($id);
        if ($bookingId <= 0) {
            Response::error(Messages::ERROR_INVALID_DATA, null, 400);
        }

        $stmt = $this->db->prepare("SELECT FromDate FROM tblbooking WHERE BookingId = ? AND UserEmail = ? AND status = 0");
        $stmt->execute([$bookingId, $this->userEmail]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($booking) {
            $fdate = $booking['FromDate'];
            $a = explode("/", $fdate);
            if (count($a) == 3) { // Try to handle MM/DD/YYYY or DD/MM/YYYY
                $val = array_reverse($a);
                $fdate = implode("-", $val); // Use standard format
            }
            
            $cdate = date('Y-m-d');
            $date1 = date_create($cdate);
            $date2 = date_create($fdate);
            
            if (!$date1 || !$date2) {
                // If parsing fails, allow cancel just in case, but warn
                // actually we'll just throw error
                Response::error(Messages::ERROR_SYSTEM, null, 500);
            }
            
            $diff = date_diff($date1, $date2);
            
            // Check if diff is positive (future date)
            if ($diff->invert == 0 && $diff->days > 1) {
                $status = 2; // Cancelled
                $cancelby = 'u';
                $cancelReason = "Hủy bởi người dùng";
                
                $updStmt = $this->db->prepare("UPDATE tblbooking SET status = ?, CancelledBy = ?, CancelReason = ? WHERE BookingId = ? AND UserEmail = ?");
                
                if ($updStmt->execute([$status, $cancelby, $cancelReason, $bookingId, $this->userEmail])) {
                    $busCancelStmt = $this->db->prepare(
                        "UPDATE bus_bookings
                         SET status = 'cancelled', updated_at = CURRENT_TIMESTAMP
                         WHERE legacy_booking_id = ? AND status = 'pending'"
                    );
                    $busCancelStmt->execute([$bookingId]);
                    Response::success(null, Messages::BOOKING_CANCEL_SUCCESS);
                } else {
                    Response::error(Messages::ERROR_SYSTEM, null, 500);
                }
            } else {
                Response::error(Messages::BOOKING_CANCEL_DENIED, null, 400);
            }
        } else {
            Response::error(Messages::BOOKING_NOT_FOUND, null, 404);
        }
    }
}
