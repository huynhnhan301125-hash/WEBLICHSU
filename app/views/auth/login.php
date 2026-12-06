<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block login-page">
    <div class="container login-container" style="max-width:460px;">
        <div class="feature-card login-card" style="padding:32px;">
            <h1 class="login-title" style="font-size:1.6rem;font-weight:800;margin-bottom:8px;">Đăng nhập tài khoản</h1>
            <p class="login-subtitle" style="color:var(--text-secondary);margin-bottom:20px;">Lưu tiến độ luyện đề và lịch sử làm bài của bạn.</p>

            <?php if (!empty($error)): ?>
            <div class="alert alert-error login-error-alert">
                <?= e($error) ?>
                <?php if (!empty($suggestRegister)): ?>
                    <div class="login-register-suggest" style="margin-top:8px;font-weight:600;">
                        Bạn chưa có tài khoản? <a href="<?= BASE_URL ?>/dang-ky" class="login-register-suggest-link" style="text-decoration:underline;">Đăng ký ngay →</a>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if (isset($_GET['locked'])): ?>
            <div class="alert alert-error login-locked-alert">
                Phiên đăng nhập đã kết thúc vì tài khoản của bạn đang bị khóa.
            </div>
            <?php endif; ?>

            <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success login-registered-alert">
                Đăng ký thành công! Vui lòng đăng nhập với tài khoản vừa tạo.
            </div>
            <?php endif; ?>

            <form method="post" action="<?= BASE_URL ?>/dang-nhap" class="login-form">
                <div class="form-group">
                    <label class="form-label" for="ten_dang_nhap">Tên đăng nhập hoặc Email</label>
                    <input type="text" id="ten_dang_nhap" name="ten_dang_nhap" required
                           class="form-control login-username-input" placeholder="hocvien hoặc email@gmail.com"
                           value="<?= e($_POST['ten_dang_nhap'] ?? '') ?>">
                </div>
                <div class="form-group" style="margin-bottom:20px;">
                    <label class="form-label" for="mat_khau">Mật khẩu</label>
                    <input type="password" id="mat_khau" name="mat_khau" required
                           class="form-control login-password-input" placeholder="••••••••">
                </div>
                <button type="submit" class="btn btn-primary-lg login-submit-btn" style="width:100%;">Đăng nhập →</button>
            </form>

            <div class="login-demo-accounts" style="margin-top:16px;padding:12px;border-radius:10px;background:var(--bg-subtle);font-size:0.85rem;color:var(--text-muted);">
                <strong>Tài khoản mẫu thử nghiệm:</strong><br>
                - Học viên: <code>hocvien</code> / Mật khẩu: <code>123456</code><br>
                - Quản trị viên: <code>admin</code> / Mật khẩu: <code>admin123</code>
            </div>

            <p class="login-footer-note" style="margin-top:16px;text-align:center;color:var(--text-secondary);">
                Chưa có tài khoản? <a href="<?= BASE_URL ?>/dang-ky" class="login-register-link" style="color:var(--primary-blue);font-weight:600;">Đăng ký miễn phí</a>
            </p>
        </div>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
