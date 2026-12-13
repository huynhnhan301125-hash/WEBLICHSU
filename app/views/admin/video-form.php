<?php
$sectionTitle = ($video ? 'Sửa video' : 'Thêm video') . ' — ' . $bai_hoc['TieuDe'];
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
?>

<div class="feature-card admin-form-card">
    <form method="post" action="<?= BASE_URL ?>/admin/bai-hoc/video/luu">
        <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
        <input type="hidden" name="ma_bai_hoc" value="<?= (int)$bai_hoc['MaBaiHoc'] ?>">
        <input type="hidden" name="ma_video" value="<?= (int)($video['MaVideo'] ?? 0) ?>">
        <div class="admin-form-grid">
            <div class="form-group admin-form-full">
                <label class="form-label" for="tieu_de">Tiêu đề video *</label>
                <input type="text" id="tieu_de" name="tieu_de" class="form-control" required
                       value="<?= e($video['TieuDe'] ?? '') ?>" placeholder="VD: Phần 1 — Bối cảnh lịch sử">
            </div>
            <div class="form-group">
                <label class="form-label" for="loai_nguon">Loại nguồn</label>
                <select id="loai_nguon" name="loai_nguon" class="form-control">
                    <?php foreach (['youtube' => 'YouTube', 'google_drive' => 'Google Drive', 'upload' => 'File tải lên (đường dẫn trên máy chủ)'] as $val => $label): ?>
                    <option value="<?= e($val) ?>" <?= ($video['LoaiNguon'] ?? 'youtube') === $val ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="trang_thai">Trạng thái</label>
                <select id="trang_thai" name="trang_thai" class="form-control">
                    <option value="active" <?= ($video['TrangThai'] ?? 'active') === 'active' ? 'selected' : '' ?>>Hiển thị cho học viên</option>
                    <option value="hidden" <?= ($video['TrangThai'] ?? '') === 'hidden' ? 'selected' : '' ?>>Ẩn</option>
                </select>
            </div>
            <div class="form-group admin-form-full">
                <label class="form-label" for="duong_dan">Đường dẫn video *</label>
                <input type="text" id="duong_dan" name="duong_dan" class="form-control" required
                       value="<?= e($video['DuongDan'] ?? '') ?>"
                       placeholder="https://www.youtube.com/watch?v=… hoặc link Google Drive, hoặc đường dẫn file">
            </div>
            <div class="form-group admin-form-full">
                <label class="form-label" for="mo_ta">Mô tả</label>
                <textarea id="mo_ta" name="mo_ta" class="form-control" rows="3"
                          placeholder="Mô tả ngắn nội dung video…"><?= e($video['MoTa'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="thu_tu">Thứ tự hiển thị</label>
                <input type="number" id="thu_tu" name="thu_tu" class="form-control" min="1"
                       value="<?= (int)($video['ThuTu'] ?? 1) ?>">
            </div>
        </div>
        <div class="admin-form-actions">
            <button type="submit" class="btn btn-gradient-sm"><?= $video ? 'Lưu thay đổi' : 'Thêm video' ?></button>
            <a href="<?= BASE_URL ?>/admin/bai-hoc/<?= (int)$bai_hoc['MaBaiHoc'] ?>/video<?= $partialQuery ?>" class="btn btn-outline-sm">Quay lại danh sách video</a>
        </div>
    </form>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
