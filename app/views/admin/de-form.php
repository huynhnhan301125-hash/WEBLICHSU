<?php
$sectionTitle = $de ? 'Sửa đề trắc nghiệm' : 'Thêm đề trắc nghiệm mới';
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
?>

<div class="feature-card admin-form-card">
    <form method="post" action="<?= BASE_URL ?>/admin/de-thi/luu">
        <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
        <input type="hidden" name="ma_de" value="<?= (int)($de['MaDe'] ?? 0) ?>">
        <div class="admin-form-grid">
            <div class="form-group admin-form-full">
                <label class="form-label" for="ten_de">Tên đề *</label>
                <input type="text" id="ten_de" name="ten_de" class="form-control"
                       value="<?= e($de['TenDe'] ?? '') ?>" placeholder="VD: Kiểm tra 15 phút — Bài 1 Lịch sử 12">
            </div>
            <div class="form-group">
                <label class="form-label" for="loai_de">Loại đề</label>
                <select id="loai_de" name="loai_de" class="form-control">
                    <option value="TracNghiem" <?= ($de['LoaiDe'] ?? 'TracNghiem') === 'TracNghiem' ? 'selected' : '' ?>>Trắc nghiệm theo bài học</option>
                    <option value="ThiThu" <?= ($de['LoaiDe'] ?? '') === 'ThiThu' ? 'selected' : '' ?>>Thi thử tổng hợp</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="ma_bai_hoc">Bài học gắn kèm</label>
                <select id="ma_bai_hoc" name="ma_bai_hoc" class="form-control">
                    <option value="">— Không gắn bài học (đề độc lập) —</option>
                    <?php foreach ($bai_hoc as $bh): ?>
                    <option value="<?= (int)$bh['MaBaiHoc'] ?>"
                            <?= (int)($de['MaBaiHoc'] ?? 0) === (int)$bh['MaBaiHoc'] ? 'selected' : '' ?>>
                        <?= e($bh['TieuDe']) ?> (<?= e(khoiLopLabel($bh['KhoiLop'] ?? null)) ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="so_cau_hoi">Số câu mỗi lượt thi</label>
                <input type="number" id="so_cau_hoi" name="so_cau_hoi" class="form-control" min="1"
                       value="<?= (int)($de['SoCauHoi'] ?? 10) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="thoi_gian_gioi_han">Thời gian làm bài (phút)</label>
                <input type="number" id="thoi_gian_gioi_han" name="thoi_gian_gioi_han" class="form-control" min="1"
                       value="<?= (int)($de['ThoiGianGioiHan'] ?? 15) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="diem_dat">Điểm đạt (thang 10)</label>
                <input type="number" id="diem_dat" name="diem_dat" class="form-control" min="0" max="10" step="0.25"
                       value="<?= e($de['DiemDat'] ?? 5) ?>">
            </div>
            <div class="form-group" id="o-so-vi-tri-bxh">
                <label class="form-label" for="so_vi_tri_bxh">Số vị trí bảng xếp hạng</label>
                <input type="number" id="so_vi_tri_bxh" name="so_vi_tri_bxh" class="form-control" min="1" max="100"
                       value="<?= (int)($de['SoViTriBXH'] ?? 10) ?>">
            </div>
            <div class="form-group admin-form-full">
                <label class="admin-checkbox-item">
                    <input type="checkbox" id="hien_thi_bxh" name="hien_thi_bxh" value="1"
                           <?= !isset($de) || !empty($de['HienThiBXH']) ? 'checked' : '' ?>>
                    <span>Hiển thị bảng xếp hạng cho đề này</span>
                </label>
            </div>
        </div>
        <div class="admin-form-actions">
            <button type="submit" class="btn btn-gradient-sm"><?= $de ? 'Lưu thay đổi' : 'Thêm đề' ?></button>
            <a href="<?= BASE_URL ?>/admin/de-thi<?= $partialQuery ?>" class="btn btn-outline-sm">Quay lại danh sách</a>
        </div>
    </form>
</div>

<script>
// Bỏ tích bảng xếp hạng thì ẩn ô "Số vị trí bảng xếp hạng"
(function () {
    var oTich = document.getElementById('hien_thi_bxh');
    var oSoViTri = document.getElementById('o-so-vi-tri-bxh');
    function capNhat() { oSoViTri.style.display = oTich.checked ? '' : 'none'; }
    oTich.addEventListener('change', capNhat);
    capNhat();
})();
</script>
<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
