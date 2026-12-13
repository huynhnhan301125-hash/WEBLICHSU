<?php
$sectionTitle = 'Thêm tài khoản mới';
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
?>

<div class="feature-card admin-form-card">
    <form method="post" action="<?= BASE_URL ?>/admin/tai-khoan/luu">
        <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
        <div class="admin-form-grid">
            <div class="form-group">
                <label class="form-label" for="ho_ten">Họ và tên *</label>
                <input type="text" id="ho_ten" name="ho_ten" class="form-control" required placeholder="VD: Nguyễn Văn A">
            </div>
            <div class="form-group">
                <label class="form-label" for="vai_tro">Vai trò (phân quyền)</label>
                <select id="vai_tro" name="vai_tro" class="form-control">
                    <option value="hocvien">Học viên</option>
                    <option value="giaovien">Giáo viên (tạo nhóm, thêm học viên)</option>
                    <option value="admin">Quản trị viên (toàn quyền)</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="ten_dang_nhap">Tên đăng nhập *</label>
                <input type="text" id="ten_dang_nhap" name="ten_dang_nhap" class="form-control" required
                       placeholder="VD: giaovien1" autocomplete="off">
            </div>
            <div class="form-group">
                <label class="form-label" for="email">Email *</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="VD: giaovien1@suviet.local">
            </div>
            <div class="form-group">
                <label class="form-label" for="mat_khau">Mật khẩu * (tối thiểu 6 ký tự)</label>
                <input type="password" id="mat_khau" name="mat_khau" class="form-control" required minlength="6"
                       placeholder="Mật khẩu cấp cho người dùng" autocomplete="new-password">
            </div>
        </div>
        <div class="admin-form-actions">
            <button type="submit" class="btn btn-gradient-sm">Tạo tài khoản</button>
            <a href="<?= BASE_URL ?>/admin/tai-khoan<?= $partialQuery ?>" class="btn btn-outline-sm">Quay lại danh sách</a>
        </div>
    </form>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
