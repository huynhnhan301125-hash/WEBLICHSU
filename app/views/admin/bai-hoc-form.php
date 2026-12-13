<?php
$sectionTitle = $bai_hoc ? 'Sửa bài học' : 'Thêm bài học mới';
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
?>

<div class="feature-card admin-form-card">
    <form method="post" action="<?= BASE_URL ?>/admin/bai-hoc/luu">
        <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
        <input type="hidden" name="ma_bai_hoc" value="<?= (int)($bai_hoc['MaBaiHoc'] ?? 0) ?>">
        <div class="admin-form-grid">
            <div class="form-group admin-form-full">
                <label class="form-label" for="tieu_de">Tiêu đề bài học *</label>
                <input type="text" id="tieu_de" name="tieu_de" class="form-control" required
                       value="<?= e($bai_hoc['TieuDe'] ?? '') ?>" placeholder="VD: Bài 1. Sự hình thành trật tự thế giới mới sau Chiến tranh thế giới thứ hai">
            </div>
            <div class="form-group admin-form-full">
                <label class="form-label" for="mo_ta">Mô tả / tóm tắt nội dung</label>
                <textarea id="mo_ta" name="mo_ta" class="form-control" rows="4"
                          placeholder="Tóm tắt nội dung chính của bài học…"><?= e($bai_hoc['MoTa'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="khoi_lop">Khối lớp</label>
                <select id="khoi_lop" name="khoi_lop" class="form-control">
                    <?php foreach (['10', '11', '12', 'on-thi'] as $kl): ?>
                    <option value="<?= e($kl) ?>" <?= ($bai_hoc['KhoiLop'] ?? '10') === $kl ? 'selected' : '' ?>><?= e(khoiLopLabel($kl)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="thu_tu">Thứ tự hiển thị</label>
                <input type="number" id="thu_tu" name="thu_tu" class="form-control" min="1"
                       value="<?= (int)($bai_hoc['ThuTu'] ?? 1) ?>">
            </div>
        </div>
        <div class="admin-form-actions">
            <button type="submit" class="btn btn-gradient-sm"><?= $bai_hoc ? 'Lưu thay đổi' : 'Thêm bài học' ?></button>
            <a href="<?= BASE_URL ?>/admin/bai-hoc<?= $partialQuery ?>" class="btn btn-outline-sm">Quay lại danh sách</a>
        </div>
    </form>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
