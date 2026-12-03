<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block">
    <div class="container">
        <h1 style="font-size:1.8rem;font-weight:800;margin-bottom:24px;">🛡️ Bảng điều khiển Quản trị viên</h1>

        <!-- 4 thẻ thống kê -->
        <div class="stats-grid" style="margin-bottom:40px;">
            <div class="stat-card">
                <div>🏫</div>
                <div class="stat-number" style="color:#2563EB;"><?= number_format($so_bai_hoc) ?></div>
                <div class="stat-label">Bài học &amp; Video</div>
            </div>
            <div class="stat-card stat-purple">
                <div>❓</div>
                <div class="stat-number" style="color:#7C3AED;"><?= number_format($so_cau_hoi) ?></div>
                <div class="stat-label">Câu hỏi trắc nghiệm</div>
            </div>
            <div class="stat-card stat-amber">
                <div>📝</div>
                <div class="stat-number" style="color:#F59E0B;"><?= number_format($so_de) ?></div>
                <div class="stat-label">Đề thi có sẵn</div>
            </div>
            <div class="stat-card stat-cyan">
                <div>👥</div>
                <div class="stat-number" style="color:#06B6D4;"><?= number_format($so_hoc_vien) ?></div>
                <div class="stat-label">Học viên tham gia</div>
            </div>
        </div>

        <!-- Điều hướng các chức năng quản lý -->
        <div class="feature-grid-2">
            <a href="<?= BASE_URL ?>/admin/bai-hoc" class="feature-card" style="padding:24px;text-decoration:none;color:inherit;">
                <div style="font-size:2rem;margin-bottom:8px;">📚</div>
                <h2 style="font-size:1.2rem;font-weight:700;">Quản lý Bài học &amp; Video</h2>
                <p style="color:var(--text-secondary);font-size:0.9rem;">Xem danh sách bài học, video bài giảng YouTube theo từng chủ đề.</p>
            </a>
            <a href="<?= BASE_URL ?>/admin/de-thi" class="feature-card" style="padding:24px;text-decoration:none;color:inherit;">
                <div style="font-size:2rem;margin-bottom:8px;">📋</div>
                <h2 style="font-size:1.2rem;font-weight:700;">Quản lý Đề trắc nghiệm</h2>
                <p style="color:var(--text-secondary);font-size:0.9rem;">Danh sách các đề thi thử, cấu hình số câu, thời gian và bảng xếp hạng.</p>
            </a>
            <a href="<?= BASE_URL ?>/admin/nhap-cau-hoi" class="feature-card" style="padding:24px;text-decoration:none;color:inherit;">
                <div style="font-size:2rem;margin-bottom:8px;">📥</div>
                <h2 style="font-size:1.2rem;font-weight:700;">Nhập câu hỏi từ file SQL</h2>
                <p style="color:var(--text-secondary);font-size:0.9rem;">Nhập ngân hàng câu hỏi hàng loạt bằng file SQL có cơ chế kiểm duyệt bảo mật.</p>
            </a>
            <a href="<?= BASE_URL ?>/hoc-vien" class="feature-card" style="padding:24px;text-decoration:none;color:inherit;">
                <div style="font-size:2rem;margin-bottom:8px;">🎓</div>
                <h2 style="font-size:1.2rem;font-weight:700;">Giao diện Học viên</h2>
                <p style="color:var(--text-secondary);font-size:0.9rem;">Xem trước giao diện và trải nghiệm làm bài trắc nghiệm dưới góc nhìn học viên.</p>
            </a>
        </div>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
