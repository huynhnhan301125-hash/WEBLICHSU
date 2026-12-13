<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block admin-dashboard-page">
    <div class="container">
        <h1 class="admin-dashboard-title" style="font-size:1.8rem;font-weight:800;margin-bottom:24px;">Bảng điều khiển Quản trị viên</h1>

        <!-- Thông tin tài khoản quản trị -->
        <?php if (!empty($tai_khoan)): ?>
        <div class="feature-card admin-account-card">
            <div class="admin-account-avatar"><?= e(mb_strtoupper(mb_substr($tai_khoan['HoTen'] ?? 'A', 0, 1))) ?></div>
            <div>
                <div style="font-weight:800;font-size:1.1rem;"><?= e($tai_khoan['HoTen']) ?></div>
                <div style="color:var(--text-secondary);font-size:0.9rem;">
                    <?= e($tai_khoan['TenDangNhap']) ?> · <?= e($tai_khoan['Email']) ?>
                    <span class="badge-pill badge-blue" style="margin-left:6px;">Quản trị viên</span>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Thẻ thống kê tổng quan -->
        <div class="stats-grid admin-stats-grid" style="margin-bottom:28px;">
            <div class="stat-card admin-stat-paths">
                <div class="stat-number" style="color:#2563EB;"><?= number_format($so_lo_trinh) ?></div>
                <div class="stat-label">Lộ trình học tập</div>
            </div>
            <div class="stat-card admin-stat-lessons">
                <div class="stat-number" style="color:#7C3AED;"><?= number_format($so_bai_hoc) ?></div>
                <div class="stat-label">Bài học &amp; Video</div>
            </div>
            <div class="stat-card stat-amber admin-stat-exams">
                <div class="stat-number" style="color:#F59E0B;"><?= number_format($so_de) ?></div>
                <div class="stat-label">Đề trắc nghiệm</div>
            </div>
            <div class="stat-card admin-stat-questions">
                <div class="stat-number" style="color:#EC4899;"><?= number_format($so_cau_hoi) ?></div>
                <div class="stat-label">Câu hỏi trắc nghiệm</div>
            </div>
            <div class="stat-card stat-cyan admin-stat-students">
                <div class="stat-number" style="color:#06B6D4;"><?= number_format($so_hoc_vien) ?></div>
                <div class="stat-label">Học viên tham gia</div>
            </div>
            <div class="stat-card admin-stat-teachers">
                <div class="stat-number" style="color:#10B981;"><?= number_format($so_giao_vien) ?></div>
                <div class="stat-label">Giáo viên</div>
            </div>
            <div class="stat-card admin-stat-groups">
                <div class="stat-number" style="color:#6366F1;"><?= number_format($so_nhom) ?></div>
                <div class="stat-label">Nhóm học tập</div>
            </div>
        </div>

        <!-- Điều hướng các chức năng quản lý (tải cục bộ vào iframe adminFrame bên dưới) -->
        <div class="feature-grid-2 admin-nav-grid admin-nav-compact" style="margin-bottom:28px;">
            <a href="<?= BASE_URL ?>/admin/lo-trinh?partial=1" target="adminFrame"
               class="feature-card admin-nav-card" style="padding:20px;text-decoration:none;color:inherit;">
                <h2 class="admin-nav-title" style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Quản lý Lộ trình</h2>
                <p class="admin-nav-desc" style="color:var(--text-secondary);font-size:0.86rem;">Thêm, sửa, xóa lộ trình và gắn bài học theo khối lớp.</p>
            </a>
            <a href="<?= BASE_URL ?>/admin/bai-hoc?partial=1" target="adminFrame"
               class="feature-card admin-nav-card" style="padding:20px;text-decoration:none;color:inherit;">
                <h2 class="admin-nav-title" style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Quản lý Bài học &amp; Video</h2>
                <p class="admin-nav-desc" style="color:var(--text-secondary);font-size:0.86rem;">Bài học và video bài giảng (YouTube, Google Drive, file tải lên).</p>
            </a>
            <a href="<?= BASE_URL ?>/admin/de-thi?partial=1" target="adminFrame"
               class="feature-card admin-nav-card" style="padding:20px;text-decoration:none;color:inherit;">
                <h2 class="admin-nav-title" style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Quản lý Đề trắc nghiệm</h2>
                <p class="admin-nav-desc" style="color:var(--text-secondary);font-size:0.86rem;">Cấu hình số câu, thời gian, điểm đạt, BXH và câu hỏi của từng đề.</p>
            </a>
            <a href="<?= BASE_URL ?>/admin/nhap-cau-hoi?partial=1" target="adminFrame"
               class="feature-card admin-nav-card" style="padding:20px;text-decoration:none;color:inherit;">
                <h2 class="admin-nav-title" style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Nhập câu hỏi từ file SQL</h2>
                <p class="admin-nav-desc" style="color:var(--text-secondary);font-size:0.86rem;">Nhập nhanh ngân hàng câu hỏi hàng loạt từ file SQL.</p>
            </a>
            <a href="<?= BASE_URL ?>/admin/tai-khoan?partial=1" target="adminFrame"
               class="feature-card admin-nav-card" style="padding:20px;text-decoration:none;color:inherit;">
                <h2 class="admin-nav-title" style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Tài khoản &amp; Phân quyền</h2>
                <p class="admin-nav-desc" style="color:var(--text-secondary);font-size:0.86rem;">Quản trị viên, giáo viên, học viên: cấp quyền, khóa/mở khóa tài khoản.</p>
            </a>
            <a href="<?= BASE_URL ?>/admin/nhom-hoc-tap?partial=1" target="adminFrame"
               class="feature-card admin-nav-card" style="padding:20px;text-decoration:none;color:inherit;">
                <h2 class="admin-nav-title" style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Nhóm học tập</h2>
                <p class="admin-nav-desc" style="color:var(--text-secondary);font-size:0.86rem;">Xem mọi nhóm do giáo viên tạo và số học viên trong từng nhóm.</p>
            </a>
            <a href="<?= BASE_URL ?>/giao-vien"
               class="feature-card admin-nav-card" style="padding:20px;text-decoration:none;color:inherit;">
                <h2 class="admin-nav-title" style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Khu vực Giáo viên →</h2>
                <p class="admin-nav-desc" style="color:var(--text-secondary);font-size:0.86rem;">Tạo nhóm học tập và thêm học viên vào nhóm như một giáo viên.</p>
            </a>
            <a href="<?= BASE_URL ?>/hoc-vien"
               class="feature-card admin-nav-card" style="padding:20px;text-decoration:none;color:inherit;">
                <h2 class="admin-nav-title" style="font-size:1.1rem;font-weight:700;margin-bottom:6px;">Giao diện Học viên →</h2>
                <p class="admin-nav-desc" style="color:var(--text-secondary);font-size:0.86rem;">Mở trải nghiệm học tập và thi trắc nghiệm dưới góc nhìn học viên.</p>
            </a>
        </div>

        <!-- Khung làm việc quản trị (chuyển mục không tải lại toàn trang) -->
        <iframe src="<?= e($iframe_src) ?>"
                name="adminFrame"
                class="partial-iframe admin-iframe"
                title="Khu vực quản trị lộ trình, bài học, đề thi, tài khoản và nhóm học tập">
        </iframe>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
