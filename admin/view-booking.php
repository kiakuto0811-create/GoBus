<?php
$pageTitle = "GoTravel Admin | Chi tiết vé xe";
$currentPage = 'manage-bookings';
$bookingId = intval($_GET['bid'] ?? 0);

include('includes/layout-start.php');
?>
	<section class="admin-page-head">
		<div>
			<a href="manage-bookings.php" class="btn btn-ghost" style="margin-bottom:1rem;">← Quay lại danh sách</a>
            <h1>Chi tiết booking #<?php echo $bookingId; ?></h1>
		</div>
	</section>

	<div id="view-booking-alert" style="display:none; margin-bottom: 1rem;"></div>

	<div id="booking-details-container">
        <div class="card" style="text-align:center; padding: 3rem;">Đang tải thông tin chi tiết...</div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const bookingId = <?php echo $bookingId; ?>;
    const container = document.getElementById('booking-details-container');
    const alertBox = document.getElementById('view-booking-alert');
    const token = localStorage.getItem('jwt_token');

    if (!bookingId) {
        showError('Mã booking không hợp lệ.');
        return;
    }

    async function fetchBookingDetails() {
        try {
            const response = await fetch((window.BASE_API_URL || '/tour1/api/') + 'admin/bookings/' + bookingId, {
                headers: { 'Authorization': 'Bearer ' + token }
            });
            const result = await response.json();

            if (result.success) {
                renderDetails(result.data);
            } else {
                showError(result.message);
            }
        } catch (error) {
            showError('Lỗi kết nối máy chủ.');
        }
    }

    function renderDetails(b) {
        const statuses = {
            pending: ['Chờ xử lý', 'is-pending'],
            confirmed: ['Đã xác nhận', 'is-approved'],
            cancelled: ['Đã hủy', 'is-cancelled'],
            completed: ['Đã hoàn thành', 'is-completed']
        };
        const statusInfo = statuses[b.status] || ['Không xác định', 'is-pending'];
        const seats = Array.isArray(b.Seats) ? b.Seats : [];
        const seatRows = seats.length
            ? seats.map(seat => `
                <tr>
                    <td>${escapeHtml(seat.SeatLabel)}</td>
                    <td>${escapeHtml(seat.PassengerName)}</td>
                    <td>${escapeHtml(seat.PassengerPhone || '')}</td>
                    <td>${new Intl.NumberFormat('vi-VN').format(Number(seat.SeatPrice || 0))} VND</td>
                </tr>
            `).join('')
            : `<tr><td colspan="4">Yêu cầu cho ${Number(b.PassengerCount || 0)} hành khách, chưa xếp xe hoặc ghế.</td></tr>`;

        container.innerHTML = `
            <div class="form-grid" style="grid-template-columns: 1fr 1fr; gap: 1.5rem; align-items: flex-start;">
                <div class="card">
                    <h3 style="margin-bottom:1rem; border-bottom:1px solid #eee; padding-bottom:.5rem;">Thông tin khách hàng</h3>
                    <table class="table-details">
                        <tr><th>Mã vé:</th><td>${escapeHtml(b.BookingCode)}</td></tr>
                        <tr><th>Người đặt:</th><td>${escapeHtml(b.UserName)}</td></tr>
                        <tr><th>Email:</th><td>${escapeHtml(b.UserEmail)}</td></tr>
                        <tr><th>Số điện thoại:</th><td>${escapeHtml(b.MobileNumber)}</td></tr>
                    </table>
                    
                    <h3 style="margin-bottom:1rem; margin-top:2rem; border-bottom:1px solid #eee; padding-bottom:.5rem;">Thông tin chuyến xe</h3>
                    <table class="table-details">
                        <tr><th>Tuyến:</th><td>${escapeHtml(b.Origin || 'Chưa có')} - ${escapeHtml(b.Destination || 'Chưa có')}</td></tr>
                        <tr><th>Biển số xe:</th><td>${escapeHtml(b.BusPlate || 'Chưa xếp xe')}</td></tr>
                        <tr><th>Loại xe:</th><td>${escapeHtml(b.BusType || 'Chưa xếp xe')}</td></tr>
                        <tr><th>Ngày khởi hành:</th><td>${escapeHtml(b.DepartureFormatted || 'Chưa xác định giờ chạy')}</td></tr>
                        <tr><th>Dự kiến đến:</th><td>${escapeHtml(b.ArrivalFormatted || 'Chưa xác định')}</td></tr>
                        <tr><th>Số hành khách:</th><td>${Number(b.PassengerCount || 0)}</td></tr>
                        <tr><th>Số ghế:</th><td>${Number(b.SeatCount || 0)}</td></tr>
                        <tr><th>Tổng tiền:</th><td><strong>${new Intl.NumberFormat('vi-VN').format(Number(b.TotalAmount || 0))} VND</strong></td></tr>
                    </table>
                    <h3 style="margin-bottom:1rem; margin-top:2rem; border-bottom:1px solid #eee; padding-bottom:.5rem;">Hành khách và ghế</h3>
                    <div class="table-responsive">
                        <table class="table">
                            <thead><tr><th>Ghế</th><th>Hành khách</th><th>Điện thoại</th><th>Giá vé</th></tr></thead>
                            <tbody>${seatRows}</tbody>
                        </table>
                    </div>
                </div>

                <div class="card">
                    <h3 style="margin-bottom:1rem; border-bottom:1px solid #eee; padding-bottom:.5rem;">Trạng thái booking</h3>
                    <table class="table-details">
                        <tr><th>Ngày đặt:</th><td>${escapeHtml(b.RegDateFormatted)}</td></tr>
                        <tr><th>Trạng thái:</th><td><span class="status-chip ${statusInfo[1]}">${statusInfo[0]}</span></td></tr>
                    </table>

                    <div style="margin-top:2rem; padding-top:1rem; border-top:1px solid #eee;">
                        <form id="updateBookingForm" class="form-stack">
                            <div class="form-group">
                                <label for="updateStatus">Cập nhật trạng thái</label>
                                <select id="updateStatus">
                                    <option value="pending" ${b.status === 'pending' ? 'selected' : ''}>Chờ xử lý</option>
                                    <option value="confirmed" ${b.status === 'confirmed' ? 'selected' : ''}>Xác nhận booking</option>
                                    <option value="cancelled" ${b.status === 'cancelled' ? 'selected' : ''}>Hủy booking</option>
                                    <option value="completed" ${b.status === 'completed' ? 'selected' : ''}>Hoàn thành chuyến</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="adminRemark">Ghi chú của Admin</label>
                                <textarea id="adminRemark" rows="4">${escapeHtml(b.AdminRemark || '')}</textarea>
                            </div>
                            <button type="submit" id="saveBtn" class="btn btn-primary w-100">Lưu cập nhật</button>
                        </form>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('updateBookingForm').addEventListener('submit', handleUpdate);
    }

    function escapeHtml(value) {
        const element = document.createElement('span');
        element.textContent = value == null ? '' : String(value);
        return element.innerHTML;
    }

    async function handleUpdate(e) {
        e.preventDefault();
        const saveBtn = document.getElementById('saveBtn');
        const status = document.getElementById('updateStatus').value;
        const adminRemark = document.getElementById('adminRemark').value;

        saveBtn.disabled = true;
        saveBtn.textContent = 'Đang lưu...';

        try {
            const response = await fetch((window.BASE_API_URL || '/tour1/api/') + 'admin/bookings/' + bookingId, {
                method: 'PUT',
                headers: { 
                    'Content-Type': 'application/json',
                    'Authorization': 'Bearer ' + token 
                },
                body: JSON.stringify({ status, adminRemark })
            });
            const result = await response.json();

            if (result.success) {
                showSuccess(result.message);
                fetchBookingDetails();
            } else {
                showError(result.message);
            }
        } catch (error) {
            showError('Lỗi khi cập nhật dữ liệu.');
        } finally {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Lưu thay đổi';
        }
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

    fetchBookingDetails();
});
</script>
<style>
.table-details { width: 100%; border-collapse: collapse; }
.table-details th { text-align: left; padding: 0.8rem 0; color: #666; width: 40%; font-weight: normal; }
.table-details td { padding: 0.8rem 0; font-weight: 600; color: #333; }
</style>
<?php include('includes/layout-end.php');?>
