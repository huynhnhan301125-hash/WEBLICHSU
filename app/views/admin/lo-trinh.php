<?php
$sectionTitle = 'Quản lý Lộ trình học tập';
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
?>

<div class="admin-toolbar">
    <form method="get" action="<?= BASE_URL ?>/admin/lo-trinh" class="admin-filter-form">
        <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
        <select name="khoi_lop" class="form-control" aria-label="Lọc theo khối lớp">
            <option value="">Tất cả khối lớp</option>
            <?php foreach (['10', '11', '12', 'on-thi'] as $kl): ?>
            <option value="<?= e($kl) ?>" <?= ($khoi_lop ?? '') === $kl ? 'selected' : '' ?>><?= e(khoiLopLabel($kl)) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="q" class="form-control" placeholder="Tìm theo tên lộ trình…" value="<?= e($keyword ?? '') ?>">
        <button type="submit" class="btn btn-outline-sm">Lọc / Tìm</button>
    </form>
    <a href="<?= BASE_URL ?>/admin/lo-trinh/them<?= $partialQuery ?>" class="btn btn-gradient-sm">+ Thêm lộ trình</a>
</div>

<div class="feature-card" style="padding:0;overflow:hidden;">
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Tên lộ trình</th>
                    <th>Khối lớp</th>
                    <th class="admin-cell-center" style="width:110px;">Số bài học</th>
                    <th class="admin-cell-center" style="width:90px;">Thứ tự</th>
                    <th style="width:170px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lo_trinh as $lt): ?>
                <tr>
                    <td class="admin-cell-id">#<?= (int)$lt['MaLoTrinh'] ?></td>
                    <td>
                        <div class="admin-cell-title"><?= e($lt['TenLoTrinh']) ?></div>
                        <?php if (!empty($lt['MoTa'])): ?>
                        <div class="admin-cell-sub"><?= e(mb_substr($lt['MoTa'], 0, 90)) ?><?= mb_strlen($lt['MoTa']) > 90 ? '…' : '' ?></div>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge-pill badge-blue"><?= e(khoiLopLabel($lt['KhoiLop'] ?? null)) ?></span></td>
                    <td class="admin-cell-center"><?= (int)$lt['SoBaiHoc'] ?></td>
                    <td class="admin-cell-center"><?= (int)$lt['ThuTu'] ?></td>
                    <td>
                        <div class="admin-actions">
                            <a class="admin-action-btn admin-action-sua" href="<?= BASE_URL ?>/admin/lo-trinh/<?= (int)$lt['MaLoTrinh'] ?>/sua<?= $partialQuery ?>">Sửa</a>
                            <a class="admin-action-btn admin-action-xoa" href="<?= BASE_URL ?>/admin/lo-trinh/<?= (int)$lt['MaLoTrinh'] ?>/xoa<?= $partialQuery ?>">Xóa</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($lo_trinh)): ?>
                <tr><td colspan="6" class="admin-empty-cell">Chưa có lộ trình nào khớp điều kiện lọc.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
