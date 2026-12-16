<?php
$sectionTitle = 'Video bài giảng — ' . $bai_hoc['TieuDe'];
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
$nguonLabel = ['youtube' => 'YouTube', 'google_drive' => 'Google Drive', 'upload' => 'File tải lên'];
?>

<div class="admin-toolbar">
    <a href="<?= BASE_URL ?>/admin/bai-hoc<?= $partialQuery ?>" class="btn btn-outline-sm">← Danh sách bài học</a>
    <a href="<?= BASE_URL ?>/admin/bai-hoc/<?= (int)$bai_hoc['MaBaiHoc'] ?>/video/them<?= $partialQuery ?>" class="btn btn-gradient-sm">+ Thêm video</a>
</div>

<div class="feature-card" style="padding:0;overflow:hidden;">
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Tiêu đề video</th>
                    <th>Nguồn</th>
                    <th>Đường dẫn</th>
                    <th class="admin-cell-center" style="width:90px;">Thứ tự</th>
                    <th style="width:120px;">Trạng thái</th>
                    <th style="width:170px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($videos as $v): ?>
                <tr>
                    <td class="admin-cell-id">#<?= (int)$v['MaVideo'] ?></td>
                    <td class="admin-cell-title"><?= e($v['TieuDe']) ?></td>
                    <td><span class="badge-pill badge-purple"><?= e($nguonLabel[$v['LoaiNguon']] ?? $v['LoaiNguon']) ?></span></td>
                    <td class="admin-cell-sub" style="max-width:280px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        <a href="<?= e(preg_match('#^https?://#i', $v['DuongDan']) ? $v['DuongDan'] : BASE_URL . '/' . ltrim($v['DuongDan'], '/')) ?>"
                           target="_blank" rel="noopener" title="<?= e($v['DuongDan']) ?>"><?= e($v['DuongDan']) ?></a>
                    </td>
                    <td class="admin-cell-center"><?= (int)$v['ThuTu'] ?></td>
                    <td>
                        <?php if (($v['TrangThai'] ?? 'active') === 'active'): ?>
                        <span class="badge-pill badge-green">Hiển thị</span>
                        <?php else: ?>
                        <span class="badge-pill badge-muted">Đang ẩn</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="admin-actions">
                            <a class="admin-action-btn admin-action-sua" href="<?= BASE_URL ?>/admin/bai-hoc/<?= (int)$bai_hoc['MaBaiHoc'] ?>/video/<?= (int)$v['MaVideo'] ?>/sua<?= $partialQuery ?>">Sửa</a>
                            <a class="admin-action-btn admin-action-xoa" href="<?= BASE_URL ?>/admin/bai-hoc/<?= (int)$bai_hoc['MaBaiHoc'] ?>/video/<?= (int)$v['MaVideo'] ?>/xoa<?= $partialQuery ?>">Xóa</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($videos)): ?>
                <tr><td colspan="7" class="admin-empty-cell">Bài học này chưa có video nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
