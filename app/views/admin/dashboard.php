<?php
$sectionTitle = 'Trang tổng quan';
require APP_ROOT . '/views/admin/_frame_top.php';
$tk = $thong_ke;
?>

<!-- Thông tin tài khoản -->
<div class="admin-overview-box" style="margin-bottom:22px;">
    <h2 class="admin-overview-box-title">Thông tin tài khoản</h2>
    <?php if (!empty($tai_khoan)): ?>
    <p>Họ tên: <strong><?= e($tai_khoan['HoTen']) ?></strong></p>
    <p>Tên đăng nhập: <strong><?= e($tai_khoan['TenDangNhap']) ?></strong></p>
    <p>Email: <strong><?= e($tai_khoan['Email']) ?></strong></p>
    <p>Phân quyền: <strong>Quản trị viên</strong></p>
    <p>Trạng thái: <strong><?= $tai_khoan['TrangThai'] === 'active' ? 'Hoạt động' : 'Đã khóa' ?></strong></p>
    <?php endif; ?>
</div>

<!-- Các ô thống kê chia 2 cột như trang tổng quan mẫu -->
<div class="admin-overview-grid">
    <a class="admin-overview-box admin-overview-box-link" href="<?= BASE_URL ?>/admin/bai-hoc">
        <h2 class="admin-overview-box-title">Bài học</h2>
        <p>Số lượng: <strong><?= number_format($tk['bai_hoc']['tong']) ?></strong></p>
        <p>Có video đang bật: <strong><?= number_format($tk['bai_hoc']['co_video']) ?></strong></p>
        <p>Chưa có video: <strong><?= number_format($tk['bai_hoc']['chua_video']) ?></strong></p>
    </a>
    <a class="admin-overview-box admin-overview-box-link" href="<?= BASE_URL ?>/admin/de-thi">
        <h2 class="admin-overview-box-title">Đề trắc nghiệm</h2>
        <p>Số lượng: <strong><?= number_format($tk['de_thi']['tong']) ?></strong></p>
        <p>Đang hiển thị bảng xếp hạng: <strong><?= number_format($tk['de_thi']['hien_bxh']) ?></strong></p>
        <p>Đã ẩn bảng xếp hạng: <strong><?= number_format($tk['de_thi']['an_bxh']) ?></strong></p>
    </a>
    <a class="admin-overview-box admin-overview-box-link" href="<?= BASE_URL ?>/admin/tai-khoan?vai_tro=admin">
        <h2 class="admin-overview-box-title">Tài khoản admin</h2>
        <p>Số lượng: <strong><?= number_format($tk['admin']['tong']) ?></strong></p>
        <p>Hoạt động: <strong><?= number_format($tk['admin']['hoat_dong']) ?></strong></p>
        <p>Dừng hoạt động: <strong><?= number_format($tk['admin']['dung']) ?></strong></p>
    </a>
    <a class="admin-overview-box admin-overview-box-link" href="<?= BASE_URL ?>/admin/tai-khoan?vai_tro=hocvien">
        <h2 class="admin-overview-box-title">Tài khoản học viên</h2>
        <p>Số lượng: <strong><?= number_format($tk['hoc_vien']['tong']) ?></strong></p>
        <p>Hoạt động: <strong><?= number_format($tk['hoc_vien']['hoat_dong']) ?></strong></p>
        <p>Dừng hoạt động: <strong><?= number_format($tk['hoc_vien']['dung']) ?></strong></p>
    </a>
    <a class="admin-overview-box admin-overview-box-link" href="<?= BASE_URL ?>/admin/tai-khoan?vai_tro=giaovien">
        <h2 class="admin-overview-box-title">Tài khoản giáo viên</h2>
        <p>Số lượng: <strong><?= number_format($tk['giao_vien']['tong']) ?></strong></p>
        <p>Hoạt động: <strong><?= number_format($tk['giao_vien']['hoat_dong']) ?></strong></p>
        <p>Dừng hoạt động: <strong><?= number_format($tk['giao_vien']['dung']) ?></strong></p>
    </a>
    <a class="admin-overview-box admin-overview-box-link" href="<?= BASE_URL ?>/admin/nhom-hoc-tap">
        <h2 class="admin-overview-box-title">Nhóm học tập</h2>
        <p>Số lượng: <strong><?= number_format($tk['nhom']['tong']) ?></strong></p>
        <p>Đang hoạt động: <strong><?= number_format($tk['nhom']['hoat_dong']) ?></strong></p>
        <p>Đã đóng: <strong><?= number_format($tk['nhom']['dung']) ?></strong></p>
    </a>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
