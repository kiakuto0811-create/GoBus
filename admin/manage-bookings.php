<?php
$pageTitle = "GoTravel Admin | Quản lý vé xe";
$currentPage = 'manage-bookings';
include('includes/layout-start.php');
?>
	<section class="admin-page-head">
		<div>
            <h1>Quản lý vé xe</h1>
            <p>Theo dõi booking, chuyến khởi hành và trạng thái thanh toán vé.</p>
		</div>
	</section>

	<div id="booking-alert" style="display:none; margin-bottom: 1rem;"></div>

	<section class="card" style="margin-bottom: 1.5rem;">
		<form id="bookingSearchForm" class="form-stack">
			<div class="form-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
				<div class="form-group">
					<label for="filterStatus">Trạng thái</label>
					<select id="filterStatus">
						<option value="">-- Tất cả trạng thái --</option>
                        <option value="pending">Chờ xử lý</option>
                        <option value="confirmed">Đã xác nhận</option>
                        <option value="cancelled">Đã hủy</option>
                        <option value="completed">Đã hoàn thành</option>
					</select>
				</div>
                <div class="form-group" style="display:flex; align-items:flex-end;">
                    <button type="submit" class="btn btn-primary">🔍 Lọc danh sách</button>
                </div>
			</div>
		</form>
	</section>

	<section class="card">
		<div class="table-responsive">
			<table class="table" id="bookingsTable">
				<thead>
					<tr>
						<th>Mã (#ID)</th>
						<th>Khách hàng</th>
						<th>Tuyến xe</th>
						<th>Ngày yêu cầu</th>
						<th>Tổng tiền</th>
						<th>Trạng thái</th>
						<th>Thao tác</th>
					</tr>
				</thead>
				<tbody id="bookingsList">
					<tr><td colspan="7" style="text-align:center;">Đang tải dữ liệu...</td></tr>
				</tbody>
			</table>
		</div>
	</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const bookingsList = document.getElementById('bookingsList');
    const searchForm = document.getElementById('bookingSearchForm');
    const alertBox = document.getElementById('booking-alert');
    const token = localStorage.getItem('jwt_token');

    async function fetchBookings() {
        const status = document.getElementById('filterStatus').value;
        let url = (window.BASE_API_URL || '/tour1/api/') + 'admin/bookings';
        if (status !== '') url += '?status=' + status;

        try {
            const response = await fetch(url, {
                headers: { 'Authorization': 'Bearer ' + token }
            });
            const result = await response.json();

            if (result.success) {
                renderBookings(result.data);
            } else {
                showError(result.message);
            }
        } catch (error) {
            showError('Lỗi kết nối máy chủ.');
        }
    }

    function renderBookings(bookings) {
        if (bookings.length === 0) {
            bookingsList.innerHTML = '<tr><td colspan="7" style="text-align:center;">Chưa có booking vé xe.</td></tr>';
            return;
        }

        bookingsList.innerHTML = bookings.map(b => {
            const statusInfo = {
                pending: ['Chờ xử lý', 'is-pending'],
                confirmed: ['Đã xác nhận', 'is-approved'],
                cancelled: ['Đã hủy', 'is-cancelled'],
                completed: ['Đã hoàn thành', 'is-completed']
            }[b.status] || ['Không xác định', 'is-pending'];

            return `
                <tr>
                    <td><strong>${escapeHtml(b.BookingCode)}</strong><br><small>#${escapeHtml(b.BookingId)}</small></td>
                    <td>${escapeHtml(b.UserName)}<br><small>${escapeHtml(b.UserEmail)}</small></td>
                    <td>${escapeHtml(b.RouteName || 'Chưa có tuyến')}<br><small>${Number(b.PassengerCount || 0)} hành khách${Number(b.SeatCount || 0) ? `, ${Number(b.SeatCount)} ghế đã xếp` : ', chưa xếp ghế'}</small></td>
                    <td>${escapeHtml(b.DepartureFormatted || 'Chưa xếp chuyến')}</td>
                    <td>${new Intl.NumberFormat('vi-VN').format(Number(b.TotalAmount || 0))} VND</td>
                    <td>
                        <span class="status-chip ${statusInfo[1]}">${statusInfo[0]}</span>
                    </td>
                    <td>
                        <a class="btn btn-ghost" href="view-booking.php?bid=${encodeURIComponent(b.BookingId)}">Chi tiết</a>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function escapeHtml(value) {
        const element = document.createElement('span');
        element.textContent = value == null ? '' : String(value);
        return element.innerHTML;
    }

    function showError(msg) {
        alertBox.className = 'alert error';
        alertBox.textContent = msg;
        alertBox.style.display = 'block';
    }

    function showSuccess(msg) {
        alertBox.className = 'alert success';
        alertBox.textContent = msg;
        alertBox.style.display = 'block';
        setTimeout(() => { alertBox.style.display = 'none'; }, 3000);
    }

    searchForm.addEventListener('submit', (e) => {
        e.preventDefault();
        fetchBookings();
    });

    fetchBookings();
});
</script>

<?php include('includes/layout-end.php');?>
