<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block">
    <div class="container">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
            <h1 style="font-size:1.6rem;font-weight:800;">📋 Danh sách Đề trắc nghiệm</h1>
            <a href="<?= BASE_URL ?>/admin" style="color:var(--primary-blue);font-weight:600;">← Quay về Admin</a>
        </div>

        <div class="feature-card" style="padding:0;overflow:hidden;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:var(--bg-subtle);font-size:0.8rem;text-transform:uppercase;color:var(--text-muted);">
                        <th style="padding:12px 16px;text-align:left;width:70px;">Mã đề</th>
                        <th style="padding:12px 16px;text-align:left;">Tên đề thi</th>
                        <th style="padding:12px 16px;text-align:left;">Bài học liên kết</th>
                        <th style="padding:12px 16px;text-align:center;">Số câu</th>
                        <th style="padding:12px 16px;text-align:center;">Thời gian</th>
                        <th style="padding:12px 16px;text-align:center;">Điểm đạt</th>
                        <th style="padding:12px 16px;text-align:center;">BXH</th>
                        <th style="padding:12px 16px;text-align:center;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($de_list as $de): ?>
                    <tr style="border-top:1px solid var(--border-color);">
                        <td style="padding:12px 16px;color:var(--text-muted);">#<?= (int)$de['MaDe'] ?></td>
                        <td style="padding:12px 16px;font-weight:600;">
                            <?= e($de['TenDe']) ?>
                        </td>
                        <td style="padding:12px 16px;color:var(--text-secondary);font-size:0.9rem;">
                            <?= e($de['TenBaiHoc'] ?? 'Đề thi tổng hợp') ?>
                        </td>
                        <td style="padding:12px 16px;text-align:center;font-weight:700;"><?= (int)$de['SoCauHoi'] ?></td>
                        <td style="padding:12px 16px;text-align:center;"><?= (int)$de['ThoiGianGioiHan'] ?>p</td>
                        <td style="padding:12px 16px;text-align:center;color:#10B981;font-weight:700;"><?= e($de['DiemDat']) ?></td>
                        <td style="padding:12px 16px;text-align:center;">
                            <?= !empty($de['HienThiBXH']) ? '✅ Bật' : '⚪ Tắt' ?>
                        </td>
                        <td style="padding:12px 16px;text-align:center;">
                            <a href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$de['MaDe'] ?>" style="color:var(--primary-blue);font-weight:600;font-size:0.85rem;" target="_blank">
                                Thi thử ↗
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($de_list)): ?>
                    <tr>
                        <td colspan="8" style="padding:24px;text-align:center;color:var(--text-muted);">Chưa có đề thi nào trong hệ thống.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
