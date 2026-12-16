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
                <input type="text" id="tieu_de" name="tieu_de" class="form-control"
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
                       value="<?= (int)($bai_hoc['ThuTu'] ?? ($thu_tu_tiep_theo ?? 1)) ?>">
            </div>
            <div class="form-group admin-form-full">
                <label class="form-label" for="ma_lo_trinh">Lộ trình</label>
                <input type="hidden" name="ma_lo_trinh_cu" value="<?= (int)($ma_lo_trinh_cu ?? $ma_lo_trinh_chon ?? 0) ?>">
                <select id="ma_lo_trinh" name="ma_lo_trinh" class="form-control">
                    <option value="0">— Không thuộc lộ trình nào —</option>
                    <?php foreach (($lo_trinh ?? []) as $lt): ?>
                    <option value="<?= (int)$lt['MaLoTrinh'] ?>" data-khoi-lop="<?= e($lt['KhoiLop'] ?? '') ?>"
                            <?= (int)($ma_lo_trinh_chon ?? 0) === (int)$lt['MaLoTrinh'] ? 'selected' : '' ?>>
                        <?= e($lt['TenLoTrinh']) ?> (<?= e(khoiLopLabel($lt['KhoiLop'] ?? null)) ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="admin-form-actions">
            <button type="submit" class="btn btn-gradient-sm"><?= $bai_hoc ? 'Lưu thay đổi' : 'Thêm bài học' ?></button>
            <a href="<?= BASE_URL ?>/admin/bai-hoc<?= $partialQuery ?>" class="btn btn-outline-sm">Quay lại danh sách</a>
        </div>
    </form>
</div>

<script>
// Chỉ hiện lộ trình đúng khối lớp đang chọn (giữ lại lộ trình đang được chọn nếu có)
(function () {
    var chonKhoi = document.getElementById('khoi_lop');
    var chonLoTrinh = document.getElementById('ma_lo_trinh');
    function locLoTrinh() {
        Array.prototype.forEach.call(chonLoTrinh.options, function (opt) {
            if (!opt.dataset.khoiLop) return;
            var hien = opt.dataset.khoiLop === chonKhoi.value || opt.selected;
            opt.hidden = !hien;
            opt.disabled = !hien;
        });
        if (chonLoTrinh.selectedOptions[0] && chonLoTrinh.selectedOptions[0].disabled) {
            chonLoTrinh.value = '0';
        }
    }
    chonKhoi.addEventListener('change', locLoTrinh);
    locLoTrinh();
})();
</script>
<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
