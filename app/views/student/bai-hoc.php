<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block lesson-detail-page">
    <div class="container">
        <div class="lesson-detail-back-wrap" style="margin-bottom:20px;">
            <a href="<?= BASE_URL ?>/hoc-vien" class="lesson-detail-back-link" style="color:var(--primary-blue);font-weight:600;display:inline-flex;align-items:center;gap:6px;">
                ← Quay lại Bảng học tập
            </a>
        </div>

        <?php if (empty($bai_hoc)): ?>
            <div class="feature-card lesson-not-found-card" style="padding:40px;text-align:center;">
                <h1 class="lesson-not-found-title" style="font-size:1.6rem;font-weight:800;margin-bottom:10px;">Không tìm thấy bài học</h1>
                <p class="lesson-not-found-desc" style="color:var(--text-secondary);margin-bottom:20px;">Bài học bạn truy cập không tồn tại hoặc đã bị gỡ.</p>
                <a href="<?= BASE_URL ?>/hoc-vien" class="btn btn-primary-lg lesson-not-found-cta">Quay về Bảng học tập</a>
            </div>
        <?php else: ?>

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

            <div class="feature-card lesson-detail-card" style="padding:28px;margin-bottom:32px;">
                <div class="lesson-detail-badges" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:12px;">
                    <span class="badge-pill badge-purple lesson-detail-order">Bài học #<?= (int)$bai_hoc['ThuTu'] ?></span>
                    <?php if (!empty($bai_hoc['KhoiLop'])): ?>
                        <span class="badge-pill badge-blue lesson-detail-grade"><?= e(khoiLopLabel($bai_hoc['KhoiLop'])) ?></span>
                    <?php endif; ?>
                </div>
                <h1 class="lesson-detail-title" style="font-size:2rem;font-weight:800;margin-bottom:12px;"><?= e($bai_hoc['TieuDe']) ?></h1>
                <p class="lesson-detail-desc" style="font-size:1.05rem;color:var(--text-secondary);line-height:1.7;"><?= nl2br(e($bai_hoc['MoTa'] ?? '')) ?></p>
            </div>

            <!-- Video bài giảng (UC-HV-08 & UC-HV-09) -->
            <section class="lesson-video-section" style="margin-bottom:40px;">
                <div class="section-title-bar lesson-video-header" style="margin-bottom:16px;">
                    <h2 class="section-title">Video bài giảng trực quan</h2>
                    <?php if (!empty($videos)): ?>
                        <span class="badge-pill lesson-video-unlock-status <?= $da_mo_khoa ? 'badge-green' : 'badge-amber' ?>">
                            <?= $da_mo_khoa ? 'Đã xem video' : 'Chưa xác nhận xem' ?>
                        </span>
                    <?php endif; ?>
                </div>

                <?php if (empty($videos)): ?>
                    <div class="feature-card lesson-video-empty" style="padding:24px;color:var(--text-muted);">
                        Bài học này hiện chưa có video bài giảng. Bạn có thể làm thẳng bài tập trắc nghiệm bên dưới (nếu có).
                    </div>
                <?php else: ?>
                    <div class="lesson-video-list" style="display:flex;flex-direction:column;gap:24px;">
                        <?php foreach ($videos as $video): ?>
                            <?php
                            $daXemVideo = in_array((int)$video['MaVideo'], $watched_video_ids, true);
                            $player     = resolveVideoPlayer($video);
                            ?>
                            <div class="feature-card lesson-video-card" style="padding:24px;">
                                <div class="lesson-video-card-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
                                    <h3 class="lesson-video-title" style="font-size:1.15rem;font-weight:700;">
                                        <?= e($video['TieuDe']) ?>
                                    </h3>
                                    <span class="badge-pill lesson-video-status <?= $daXemVideo ? 'badge-green' : 'badge-muted' ?>">
                                        <?= $daXemVideo ? 'Đã xác nhận xem' : 'Chưa xem' ?>
                                    </span>
                                </div>

                                <?php if (!empty($video['MoTa'])): ?>
                                    <p class="lesson-video-desc" style="color:var(--text-secondary);font-size:0.94rem;margin-bottom:14px;">
                                        <?= nl2br(e($video['MoTa'])) ?>
                                    </p>
                                <?php endif; ?>

                                <?php if ($player['type'] === 'video'): ?>
                                    <video controls class="lesson-video-player" style="width:100%;max-height:520px;border-radius:16px;background:#000;box-shadow:var(--shadow-md);">
                                        <source src="<?= e($player['src']) ?>">
                                        Trình duyệt của bạn không hỗ trợ thẻ video HTML5.
                                    </video>
                                <?php else: ?>
                                    <div class="lesson-video-embed-wrap" style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:16px;box-shadow:var(--shadow-md);background:#000;">
                                        <iframe src="<?= e($player['src']) ?>"
                                                class="lesson-video-iframe"
                                                style="position:absolute;top:0;left:0;width:100%;height:100%;border:none;"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen
                                                loading="lazy">
                                        </iframe>
                                    </div>
                                <?php endif; ?>

                                <form method="post" action="<?= BASE_URL ?>/hoc-vien/xac-nhan-video" class="lesson-video-confirm-form" style="margin-top:16px;">
                                    <input type="hidden" name="ma_video" value="<?= (int)$video['MaVideo'] ?>">
                                    <input type="hidden" name="ma_bai_hoc" value="<?= (int)$bai_hoc['MaBaiHoc'] ?>">
                                    <?php if ($daXemVideo): ?>
                                        <button type="submit" class="btn btn-outline-sm lesson-video-confirm-btn">
                                            Đã xem video bài giảng (Bấm để cập nhật lại)
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" class="btn btn-primary-lg lesson-video-confirm-btn" style="padding:11px 22px;font-size:0.95rem;">
                                            Xác nhận đã xem video bài giảng (Mở khóa bài tập)
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Đề trắc nghiệm liên quan -->
            <section id="bai-tap" class="lesson-exam-section">
                <div class="section-title-bar lesson-exam-header" style="margin-bottom:16px;">
                    <h2 class="section-title">Bài tập trắc nghiệm củng cố</h2>
                </div>

                <?php if (empty($de_thi)): ?>
                    <div class="feature-card lesson-exam-empty" style="padding:24px;text-align:center;color:var(--text-muted);">
                        Bài học này chưa có đề trắc nghiệm riêng. Bạn có thể luyện tập qua
                        <a href="<?= BASE_URL ?>/hoc-vien?lop=on-thi&tab=de-thi" class="lesson-exam-bank-link" style="color:var(--primary-blue);font-weight:700;">Kho đề thi thử</a>.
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
                            <div class="feature-card lesson-exam-card" style="padding:24px;<?= !$da_mo_khoa ? 'opacity:0.75;' : '' ?>">
                                <span class="badge-pill badge-blue lesson-exam-type" style="margin-bottom:10px;"><?= e($de['LoaiDe'] ?? 'Trắc nghiệm') ?></span>
                                <h3 class="lesson-exam-title" style="font-size:1.15rem;font-weight:700;margin-bottom:8px;"><?= e($de['TenDe']) ?></h3>
                                <div class="lesson-exam-meta" style="font-size:0.9rem;color:var(--text-secondary);margin-bottom:16px;">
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
                                    <a href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$de['MaDe'] ?>" class="btn btn-primary-lg lesson-exam-start-btn" style="width:100%;">
                                        Bắt đầu làm bài thi →
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
