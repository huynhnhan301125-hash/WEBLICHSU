<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block teacher-group-form-page">
    <div class="container" style="max-width:760px;">
        <h1 style="font-size:1.6rem;font-weight:800;margin-bottom:24px;">
            <?= $nhom ? 'Sửa nhóm học tập' : 'Tạo nhóm học tập mới' ?>
        </h1>

        <?php require APP_ROOT . '/views/teacher/_flash.php'; ?>

        <div class="feature-card admin-form-card">
            <?php if ($nhom): ?>
            <p style="margin-bottom:18px;">
                <span class="badge-pill badge-blue" style="font-size:0.95rem;letter-spacing:0.06em;">Mã tham gia: <?= e($nhom['MaThamGia']) ?></span>
                <?php if ($nhom['TrangThai'] === 'closed'): ?>
                <span class="badge-pill badge-red" style="margin-left:6px;">Nhóm đã đóng</span>
                <?php endif; ?>
            </p>
            <?php else: ?>
            <div class="alert alert-info" style="margin-bottom:18px;">
                Khi tạo nhóm, hệ thống tự sinh <strong>mã tham gia</strong> dạng <strong>SV-XXXX</strong>.
                Gửi mã này cho học viên để các em tự tham gia nhóm.
            </div>
            <?php endif; ?>
            <form method="post" action="<?= BASE_URL ?>/giao-vien/nhom/luu">
                <input type="hidden" name="ma_nhom" value="<?= (int)($nhom['MaNhom'] ?? 0) ?>">
                <div class="admin-form-grid">
                    <div class="form-group admin-form-full">
                        <label class="form-label" for="ten_nhom">Tên nhóm *</label>
                        <input type="text" id="ten_nhom" name="ten_nhom" class="form-control" required
                               value="<?= e($nhom['TenNhom'] ?? '') ?>"
                               placeholder="VD: Lớp 12A1 — Ôn thi THPT Lịch sử">
                    </div>
                    <?php if (!empty($is_admin) && !$nhom): ?>
                    <div class="form-group admin-form-full">
                        <label class="form-label" for="ma_giao_vien">Giáo viên phụ trách</label>
                        <select id="ma_giao_vien" name="ma_giao_vien" class="form-control">
                            <option value="0">— Tôi (Quản trị viên) phụ trách —</option>
                            <?php foreach ($ds_giao_vien as $gv): ?>
                            <option value="<?= (int)$gv['MaTaiKhoan'] ?>"><?= e($gv['HoTen']) ?> (<?= e($gv['TenDangNhap']) ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    <div class="form-group admin-form-full">
                        <label class="form-label" for="mo_ta">Mô tả</label>
                        <textarea id="mo_ta" name="mo_ta" class="form-control" rows="3"
                                  placeholder="Mục tiêu, lịch học của nhóm…"><?= e($nhom['MoTa'] ?? '') ?></textarea>
                    </div>
                </div>
                <div class="admin-form-actions">
                    <button type="submit" class="btn btn-gradient-sm"><?= $nhom ? 'Lưu thay đổi' : 'Tạo nhóm' ?></button>
                    <a href="<?= BASE_URL ?>/giao-vien" class="btn btn-outline-sm">Quay lại danh sách nhóm</a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
