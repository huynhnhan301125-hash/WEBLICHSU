<?php
$sectionTitle = 'Quản lý Bài học & Video bài giảng';
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
?>

<div class="admin-toolbar">
    <form method="get" action="<?= BASE_URL ?>/admin/bai-hoc" class="admin-filter-form">
        <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
        <select name="khoi_lop" class="form-control" aria-label="Lọc theo khối lớp">
            <option value="">Tất cả khối lớp</option>
            <?php foreach (['10', '11', '12', 'on-thi'] as $kl): ?>
            <option value="<?= e($kl) ?>" <?= ($khoi_lop ?? '') === $kl ? 'selected' : '' ?>><?= e(khoiLopLabel($kl)) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="lo_trinh" class="form-control" aria-label="Lọc theo lộ trình">
            <option value="0">Tất cả lộ trình</option>
            <?php foreach (($lo_trinh ?? []) as $lt): ?>
            <option value="<?= (int)$lt['MaLoTrinh'] ?>" <?= (int)($ma_lo_trinh ?? 0) === (int)$lt['MaLoTrinh'] ? 'selected' : '' ?>><?= e($lt['TenLoTrinh']) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="q" class="form-control" placeholder="Tìm theo tiêu đề, mô tả…" value="<?= e($keyword ?? '') ?>">
        <button type="submit" class="btn btn-outline-sm">Lọc / Tìm</button>
    </form>
    <a href="<?= BASE_URL ?>/admin/bai-hoc/them<?= $partialQuery ?>" class="btn btn-gradient-sm">+ Thêm bài học</a>
</div>

<div class="feature-card" style="padding:0;overflow:hidden;">
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Tiêu đề bài học</th>
                    <th>Khối lớp</th>
                    <th>Lộ trình</th>
                    <th class="admin-cell-center" style="width:90px;">Video</th>
                    <th class="admin-cell-center" style="width:90px;">Đề thi</th>
                    <th class="admin-cell-center" style="width:90px;">Thứ tự</th>
                    <th style="width:350px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bai_hoc as $bh): ?>
                <tr>
                    <td class="admin-cell-id">#<?= (int)$bh['MaBaiHoc'] ?></td>
                    <td>
                        <div class="admin-cell-title"><?= e($bh['TieuDe']) ?></div>
                        <?php if (!empty($bh['MoTa'])): ?>
                        <div class="admin-cell-sub"><?= e(mb_substr($bh['MoTa'], 0, 90)) ?><?= mb_strlen($bh['MoTa']) > 90 ? '…' : '' ?></div>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge-pill badge-blue"><?= e(khoiLopLabel($bh['KhoiLop'] ?? null)) ?></span></td>
                    <td class="admin-cell-sub"><?= e($bh['TenLoTrinh'] ?? '—') ?></td>
                    <td class="admin-cell-center"><?= (int)$bh['SoVideo'] ?></td>
                    <td class="admin-cell-center"><?= (int)$bh['SoDeThi'] ?></td>
                    <td class="admin-cell-center"><?= (int)$bh['ThuTu'] ?></td>
                    <td>
                        <div class="admin-actions">
                            <a class="admin-action-btn admin-action-thuong" href="<?= BASE_URL ?>/admin/bai-hoc/<?= (int)$bh['MaBaiHoc'] ?>/video<?= $partialQuery ?>">Video</a>
                            <a class="admin-action-btn admin-action-sua" href="<?= BASE_URL ?>/admin/bai-hoc/<?= (int)$bh['MaBaiHoc'] ?>/sua<?= $partialQuery ?>">Sửa</a>
                            <a class="admin-action-btn admin-action-thuong" href="<?= BASE_URL ?>/hoc-vien/bai-hoc/<?= (int)$bh['MaBaiHoc'] ?>" target="_blank">Xem trước</a>
                            <a class="admin-action-btn admin-action-xoa admin-action-xoa-cach" href="<?= BASE_URL ?>/admin/bai-hoc/<?= (int)$bh['MaBaiHoc'] ?>/xoa<?= $partialQuery ?>">Xóa</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($bai_hoc)): ?>
                <tr><td colspan="8" class="admin-empty-cell">Chưa có bài học nào khớp điều kiện lọc.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
