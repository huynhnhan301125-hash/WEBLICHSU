<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block exam-result-page">
    <div class="container result-container" style="max-width:860px;">
        <?php
        $diem    = (float)($luot['Diem'] ?? 0);
        $diemDat = (float)($luot['DiemDat'] ?? 5.0);
        $passed  = $diem >= $diemDat;
        $tongSai = (int)($so_sai ?? 0) + (int)($so_bo_trong ?? 0);
        $nhomId  = (int)($nhom_id ?? 0);
        $nhomQs  = $nhomId > 0 ? ('?nhom=' . $nhomId) : '';
        ?>

        <!-- Thẻ tổng quan điểm số -->
        <div class="feature-card result-summary-card" style="padding:36px;text-align:center;margin-bottom:32px;">
            <span class="badge-pill badge-blue result-exam-badge" style="margin-bottom:10px;"><?= e($luot['TenDe'] ?? 'Bài thi trắc nghiệm') ?></span>
            <h1 class="result-heading" style="font-size:1.9rem;font-weight:800;margin-bottom:8px;">
                <?= $passed ? 'Chúc mừng bạn đã đạt yêu cầu!' : 'Hãy ôn lại các câu sai và thử lại nhé!' ?>
            </h1>
            <p class="result-pass-threshold" style="color:var(--text-secondary);margin-bottom:20px;">
                Ngưỡng đạt của đề này: <strong><?= number_format($diemDat, 1) ?> / 10</strong>
            </p>

            <div class="result-score-box" style="background:var(--bg-subtle);border-radius:20px;padding:24px;margin-bottom:24px;border:1px solid var(--border-color);">
                <div class="result-score-kicker" style="font-size:0.85rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:6px;">
                    Điểm số đạt được
                </div>
                <div class="result-score-number" style="font-size:4.2rem;font-weight:800;line-height:1;color:<?= $passed ? '#10B981' : '#EF4444' ?>;margin-bottom:14px;">
                    <?= number_format($diem, 2) ?><span class="result-score-max" style="font-size:1.7rem;color:var(--text-muted);font-weight:600;">/10</span>
                </div>
                <div class="result-stats-row" style="display:flex;justify-content:center;flex-wrap:wrap;gap:20px;font-size:0.95rem;color:var(--text-secondary);">
                    <div class="result-stat-duration">Thời gian: <strong><?= e(formatDuration((int)($luot['ThoiGianLamBai'] ?? 0))) ?></strong></div>
                    <div class="result-stat-status">Kết quả: <strong style="color:<?= $passed ? '#10B981' : '#EF4444' ?>;"><?= $passed ? 'ĐẠT' : 'CHƯA ĐẠT' ?></strong></div>
                    <div class="result-stat-correct">Đúng: <strong style="color:#10B981;"><?= (int)$so_dung ?></strong></div>
                    <div class="result-stat-wrong">Sai: <strong style="color:#EF4444;"><?= (int)$so_sai ?></strong></div>
                    <div class="result-stat-blank">Bỏ trống: <strong style="color:#D97706;"><?= (int)$so_bo_trong ?></strong></div>
                </div>
            </div>

            <div class="result-actions" style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
                <a href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$luot['MaDe'] ?><?= e($nhomQs) ?>" class="btn btn-primary-lg result-retry-btn" style="padding:12px 22px;font-size:0.95rem;">
                    Làm lại bài thi này
                </a>
                <?php if ($tongSai > 0): ?>
                    <a href="<?= BASE_URL ?>/hoc-vien/on-cau-sai/<?= (int)$luot['MaLuotLam'] ?><?= e($nhomQs) ?>" class="btn result-review-wrong-btn" style="background:#FEE2E2;color:#DC2626;padding:12px 22px;font-size:0.95rem;">
                        Ôn lại <?= $tongSai ?> câu chưa đúng
                    </a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/hoc-vien/bang-xep-hang?de=<?= (int)$luot['MaDe'] ?>" class="btn btn-outline-sm result-bxh-btn" style="padding:12px 18px;">
                    Bảng xếp hạng
                </a>
                <?php if ($nhomId > 0): ?>
                    <a href="<?= BASE_URL ?>/hoc-vien/nhom/<?= $nhomId ?>" class="btn btn-secondary-lg result-group-btn" style="padding:12px 22px;font-size:0.95rem;">
                        Về Nhóm học tập
                    </a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/hoc-vien" class="btn btn-secondary-lg result-dashboard-btn" style="padding:12px 22px;font-size:0.95rem;">
                    Về Bảng học tập
                </a>
            </div>
        </div>

        <!-- Chi tiết từng câu trả lời & Lời giải (UC-HV-12) -->
        <?php if (!empty($chi_tiet)): ?>
            <section class="result-review-section" style="margin-bottom:36px;">
                <div class="section-title-bar result-review-header" style="margin-bottom:16px;">
                    <h2 class="section-title">Chi tiết bài làm &amp; Giải thích</h2>
                </div>

                <!-- Bộ lọc câu hỏi thuần CSS không tải lại trang -->
                <input type="radio" name="review_filter" id="rf-all" class="rf-radio" checked>
                <input type="radio" name="review_filter" id="rf-correct" class="rf-radio">
                <input type="radio" name="review_filter" id="rf-wrong" class="rf-radio">
                <input type="radio" name="review_filter" id="rf-blank" class="rf-radio">

                <div class="tabs-nav result-review-filters" role="group" aria-label="Lọc câu hỏi theo kết quả">
                    <label for="rf-all" class="tab-link rf-label-all">Tất cả (<?= count($chi_tiet) ?>)</label>
                    <label for="rf-correct" class="tab-link rf-label-correct">Đúng (<?= (int)$so_dung ?>)</label>
                    <label for="rf-wrong" class="tab-link rf-label-wrong">Sai (<?= (int)$so_sai ?>)</label>
                    <label for="rf-blank" class="tab-link rf-label-blank">Bỏ trống (<?= (int)$so_bo_trong ?>)</label>
                </div>

                <div class="result-review-list">
                <?php foreach ($chi_tiet as $idx => $ct): ?>
                    <?php
                    $isCorrect = !empty($ct['LaCauDung']);
                    $chon      = $ct['DapAnChon'] ?? null;
                    $isBlank   = ($chon === null || $chon === '');
                    $cardCls   = $isCorrect ? 'review-correct' : ($isBlank ? 'review-blank' : 'review-wrong');
                    $dung      = strtoupper(trim((string)$ct['DapAnDung']));
                    ?>
                    <div class="review-card <?= $cardCls ?>">
                        <div class="review-card-header" style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:10px;flex-wrap:wrap;">
                            <span class="review-question-number" style="font-weight:800;font-size:0.95rem;">Câu <?= $idx + 1 ?></span>
                            <?php if ($isCorrect): ?>
                                <span class="badge-pill badge-green review-question-badge">Chính xác (Chọn <?= e($chon) ?>)</span>
                            <?php elseif ($isBlank): ?>
                                <span class="badge-pill badge-amber review-question-badge">Bỏ trống · Đáp án đúng: <?= e($dung) ?></span>
                            <?php else: ?>
                                <span class="badge-pill badge-red review-question-badge">Sai (Bạn chọn <?= e($chon) ?> · Đáp án đúng: <?= e($dung) ?>)</span>
                            <?php endif; ?>
                        </div>

                        <p class="review-question-text" style="font-weight:700;margin-bottom:12px;line-height:1.6;"><?= e($ct['NoiDung']) ?></p>

                        <div class="review-options-list" style="display:flex;flex-direction:column;gap:6px;">
                            <?php foreach (['A', 'B', 'C', 'D'] as $letter): ?>
                                <?php $field = 'DapAn' . $letter; ?>
                                <?php if (!empty($ct[$field])): ?>
                                    <?php
                                    $optStyle = 'background:var(--bg-subtle);border:1px solid var(--border-color);color:var(--text-primary);';
                                    $tag = '';
                                    if ($letter === $dung) {
                                        $optStyle = 'background:#DCFCE7;border:1px solid #10B981;color:#065F46;font-weight:700;';
                                        $tag = ' (Đáp án đúng)';
                                    } elseif (!$isCorrect && $chon === $letter) {
                                        $optStyle = 'background:#FEE2E2;border:1px solid #EF4444;color:#991B1B;font-weight:700;';
                                        $tag = ' (Bạn đã chọn)';
                                    }
                                    ?>
                                    <div class="review-option-item" style="padding:9px 12px;border-radius:10px;font-size:0.93rem;<?= $optStyle ?>">
                                        <strong class="review-option-letter"><?= $letter ?>.</strong> <?= e($ct[$field]) ?><?= $tag ?>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>

                        <?php if (!empty($ct['GiaiThich'])): ?>
                            <div class="reasoning-box review-explanation-box" style="margin-top:12px;">
                                <div class="review-explanation-title" style="font-size:0.78rem;font-weight:800;color:var(--color-grammar);margin-bottom:4px;">GIẢI THÍCH &amp; DẪN CHỨNG</div>
                                <div class="review-explanation-text" style="font-size:0.9rem;"><?= nl2br(e($ct['GiaiThich'])) ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Bảng xếp hạng học viên đề này -->
        <?php if (!empty($bxh)): ?>
            <section class="feature-card result-bxh-card" style="padding:24px;">
                <h3 class="result-bxh-title" style="font-size:1.15rem;font-weight:800;margin-bottom:14px;">
                    Bảng xếp hạng học viên có kết quả tốt nhất
                </h3>
                <div class="table-wrap result-bxh-table-wrap" style="border-radius:12px;border:1px solid var(--border-color);">
                    <table class="data-table result-bxh-table">
                        <thead>
                            <tr>
                                <th class="result-bxh-col-rank" style="text-align:center;width:65px;">Hạng</th>
                                <th class="result-bxh-col-student" style="text-align:left;">Học viên</th>
                                <th class="result-bxh-col-score" style="text-align:center;">Điểm cao nhất</th>
                                <th class="result-bxh-col-duration" style="text-align:right;">Thời gian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bxh as $rank => $item): ?>
                                <tr class="result-bxh-row">
                                    <td class="result-bxh-rank-cell" style="text-align:center;font-weight:800;">
                                        #<?= $rank + 1 ?>
                                    </td>
                                    <td class="result-bxh-student-cell" style="font-weight:600;"><?= e($item['HoTen']) ?></td>
                                    <td class="result-bxh-score-cell" style="text-align:center;font-weight:800;color:#10B981;">
                                        <?= number_format((float)$item['DiemCao'], 2) ?>/10
                                    </td>
                                    <td class="result-bxh-duration-cell" style="text-align:right;font-size:0.85rem;color:var(--text-muted);">
                                        <?= e(formatDuration((int)$item['ThoiGianNhanh'])) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
