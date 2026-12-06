<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Câu hỏi trắc nghiệm</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="exam-question-body" style="background:#FFFFFF;padding:24px;">
<?php if (!empty($expired)): ?>
    <div class="exam-expired-box" style="max-width:560px;margin:40px auto;text-align:center;">
        <div class="alert alert-warning exam-expired-alert" style="margin-bottom:20px;">
            <?= e($message ?? 'Đã hết thời gian làm bài!') ?>
        </div>
        <a href="<?= BASE_URL ?>/hoc-vien/tu-dong-nop?luot=<?= (int)$ma_luot_lam ?>" target="_top" class="btn btn-primary-lg exam-expired-cta">
            Xem kết quả bài thi →
        </a>
    </div>
<?php else: ?>
    <?php
    $maCauHoi = (int)$cau_hoi['MaCauHoi'];
    $daChon   = $tra_loi[$maCauHoi] ?? '';
    $soDaLam  = count($tra_loi);
    ?>

    <!-- Thanh trạng thái & Danh sách số câu -->
    <div class="exam-question-status-bar" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
        <div class="exam-question-progress" style="font-size:0.9rem;color:var(--text-secondary);font-weight:600;">
            Đã chọn đáp án: <strong style="color:var(--primary-blue);"><?= $soDaLam ?> / <?= (int)$tong_cau ?> câu</strong>
        </div>
        <?php if (!empty($just_saved)): ?>
            <span class="badge-pill badge-green exam-question-saved-badge">Đã lưu đáp án câu vừa chọn</span>
        <?php endif; ?>
    </div>

    <div class="q-nav-grid" aria-label="Điều hướng nhanh các câu hỏi">
        <?php foreach ($cau_hoi_ids as $idx => $qId): ?>
            <?php
            $num       = $idx + 1;
            $isCurrent = ($num === (int)$cau_so);
            $isDone    = isset($tra_loi[(int)$qId]);
            $cls       = $isCurrent ? 'current' : ($isDone ? 'answered' : '');
            ?>
            <a href="<?= BASE_URL ?>/hoc-vien/cau-hoi?luot=<?= (int)$ma_luot_lam ?>&amp;cau=<?= $num ?>"
               class="q-nav-btn <?= $cls ?>"
               title="Câu <?= $num ?><?= $isDone ? ' (đã chọn ' . e($tra_loi[(int)$qId]) . ')' : ' (chưa làm)' ?>">
                <?= $num ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Nội dung câu hỏi hiện tại -->
    <div class="feature-card exam-question-card" style="padding:24px;border-left:4px solid var(--primary-blue);margin-bottom:20px;">
        <div class="exam-question-card-header" style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:12px;flex-wrap:wrap;">
            <span class="badge-pill badge-blue exam-question-number">Câu <?= (int)$cau_so ?> / <?= (int)$tong_cau ?></span>
            <?php if ($daChon !== ''): ?>
                <span class="badge-pill badge-green exam-question-selected-badge">Đang chọn: <?= e($daChon) ?></span>
            <?php else: ?>
                <span class="badge-pill badge-muted exam-question-selected-badge">Chưa chọn đáp án</span>
            <?php endif; ?>
        </div>

        <p class="exam-question-text" style="font-weight:700;font-size:1.1rem;line-height:1.65;margin-bottom:18px;">
            <?= e($cau_hoi['NoiDung']) ?>
        </p>

        <!-- Form 1 chạm: bấm vào bất kỳ đáp án nào là POST lưu session & qua câu tiếp -->
        <form method="post" action="<?= BASE_URL ?>/hoc-vien/cau-hoi" class="exam-question-form" style="display:flex;flex-direction:column;gap:10px;">
            <input type="hidden" name="ma_luot_lam" value="<?= (int)$ma_luot_lam ?>">
            <input type="hidden" name="cau_hien_tai" value="<?= (int)$cau_so ?>">
            <input type="hidden" name="ma_cau_hoi" value="<?= $maCauHoi ?>">

            <?php foreach (['A', 'B', 'C', 'D'] as $letter): ?>
                <?php $field = 'DapAn' . $letter; ?>
                <?php if (!empty($cau_hoi[$field])): ?>
                    <button type="submit"
                            name="dap_an"
                            value="<?= $letter ?>"
                            class="answer-btn <?= $daChon === $letter ? 'selected' : '' ?>">
                        <strong class="answer-btn-letter" style="min-width:22px;"><?= $letter ?>.</strong>
                        <span class="answer-btn-text"><?= e($cau_hoi[$field]) ?></span>
                    </button>
                <?php endif; ?>
            <?php endforeach; ?>
        </form>
    </div>

    <!-- Thanh chuyển câu trước/sau & Nút nộp bài thoát iframe (target="_top") -->
    <div class="exam-question-footer" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div class="exam-question-nav-buttons" style="display:flex;gap:10px;">
            <?php if ((int)$cau_so > 1): ?>
                <a href="<?= BASE_URL ?>/hoc-vien/cau-hoi?luot=<?= (int)$ma_luot_lam ?>&amp;cau=<?= (int)$cau_so - 1 ?>"
                   class="btn btn-outline-sm exam-prev-btn">
                    ← Câu trước
                </a>
            <?php endif; ?>

            <?php if ((int)$cau_so < (int)$tong_cau): ?>
                <a href="<?= BASE_URL ?>/hoc-vien/cau-hoi?luot=<?= (int)$ma_luot_lam ?>&amp;cau=<?= (int)$cau_so + 1 ?>"
                   class="btn btn-outline-sm exam-next-btn">
                    Bỏ qua / Câu sau →
                </a>
            <?php endif; ?>
        </div>

        <form method="post" action="<?= BASE_URL ?>/hoc-vien/nop-bai" target="_top" class="exam-finish-form" style="margin:0;">
            <input type="hidden" name="ma_luot_lam" value="<?= (int)$ma_luot_lam ?>">
            <button type="submit" class="btn btn-primary-lg exam-finish-btn" style="padding:11px 26px;font-size:0.98rem;">
                Hoàn thành &amp; Nộp bài
            </button>
        </form>
    </div>
<?php endif; ?>
</body>
</html>
