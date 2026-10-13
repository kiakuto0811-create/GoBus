<?php
session_start();
include('includes/config.php');
if (empty($_SESSION['alogin'])) {
	header('location:index.php');
	exit;
}

$error = '';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$action = $_POST['action'] ?? '';
	if ($action === 'create-route') {
		$origin = trim($_POST['origin'] ?? '');
		$destination = trim($_POST['destination'] ?? '');
		$distance = trim($_POST['distance_km'] ?? '');
		$duration = trim($_POST['estimated_minutes'] ?? '');
		if ($origin === '' || $destination === '' || mb_strtolower($origin) === mb_strtolower($destination)) {
			$error = 'Vui lòng nhập điểm đi và điểm đến khác nhau.';
		} elseif (($distance !== '' && (!is_numeric($distance) || (float)$distance <= 0)) || ($duration !== '' && (!ctype_digit($duration) || (int)$duration <= 0))) {
			$error = 'Khoảng cách và thời gian dự kiến phải là số dương.';
		} else {
			try {
				$stmt = $dbh->prepare('INSERT INTO bus_routes (origin, destination, distance_km, estimated_minutes) VALUES (?, ?, ?, ?)');
				$stmt->execute([$origin, $destination, $distance === '' ? null : $distance, $duration === '' ? null : (int)$duration]);
				$message = 'Đã thêm tuyến xe.';
			} catch (PDOException $exception) {
				$error = $exception->getCode() === '23000' ? 'Tuyến này đã tồn tại.' : 'Không thể thêm tuyến xe lúc này.';
			}
		}
	} elseif ($action === 'toggle-route') {
		$routeId = filter_input(INPUT_POST, 'route_id', FILTER_VALIDATE_INT);
		if ($routeId) {
			$stmt = $dbh->prepare('UPDATE bus_routes SET is_active = 1 - is_active WHERE route_id = ?');
			$stmt->execute([$routeId]);
			$message = 'Đã cập nhật trạng thái tuyến.';
		}
	}
}

$routes = $dbh->query('SELECT route_id, origin, destination, distance_km, estimated_minutes, is_active FROM bus_routes ORDER BY origin, destination')->fetchAll(PDO::FETCH_OBJ);
$pageTitle = 'GoBus Admin | Quản lý tuyến xe';
$currentPage = 'manage-packages';
include('includes/layout-start.php');
?>
		<section class="admin-page-head">
			<div>
				<h1>Quản lý tuyến xe</h1>
				<p>Thêm tuyến và bật/tắt khả năng khai thác tuyến.</p>
			</div>
		</section>
		<?php if ($error !== ''): ?><div class="alert error"><?php echo htmlentities($error); ?></div><?php endif; ?>
		<?php if ($message !== ''): ?><div class="alert success"><?php echo htmlentities($message); ?></div><?php endif; ?>

		<section class="card">
			<h2>Thêm tuyến</h2>
			<form method="post" class="form-grid">
				<input type="hidden" name="action" value="create-route">
				<div class="form-group"><label for="origin">Điểm đi</label><input id="origin" name="origin" maxlength="120" required></div>
				<div class="form-group"><label for="destination">Điểm đến</label><input id="destination" name="destination" maxlength="120" required></div>
				<div class="form-group"><label for="distance_km">Khoảng cách (km)</label><input id="distance_km" name="distance_km" type="number" min="0.01" step="0.01"></div>
				<div class="form-group"><label for="estimated_minutes">Thời gian dự kiến (phút)</label><input id="estimated_minutes" name="estimated_minutes" type="number" min="1" step="1"></div>
				<div class="form-group" style="align-self:flex-end;"><button class="btn btn-primary" type="submit">Thêm tuyến</button></div>
			</form>
		</section>

		<section class="card" style="margin-top:1.5rem;">
			<h2>Các tuyến hiện có</h2>
			<div class="table-responsive"><table class="table">
				<thead><tr><th>Mã</th><th>Điểm đi</th><th>Điểm đến</th><th>Km</th><th>Phút</th><th>Trạng thái</th><th>Thao tác</th></tr></thead>
				<tbody>
					<?php if ($routes): foreach ($routes as $route): ?>
						<tr>
							<td><?php echo (int)$route->route_id; ?></td>
							<td><?php echo htmlentities($route->origin); ?></td>
							<td><?php echo htmlentities($route->destination); ?></td>
							<td><?php echo $route->distance_km === null ? '—' : htmlentities($route->distance_km); ?></td>
							<td><?php echo $route->estimated_minutes === null ? '—' : (int)$route->estimated_minutes; ?></td>
							<td><?php echo $route->is_active ? 'Đang mở' : 'Đã tắt'; ?></td>
							<td><form method="post"><input type="hidden" name="action" value="toggle-route"><input type="hidden" name="route_id" value="<?php echo (int)$route->route_id; ?>"><button class="btn btn-ghost" type="submit"><?php echo $route->is_active ? 'Tắt tuyến' : 'Mở tuyến'; ?></button></form></td>
						</tr>
					<?php endforeach; else: ?>
						<tr><td colspan="7"><div class="empty-state">Chưa có tuyến xe. Thêm tuyến đầu tiên ở biểu mẫu phía trên.</div></td></tr>
					<?php endif; ?>
				</tbody>
			</table></div>
		</section>
	</main>
</div>
<?php include('includes/layout-end.php'); ?>