<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block teacher-choose-content-page">
    <div class="container">
        <h1 style="font-size:1.6rem;font-weight:800;margin-bottom:8px;">Lựa chọn bài cho nhóm</h1>
        <p style="color:var(--text-secondary);margin-bottom:24px;">
            Nhóm <strong><?= e($nhom['TenNhom']) ?></strong> — tích chọn Bài học &amp; Đề thi từ kho chung để gắn vào nhóm.
            Gỡ khỏi nhóm không ảnh hưởng dữ liệu gốc của hệ thống.
        </p>

        <?php require APP_ROOT . '/views/teacher/_flash.php'; ?>

        <!-- Lọc theo khối lớp -->
        <div class="admin-toolbar">
            <form method="get" action="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>/chon-bai" class="admin-filter-form">
                <select name="khoi_lop" class="form-control" aria-label="Lọc theo khối lớp">
                    <option value="">Tất cả khối lớp</option>
                    <?php foreach (['10', '11', '12', 'on-thi'] as $kl): ?>
                    <option value="<?= e($kl) ?>" <?= ($khoi_lop ?? '') === $kl ? 'selected' : '' ?>><?= e(khoiLopLabel($kl)) ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-outline-sm">Lọc</button>
            </form>
            <span class="admin-cell-sub">
                Đang gắn: <strong><?= count($bai_hoc_da_chon) ?></strong> bài học · <strong><?= count($de_da_chon) ?></strong> đề thi
                <?php if (!empty($khoi_lop)): ?>(lưu khi đang lọc chỉ thay đổi mục thuộc <?= e(khoiLopLabel($khoi_lop)) ?>)<?php endif; ?>
            </span>
        </div>

        <form method="post" action="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>/chon-bai">
            <input type="hidden" name="khoi_lop" value="<?= e($khoi_lop ?? '') ?>">

            <div class="feature-card admin-form-card" style="margin-bottom:24px;">
                <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:14px;">Bài học (<?= count($bai_hoc) ?>)</h2>
                <div class="admin-checkbox-list" style="max-height:420px;">
                    <?php foreach ($bai_hoc as $bh): ?>
                    <label class="admin-checkbox-item">
                        <input type="checkbox" name="bai_hoc[]" value="<?= (int)$bh['MaBaiHoc'] ?>"
                               <?= in_array((int)$bh['MaBaiHoc'], $bai_hoc_da_chon, true) ? 'checked' : '' ?>>
                        <span><?= e($bh['TieuDe']) ?>
                            <span style="color:var(--text-muted);">(<?= e(khoiLopLabel($bh['KhoiLop'] ?? null)) ?> · <?= (int)$bh['SoVideo'] ?> video · <?= (int)$bh['SoDeThi'] ?> đề)</span>
                        </span>
                    </label>
                    <?php endforeach; ?>
                    <?php if (empty($bai_hoc)): ?>
                    <span style="color:var(--text-muted);">Không có bài học nào thuộc khối lớp này.</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="feature-card admin-form-card" style="margin-bottom:24px;">
                <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:14px;">Đề thi (<?= count($de_thi) ?>)</h2>
                <div class="admin-checkbox-list" style="max-height:420px;">
                    <?php foreach ($de_thi as $de): ?>
                    <label class="admin-checkbox-item">
                        <input type="checkbox" name="de_thi[]" value="<?= (int)$de['MaDe'] ?>"
                               <?= in_array((int)$de['MaDe'], $de_da_chon, true) ? 'checked' : '' ?>>
                        <span><?= e($de['TenDe']) ?>
                            <span style="color:var(--text-muted);">
                                (<?= $de['LoaiDe'] === 'ThiThu' ? 'Thi thử' : 'Trắc nghiệm' ?><?= !empty($de['TenBaiHoc']) ? ' · ' . e($de['TenBaiHoc']) : '' ?> · <?= (int)$de['SoCauHoi'] ?> câu · <?= (int)$de['ThoiGianGioiHan'] ?> phút)
                            </span>
                        </span>
                    </label>
                    <?php endforeach; ?>
                    <?php if (empty($de_thi)): ?>
                    <span style="color:var(--text-muted);">Không có đề thi nào thuộc khối lớp này.</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="admin-form-actions">
                <button type="submit" class="btn btn-gradient-sm">Lưu lựa chọn cho nhóm</button>
                <a href="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>" class="btn btn-outline-sm">Quay lại nhóm</a>
            </div>
        </form>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
