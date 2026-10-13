<?php
session_start();
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
{	
header('location:index.php');
exit;
}

$pageTitle = "GoBus Admin | Bảng điều khiển";
$currentPage = 'dashboard';

$userCount = $dbh->query("SELECT COUNT(*) FROM tblusers")->fetchColumn();
$bookingCount = $dbh->query("SELECT COUNT(*) FROM bus_bookings")->fetchColumn();
$enquiryCount = $dbh->query("SELECT COUNT(*) FROM tblenquiry")->fetchColumn();
$routeCount = $dbh->query("SELECT COUNT(*) FROM bus_routes WHERE is_active = 1")->fetchColumn();
$busCount = $dbh->query("SELECT COUNT(*) FROM buses WHERE is_active = 1")->fetchColumn();
$tripCount = $dbh->query("SELECT COUNT(*) FROM bus_trips WHERE status = 'scheduled'")->fetchColumn();
$issueCount = $dbh->query("SELECT COUNT(*) FROM tblissues")->fetchColumn();

$latestBookingsSql = "SELECT b.booking_id, b.booking_code, b.contact_name, b.created_at, b.status,
	COALESCE(CONCAT(route.origin, ' - ', route.destination), GROUP_CONCAT(DISTINCT CONCAT(trip_route.origin, ' - ', trip_route.destination) ORDER BY trip_route.origin SEPARATOR ', ')) AS route_name
	FROM bus_bookings b
	LEFT JOIN bus_booking_seats bs ON bs.booking_id = b.booking_id
	LEFT JOIN bus_trips t ON t.trip_id = bs.trip_id
	LEFT JOIN bus_routes route ON route.route_id = b.route_id
	LEFT JOIN bus_routes trip_route ON trip_route.route_id = t.route_id
	GROUP BY b.booking_id, b.booking_code, b.contact_name, b.created_at, b.status
	ORDER BY b.created_at DESC LIMIT 5";
$latestBookings = $dbh->query($latestBookingsSql)->fetchAll(PDO::FETCH_OBJ);

include('includes/layout-start.php');
?>
		<section class="admin-page-head">
			<div>
				<h1>Bảng điều khiển</h1>
				<p>Tổng quan hoạt động đặt vé xe khách GoBus.</p>
			</div>
		</section>
		<section class="stats-grid">
			<div class="stat-card">
				<p>Người dùng</p>
				<h3><?php echo number_format($userCount);?></h3>
			</div>
			<div class="stat-card">
				<p>Đặt vé xe</p>
				<h3><?php echo number_format($bookingCount);?></h3>
			</div>
			<div class="stat-card">
				<p>Liên hệ</p>
				<h3><?php echo number_format($enquiryCount);?></h3>
			</div>
			<div class="stat-card">
				<p>Tuyến đang mở</p>
				<h3><?php echo number_format($routeCount);?></h3>
			</div>
			<div class="stat-card">
				<p>Xe hoạt động</p>
				<h3><?php echo number_format($busCount);?></h3>
			</div>
			<div class="stat-card">
				<p>Chuyến đã lên lịch</p>
				<h3><?php echo number_format($tripCount);?></h3>
			</div>
			<div class="stat-card">
				<p>Yêu cầu hỗ trợ</p>
				<h3><?php echo number_format($issueCount);?></h3>
			</div>
		</section>

		<section class="card">
			<div class="admin-page-head" style="margin-bottom:1rem;">
				<h2>Đặt vé mới nhất</h2>
				<a class="btn btn-ghost" href="<?php echo BASE_URL; ?>admin/manage-bookings.php">Xem tất cả</a>
			</div>
			<div class="table-responsive">
				<table class="table">
					<thead>
						<tr>
							<th>#</th>
							<th>Mã đặt vé</th>
							<th>Hành khách</th>
							<th>Tuyến xe</th>
							<th>Ngày đặt</th>
							<th>Trạng thái</th>
						</tr>
					</thead>
					<tbody>
						<?php if($latestBookings): ?>
							<?php foreach($latestBookings as $booking): 
								$statusClass = 'is-pending';
								$statusText = 'Đang chờ xử lý';
								if($booking->status==='confirmed'){ $statusClass='is-approved'; $statusText='Đã xác nhận'; }
								if($booking->status==='completed'){ $statusClass='is-completed'; $statusText='Đã hoàn thành'; }
								if($booking->status==='cancelled'){ $statusClass='is-cancelled'; $statusText='Đã hủy'; }
							?>
							<tr>
								<td>#<?php echo (int)$booking->booking_id;?></td>
								<td><?php echo htmlentities($booking->booking_code);?></td>
								<td><?php echo htmlentities($booking->contact_name);?></td>
								<td><?php echo htmlentities($booking->route_name ?: 'Chưa gán chuyến');?></td>
								<td><?php echo htmlentities($booking->created_at);?></td>
								<td><span class="status-chip <?php echo $statusClass;?>"><?php echo htmlentities($statusText);?></span></td>
							</tr>
							<?php endforeach; ?>
						<?php else: ?>
							<tr><td colspan="6"><div class="empty-state">Chưa có đặt vé xe nào.</div></td></tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
		</section>

		<section class="card">
			<h2>Thao tác nhanh</h2>
			<div class="form-grid">
				<a class="btn btn-primary" href="<?php echo BASE_URL; ?>admin/manage-packages.php">Thêm tuyến xe</a>
				<a class="btn btn-secondary" href="<?php echo BASE_URL; ?>admin/manage-bookings.php">Quản lý đặt vé</a>

			</div>
		</section>
	</main>
</div>
<?php include('includes/layout-end.php');?>