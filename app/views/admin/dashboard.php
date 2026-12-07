<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block admin-dashboard-page">
    <div class="container">
        <h1 class="admin-dashboard-title" style="font-size:1.8rem;font-weight:800;margin-bottom:24px;">Bảng điều khiển Quản trị viên</h1>

        <!-- 4 thẻ thống kê -->
        <div class="stats-grid admin-stats-grid" style="margin-bottom:28px;">
            <div class="stat-card admin-stat-lessons">
                <div class="stat-number" style="color:#2563EB;"><?= number_format($so_bai_hoc) ?></div>
                <div class="stat-label">Bài học &amp; Video</div>
            </div>
            <div class="stat-card stat-purple admin-stat-questions">
                <div class="stat-number" style="color:#7C3AED;"><?= number_format($so_cau_hoi) ?></div>
                <div class="stat-label">Câu hỏi trắc nghiệm</div>
            </div>
            <div class="stat-card stat-amber admin-stat-exams">
                <div class="stat-number" style="color:#F59E0B;"><?= number_format($so_de) ?></div>
                <div class="stat-label">Đề thi có sẵn</div>
            </div>
            <div class="stat-card stat-cyan admin-stat-students">
                <div class="stat-number" style="color:#06B6D4;"><?= number_format($so_hoc_vien) ?></div>
                <div class="stat-label">Học viên tham gia</div>
            </div>
        </div>

        <!-- Điều hướng các chức năng quản lý (tải cục bộ vào iframe adminFrame bên dưới) -->
        <div class="feature-grid-2 admin-nav-grid admin-nav-compact" style="margin-bottom:28px;">
            <a href="<?= BASE_URL ?>/admin/bai-hoc?partial=1"
               target="adminFrame"
               class="feature-card admin-nav-card admin-nav-lessons"
               style="padding:20px;text-decoration:none;color:inherit;">
                <h2 class="admin-nav-title" style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Quản lý Bài học &amp; Video</h2>
                <p class="admin-nav-desc" style="color:var(--text-secondary);font-size:0.86rem;">Xem danh sách bài học, video bài giảng theo từng chủ đề.</p>
            </a>
            <a href="<?= BASE_URL ?>/admin/de-thi?partial=1"
               target="adminFrame"
               class="feature-card admin-nav-card admin-nav-exams"
               style="padding:20px;text-decoration:none;color:inherit;">
                <h2 class="admin-nav-title" style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Quản lý Đề trắc nghiệm</h2>
                <p class="admin-nav-desc" style="color:var(--text-secondary);font-size:0.86rem;">Danh sách đề thi thử, cấu hình số câu, thời gian và BXH.</p>
            </a>
            <a href="<?= BASE_URL ?>/admin/nhap-cau-hoi?partial=1"
               target="adminFrame"
               class="feature-card admin-nav-card admin-nav-import"
               style="padding:20px;text-decoration:none;color:inherit;">
                <h2 class="admin-nav-title" style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Nhập câu hỏi từ file SQL</h2>
                <p class="admin-nav-desc" style="color:var(--text-secondary);font-size:0.86rem;">Nhập nhanh ngân hàng câu hỏi hàng loạt từ file SQL.</p>
            </a>
            <a href="<?= BASE_URL ?>/hoc-vien"
               class="feature-card admin-nav-card admin-nav-student"
               style="padding:20px;text-decoration:none;color:inherit;">
                <h2 class="admin-nav-title" style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Giao diện Học viên →</h2>
                <p class="admin-nav-desc" style="color:var(--text-secondary);font-size:0.86rem;">Mở trải nghiệm học tập và thi trắc nghiệm dưới góc nhìn học viên.</p>
            </a>
        </div>

        <!-- Khung làm việc quản trị (chuyển giữa Bài học / Đề thi / Nhập SQL không tải lại toàn trang) -->
        <iframe src="<?= e($iframe_src) ?>"
                name="adminFrame"
                class="partial-iframe admin-iframe"
                title="Khu vực quản lý bài học, đề thi và nhập câu hỏi">
        </iframe>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
