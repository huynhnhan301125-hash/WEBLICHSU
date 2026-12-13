<?php
$sectionTitle = 'Quản lý Tài khoản & Phân quyền';
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
$vaiTroLabel = ['admin' => 'Quản trị viên', 'giaovien' => 'Giáo viên', 'hocvien' => 'Học viên'];
$vaiTroBadge = ['admin' => 'badge-blue', 'giaovien' => 'badge-purple', 'hocvien' => 'badge-green'];
?>

<div class="admin-toolbar">
    <form method="get" action="<?= BASE_URL ?>/admin/tai-khoan" class="admin-filter-form">
        <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
        <select name="vai_tro" class="form-control" aria-label="Lọc theo vai trò">
            <option value="">Tất cả vai trò</option>
            <?php foreach ($vaiTroLabel as $val => $label): ?>
            <option value="<?= e($val) ?>" <?= ($vai_tro ?? '') === $val ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="trang_thai" class="form-control" aria-label="Lọc theo trạng thái">
            <option value="">Mọi trạng thái</option>
            <option value="active" <?= ($trang_thai ?? '') === 'active' ? 'selected' : '' ?>>Hoạt động</option>
            <option value="locked" <?= ($trang_thai ?? '') === 'locked' ? 'selected' : '' ?>>Đã khóa</option>
        </select>
        <input type="text" name="q" class="form-control" placeholder="Tìm tên, tên đăng nhập, email…" value="<?= e($keyword ?? '') ?>">
        <button type="submit" class="btn btn-outline-sm">Lọc / Tìm</button>
    </form>
    <a href="<?= BASE_URL ?>/admin/tai-khoan/them<?= $partialQuery ?>" class="btn btn-gradient-sm">+ Thêm tài khoản</a>
</div>

<div class="feature-card" style="padding:0;overflow:hidden;">
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Tài khoản</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th style="width:340px;">Phân quyền / Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tai_khoan as $tk): ?>
                <tr>
                    <td class="admin-cell-id">#<?= (int)$tk['MaTaiKhoan'] ?></td>
                    <td>
                        <div class="admin-cell-title"><?= e($tk['HoTen']) ?><?= (int)$tk['MaTaiKhoan'] === (int)$currentId ? ' (bạn)' : '' ?></div>
                        <div class="admin-cell-sub"><?= e($tk['TenDangNhap']) ?> · <?= e($tk['Email']) ?></div>
                    </td>
                    <td><span class="badge-pill <?= e($vaiTroBadge[$tk['VaiTro']] ?? 'badge-muted') ?>"><?= e($vaiTroLabel[$tk['VaiTro']] ?? $tk['VaiTro']) ?></span></td>
                    <td>
                        <?php if ($tk['TrangThai'] === 'active'): ?>
                        <span class="badge-pill badge-green">Hoạt động</span>
                        <?php else: ?>
                        <span class="badge-pill badge-red">Đã khóa</span>
                        <?php endif; ?>
                    </td>
                    <td class="admin-cell-sub"><?= e(date('d/m/Y', strtotime($tk['NgayTao']))) ?></td>
                    <td>
                        <?php if ((int)$tk['MaTaiKhoan'] !== (int)$currentId): ?>
                        <div class="admin-actions">
                            <form method="post" action="<?= BASE_URL ?>/admin/tai-khoan/doi-vai-tro" class="admin-inline-form">
                                <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
                                <input type="hidden" name="ma_tai_khoan" value="<?= (int)$tk['MaTaiKhoan'] ?>">
                                <select name="vai_tro" class="form-control" aria-label="Chọn vai trò mới">
                                    <?php foreach ($vaiTroLabel as $val => $label): ?>
                                    <option value="<?= e($val) ?>" <?= $tk['VaiTro'] === $val ? 'selected' : '' ?>><?= e($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-outline-sm">Đổi quyền</button>
                            </form>
                            <form method="post" action="<?= BASE_URL ?>/admin/tai-khoan/doi-trang-thai" class="admin-inline-form">
                                <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
                                <input type="hidden" name="ma_tai_khoan" value="<?= (int)$tk['MaTaiKhoan'] ?>">
                                <input type="hidden" name="trang_thai" value="<?= $tk['TrangThai'] === 'active' ? 'locked' : 'active' ?>">
                                <button type="submit" class="btn btn-outline-sm"><?= $tk['TrangThai'] === 'active' ? 'Khóa' : 'Mở khóa' ?></button>
                            </form>
                        </div>
                        <?php else: ?>
                        <span class="admin-cell-sub">Tài khoản của bạn</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($tai_khoan)): ?>
                <tr><td colspan="6" class="admin-empty-cell">Không có tài khoản nào khớp điều kiện lọc.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
