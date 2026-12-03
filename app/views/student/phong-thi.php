<?php
if (empty($exam_error) && !empty($ma_luot_lam) && !empty($so_giay_con_lai)) {
    $autoSubmitUrl = BASE_URL . '/hoc-vien/tu-dong-nop?luot=' . (int)$ma_luot_lam;
    $extraHead = '<meta http-equiv="refresh" content="' . (int)$so_giay_con_lai . ';url=' . htmlspecialchars($autoSubmitUrl, ENT_QUOTES, 'UTF-8') . '">';
}
require_once APP_ROOT . '/views/layouts/header.php';
?>

<main class="section-block">
    <div class="container">
        <?php if (!empty($exam_error)): ?>
            <div class="feature-card" style="padding:36px;max-width:680px;margin:0 auto;text-align:center;">
                <div style="font-size:3rem;margin-bottom:12px;">⚠️</div>
                <h1 style="font-size:1.5rem;font-weight:800;margin-bottom:10px;">Không thể bắt đầu bài thi</h1>
                <p class="alert alert-error" style="text-align:left;"><?= e($exam_error) ?></p>
                <a href="<?= BASE_URL ?>/hoc-vien" class="btn btn-primary-lg">← Quay lại Bảng học tập</a>
            </div>
        <?php else: ?>
            <!-- Bọc câu hỏi trong iframe để chuyển câu 1 chạm không làm reset đồng hồ CSS và meta refresh ở khung cha -->
            <div class="exam-mockup-card">
                <div class="exam-topbar">
                    <div>
                        <strong style="font-size:1.05rem;"><?= e($de['TenDe']) ?></strong>
                        <div style="font-size:0.82rem;color:#CBD5E1;">
                            Tổng số câu: <?= (int)$tong_cau ?> câu &nbsp;·&nbsp; Điểm đạt: <?= e((string)$de['DiemDat']) ?>/10
                        </div>
                    </div>

                    <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
                        <span style="font-size:0.9rem;background:rgba(245,158,11,0.16);padding:8px 14px;border-radius:99px;color:#FBBF24;border:1px solid rgba(245,158,11,0.35);font-weight:700;">
                            ⏱️ <?= (int)($de['ThoiGianGioiHan'] ?? 15) ?> phút (Hết giờ lúc <?= e($gio_het_han) ?>)
                        </span>

                        <form method="post" action="<?= BASE_URL ?>/hoc-vien/nop-bai" style="margin:0;">
                            <input type="hidden" name="ma_luot_lam" value="<?= (int)$ma_luot_lam ?>">
                            <button type="submit" class="btn" style="background:#F59E0B;color:#0F172A;padding:9px 20px;font-weight:800;border-radius:10px;">
                                ✅ Nộp bài ngay
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Thanh đếm ngược thuần CSS chạy liên tục theo số giây còn lại -->
                <div class="timer-bar-track" title="Thanh tiến trình thời gian còn lại">
                    <div class="timer-bar-fill" style="animation-duration: <?= (int)$so_giay_con_lai ?>s;"></div>
                </div>

                <!-- Khung làm bài 1 chạm nằm gọn trong iframe -->
                <iframe src="<?= BASE_URL ?>/hoc-vien/cau-hoi?luot=<?= (int)$ma_luot_lam ?>&amp;cau=1"
                        name="examFrame"
                        class="exam-iframe"
                        title="Khung câu hỏi trắc nghiệm">
                </iframe>

                <div style="padding:12px 24px;background:var(--bg-subtle);border-top:1px solid var(--border-color);font-size:0.86rem;color:var(--text-muted);display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                    <span>💡 Bấm trực tiếp vào đáp án <strong>A / B / C / D</strong> để lưu ngay lập tức và chuyển sang câu kế tiếp.</span>
                    <span>Khi hết giờ lúc <strong><?= e($gio_het_han) ?></strong>, hệ thống tự động nộp bài.</span>
                </div>
            </div>

            <!-- Bảng xếp hạng tham khảo của đề này -->
            <?php if (!empty($bxh)): ?>
                <section style="margin-top:40px;">
                    <div class="section-title-bar" style="margin-bottom:16px;">
                        <h3 class="section-title">🏆 Top học viên đạt điểm cao nhất đề này</h3>
                        <a href="<?= BASE_URL ?>/hoc-vien/bang-xep-hang?de=<?= (int)$de['MaDe'] ?>" class="pill-cta">Xem đầy đủ →</a>
                    </div>
                    <div class="feature-card table-wrap" style="padding:0;">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th style="text-align:center;width:70px;">Hạng</th>
                                    <th style="text-align:left;">Học viên</th>
                                    <th style="text-align:center;">Điểm cao nhất</th>
                                    <th style="text-align:right;">Thời gian</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bxh as $rank => $hv): ?>
                                    <tr>
                                        <td style="text-align:center;font-weight:800;color:<?= $rank === 0 ? '#F59E0B' : 'var(--text-muted)' ?>;">
                                            <?= $rank === 0 ? '🥇' : ($rank === 1 ? '🥈' : ($rank === 2 ? '🥉' : '#' . ($rank + 1))) ?>
                                        </td>
                                        <td style="font-weight:600;"><?= e($hv['HoTen']) ?></td>
                                        <td style="text-align:center;font-weight:800;color:#10B981;">
                                            <?= number_format((float)$hv['DiemCao'], 2) ?>/10
                                        </td>
                                        <td style="text-align:right;font-size:0.85rem;color:var(--text-muted);">
                                            <?= e(formatDuration((int)$hv['ThoiGianNhanh'])) ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
