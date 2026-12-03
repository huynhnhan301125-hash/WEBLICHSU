<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
            <div>
                <h1 style="font-size:1.8rem;font-weight:800;margin-bottom:4px;">👤 Hồ sơ cá nhân &amp; Bảo mật</h1>
                <p style="color:var(--text-secondary);">Cập nhật thông tin tài khoản và thay đổi mật khẩu đăng nhập.</p>
            </div>
            <a href="<?= BASE_URL ?>/hoc-vien" class="btn btn-outline-sm">← Quay lại Bảng học tập</a>
        </div>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">✅ <?= e($success) ?></div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error" style="font-weight:500;">
                <strong>⚠️ Không thể cập nhật:</strong>
                <ul style="margin:8px 0 0 18px;">
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="feature-grid-2">
            <!-- Khối 1: Cập nhật thông tin cá nhân (UC-HV-04) -->
            <section class="feature-card">
                <div class="feature-card-header">
                    <strong style="font-size:1.1rem;">📝 Thông tin tài khoản</strong>
                    <span class="badge-pill badge-blue">
                        <?= ($tai_khoan['VaiTro'] ?? 'hocvien') === 'admin' ? 'Quản trị viên' : 'Học viên' ?>
                    </span>
                </div>
                <div class="feature-card-body">
                    <form method="post" action="<?= BASE_URL ?>/hoc-vien/ho-so">
                        <input type="hidden" name="form_action" value="update_profile">

                        <div class="form-group">
                            <label class="form-label">Tên đăng nhập</label>
                            <input type="text" class="form-control" value="<?= e($tai_khoan['TenDangNhap'] ?? '') ?>" disabled>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="ho_ten">Họ và tên</label>
                            <input type="text" id="ho_ten" name="ho_ten" required class="form-control"
                                   value="<?= e($_POST['ho_ten'] ?? $tai_khoan['HoTen'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Địa chỉ Email</label>
                            <input type="email" id="email" name="email" required class="form-control"
                                   value="<?= e($_POST['email'] ?? $tai_khoan['Email'] ?? '') ?>">
                        </div>

                        <div style="font-size:0.85rem;color:var(--text-muted);margin-bottom:18px;">
                            Ngày tham gia:
                            <strong><?= !empty($tai_khoan['NgayTao']) ? date('d/m/Y H:i', strtotime($tai_khoan['NgayTao'])) : '—' ?></strong>
                        </div>

                        <button type="submit" class="btn btn-primary-lg" style="width:100%;">
                            💾 Lưu thông tin cá nhân
                        </button>
                    </form>
                </div>
            </section>

            <!-- Khối 2: Đổi mật khẩu (UC-HV-05) -->
            <section class="feature-card">
                <div class="feature-card-header">
                    <strong style="font-size:1.1rem;">🔐 Đổi mật khẩu</strong>
                    <span class="badge-pill badge-purple">Bảo mật bcrypt</span>
                </div>
                <div class="feature-card-body">
                    <form method="post" action="<?= BASE_URL ?>/hoc-vien/ho-so">
                        <input type="hidden" name="form_action" value="change_password">

                        <div class="form-group">
                            <label class="form-label" for="mat_khau_cu">Mật khẩu hiện tại</label>
                            <input type="password" id="mat_khau_cu" name="mat_khau_cu" required class="form-control"
                                   placeholder="Nhập mật khẩu đang dùng">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="mat_khau_moi">Mật khẩu mới</label>
                            <input type="password" id="mat_khau_moi" name="mat_khau_moi" required minlength="6"
                                   class="form-control" placeholder="Tối thiểu 6 ký tự">
                        </div>

                        <div class="form-group" style="margin-bottom:20px;">
                            <label class="form-label" for="xac_nhan_mat_khau">Xác nhận mật khẩu mới</label>
                            <input type="password" id="xac_nhan_mat_khau" name="xac_nhan_mat_khau" required minlength="6"
                                   class="form-control" placeholder="Nhập lại mật khẩu mới">
                        </div>

                        <button type="submit" class="btn btn-secondary-lg" style="width:100%;">
                            🔑 Cập nhật mật khẩu
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
