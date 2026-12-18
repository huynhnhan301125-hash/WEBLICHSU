<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block wrong-review-page">
    <div class="container wrong-review-container" style="max-width:860px;">
        <div class="wrong-review-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
            <div class="wrong-review-header-info">
                <h1 class="wrong-review-title" style="font-size:1.75rem;font-weight:800;margin-bottom:4px;">Ôn lại các câu làm sai</h1>
                <p class="wrong-review-subtitle" style="color:var(--text-secondary);">Đề: <strong><?= e($luot['TenDe'] ?? '') ?></strong></p>
            </div>
            <?php
            $nhomId = (int)($nhom_id ?? 0);
            $nhomQs = $nhomId > 0 ? ('?nhom=' . $nhomId) : '';
            $nhomAndQs = $nhomId > 0 ? ('&nhom=' . $nhomId) : '';
            ?>
            <div class="wrong-review-header-actions" style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="<?= BASE_URL ?>/hoc-vien/ket-qua?luot=<?= (int)$luot['MaLuotLam'] ?><?= e($nhomAndQs) ?>" class="btn btn-outline-sm wrong-review-back-btn">← Xem kết quả</a>
                <a href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$luot['MaDe'] ?><?= e($nhomQs) ?>" class="btn btn-primary-lg wrong-review-retry-btn" style="padding:9px 18px;font-size:0.9rem;">
                    Làm lại đề này
                </a>
            </div>
        </div>

        <?php if (empty($cau_sai)): ?>
            <div class="feature-card wrong-review-empty" style="padding:40px;text-align:center;">
                <h2 class="wrong-review-empty-title" style="font-size:1.4rem;font-weight:800;margin-bottom:8px;">Bạn không có câu sai trong lượt này!</h2>
                <p class="wrong-review-empty-desc" style="color:var(--text-secondary);margin-bottom:20px;">Tất cả câu hỏi trong lượt làm bài này bạn đều trả lời chính xác.</p>
                <a href="<?= BASE_URL ?>/hoc-vien" class="btn btn-primary-lg wrong-review-empty-cta">Quay về Bảng học tập</a>
            </div>
        <?php else: ?>
            <div class="alert alert-info wrong-review-alert">
                Có <strong><?= count($cau_sai) ?> câu hỏi</strong> bạn trả lời sai hoặc bỏ trống trong lượt thi này. Hãy đọc kỹ đáp án đúng và dẫn chứng bên dưới trước khi thi lại.
            </div>

            <?php foreach ($cau_sai as $idx => $cs): ?>
                <?php
                $chon    = $cs['DapAnChon'] ?? null;
                $isBlank = ($chon === null || $chon === '');
                $dung    = strtoupper(trim((string)$cs['DapAnDung']));
                ?>
                <div class="review-card wrong-review-card <?= $isBlank ? 'review-blank' : 'review-wrong' ?>">
                    <div class="wrong-review-card-header" style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:10px;flex-wrap:wrap;">
                        <span class="wrong-review-question-number" style="font-weight:800;">Câu sai #<?= $idx + 1 ?></span>
                        <?php if ($isBlank): ?>
                            <span class="badge-pill badge-amber wrong-review-badge">Bạn đã bỏ trống · Đáp án đúng: <?= e($dung) ?></span>
                        <?php else: ?>
                            <span class="badge-pill badge-red wrong-review-badge">Bạn chọn: <?= e($chon) ?> · Đáp án đúng: <?= e($dung) ?></span>
                        <?php endif; ?>
                    </div>

                    <p class="wrong-review-question-text" style="font-weight:700;font-size:1.03rem;margin-bottom:12px;line-height:1.6;">
                        <?= e($cs['NoiDung']) ?>
                    </p>

                    <div class="wrong-review-options" style="display:flex;flex-direction:column;gap:6px;">
                        <?php foreach (['A', 'B', 'C', 'D'] as $letter): ?>
                            <?php $field = 'DapAn' . $letter; ?>
                            <?php if (!empty($cs[$field])): ?>
                                <?php
                                $optStyle = 'background:var(--bg-subtle);border:1px solid var(--border-color);';
                                $tag = '';
                                if ($letter === $dung) {
                                    $optStyle = 'background:#DCFCE7;border:1px solid #10B981;color:#065F46;font-weight:700;';
                                    $tag = ' (Đáp án đúng)';
                                } elseif ($chon === $letter) {
                                    $optStyle = 'background:#FEE2E2;border:1px solid #EF4444;color:#991B1B;font-weight:700;';
                                    $tag = ' (Bạn đã chọn)';
                                }
                                ?>
                                <div class="wrong-review-option-item" style="padding:9px 12px;border-radius:10px;font-size:0.93rem;<?= $optStyle ?>">
                                    <strong class="wrong-review-option-letter"><?= $letter ?>.</strong> <?= e($cs[$field]) ?><?= $tag ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($cs['GiaiThich'])): ?>
                        <div class="reasoning-box wrong-review-explanation" style="margin-top:12px;">
                            <div class="wrong-review-explanation-title" style="font-size:0.78rem;font-weight:800;color:var(--color-grammar);margin-bottom:4px;">GIẢI THÍCH CẦN NHỚ</div>
                            <div class="wrong-review-explanation-text" style="font-size:0.92rem;"><?= nl2br(e($cs['GiaiThich'])) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
