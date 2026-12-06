<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block admin-exams-page">
    <div class="container">
        <div class="admin-exams-header" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
            <h1 class="admin-exams-title" style="font-size:1.6rem;font-weight:800;">Danh sách Đề trắc nghiệm</h1>
            <a href="<?= BASE_URL ?>/admin" class="admin-back-link" style="color:var(--primary-blue);font-weight:600;">← Quay về Admin</a>
        </div>

        <div class="feature-card admin-exams-table-card" style="padding:0;overflow:hidden;">
            <table class="admin-exams-table" style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr class="admin-exams-thead-row" style="background:var(--bg-subtle);font-size:0.8rem;text-transform:uppercase;color:var(--text-muted);">
                        <th class="admin-exams-col-id" style="padding:12px 16px;text-align:left;width:70px;">Mã đề</th>
                        <th class="admin-exams-col-title" style="padding:12px 16px;text-align:left;">Tên đề thi</th>
                        <th class="admin-exams-col-lesson" style="padding:12px 16px;text-align:left;">Bài học liên kết</th>
                        <th class="admin-exams-col-count" style="padding:12px 16px;text-align:center;">Số câu</th>
                        <th class="admin-exams-col-duration" style="padding:12px 16px;text-align:center;">Thời gian</th>
                        <th class="admin-exams-col-pass" style="padding:12px 16px;text-align:center;">Điểm đạt</th>
                        <th class="admin-exams-col-bxh" style="padding:12px 16px;text-align:center;">BXH</th>
                        <th class="admin-exams-col-actions" style="padding:12px 16px;text-align:center;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($de_list as $de): ?>
                    <tr class="admin-exams-row" style="border-top:1px solid var(--border-color);">
                        <td class="admin-exams-id-cell" style="padding:12px 16px;color:var(--text-muted);">#<?= (int)$de['MaDe'] ?></td>
                        <td class="admin-exams-title-cell" style="padding:12px 16px;font-weight:600;">
                            <?= e($de['TenDe']) ?>
                        </td>
                        <td class="admin-exams-lesson-cell" style="padding:12px 16px;color:var(--text-secondary);font-size:0.9rem;">
                            <?= e($de['TenBaiHoc'] ?? 'Đề thi tổng hợp') ?>
                        </td>
                        <td class="admin-exams-count-cell" style="padding:12px 16px;text-align:center;font-weight:700;"><?= (int)$de['SoCauHoi'] ?></td>
                        <td class="admin-exams-duration-cell" style="padding:12px 16px;text-align:center;"><?= (int)$de['ThoiGianGioiHan'] ?>p</td>
                        <td class="admin-exams-pass-cell" style="padding:12px 16px;text-align:center;color:#10B981;font-weight:700;"><?= e($de['DiemDat']) ?></td>
                        <td class="admin-exams-bxh-cell" style="padding:12px 16px;text-align:center;">
                            <?= !empty($de['HienThiBXH']) ? 'Bật' : 'Tắt' ?>
                        </td>
                        <td class="admin-exams-actions-cell" style="padding:12px 16px;text-align:center;">
                            <a href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$de['MaDe'] ?>" class="admin-exams-preview-link" style="color:var(--primary-blue);font-weight:600;font-size:0.85rem;" target="_blank">
                                Thi thử
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($de_list)): ?>
                    <tr class="admin-exams-empty-row">
                        <td colspan="8" class="admin-exams-empty-cell" style="padding:24px;text-align:center;color:var(--text-muted);">Chưa có đề thi nào trong hệ thống.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
