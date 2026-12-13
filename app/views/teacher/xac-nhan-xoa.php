<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block teacher-group-delete-page">
    <div class="container" style="max-width:640px;">
        <h1 style="font-size:1.6rem;font-weight:800;margin-bottom:24px;">Xóa nhóm học tập</h1>

        <?php require APP_ROOT . '/views/teacher/_flash.php'; ?>

        <div class="feature-card admin-form-card">
            <div class="alert alert-warning" style="margin-bottom:18px;">
                Bạn sắp xóa nhóm <strong><?= e($nhom['TenNhom']) ?></strong>. Hành động này không thể hoàn tác.
            </div>
            <p style="color:var(--text-secondary);margin-bottom:22px;">
                Học viên sẽ bị loại khỏi nhóm; tài khoản và kết quả học tập của học viên vẫn còn nguyên.
            </p>
            <form method="post" action="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>/xoa">
                <div class="admin-form-actions" style="margin-top:0;">
                    <button type="submit" class="btn btn-gradient-sm" style="background:#DC2626;">Xác nhận xóa</button>
                    <a href="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>" class="btn btn-outline-sm">Hủy, quay lại</a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
