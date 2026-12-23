<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block teacher-dashboard-page">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
            <div>
                <h1 style="font-size:1.8rem;font-weight:800;margin-bottom:4px;">Khu vực Giáo viên</h1>
                <p style="color:var(--text-secondary);">
                    <?= !empty($is_admin) ? 'Bạn đang xem với quyền Quản trị viên — hiển thị mọi nhóm trong hệ thống.' : 'Quản lý nhóm học viên: tạo nhóm, gửi mã tham gia, chọn bài và theo dõi tiến độ.' ?>
                </p>
            </div>
            <?php if (!empty($nhom)): ?>
            <a href="<?= BASE_URL ?>/giao-vien/nhom/them" class="btn btn-primary-lg" style="font-size:0.9rem;padding:10px 20px;">+ Tạo nhóm mới</a>
            <?php endif; ?>
        </div>

        <?php require APP_ROOT . '/views/teacher/_flash.php'; ?>

        <?php if (!empty($nhom) || ($keyword ?? '') !== ''): ?>
        <!-- Thẻ thống kê -->
        <div class="stats-grid" style="margin-bottom:28px;">
            <div class="stat-card">
                <div class="stat-number" style="color:#2563EB;"><?= number_format(count($nhom)) ?></div>
                <div class="stat-label"><?= !empty($is_admin) ? 'Nhóm học tập toàn hệ thống' : 'Nhóm của tôi' ?></div>
            </div>
            <div class="stat-card stat-purple">
                <div class="stat-number" style="color:#7C3AED;"><?= number_format($tong_thanh_vien) ?></div>
                <div class="stat-label">Học viên trong các nhóm</div>
            </div>
        </div>

        <!-- Tìm nhóm -->
        <div class="admin-toolbar">
            <form method="get" action="<?= BASE_URL ?>/giao-vien" class="admin-filter-form">
                <input type="text" name="q" class="form-control" style="min-width:360px;flex:1;max-width:560px;" placeholder="Tìm theo tên nhóm hoặc mã tham gia…" value="<?= e($keyword ?? '') ?>">
                <button type="submit" class="btn btn-outline-sm">Tìm</button>
            </form>
        </div>

        <?php endif; ?>

        <!-- Danh sách nhóm -->
        <?php if (empty($nhom)): ?>
        <div class="feature-card" style="padding:36px;text-align:center;">
            <p style="color:var(--text-secondary);margin-bottom:16px;">Chưa có nhóm học tập nào<?= ($keyword ?? '') !== '' ? ' khớp từ khóa tìm kiếm' : '' ?>.</p>
            <a href="<?= BASE_URL ?>/giao-vien/nhom/them" class="btn btn-gradient-sm">+ Tạo nhóm đầu tiên</a>
        </div>
        <?php else: ?>
        <div class="teacher-group-grid">
            <?php foreach ($nhom as $n): ?>
            <div class="feature-card teacher-group-card" style="padding:22px;">
                <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:8px;">
                    <h2 style="font-size:1.1rem;font-weight:700;"><?= e($n['TenNhom']) ?></h2>
                    <?php if (($n['TrangThai'] ?? 'active') === 'closed'): ?>
                    <span class="badge-pill badge-red">Đã đóng</span>
                    <?php else: ?>
                    <span class="badge-pill badge-green">Đang mở</span>
                    <?php endif; ?>
                </div>
                <p style="margin-bottom:10px;">
                    <span class="badge-pill badge-blue" style="font-size:0.9rem;letter-spacing:0.06em;">Mã tham gia: <?= e($n['MaThamGia']) ?></span>
                </p>
                <?php if (!empty($n['MoTa'])): ?>
                <p class="admin-cell-sub" style="margin-bottom:12px;"><?= e(mb_substr($n['MoTa'], 0, 120)) ?><?= mb_strlen($n['MoTa']) > 120 ? '…' : '' ?></p>
                <?php endif; ?>
                <p class="admin-cell-sub" style="margin-bottom:16px;">
                    <strong style="color:var(--primary-blue);"><?= (int)$n['SoThanhVien'] ?></strong> học viên ·
                    <?= (int)$n['SoBaiHocGan'] ?> bài học · <?= (int)$n['SoDeThiGan'] ?> đề thi đã gắn
                    <?php if (!empty($n['TenGiaoVien'])): ?><br>GV: <?= e($n['TenGiaoVien']) ?><?php endif; ?>
                    · Tạo ngày <?= e(date('d/m/Y', strtotime($n['NgayTao']))) ?>
                </p>
                <div class="admin-actions admin-actions-wrap admin-actions-gon">
                    <a class="admin-action-btn admin-action-chinh teacher-group-stretched" href="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$n['MaNhom'] ?>">Thành viên &amp; tiến độ</a>
                    <a class="admin-action-btn admin-action-thuong" href="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$n['MaNhom'] ?>/chon-bai">Chọn bài</a>
                    <a class="admin-action-btn admin-action-thuong" href="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$n['MaNhom'] ?>/sua">Sửa</a>
                    <a class="admin-action-btn admin-action-xoa admin-action-xoa-cach" href="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$n['MaNhom'] ?>/xoa">Xóa</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
