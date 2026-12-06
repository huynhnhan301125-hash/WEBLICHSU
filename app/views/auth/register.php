<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block register-page">
    <div class="container register-container" style="max-width:460px;">
        <div class="feature-card register-card" style="padding:32px;">
            <h1 class="register-title" style="font-size:1.6rem;font-weight:800;margin-bottom:8px;">Tạo tài khoản miễn phí</h1>
            <p class="register-subtitle" style="color:var(--text-secondary);margin-bottom:20px;">Bắt đầu lộ trình chinh phục môn Lịch sử ngay hôm nay.</p>

            <?php if (!empty($errors)): ?>
            <div class="alert alert-error register-error-alert" style="font-weight:500;">
                <strong>Vui lòng kiểm tra lại:</strong>
                <ul class="register-error-list" style="margin:8px 0 0 18px;">
                    <?php foreach ($errors as $err): ?>
                    <li class="register-error-item"><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <form method="post" action="<?= BASE_URL ?>/dang-ky" class="register-form">
                <div class="form-group">
                    <label class="form-label" for="ho_ten">Họ và tên</label>
                    <input type="text" id="ho_ten" name="ho_ten" required class="form-control register-fullname-input"
                           placeholder="Nguyễn Văn A" value="<?= e($_POST['ho_ten'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="ten_dang_nhap">Tên đăng nhập</label>
                    <input type="text" id="ten_dang_nhap" name="ten_dang_nhap" required class="form-control register-username-input"
                           placeholder="hocvien123" minlength="4" maxlength="50"
                           value="<?= e($_POST['ten_dang_nhap'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" required class="form-control register-email-input"
                           placeholder="hocvien@suviet.vn" value="<?= e($_POST['email'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label" for="mat_khau">Mật khẩu</label>
                    <input type="password" id="mat_khau" name="mat_khau" required class="form-control register-password-input"
                           placeholder="Tối thiểu 6 ký tự" minlength="6">
                </div>
                <div class="form-group" style="margin-bottom:20px;">
                    <label class="form-label" for="xac_nhan_mat_khau">Nhập lại mật khẩu</label>
                    <input type="password" id="xac_nhan_mat_khau" name="xac_nhan_mat_khau" required class="form-control register-confirm-pass-input"
                           placeholder="Nhập lại mật khẩu vừa đặt" minlength="6">
                </div>
                <button type="submit" class="btn btn-primary-lg register-submit-btn" style="width:100%;">Đăng ký miễn phí →</button>
            </form>

            <p class="register-footer-note" style="margin-top:16px;text-align:center;color:var(--text-secondary);">
                Đã có tài khoản? <a href="<?= BASE_URL ?>/dang-nhap" class="register-login-link" style="color:var(--primary-blue);font-weight:600;">Đăng nhập ngay</a>
            </p>
        </div>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
