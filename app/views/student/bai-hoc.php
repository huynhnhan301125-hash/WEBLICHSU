<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block">
    <div class="container">
        <div style="margin-bottom:20px;">
            <a href="<?= BASE_URL ?>/hoc-vien" style="color:var(--primary-blue);font-weight:600;display:inline-flex;align-items:center;gap:6px;">
                ← Quay lại Bảng học tập
            </a>
        </div>

        <?php if (empty($bai_hoc)): ?>
            <div class="feature-card" style="padding:40px;text-align:center;">
                <h1 style="font-size:1.6rem;font-weight:800;margin-bottom:10px;">Không tìm thấy bài học</h1>
                <p style="color:var(--text-secondary);margin-bottom:20px;">Bài học bạn truy cập không tồn tại hoặc đã bị gỡ.</p>
                <a href="<?= BASE_URL ?>/hoc-vien" class="btn btn-primary-lg">Quay về Bảng học tập</a>
            </div>
        <?php else: ?>

            <?php if (!empty($just_watched)): ?>
                <div class="alert alert-success">
                    ✅ Đã ghi nhận bạn xem video bài giảng! Phần <strong>Bài tập trắc nghiệm củng cố</strong> bên dưới đã được mở khóa.
                </div>
            <?php endif; ?>

            <?php if (!empty($need_video)): ?>
                <div class="alert alert-warning">
                    🔒 Bạn cần xem video bài giảng và bấm nút <strong>"Xác nhận đã xem video bài giảng"</strong> trước khi vào làm bài trắc nghiệm!
                </div>
            <?php endif; ?>

            <div class="feature-card" style="padding:28px;margin-bottom:32px;">
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:12px;">
                    <span class="badge-pill badge-purple">Bài học #<?= (int)$bai_hoc['ThuTu'] ?></span>
                    <?php if (!empty($bai_hoc['KhoiLop'])): ?>
                        <span class="badge-pill badge-blue"><?= e(khoiLopLabel($bai_hoc['KhoiLop'])) ?></span>
                    <?php endif; ?>
                </div>
                <h1 style="font-size:2rem;font-weight:800;margin-bottom:12px;"><?= e($bai_hoc['TieuDe']) ?></h1>
                <p style="font-size:1.05rem;color:var(--text-secondary);line-height:1.7;"><?= nl2br(e($bai_hoc['MoTa'] ?? '')) ?></p>
            </div>

            <!-- Video bài giảng (UC-HV-08 & UC-HV-09) -->
            <section style="margin-bottom:40px;">
                <div class="section-title-bar" style="margin-bottom:16px;">
                    <h2 class="section-title">🎬 Video bài giảng trực quan</h2>
                    <?php if (!empty($videos)): ?>
                        <span class="badge-pill <?= $da_mo_khoa ? 'badge-green' : 'badge-amber' ?>">
                            <?= $da_mo_khoa ? '✅ Đã xem video' : '⏳ Chưa xác nhận xem' ?>
                        </span>
                    <?php endif; ?>
                </div>

                <?php if (empty($videos)): ?>
                    <div class="feature-card" style="padding:24px;color:var(--text-muted);">
                        Bài học này hiện chưa có video bài giảng. Bạn có thể làm thẳng bài tập trắc nghiệm bên dưới (nếu có).
                    </div>
                <?php else: ?>
                    <div style="display:flex;flex-direction:column;gap:24px;">
                        <?php foreach ($videos as $video): ?>
                            <?php
                            $daXemVideo = in_array((int)$video['MaVideo'], $watched_video_ids, true);
                            $player     = resolveVideoPlayer($video);
                            ?>
                            <div class="feature-card" style="padding:24px;">
                                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
                                    <h3 style="font-size:1.15rem;font-weight:700;">
                                        📺 <?= e($video['TieuDe']) ?>
                                    </h3>
                                    <span class="badge-pill <?= $daXemVideo ? 'badge-green' : 'badge-muted' ?>">
                                        <?= $daXemVideo ? '✅ Đã xác nhận xem' : 'Chưa xem' ?>
                                    </span>
                                </div>

                                <?php if (!empty($video['MoTa'])): ?>
                                    <p style="color:var(--text-secondary);font-size:0.94rem;margin-bottom:14px;">
                                        <?= nl2br(e($video['MoTa'])) ?>
                                    </p>
                                <?php endif; ?>

                                <?php if ($player['type'] === 'video'): ?>
                                    <video controls style="width:100%;max-height:520px;border-radius:16px;background:#000;box-shadow:var(--shadow-md);">
                                        <source src="<?= e($player['src']) ?>">
                                        Trình duyệt của bạn không hỗ trợ thẻ video HTML5.
                                    </video>
                                <?php else: ?>
                                    <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:16px;box-shadow:var(--shadow-md);background:#000;">
                                        <iframe src="<?= e($player['src']) ?>"
                                                style="position:absolute;top:0;left:0;width:100%;height:100%;border:none;"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen
                                                loading="lazy">
                                        </iframe>
                                    </div>
                                <?php endif; ?>

                                <form method="post" action="<?= BASE_URL ?>/hoc-vien/xac-nhan-video" style="margin-top:16px;">
                                    <input type="hidden" name="ma_video" value="<?= (int)$video['MaVideo'] ?>">
                                    <input type="hidden" name="ma_bai_hoc" value="<?= (int)$bai_hoc['MaBaiHoc'] ?>">
                                    <?php if ($daXemVideo): ?>
                                        <button type="submit" class="btn btn-outline-sm">
                                            ✅ Đã xem video bài giảng (Bấm để cập nhật lại)
                                        </button>
                                    <?php else: ?>
                                        <button type="submit" class="btn btn-primary-lg" style="padding:11px 22px;font-size:0.95rem;">
                                            ✅ Xác nhận đã xem video bài giảng (Mở khóa bài tập)
                                        </button>
                                    <?php endif; ?>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Đề trắc nghiệm liên quan -->
            <section id="bai-tap">
                <div class="section-title-bar" style="margin-bottom:16px;">
                    <h2 class="section-title">📝 Bài tập trắc nghiệm củng cố</h2>
                </div>

                <?php if (empty($de_thi)): ?>
                    <div class="feature-card" style="padding:24px;text-align:center;color:var(--text-muted);">
                        Bài học này chưa có đề trắc nghiệm riêng. Bạn có thể luyện tập qua
                        <a href="<?= BASE_URL ?>/hoc-vien?lop=on-thi&tab=de-thi" style="color:var(--primary-blue);font-weight:700;">Kho đề thi thử</a>.
                    </div>
                <?php else: ?>
                    <?php if (!$da_mo_khoa): ?>
                        <div class="alert alert-warning">
                            🔒 Đề trắc nghiệm của bài học này đang tạm khóa. Hãy xem video ở trên và bấm <strong>"Xác nhận đã xem video bài giảng"</strong> để mở khóa làm bài.
                        </div>
                    <?php endif; ?>

                    <div class="feature-grid-2">
                        <?php foreach ($de_thi as $de): ?>
                            <?php $duCau = (int)($de['SoCauHienCo'] ?? 0) >= (int)($de['SoCauHoi'] ?? 1); ?>
                            <div class="feature-card" style="padding:24px;<?= !$da_mo_khoa ? 'opacity:0.75;' : '' ?>">
                                <span class="badge-pill badge-blue" style="margin-bottom:10px;"><?= e($de['LoaiDe'] ?? 'Trắc nghiệm') ?></span>
                                <h3 style="font-size:1.15rem;font-weight:700;margin-bottom:8px;"><?= e($de['TenDe']) ?></h3>
                                <div style="font-size:0.9rem;color:var(--text-secondary);margin-bottom:16px;">
                                    ⏱️ <?= (int)$de['ThoiGianGioiHan'] ?> phút
                                    &nbsp;|&nbsp; ❓ <?= (int)$de['SoCauHoi'] ?> câu (hiện có <?= (int)($de['SoCauHienCo'] ?? 0) ?>)
                                    &nbsp;|&nbsp; 🎯 Điểm đạt: <?= e((string)$de['DiemDat']) ?>/10
                                </div>

                                <?php if (!$da_mo_khoa): ?>
                                    <span class="btn btn-outline-sm" style="width:100%;cursor:not-allowed;color:var(--text-muted);">
                                        🔒 Cần xác nhận đã xem video trước
                                    </span>
                                <?php elseif (!$duCau): ?>
                                    <span class="btn btn-outline-sm" style="width:100%;cursor:not-allowed;color:#DC2626;">
                                        ⚠️ Kho câu hỏi chưa đủ (<?= (int)($de['SoCauHienCo'] ?? 0) ?>/<?= (int)$de['SoCauHoi'] ?>)
                                    </span>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$de['MaDe'] ?>" class="btn btn-primary-lg" style="width:100%;">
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
