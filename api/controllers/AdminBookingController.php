<?php
namespace Api\Controllers;

use Api\Core\Response;
use Api\Core\JWTHandler;
use Api\Core\Messages;
use Api\Core\Database;
use PDO;

class AdminBookingController {
    
    private $db;

    public function __construct() {
        $user = JWTHandler::verifyBearerToken();
        if ($user->role !== 'admin') {
            Response::error(Messages::ERROR_FORBIDDEN, null, 403);
        }
        $this->db = Database::getConnection();
    }

    /**
     * GET /api/admin/bookings
     */
    public function index() {
        $status = trim($_GET['status'] ?? '');
        $validStatuses = ['pending', 'confirmed', 'cancelled', 'completed'];
        if ($status !== '' && !in_array($status, $validStatuses, true)) {
            Response::error(Messages::ERROR_INVALID_DATA, null, 400);
        }

        $sql = "SELECT
                    b.booking_id AS BookingId,
                    b.booking_code AS BookingCode,
                    b.contact_name AS UserName,
                    b.contact_email AS UserEmail,
                    b.contact_phone AS MobileNumber,
                    b.total_amount AS TotalAmount,
                    b.status,
                    DATE_FORMAT(b.created_at, '%d/%m/%Y %H:%i') AS RegDateFormatted,
                    b.passenger_count AS PassengerCount,
                    (SELECT COUNT(*) FROM bus_booking_seats seats
                     WHERE seats.booking_id = b.booking_id) AS SeatCount,
                    COALESCE(CONCAT(route.origin, ' - ', route.destination), (SELECT CONCAT(r.origin, ' - ', r.destination)
                     FROM bus_booking_seats seats
                     JOIN bus_trips t ON t.trip_id = seats.trip_id
                     JOIN bus_routes r ON r.route_id = t.route_id
                     WHERE seats.booking_id = b.booking_id
                     ORDER BY seats.booking_seat_id LIMIT 1)) AS RouteName,
                    COALESCE(DATE_FORMAT(b.departure_at, '%d/%m/%Y %H:%i'), (SELECT DATE_FORMAT(t.departure_at, '%d/%m/%Y %H:%i')
                     FROM bus_booking_seats seats
                     JOIN bus_trips t ON t.trip_id = seats.trip_id
                     WHERE seats.booking_id = b.booking_id
                     ORDER BY seats.booking_seat_id LIMIT 1)) AS DepartureFormatted
                FROM bus_bookings b
                 LEFT JOIN bus_routes route ON route.route_id = b.route_id
                WHERE 1=1";

        $params = [];
        if ($status !== '') {
            $sql .= " AND b.status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY b.created_at DESC";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            Response::success($stmt->fetchAll(PDO::FETCH_ASSOC), 'Lấy danh sách vé xe thành công');
        } catch (\Exception $e) {
            Response::error(Messages::ERROR_DATABASE, null, 500);
        }
    }

    /**
     * GET /api/admin/bookings/{id}
     */
    public function show($id) {
        $sql = "SELECT
                    b.booking_id AS BookingId,
                    b.booking_code AS BookingCode,
                    COALESCE(u.FullName, b.contact_name) AS UserName,
                    b.contact_email AS UserEmail,
                    b.contact_phone AS MobileNumber,
                    b.total_amount AS TotalAmount,
                    b.status,
                    b.admin_notes AS AdminRemark,
                    b.passenger_count AS PassengerCount,
                    DATE_FORMAT(b.created_at, '%d/%m/%Y %H:%i') AS RegDateFormatted,
                    COALESCE(DATE_FORMAT(b.departure_at, '%d/%m/%Y %H:%i'), DATE_FORMAT(t.departure_at, '%d/%m/%Y %H:%i')) AS DepartureFormatted,
                    DATE_FORMAT(t.arrival_at, '%d/%m/%Y %H:%i') AS ArrivalFormatted,
                    COALESCE(request_route.origin, trip_route.origin) AS Origin,
                    COALESCE(request_route.destination, trip_route.destination) AS Destination,
                    buses.license_plate AS BusPlate,
                    buses.bus_type AS BusType
                FROM bus_bookings b
                LEFT JOIN tblusers u ON u.id = b.user_id
                LEFT JOIN bus_routes request_route ON request_route.route_id = b.route_id
                LEFT JOIN (
                    SELECT booking_id, MIN(booking_seat_id) AS booking_seat_id
                    FROM bus_booking_seats
                    GROUP BY booking_id
                ) first_seat ON first_seat.booking_id = b.booking_id
                LEFT JOIN bus_booking_seats seats ON seats.booking_seat_id = first_seat.booking_seat_id
                LEFT JOIN bus_trips t ON t.trip_id = seats.trip_id
                LEFT JOIN bus_routes trip_route ON trip_route.route_id = t.route_id
                LEFT JOIN buses ON buses.bus_id = t.bus_id
                WHERE b.booking_id = ? LIMIT 1";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$booking) {
                Response::error(Messages::BOOKING_NOT_FOUND, null, 404);
            }

            $seatsStmt = $this->db->prepare(
                "SELECT s.seat_label AS SeatLabel, s.seat_type AS SeatType,
                        bs.passenger_name AS PassengerName,
                        bs.passenger_phone AS PassengerPhone,
                        bs.passenger_document AS PassengerDocument,
                        bs.seat_price AS SeatPrice, bs.status AS SeatStatus
                 FROM bus_booking_seats bs
                 JOIN bus_seats s ON s.seat_id = bs.seat_id
                 WHERE bs.booking_id = ?
                 ORDER BY s.seat_label"
            );
            $seatsStmt->execute([$id]);
            $booking['Seats'] = $seatsStmt->fetchAll(PDO::FETCH_ASSOC);
            $booking['SeatCount'] = count($booking['Seats']);

            Response::success($booking, 'Lấy chi tiết vé xe thành công');
        } catch (\Exception $e) {
            Response::error(Messages::ERROR_DATABASE, null, 500);
        }
    }

    /**
     * PUT /api/admin/bookings/{id}
     */
    public function update($id) {
        $data = json_decode(file_get_contents('php://input'), true);
        if (!is_array($data)) {
            Response::error(Messages::ERROR_INVALID_DATA, null, 400);
        }

        $status = $data['status'] ?? null;
        $adminRemark = $data['adminRemark'] ?? null;
        $validStatuses = ['pending', 'confirmed', 'cancelled', 'completed'];
        if (!is_string($status) || !in_array($status, $validStatuses, true) ||
            ($adminRemark !== null && !is_string($adminRemark))) {
            Response::error(Messages::ERROR_INVALID_DATA, null, 400);
        }

        try {
            $this->db->beginTransaction();
            $stmt = $this->db->prepare("SELECT status, admin_notes, legacy_booking_id FROM bus_bookings WHERE booking_id = ? FOR UPDATE");
            $stmt->execute([$id]);
            $booking = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$booking) {
                $this->db->rollBack();
                Response::error(Messages::BOOKING_NOT_FOUND, null, 404);
            }

            $transitions = [
                'pending' => ['pending', 'confirmed', 'cancelled'],
                'confirmed' => ['confirmed', 'cancelled', 'completed'],
                'cancelled' => ['cancelled'],
                'completed' => ['completed']
            ];
            if (!in_array($status, $transitions[$booking['status']], true)) {
                $this->db->rollBack();
                Response::error('Không thể chuyển trạng thái vé theo yêu cầu.', null, 409);
            }

            if ($status === 'confirmed') {
                $seatStmt = $this->db->prepare(
                    "UPDATE bus_booking_seats SET status = 'confirmed'
                     WHERE booking_id = ? AND status = 'held'"
                );
                $seatStmt->execute([$id]);
            } elseif ($status === 'cancelled') {
                $seatStmt = $this->db->prepare(
                    "UPDATE bus_booking_seats SET status = 'cancelled'
                     WHERE booking_id = ? AND status IN ('held', 'confirmed')"
                );
                $seatStmt->execute([$id]);
            }

            $note = $adminRemark === null ? $booking['admin_notes'] : $adminRemark;
            $updateStmt = $this->db->prepare(
                "UPDATE bus_bookings SET status = ?, admin_notes = ?, updated_at = CURRENT_TIMESTAMP
                 WHERE booking_id = ?"
            );
            $updateStmt->execute([$status, $note, $id]);

            if (!empty($booking['legacy_booking_id'])) {
                $legacyStatuses = [
                    'pending' => 0,
                    'confirmed' => 1,
                    'cancelled' => 2,
                    'completed' => 3
                ];
                $legacyStmt = $this->db->prepare('UPDATE tblbooking SET status = ? WHERE BookingId = ?');
                $legacyStmt->execute([$legacyStatuses[$status], $booking['legacy_booking_id']]);
            }

            $this->db->commit();

            Response::success(null, 'Cập nhật vé xe thành công');
        } catch (\Exception $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            Response::error(Messages::ERROR_SYSTEM, null, 500);
        }
    }
}
