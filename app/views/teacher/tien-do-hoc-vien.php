<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block teacher-student-progress-page">
    <div class="container">
        <h1 style="font-size:1.6rem;font-weight:800;margin-bottom:8px;">
            Tiến độ của <?= e($hoc_vien['HoTen']) ?>
        </h1>
        <p style="color:var(--text-secondary);margin-bottom:24px;">
            Nhóm <strong><?= e($nhom['TenNhom']) ?></strong> · <?= e($hoc_vien['TenDangNhap']) ?> · <?= e($hoc_vien['Email']) ?>
        </p>

        <?php require APP_ROOT . '/views/teacher/_flash.php'; ?>

        <!-- Thẻ thống kê tiến độ -->
        <div class="stats-grid" style="margin-bottom:28px;">
            <div class="stat-card" style="text-align:left;padding:20px;">
                <div class="stat-label" style="font-size:0.85rem;font-weight:700;">TIẾN ĐỘ HOÀN THÀNH</div>
                <div class="stat-number" style="color:var(--primary-blue);font-size:1.9rem;"><?= (int)$thong_ke['tien_do_pct'] ?>%</div>
                <div class="progress-track" style="margin-top:8px;">
                    <div class="progress-fill" style="width:<?= (int)$thong_ke['tien_do_pct'] ?>%;"></div>
                </div>
                <div class="stat-label" style="font-size:0.85rem;margin-top:6px;">
                    <?= (int)$thong_ke['so_bai_hoan_thanh'] ?> / <?= (int)$thong_ke['so_bai_tong'] ?> bài học đã đạt
                </div>
            </div>
            <div class="stat-card stat-purple" style="text-align:left;padding:20px;">
                <div class="stat-label" style="font-size:0.85rem;font-weight:700;">TỔNG LƯỢT THI</div>
                <div class="stat-number" style="color:#7C3AED;font-size:1.9rem;"><?= number_format($thong_ke['tong_luot_thi']) ?></div>
                <div class="stat-label" style="font-size:0.85rem;">Lượt làm bài đã nộp</div>
            </div>
            <div class="stat-card stat-amber" style="text-align:left;padding:20px;">
                <div class="stat-label" style="font-size:0.85rem;font-weight:700;">ĐIỂM TRUNG BÌNH</div>
                <div class="stat-number" style="color:#F59E0B;font-size:1.9rem;">
                    <?= $thong_ke['diem_trung_binh'] !== null ? e(number_format((float)$thong_ke['diem_trung_binh'], 2)) : '—' ?>
                </div>
                <div class="stat-label" style="font-size:0.85rem;">Trên thang điểm 10</div>
            </div>
        </div>

        <!-- Lịch sử làm bài -->
        <h2 style="font-size:1.15rem;font-weight:700;margin-bottom:14px;">Lịch sử làm bài (<?= count($lich_su) ?> lượt gần nhất)</h2>
        <div class="feature-card" style="padding:0;overflow:hidden;margin-bottom:24px;">
            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Đề thi</th>
                            <th class="admin-cell-center">Điểm</th>
                            <th class="admin-cell-center">Kết quả</th>
                            <th class="admin-cell-center">Câu sai</th>
                            <th class="admin-cell-center">Thời gian làm</th>
                            <th>Thời điểm nộp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lich_su as $ls): ?>
                        <tr>
                            <td>
                                <div class="admin-cell-title"><?= e($ls['TenDe']) ?></div>
                                <?php if (!empty($ls['LaLuotTotNhat'])): ?>
                                <span class="badge-pill badge-blue">Lượt tốt nhất</span>
                                <?php endif; ?>
                            </td>
                            <td class="admin-cell-center"><strong><?= e(number_format((float)$ls['Diem'], 2)) ?></strong></td>
                            <td class="admin-cell-center">
                                <?php if ((float)$ls['Diem'] >= (float)$ls['DiemDat']): ?>
                                <span class="badge-pill badge-green">Đạt</span>
                                <?php else: ?>
                                <span class="badge-pill badge-red">Chưa đạt</span>
                                <?php endif; ?>
                            </td>
                            <td class="admin-cell-center"><?= (int)$ls['SoCauSai'] ?></td>
                            <td class="admin-cell-center"><?= e(formatDuration(isset($ls['ThoiGianLamBai']) ? (int)$ls['ThoiGianLamBai'] : null)) ?></td>
                            <td class="admin-cell-sub"><?= e(date('d/m/Y H:i', strtotime($ls['ThoiGianNopBai']))) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($lich_su)): ?>
                        <tr><td colspan="6" class="admin-empty-cell">Học viên chưa nộp lượt làm bài nào.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <a href="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>" class="btn btn-outline-sm">← Quay lại nhóm</a>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
