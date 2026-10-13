<!DOCTYPE html>
<html lang="vi">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>GoBus | Đặt vé xe khách</title>
	<meta name="description" content="Tìm kiếm dịch vụ cho hành trình của bạn và theo dõi thông tin đặt chỗ trên GoBus.">

	<link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/style.css?v=5.0">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/modern-tour-cards.css?v=1.0">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/tour-card-sample.css?v=1.2">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/enhanced-forms.css?v=5.0">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/custom-dropdown.css?v=5.0">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/theme-colors.css?v=5.0">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/pagination.css?v=2.0">
</head>
<body>
<!-- Trang chủ GoBus -->
<?php include ROOT . "/includes/header.php"; ?>
<main>
	<section class="hero">
		<div class="container hero__grid">
			<div class="hero__content">
				<p><i class="fas fa-bus"></i> GoBus &mdash; Sẵn sàng cho hành trình mới</p>
				<h1>Đặt vé xe khách <span class="hero-highlight">dễ dàng</span></h1>
				<p>Tìm lựa chọn phù hợp, xem thông tin rõ ràng và quản lý đặt chỗ tại một nơi.</p>
			</div>

			<!-- Current search uses the existing service catalogue. -->
			<form class="hero-search-bar" action="<?php echo BASE_URL; ?>package" method="get">
				<!-- Keyword field -->
				<div class="hero-search-field">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<circle cx="11" cy="11" r="8"></circle>
						<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
					</svg>
					<input type="text" name="keyword" id="hero-keyword"
							   placeholder="Tìm theo điểm đến hoặc từ khóa">
				</div>

				<!-- Service type filter -->
				<div class="hero-search-field">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
						<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
						<circle cx="12" cy="10" r="3"></circle>
					</svg>
					<select name="type" id="hero-type">
						<option value="">Loại dịch vụ</option>
						<?php foreach($data['types'] as $type): ?>
							<option value="<?php echo htmlentities($type->PackageType); ?>">
								<?php echo htmlentities($type->PackageType); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>

				<!-- Search button -->
				<button class="hero-search-btn" type="submit" id="hero-search-submit">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
						<circle cx="11" cy="11" r="8"></circle>
						<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
					</svg>
					Tìm dịch vụ
				</button>
			</form>

			<!-- Form cũ ẩn đi -->
			<form class="hero__card" action="<?php echo BASE_URL; ?>package" method="get" style="display:none">
			</form>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="section__header">
				<h2>Mọi thông tin hành trình, gọn trong một nơi</h2>
				<p class="link-muted">Bắt đầu tìm kiếm, xem lựa chọn và theo dõi thông tin đặt chỗ.</p>
			</div>
			<div class="features-grid">
				<article class="feature-card">
					<h4>Tìm lựa chọn phù hợp</h4>
					<p>Lọc danh mục theo từ khóa và loại dịch vụ để bắt đầu hành trình.</p>
				</article>
				<article class="feature-card">
					<h4>Theo dõi đặt chỗ</h4>
					<p>Xem lại thông tin tài khoản, lịch sử đặt chỗ và trạng thái xử lý.</p>
				</article>
				<article class="feature-card">
					<h4>Hỗ trợ khi cần</h4>
					<p>Gửi yêu cầu hỗ trợ trực tiếp từ website khi cần được giải đáp.</p>
				</article>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="section__header">
				<h2>Dịch vụ hiện có</h2>
				<a href="<?php echo BASE_URL; ?>package">Xem danh mục</a>
			</div>
			<?php if (count($data["packages"])): ?>
				<?php
				$routeTitles = [
					'Hà Nội - Thanh Hóa',
					'Hà Nội - Thành phố Hồ Chí Minh',
					'Hà Nội - Nghệ An',
					'Hà Nội - Bắc Ninh',
					'Hà Nội - Nam Định'
				];
				?>
				<div class="tour-grid">
					<?php foreach ($data["packages"] as $index => $package): ?>
						<?php $routeTitle = $routeTitles[$index % count($routeTitles)]; ?>
						<div class="tour-card">
							<div class="badge"><?php echo htmlentities($package->PackageType); ?></div>

							<div class="tour-card__media">
								<img src="<?php echo BASE_URL; ?>admin/packageimages/<?php echo htmlentities($package->PackageImage); ?>"
									alt="<?php echo htmlentities($routeTitle); ?>">

								<div class="tour-card__duration">
									<i class="fas fa-calendar-alt"></i>
									<span><?php echo htmlentities($package->TourDuration); ?></span>
								</div>
							</div>

							<div class="tour-card__content">
								<div class="tour-card__location">
									<i class="fas fa-map-marker-alt"></i>
									<span><?php echo htmlentities($package->PackageLocation); ?></span>
								</div>
								<div class="tour-card__location">
									<i class="fas fa-tag"></i>
									<span>Loại gói: <?php echo htmlentities($package->PackageType); ?></span>
								</div>

								<h3 class="tour-card__title"><?php echo htmlentities($routeTitle); ?></h3>
								<p class="tour-card__desc"><?php echo htmlentities($package->PackageFetures); ?></p>

								<div class="tour-card__footer">
									<div>
										<span class="tour-card__price-label">GIÁ TỪ</span>
										<div class="tour-card__price"><?php echo Controller::formatVND($package->PackagePrice); ?></div>
									</div>
									<a class="tour-card__btn" href="<?php echo BASE_URL; ?>package/details/<?php echo htmlentities($package->PackageId); ?>">
										Chi tiết
									</a>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
				
				<!-- Pagination -->
				<?php if ($data['totalPages'] > 1): ?>
				<div class="pagination">
					<?php if ($data['currentPage'] > 1): ?>
						<a href="?page=<?php echo $data['currentPage'] - 1; ?>" class="pagination-btn">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<path d="M15 18l-6-6 6-6"></path>
							</svg>
						</a>
					<?php else: ?>
						<span class="pagination-btn disabled">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<path d="M15 18l-6-6 6-6"></path>
							</svg>
						</span>
					<?php endif; ?>
					
					<span class="pagination-info">
						Trang <?php echo $data['currentPage']; ?> / <?php echo $data['totalPages']; ?>
					</span>
					
					<?php if ($data['currentPage'] < $data['totalPages']): ?>
						<a href="?page=<?php echo $data['currentPage'] + 1; ?>" class="pagination-btn">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<path d="M9 18l6-6-6-6"></path>
							</svg>
						</a>
					<?php else: ?>
						<span class="pagination-btn disabled">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
								<path d="M9 18l6-6-6-6"></path>
							</svg>
						</span>
					<?php endif; ?>
				</div>
				<?php endif; ?>
			<?php else: ?>
				<div class="empty-state">Danh mục hiện chưa có dịch vụ nào.</div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php include ROOT . "/includes/footer.php"; ?>
<?php include ROOT . "/includes/signup.php"; ?>
<?php include ROOT . "/includes/signin.php"; ?>
<?php include ROOT . "/includes/write-us.php"; ?>
<script src="<?php echo BASE_URL; ?>public/js/custom-dropdown.js?v=1.0"></script>
</body>
</html>
