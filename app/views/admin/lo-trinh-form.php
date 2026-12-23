<?php
$sectionTitle = $lo_trinh ? 'Sửa lộ trình' : 'Thêm lộ trình mới';
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
?>

<div class="feature-card admin-form-card">
    <form method="post" action="<?= BASE_URL ?>/admin/lo-trinh/luu">
        <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
        <input type="hidden" name="ma_lo_trinh" value="<?= (int)($lo_trinh['MaLoTrinh'] ?? 0) ?>">
        <div class="admin-form-grid">
            <div class="form-group admin-form-full">
                <label class="form-label" for="ten_lo_trinh">Tên lộ trình *</label>
                <input type="text" id="ten_lo_trinh" name="ten_lo_trinh" class="form-control"
                       value="<?= e($lo_trinh['TenLoTrinh'] ?? '') ?>" placeholder="VD: Lịch sử Việt Nam lớp 12 — Học kỳ 1">
            </div>
            <div class="form-group admin-form-full">
                <label class="form-label" for="mo_ta">Mô tả</label>
                <textarea id="mo_ta" name="mo_ta" class="form-control" rows="3"
                          placeholder="Giới thiệu ngắn về lộ trình…"><?= e($lo_trinh['MoTa'] ?? '') ?></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="khoi_lop">Khối lớp</label>
                <select id="khoi_lop" name="khoi_lop" class="form-control">
                    <?php foreach (['10', '11', '12', 'on-thi'] as $kl): ?>
                    <option value="<?= e($kl) ?>" <?= ($lo_trinh['KhoiLop'] ?? '10') === $kl ? 'selected' : '' ?>><?= e(khoiLopLabel($kl)) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="thu_tu">Thứ tự hiển thị</label>
                <input type="number" id="thu_tu" name="thu_tu" class="form-control" min="1"
                       value="<?= (int)($lo_trinh['ThuTu'] ?? 1) ?>">
            </div>
            <div class="form-group admin-form-full">
                <label class="form-label">Bài học thuộc lộ trình (tích chọn; thứ tự theo danh sách dưới đây)</label>
                <div class="admin-checkbox-list admin-checkbox-list-2cot" id="danh-sach-bai-hoc">
                    <?php foreach ($bai_hoc as $bh): ?>
                    <label class="admin-checkbox-item" data-khoi-lop="<?= e($bh['KhoiLop'] ?? '') ?>">
                        <input type="checkbox" name="bai_hoc[]" value="<?= (int)$bh['MaBaiHoc'] ?>"
                               data-ban-dau="<?= in_array((int)$bh['MaBaiHoc'], $bai_hoc_da_chon, true) ? '1' : '0' ?>"
                               <?= in_array((int)$bh['MaBaiHoc'], $bai_hoc_da_chon, true) ? 'checked' : '' ?>>
                        <span><?= e($bh['TieuDe']) ?> <span style="color:var(--text-muted);">(<?= e(khoiLopLabel($bh['KhoiLop'] ?? null)) ?>)</span>
                        <?php if (!empty($lo_trinh_khac[(int)$bh['MaBaiHoc']])): ?>
                        <span style="color:var(--text-muted);">— đã thuộc lộ trình: <?= e($lo_trinh_khac[(int)$bh['MaBaiHoc']]) ?></span>
                        <?php endif; ?></span>
                    </label>
                    <?php endforeach; ?>
                    <?php if (empty($bai_hoc)): ?>
                    <span style="color:var(--text-muted);">Chưa có bài học nào — hãy tạo bài học trước ở mục Bài học &amp; Video.</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="admin-form-actions">
            <button type="submit" class="btn btn-gradient-sm"><?= $lo_trinh ? 'Lưu thay đổi' : 'Thêm lộ trình' ?></button>
            <a href="<?= BASE_URL ?>/admin/lo-trinh<?= $partialQuery ?>" class="btn btn-outline-sm">Quay lại danh sách</a>
        </div>
    </form>
</div>

<script>
// Chỉ hiện bài học đúng khối lớp đang chọn; "Ôn thi THPT & ĐGNL" hiện tất cả
(function () {
    var chonKhoi = document.getElementById('khoi_lop');
    var cacBai = document.querySelectorAll('#danh-sach-bai-hoc .admin-checkbox-item');
    function locBaiHoc() {
        cacBai.forEach(function (item) {
            var hien = chonKhoi.value === 'on-thi' || item.dataset.khoiLop === chonKhoi.value;
            item.style.display = hien ? '' : 'none';
            if (!hien) item.querySelector('input[type=checkbox]').checked = false;
        });
    }
    chonKhoi.addEventListener('change', locBaiHoc);
    locBaiHoc();

    // Đổi khối lớp làm một số bài đang thuộc lộ trình bị bỏ tích: hỏi xác nhận trước khi lưu
    var khoiBanDau = chonKhoi.value;
    chonKhoi.form.addEventListener('submit', function (e) {
        if (chonKhoi.value === khoiBanDau || chonKhoi.value === 'on-thi') return;
        var soBaiBiGo = 0;
        cacBai.forEach(function (item) {
            var oTich = item.querySelector('input[type=checkbox]');
            if (oTich.dataset.banDau === '1' && item.dataset.khoiLop !== chonKhoi.value) soBaiBiGo++;
        });
        if (soBaiBiGo > 0 && !confirm('Đổi khối lớp sẽ gỡ ' + soBaiBiGo + ' bài học khỏi lộ trình này. Bạn có chắc muốn lưu?')) {
            e.preventDefault();
        }
    });
})();
</script>
<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
