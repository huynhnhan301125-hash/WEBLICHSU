<?php
$iframeTitle     = 'Xác nhận video & Bài tập';
$iframeBodyClass = 'lesson-exam-iframe-body';
require APP_ROOT . '/views/layouts/iframe-top.php';
?>
<?php
$nhomId       = (int)($nhom_id ?? 0);
$nhomQueryStr = $nhomId > 0 ? ('?nhom=' . $nhomId) : '';
?>
<?php if (!empty($bai_hoc)): ?>
    <?php if (!empty($just_watched)): ?>
        <div class="alert alert-success lesson-watched-alert">
            Đã ghi nhận bạn xem video bài giảng! Phần <strong>Bài tập trắc nghiệm củng cố</strong> bên dưới đã được mở khóa.
        </div>
    <?php endif; ?>

    <?php if (!empty($need_video)): ?>
        <div class="alert alert-warning lesson-need-video-alert">
            Bạn cần xem video bài giảng và bấm nút <strong>"Xác nhận đã xem video bài giảng"</strong> trước khi vào làm bài trắc nghiệm!
        </div>
    <?php endif; ?>

    <?php if (!empty($videos)): ?>
        <section class="feature-card lesson-confirm-card" style="padding:20px;margin-bottom:24px;">
            <div class="lesson-confirm-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
                <strong style="font-size:1.05rem;">Xác nhận hoàn thành video bài giảng</strong>
                <span class="badge-pill lesson-video-unlock-status <?= $da_mo_khoa ? 'badge-green' : 'badge-amber' ?>">
                    <?= $da_mo_khoa ? 'Đã xem video · Đã mở khóa bài tập' : 'Chưa xác nhận xem' ?>
                </span>
            </div>

            <div class="lesson-confirm-list" style="display:flex;flex-direction:column;gap:12px;">
                <?php foreach ($videos as $video): ?>
                    <?php $daXemVideo = in_array((int)$video['MaVideo'], $watched_video_ids, true); ?>
                    <div class="lesson-confirm-row" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;padding:12px 14px;border-radius:12px;background:var(--bg-subtle);border:1px solid var(--border-color);">
                        <div class="lesson-confirm-info">
                            <div style="font-weight:700;font-size:0.95rem;"><?= e($video['TieuDe']) ?></div>
                            <span class="badge-pill lesson-video-status <?= $daXemVideo ? 'badge-green' : 'badge-muted' ?>" style="margin-top:6px;font-size:0.75rem;padding:3px 10px;">
                                <?= $daXemVideo ? 'Đã xác nhận xem' : 'Chưa xem' ?>
                            </span>
                        </div>
                        <form method="post" action="<?= BASE_URL ?>/hoc-vien/xac-nhan-video" class="lesson-video-confirm-form" style="margin:0;">
                            <input type="hidden" name="ma_video" value="<?= (int)$video['MaVideo'] ?>">
                            <input type="hidden" name="ma_bai_hoc" value="<?= (int)$bai_hoc['MaBaiHoc'] ?>">
                            <input type="hidden" name="nhom" value="<?= $nhomId ?>">
                            <input type="hidden" name="partial" value="1">
                            <?php if ($daXemVideo): ?>
                                <button type="submit" class="btn btn-outline-sm lesson-video-confirm-btn">
                                    Đã xem video (Bấm để cập nhật lại)
                                </button>
                            <?php else: ?>
                                <button type="submit" class="btn btn-primary-lg lesson-video-confirm-btn" style="padding:10px 18px;font-size:0.92rem;">
                                    Xác nhận đã xem video bài giảng (Mở khóa bài tập)
                                </button>
                            <?php endif; ?>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Đề trắc nghiệm liên quan -->
    <section id="bai-tap" class="lesson-exam-section">
        <div class="section-title-bar lesson-exam-header" style="margin-bottom:14px;">
            <h2 class="section-title" style="font-size:1.35rem;">Bài tập trắc nghiệm củng cố</h2>
        </div>

        <?php if (empty($de_thi)): ?>
            <div class="feature-card lesson-exam-empty" style="padding:24px;text-align:center;color:var(--text-muted);">
                Bài học này chưa có đề trắc nghiệm riêng. Bạn có thể luyện tập qua
                <a href="<?= BASE_URL ?>/hoc-vien?lop=on-thi&amp;tab=de-thi" target="_top" class="lesson-exam-bank-link" style="color:var(--primary-blue);font-weight:700;">Kho đề thi thử</a>.
            </div>
        <?php else: ?>
            <?php if (!$da_mo_khoa): ?>
                <div class="alert alert-warning lesson-exam-locked-alert">
                    Đề trắc nghiệm của bài học này đang tạm khóa. Hãy xem video ở trên và bấm <strong>"Xác nhận đã xem video bài giảng"</strong> để mở khóa làm bài.
                </div>
            <?php endif; ?>

            <div class="feature-grid-2 lesson-exam-grid">
                <?php foreach ($de_thi as $de): ?>
                    <?php $duCau = (int)($de['SoCauHienCo'] ?? 0) >= (int)($de['SoCauHoi'] ?? 1); ?>
                    <div class="feature-card lesson-exam-card" style="padding:22px;<?= !$da_mo_khoa ? 'opacity:0.75;' : '' ?>">
                        <span class="badge-pill badge-blue lesson-exam-type" style="margin-bottom:10px;"><?= e($de['LoaiDe'] ?? 'Trắc nghiệm') ?></span>
                        <h3 class="lesson-exam-title" style="font-size:1.1rem;font-weight:700;margin-bottom:8px;"><?= e($de['TenDe']) ?></h3>
                        <div class="lesson-exam-meta" style="font-size:0.88rem;color:var(--text-secondary);margin-bottom:14px;">
                            Thời gian: <?= (int)$de['ThoiGianGioiHan'] ?> phút
                            &nbsp;|&nbsp; <?= (int)$de['SoCauHoi'] ?> câu (hiện có <?= (int)($de['SoCauHienCo'] ?? 0) ?>)
                            &nbsp;|&nbsp; Điểm đạt: <?= e((string)$de['DiemDat']) ?>/10
                        </div>

                        <?php if (!$da_mo_khoa): ?>
                            <span class="btn btn-outline-sm lesson-exam-locked-btn" style="width:100%;cursor:not-allowed;color:var(--text-muted);">
                                Cần xác nhận đã xem video trước
                            </span>
                        <?php elseif (!$duCau): ?>
                            <span class="btn btn-outline-sm lesson-exam-insufficient-btn" style="width:100%;cursor:not-allowed;color:#DC2626;">
                                Kho câu hỏi chưa đủ (<?= (int)($de['SoCauHienCo'] ?? 0) ?>/<?= (int)$de['SoCauHoi'] ?>)
                            </span>
                        <?php else: ?>
                            <a href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$de['MaDe'] ?><?= e($nhomQueryStr) ?>" target="_top" class="btn btn-primary-lg lesson-exam-start-btn" style="width:100%;padding:12px 20px;">
                                Bắt đầu làm bài thi →
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php require APP_ROOT . '/views/layouts/iframe-bottom.php'; ?>
