<?php
$sectionTitle = 'Quản lý Đề trắc nghiệm';
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
$loaiDeLabel = ['TracNghiem' => 'Trắc nghiệm', 'ThiThu' => 'Thi thử'];
?>

<div class="admin-toolbar">
    <form method="get" action="<?= BASE_URL ?>/admin/de-thi" class="admin-filter-form">
        <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
        <select name="khoi_lop" class="form-control" aria-label="Lọc theo khối lớp">
            <option value="">Tất cả khối lớp</option>
            <?php foreach (['10', '11', '12', 'on-thi'] as $kl): ?>
            <option value="<?= e($kl) ?>" <?= ($khoi_lop ?? '') === $kl ? 'selected' : '' ?>><?= e(khoiLopLabel($kl)) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="loai_de" class="form-control" aria-label="Lọc theo loại đề">
            <option value="">Tất cả loại đề</option>
            <?php foreach ($loaiDeLabel as $val => $label): ?>
            <option value="<?= e($val) ?>" <?= ($loai_de ?? '') === $val ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-outline-sm">Lọc</button>
    </form>
    <a href="<?= BASE_URL ?>/admin/de-thi/them<?= $partialQuery ?>" class="btn btn-gradient-sm">+ Thêm đề</a>
</div>

<div class="feature-card" style="padding:0;overflow:hidden;">
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Tên đề</th>
                    <th>Bài học</th>
                    <th class="admin-cell-center" style="width:110px;">Câu hỏi</th>
                    <th class="admin-cell-center" style="width:130px;">Cấu hình</th>
                    <th style="width:110px;">BXH</th>
                    <th style="width:210px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($de_list as $de): ?>
                <tr>
                    <td class="admin-cell-id">#<?= (int)$de['MaDe'] ?></td>
                    <td>
                        <div class="admin-cell-title"><?= e($de['TenDe']) ?></div>
                        <div class="admin-cell-sub"><?= e($loaiDeLabel[$de['LoaiDe']] ?? $de['LoaiDe']) ?></div>
                    </td>
                    <td class="admin-cell-sub"><?= e($de['TenBaiHoc'] ?? '— (đề độc lập)') ?></td>
                    <td class="admin-cell-center">
                        <?= (int)$de['SoCauHienCo'] ?> / <?= (int)$de['SoCauHoi'] ?>
                        <?php if ((int)$de['SoCauHienCo'] < (int)$de['SoCauHoi']): ?>
                        <div><span class="badge-pill badge-amber">Thiếu câu dự trữ</span></div>
                        <?php endif; ?>
                    </td>
                    <td class="admin-cell-center admin-cell-sub">
                        <?= (int)$de['ThoiGianGioiHan'] ?> phút · đạt <?= e(rtrim(rtrim(number_format((float)$de['DiemDat'], 2), '0'), '.')) ?>đ
                    </td>
                    <td>
                        <?php if (!empty($de['HienThiBXH'])): ?>
                        <span class="badge-pill badge-green">Top <?= (int)$de['SoViTriBXH'] ?></span>
                        <?php else: ?>
                        <span class="badge-pill badge-muted">Đang tắt</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="admin-actions">
                            <a class="admin-action-link" href="<?= BASE_URL ?>/admin/de-thi/<?= (int)$de['MaDe'] ?>/cau-hoi<?= $partialQuery ?>">Câu hỏi</a>
                            <a class="admin-action-link" href="<?= BASE_URL ?>/admin/de-thi/<?= (int)$de['MaDe'] ?>/sua<?= $partialQuery ?>">Sửa</a>
                            <a class="admin-action-link admin-action-danger" href="<?= BASE_URL ?>/admin/de-thi/<?= (int)$de['MaDe'] ?>/xoa<?= $partialQuery ?>">Xóa</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($de_list)): ?>
                <tr><td colspan="7" class="admin-empty-cell">Chưa có đề nào khớp điều kiện lọc.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
