<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block admin-lessons-page">
    <div class="container">
        <div class="admin-lessons-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
            <h1 class="admin-lessons-title" style="font-size:1.6rem;font-weight:800;">Danh sách Bài học &amp; Video bài giảng</h1>
            <a href="<?= BASE_URL ?>/admin" class="admin-back-link" style="color:var(--primary-blue);font-weight:600;">← Quay về Admin</a>
        </div>

        <div class="feature-card admin-lessons-table-card" style="padding:0;overflow:hidden;">
            <table class="admin-lessons-table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr class="admin-lessons-thead-row" style="background:var(--bg-subtle);font-size:0.8rem;text-transform:uppercase;color:var(--text-muted);">
                        <th class="admin-lessons-col-id" style="padding:12px 16px;text-align:left;width:70px;">ID</th>
                        <th class="admin-lessons-col-title" style="padding:12px 16px;text-align:left;">Tiêu đề bài học</th>
                        <th class="admin-lessons-col-desc" style="padding:12px 16px;text-align:left;">Tóm tắt nội dung</th>
                        <th class="admin-lessons-col-order" style="padding:12px 16px;text-align:center;width:90px;">Thứ tự</th>
                        <th class="admin-lessons-col-actions" style="padding:12px 16px;text-align:center;width:120px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bai_hoc as $bh): ?>
                    <tr class="admin-lessons-row" style="border-top:1px solid var(--border-color);">
                        <td class="admin-lessons-id-cell" style="padding:12px 16px;color:var(--text-muted);">#<?= (int)$bh['MaBaiHoc'] ?></td>
                        <td class="admin-lessons-title-cell" style="padding:12px 16px;font-weight:600;">
                            <?= e($bh['TieuDe']) ?>
                        </td>
                        <td class="admin-lessons-desc-cell" style="padding:12px 16px;color:var(--text-secondary);font-size:0.9rem;">
                            <?= e(mb_substr($bh['MoTa'] ?? '', 0, 90)) ?><?= mb_strlen($bh['MoTa'] ?? '') > 90 ? '…' : '' ?>
                        </td>
                        <td class="admin-lessons-order-cell" style="padding:12px 16px;text-align:center;"><?= (int)$bh['ThuTu'] ?></td>
                        <td class="admin-lessons-actions-cell" style="padding:12px 16px;text-align:center;">
                            <a href="<?= BASE_URL ?>/hoc-vien/bai-hoc/<?= (int)$bh['MaBaiHoc'] ?>" class="admin-lessons-preview-link" style="color:var(--primary-blue);font-weight:600;font-size:0.85rem;" target="_blank">
                                Xem trước
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bai_hoc)): ?>
                    <tr class="admin-lessons-empty-row">
                        <td colspan="5" class="admin-lessons-empty-cell" style="padding:24px;text-align:center;color:var(--text-muted);">Chưa có bài học nào trong hệ thống.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
