<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block student-dashboard-page">
    <div class="container">
        <!-- Đầu trang Dashboard -->
        <div class="dashboard-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
            <div class="dashboard-header-info">
                <h1 class="dashboard-title" style="font-size:1.8rem;font-weight:800;margin-bottom:4px;">Chào mừng, <?= e($user['ho_ten']) ?>!</h1>
                <p class="dashboard-subtitle" style="color:var(--text-secondary);">Chọn lớp học, theo dõi lộ trình, xem video bài giảng và luyện thi trắc nghiệm.</p>
            </div>
            <div class="dashboard-header-actions" style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="<?= BASE_URL ?>/hoc-vien?partial=1&amp;tab=nhom-hoc"
                   target="dashboardFrame"
                   class="btn btn-outline-sm dashboard-groups-btn">
                    Nhóm của tôi
                </a>
                <a href="<?= BASE_URL ?>/hoc-vien/bang-xep-hang" class="btn btn-outline-sm dashboard-bxh-btn">Bảng xếp hạng</a>
                <a href="<?= BASE_URL ?>/hoc-vien?partial=1&amp;lop=on-thi&amp;tab=de-thi"
                   target="dashboardFrame"
                   class="btn btn-primary-lg dashboard-exam-bank-btn"
                   style="font-size:0.9rem;padding:10px 20px;">
                    Kho đề thi thử
                </a>
            </div>
        </div>

        <!-- Khối Thống kê tiến độ học tập (UC-HV-15) -->
        <section class="stats-grid dashboard-stats" style="margin-bottom:28px;">
            <div class="stat-card stat-card-progress" style="text-align:left;padding:20px;">
                <div class="stat-card-kicker" style="font-size:0.85rem;color:var(--text-muted);font-weight:700;">TIẾN ĐỘ HOÀN THÀNH</div>
                <div class="stat-number" style="color:var(--primary-blue);font-size:1.9rem;"><?= (int)$thong_ke['tien_do_pct'] ?>%</div>
                <div class="progress-track" style="margin-top:8px;">
                    <div class="progress-fill" style="width:<?= (int)$thong_ke['tien_do_pct'] ?>%;"></div>
                </div>
            </div>
            <div class="stat-card stat-purple stat-card-completed" style="text-align:left;padding:20px;">
                <div class="stat-card-kicker" style="font-size:0.85rem;color:var(--text-muted);font-weight:700;">BÀI HỌC ĐÃ ĐẠT</div>
                <div class="stat-number" style="color:#7C3AED;font-size:1.9rem;">
                    <?= (int)$thong_ke['so_bai_hoan_thanh'] ?> / <?= (int)$thong_ke['so_bai_tong'] ?>
                </div>
                <div class="stat-label" style="font-size:0.85rem;">Bài có ít nhất 1 lượt đạt điểm</div>
            </div>
            <div class="stat-card stat-amber stat-card-average" style="text-align:left;padding:20px;">
                <div class="stat-card-kicker" style="font-size:0.85rem;color:var(--text-muted);font-weight:700;">ĐIỂM TRUNG BÌNH</div>
                <div class="stat-number" style="color:#F59E0B;font-size:1.9rem;">
                    <?= $thong_ke['diem_trung_binh'] !== null ? number_format((float)$thong_ke['diem_trung_binh'], 2) . '/10' : '—' ?>
                </div>
                <div class="stat-label" style="font-size:0.85rem;">Tính trên các lượt đã nộp</div>
            </div>
            <div class="stat-card stat-cyan stat-card-attempts" style="text-align:left;padding:20px;">
                <div class="stat-card-kicker" style="font-size:0.85rem;color:var(--text-muted);font-weight:700;">SỐ LƯỢT ĐÃ THI</div>
                <div class="stat-number" style="color:#06B6D4;font-size:1.9rem;"><?= (int)$thong_ke['tong_luot_thi'] ?></div>
                <div class="stat-label" style="font-size:0.85rem;">Lượt làm bài hoàn tất</div>
            </div>
        </section>

        <!-- Vùng lọc lớp, tìm kiếm, chuyển tab & danh sách bài học trong iframe để không load lại toàn trang -->
        <iframe src="<?= e($iframe_src) ?>"
                name="dashboardFrame"
                class="partial-iframe dashboard-iframe"
                title="Khu vực lọc lớp, tìm kiếm và danh sách bài học">
        </iframe>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
