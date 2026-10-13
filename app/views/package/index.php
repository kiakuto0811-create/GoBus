<!DOCTYPE html>
<html lang="vi">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>GoBus | Danh sách dịch vụ</title>
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/style.css?v=3.0">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/modern-tour-cards.css?v=1.0">
	<link rel="stylesheet" href="<?php echo BASE_URL; ?>public/css/tour-card-sample.css?v=1.2">
</head>

<body>
	<?php include ROOT . "/includes/header.php"; ?>
	<main class="page">
		<div class="container">
			<section class="page-head">
				<h1>Dịch vụ xe khách</h1>
				<p>Chọn tuyến xe phù hợp với hành trình và mức giá bạn đang tìm.</p>
			</section>

			<section class="card">
				<form class="form-grid" method="get">
					<div class="form-group">
						<label for="keyword">Từ khóa</label>
						<input type="text" id="keyword" name="keyword" value="<?php echo htmlentities(
																					$data["keyword"],
															); ?>" placeholder="Tìm tuyến hoặc điểm đến">
					</div>
					<div class="form-group">
						<label for="type">Loại dịch vụ</label>
						<select id="type" name="type">
							<option value="">Tất cả</option>
							<?php foreach($data['types'] as $type): ?>
								<option value="<?php echo htmlentities($type->PackageType); ?>" 
									<?php if (isset($data["typeFilter"]) && $data["typeFilter"] === $type->PackageType) echo "selected"; ?>>
									<?php echo htmlentities($type->PackageType); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="form-group">
						<label for="price">Mức giá</label>
						<select id="price" name="price">
							<option value="" <?php if ($data["priceFilter"] === "") {
													echo "selected";
												} ?>>Bất kỳ</option>
							<option value="under-200" <?php if ($data["priceFilter"] === "under-200") {
															echo "selected";
														} ?>>Dưới 4.800.000 đ</option>
							<option value="200-500" <?php if ($data["priceFilter"] === "200-500") {
														echo "selected";
													} ?>>4.800.000 đ - 12.000.000 đ</option>
							<option value="over-500" <?php if ($data["priceFilter"] === "over-500") {
															echo "selected";
														} ?>>Trên 12.000.000 đ</option>
						</select>
					</div>
					<div class="form-group" style="align-self:flex-end;">
						<button class="btn" type="submit">Áp dụng</button>
					</div>
				</form>
			</section>

			<section class="card" style="margin-top:1.5rem;">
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
								</div>

								<div class="tour-card__content">
									<div class="tour-card__location">
										<i class="fas fa-tag"></i>
										<span>Loại dịch vụ: <?php echo htmlentities($package->PackageType); ?></span>
									</div>

									<h3 class="tour-card__title"><?php echo htmlentities($routeTitle); ?></h3>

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
				<?php else: ?>
					<div class="empty-state">Không tìm thấy dịch vụ phù hợp. Hãy thử thay đổi bộ lọc.</div>
				<?php endif; ?>
			</section>
		</div>
	</main>
	<?php include ROOT . "/includes/footer.php"; ?>
	<?php include ROOT . "/includes/signup.php"; ?>
	<?php include ROOT . "/includes/signin.php"; ?>
	<?php include ROOT . "/includes/write-us.php"; ?>

</body>

</html>