<?php
$sectionTitle = 'Trang tổng quan';
require APP_ROOT . '/views/admin/_frame_top.php';
?>

<!-- Thông tin tài khoản -->
<div class="feature-card admin-info-card">
    <h2 class="admin-info-card-title">Thông tin tài khoản</h2>
    <?php if (!empty($tai_khoan)): ?>
    <p>Họ tên: <strong><?= e($tai_khoan['HoTen']) ?></strong></p>
    <p>Tên đăng nhập: <strong><?= e($tai_khoan['TenDangNhap']) ?></strong></p>
    <p>Email: <strong><?= e($tai_khoan['Email']) ?></strong></p>
    <p>Phân quyền: <strong>Quản trị viên</strong></p>
    <p>Trạng thái: <strong><?= $tai_khoan['TrangThai'] === 'active' ? 'Hoạt động' : 'Đã khóa' ?></strong></p>
    <?php endif; ?>
</div>

<!-- Thẻ thống kê (kiểu thẻ của giao diện học viên) -->
<div class="stats-grid admin-stats-grid">
    <div class="stat-card">
        <div class="stat-number" style="color:#2563EB;"><?= number_format($so_lo_trinh) ?></div>
        <div class="stat-label">Lộ trình học tập</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color:#7C3AED;"><?= number_format($so_bai_hoc) ?></div>
        <div class="stat-label">Bài học &amp; Video</div>
    </div>
    <div class="stat-card stat-amber">
        <div class="stat-number" style="color:#F59E0B;"><?= number_format($so_de) ?></div>
        <div class="stat-label">Đề trắc nghiệm</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color:#EC4899;"><?= number_format($so_cau_hoi) ?></div>
        <div class="stat-label">Câu hỏi trắc nghiệm</div>
    </div>
    <div class="stat-card stat-cyan">
        <div class="stat-number" style="color:#06B6D4;"><?= number_format($so_hoc_vien) ?></div>
        <div class="stat-label">Học viên tham gia</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color:#10B981;"><?= number_format($so_giao_vien) ?></div>
        <div class="stat-label">Giáo viên</div>
    </div>
    <div class="stat-card">
        <div class="stat-number" style="color:#6366F1;"><?= number_format($so_nhom) ?></div>
        <div class="stat-label">Nhóm học tập</div>
    </div>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
