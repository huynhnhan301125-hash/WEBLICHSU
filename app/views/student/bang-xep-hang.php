<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block leaderboard-page">
    <div class="container">
        <div class="leaderboard-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
            <div class="leaderboard-header-info">
                <h1 class="leaderboard-title" style="font-size:1.8rem;font-weight:800;margin-bottom:4px;">Bảng xếp hạng thành tích</h1>
                <p class="leaderboard-subtitle" style="color:var(--text-secondary);">Xếp hạng theo lượt đạt điểm cao nhất (cùng điểm ưu tiên thời gian làm bài nhanh hơn).</p>
            </div>
            <a href="<?= BASE_URL ?>/hoc-vien" class="btn btn-outline-sm leaderboard-back-btn">← Quay lại Bảng học tập</a>
        </div>

        <!-- Bọc bộ lọc đề và bảng xếp hạng trong iframe để đổi đề không reload toàn trang -->
        <iframe src="<?= e($iframe_src) ?>"
                name="leaderboardFrame"
                class="partial-iframe leaderboard-iframe"
                title="Bảng xếp hạng thành tích theo đề thi">
        </iframe>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
