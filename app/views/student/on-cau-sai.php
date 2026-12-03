<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block">
    <div class="container" style="max-width:860px;">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
            <div>
                <h1 style="font-size:1.75rem;font-weight:800;margin-bottom:4px;">🧠 Ôn lại các câu làm sai</h1>
                <p style="color:var(--text-secondary);">Đề: <strong><?= e($luot['TenDe'] ?? '') ?></strong></p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="<?= BASE_URL ?>/hoc-vien/ket-qua?luot=<?= (int)$luot['MaLuotLam'] ?>" class="btn btn-outline-sm">← Xem kết quả</a>
                <a href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$luot['MaDe'] ?>" class="btn btn-primary-lg" style="padding:9px 18px;font-size:0.9rem;">
                    🔄 Làm lại đề này
                </a>
            </div>
        </div>

        <?php if (empty($cau_sai)): ?>
            <div class="feature-card" style="padding:40px;text-align:center;">
                <div style="font-size:3.5rem;margin-bottom:10px;">🎉</div>
                <h2 style="font-size:1.4rem;font-weight:800;margin-bottom:8px;">Bạn không có câu sai trong lượt này!</h2>
                <p style="color:var(--text-secondary);margin-bottom:20px;">Tất cả câu hỏi trong lượt làm bài này bạn đều trả lời chính xác.</p>
                <a href="<?= BASE_URL ?>/hoc-vien" class="btn btn-primary-lg">📚 Quay về Bảng học tập</a>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                Có <strong><?= count($cau_sai) ?> câu hỏi</strong> bạn trả lời sai hoặc bỏ trống trong lượt thi này. Hãy đọc kỹ đáp án đúng và dẫn chứng bên dưới trước khi thi lại.
            </div>

            <?php foreach ($cau_sai as $idx => $cs): ?>
                <?php
                $chon    = $cs['DapAnChon'] ?? null;
                $isBlank = ($chon === null || $chon === '');
                $dung    = strtoupper(trim((string)$cs['DapAnDung']));
                ?>
                <div class="review-card <?= $isBlank ? 'review-blank' : 'review-wrong' ?>">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-bottom:10px;flex-wrap:wrap;">
                        <span style="font-weight:800;">Câu sai #<?= $idx + 1 ?></span>
                        <?php if ($isBlank): ?>
                            <span class="badge-pill badge-amber">⚪ Bạn đã bỏ trống · Đáp án đúng: <?= e($dung) ?></span>
                        <?php else: ?>
                            <span class="badge-pill badge-red">❌ Bạn chọn: <?= e($chon) ?> · Đáp án đúng: <?= e($dung) ?></span>
                        <?php endif; ?>
                    </div>

                    <p style="font-weight:700;font-size:1.03rem;margin-bottom:12px;line-height:1.6;">
                        <?= e($cs['NoiDung']) ?>
                    </p>

                    <div style="display:flex;flex-direction:column;gap:6px;">
                        <?php foreach (['A', 'B', 'C', 'D'] as $letter): ?>
                            <?php $field = 'DapAn' . $letter; ?>
                            <?php if (!empty($cs[$field])): ?>
                                <?php
                                $optStyle = 'background:var(--bg-subtle);border:1px solid var(--border-color);';
                                $tag = '';
                                if ($letter === $dung) {
                                    $optStyle = 'background:#DCFCE7;border:1px solid #10B981;color:#065F46;font-weight:700;';
                                    $tag = ' ✓ Đáp án đúng';
                                } elseif ($chon === $letter) {
                                    $optStyle = 'background:#FEE2E2;border:1px solid #EF4444;color:#991B1B;font-weight:700;';
                                    $tag = ' ✕ Bạn đã chọn';
                                }
                                ?>
                                <div style="padding:9px 12px;border-radius:10px;font-size:0.93rem;<?= $optStyle ?>">
                                    <strong><?= $letter ?>.</strong> <?= e($cs[$field]) ?><?= $tag ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($cs['GiaiThich'])): ?>
                        <div class="reasoning-box" style="margin-top:12px;">
                            <div style="font-size:0.78rem;font-weight:800;color:var(--color-grammar);margin-bottom:4px;">💡 GIẢI THÍCH CẦN NHỚ</div>
                            <div style="font-size:0.92rem;"><?= nl2br(e($cs['GiaiThich'])) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
