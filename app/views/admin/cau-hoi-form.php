<?php
$sectionTitle = ($cau_hoi ? 'Sửa câu hỏi' : 'Thêm câu hỏi') . ' — ' . $de['TenDe'];
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
?>

<div class="feature-card admin-form-card">
    <form method="post" action="<?= BASE_URL ?>/admin/de-thi/cau-hoi/luu">
        <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
        <input type="hidden" name="ma_de" value="<?= (int)$de['MaDe'] ?>">
        <input type="hidden" name="ma_cau_hoi" value="<?= (int)($cau_hoi['MaCauHoi'] ?? 0) ?>">
        <div class="admin-form-grid">
            <div class="form-group admin-form-full">
                <label class="form-label" for="noi_dung">Nội dung câu hỏi *</label>
                <textarea id="noi_dung" name="noi_dung" class="form-control" rows="3" required
                          placeholder="Nhập nội dung câu hỏi…"><?= e($cau_hoi['NoiDung'] ?? '') ?></textarea>
            </div>
            <?php foreach (['A', 'B', 'C', 'D'] as $letter): ?>
            <div class="form-group">
                <label class="form-label" for="dap_an_<?= strtolower($letter) ?>">Đáp án <?= $letter ?> *</label>
                <input type="text" id="dap_an_<?= strtolower($letter) ?>" name="dap_an_<?= strtolower($letter) ?>"
                       class="form-control" required value="<?= e($cau_hoi['DapAn' . $letter] ?? '') ?>">
            </div>
            <?php endforeach; ?>
            <div class="form-group">
                <label class="form-label" for="dap_an_dung">Đáp án đúng</label>
                <select id="dap_an_dung" name="dap_an_dung" class="form-control">
                    <?php foreach (['A', 'B', 'C', 'D'] as $letter): ?>
                    <option value="<?= $letter ?>" <?= ($cau_hoi['DapAnDung'] ?? 'A') === $letter ? 'selected' : '' ?>>Đáp án <?= $letter ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="do_kho">Độ khó</label>
                <select id="do_kho" name="do_kho" class="form-control">
                    <?php foreach (['De' => 'Dễ', 'TrungBinh' => 'Trung bình', 'Kho' => 'Khó'] as $val => $label): ?>
                    <option value="<?= e($val) ?>" <?= ($cau_hoi['DoKho'] ?? 'TrungBinh') === $val ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group admin-form-full">
                <label class="form-label" for="giai_thich">Giải thích đáp án (hiển thị khi ôn câu sai)</label>
                <textarea id="giai_thich" name="giai_thich" class="form-control" rows="3"
                          placeholder="Giải thích vì sao đáp án đúng…"><?= e($cau_hoi['GiaiThich'] ?? '') ?></textarea>
            </div>
        </div>
        <div class="admin-form-actions">
            <button type="submit" class="btn btn-gradient-sm"><?= $cau_hoi ? 'Lưu thay đổi' : 'Thêm câu hỏi' ?></button>
            <a href="<?= BASE_URL ?>/admin/de-thi/<?= (int)$de['MaDe'] ?>/cau-hoi<?= $partialQuery ?>" class="btn btn-outline-sm">Quay lại danh sách câu hỏi</a>
        </div>
    </form>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
