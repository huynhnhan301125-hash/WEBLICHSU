<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
            <h1 style="font-size:1.6rem;font-weight:800;">📚 Danh sách Bài học &amp; Video bài giảng</h1>
            <a href="<?= BASE_URL ?>/admin" style="color:var(--primary-blue);font-weight:600;">← Quay về Admin</a>
        </div>

        <div class="feature-card" style="padding:0;overflow:hidden;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:var(--bg-subtle);font-size:0.8rem;text-transform:uppercase;color:var(--text-muted);">
                        <th style="padding:12px 16px;text-align:left;width:70px;">ID</th>
                        <th style="padding:12px 16px;text-align:left;">Tiêu đề bài học</th>
                        <th style="padding:12px 16px;text-align:left;">Tóm tắt nội dung</th>
                        <th style="padding:12px 16px;text-align:center;width:90px;">Thứ tự</th>
                        <th style="padding:12px 16px;text-align:center;width:120px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bai_hoc as $bh): ?>
                    <tr style="border-top:1px solid var(--border-color);">
                        <td style="padding:12px 16px;color:var(--text-muted);">#<?= (int)$bh['MaBaiHoc'] ?></td>
                        <td style="padding:12px 16px;font-weight:600;">
                            <?= e($bh['TieuDe']) ?>
                        </td>
                        <td style="padding:12px 16px;color:var(--text-secondary);font-size:0.9rem;">
                            <?= e(mb_substr($bh['MoTa'] ?? '', 0, 90)) ?><?= mb_strlen($bh['MoTa'] ?? '') > 90 ? '…' : '' ?>
                        </td>
                        <td style="padding:12px 16px;text-align:center;"><?= (int)$bh['ThuTu'] ?></td>
                        <td style="padding:12px 16px;text-align:center;">
                            <a href="<?= BASE_URL ?>/hoc-vien/bai-hoc/<?= (int)$bh['MaBaiHoc'] ?>" style="color:var(--primary-blue);font-weight:600;font-size:0.85rem;" target="_blank">
                                Xem trước ↗
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bai_hoc)): ?>
                    <tr>
                        <td colspan="5" style="padding:24px;text-align:center;color:var(--text-muted);">Chưa có bài học nào trong hệ thống.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
