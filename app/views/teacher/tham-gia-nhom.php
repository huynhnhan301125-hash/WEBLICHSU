<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block student-join-group-page">
    <div class="container" style="max-width:560px;">
        <h1 style="font-size:1.6rem;font-weight:800;margin-bottom:8px;">Tham gia nhóm học tập</h1>
        <p style="color:var(--text-secondary);margin-bottom:24px;">
            Nhập mã tham gia dạng <strong>SV-XXXX</strong> do giáo viên cung cấp để vào nhóm của lớp.
        </p>

        <?php require APP_ROOT . '/views/teacher/_flash.php'; ?>

        <div class="feature-card admin-form-card">
            <form method="post" action="<?= BASE_URL ?>/hoc-vien/tham-gia-nhom">
                <div class="form-group">
                    <label class="form-label" for="ma_tham_gia">Mã tham gia nhóm</label>
                    <input type="text" id="ma_tham_gia" name="ma_tham_gia" class="form-control" required
                           placeholder="VD: SV-8A2K" autocomplete="off"
                           style="text-transform:uppercase;letter-spacing:0.1em;font-weight:700;">
                </div>
                <div class="admin-form-actions">
                    <button type="submit" class="btn btn-gradient-sm">Tham gia nhóm</button>
                    <a href="<?= BASE_URL ?>/hoc-vien" class="btn btn-outline-sm">Về trang học tập</a>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
