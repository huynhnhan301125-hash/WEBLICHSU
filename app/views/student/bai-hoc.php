<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<?php
$nhomId       = (int)($nhom_id ?? 0);
$backUrl      = $nhomId > 0 ? (BASE_URL . '/hoc-vien/nhom/' . $nhomId) : (BASE_URL . '/hoc-vien');
$backLabel    = $nhomId > 0 ? '← Quay lại Nhóm học tập' : '← Quay lại Bảng học tập';
$nhomQueryStr = $nhomId > 0 ? ('?nhom=' . $nhomId) : '';
?>
<main class="section-block lesson-detail-page">
    <div class="container">
        <div class="lesson-detail-back-wrap" style="margin-bottom:20px;">
            <a href="<?= e($backUrl) ?>" class="lesson-detail-back-link" style="color:var(--primary-blue);font-weight:600;display:inline-flex;align-items:center;gap:6px;">
                <?= e($backLabel) ?>
            </a>
        </div>

        <?php if (empty($bai_hoc)): ?>
            <div class="feature-card lesson-not-found-card" style="padding:40px;text-align:center;">
                <h1 class="lesson-not-found-title" style="font-size:1.6rem;font-weight:800;margin-bottom:10px;">Không tìm thấy bài học</h1>
                <p class="lesson-not-found-desc" style="color:var(--text-secondary);margin-bottom:20px;">Bài học bạn truy cập không tồn tại hoặc đã bị gỡ.</p>
                <a href="<?= BASE_URL ?>/hoc-vien" class="btn btn-primary-lg lesson-not-found-cta">Quay về Bảng học tập</a>
            </div>
        <?php else: ?>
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
            <section class="lesson-video-section" style="margin-bottom:28px;">
                <div class="section-title-bar lesson-video-header" style="margin-bottom:16px;">
                    <h2 class="section-title">Video bài giảng trực quan</h2>
                </div>

                <?php if (empty($videos)): ?>
                    <div class="feature-card lesson-video-empty" style="padding:24px;color:var(--text-muted);">
                        Bài học này hiện chưa có video bài giảng. Bạn có thể làm thẳng bài tập trắc nghiệm bên dưới (nếu có).
                    </div>
                <?php else: ?>
                    <div class="lesson-video-list" style="display:flex;flex-direction:column;gap:24px;">
                        <?php foreach ($videos as $video): ?>
                            <?php $player = resolveVideoPlayer($video); ?>
                            <div class="feature-card lesson-video-card" style="padding:24px;">
                                <div class="lesson-video-card-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
                                    <h3 class="lesson-video-title" style="font-size:1.15rem;font-weight:700;">
                                        <?= e($video['TieuDe']) ?>
                                    </h3>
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
                                    <div class="lesson-video-embed-wrap" style="position:relative;aspect-ratio:16/9;overflow:hidden;border-radius:16px;box-shadow:var(--shadow-md);background:#000;">
                                        <iframe src="<?= e($player['src']) ?>"
                                                class="lesson-video-iframe"
                                                style="position:absolute;inset:0;width:100%;height:100%;border:none;display:block;"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                allowfullscreen
                                                referrerpolicy="strict-origin-when-cross-origin"
                                                loading="lazy">
                                        </iframe>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <?php if (!empty($videos)): ?>
                <!-- Chỉ bọc riêng phần nút xác nhận video & mở khóa bài tập trong iframe để bấm nút không load lại video và trang -->
                <iframe src="<?= e($exam_iframe_src) ?>"
                        name="lessonExamFrame"
                        class="partial-iframe <?= empty($de_thi) ? 'lesson-exam-iframe-compact' : 'lesson-exam-iframe' ?>"
                        scrolling="no"
                        title="Xác nhận video và bài tập trắc nghiệm củng cố">
                </iframe>
            <?php else: ?>
                <!-- Bài học không có video: hiển thị trực tiếp phần bài tập không cần iframe -->
                <section id="bai-tap" class="lesson-exam-section">
                    <div class="section-title-bar lesson-exam-header" style="margin-bottom:16px;">
                        <h2 class="section-title">Bài tập trắc nghiệm củng cố</h2>
                    </div>
                    <?php if (empty($de_thi)): ?>
                        <div class="feature-card lesson-exam-empty" style="padding:24px;text-align:center;color:var(--text-muted);">
                            Bài học này chưa có đề trắc nghiệm riêng. Bạn có thể luyện tập qua
                            <a href="<?= BASE_URL ?>/hoc-vien?lop=on-thi&amp;tab=de-thi" class="lesson-exam-bank-link" style="color:var(--primary-blue);font-weight:700;">Kho đề thi thử</a>.
                        </div>
                    <?php else: ?>
                        <div class="feature-grid-2 lesson-exam-grid">
                            <?php foreach ($de_thi as $de): ?>
                                <?php $duCau = (int)($de['SoCauHienCo'] ?? 0) >= (int)($de['SoCauHoi'] ?? 1); ?>
                                <div class="feature-card lesson-exam-card" style="padding:24px;">
                                    <span class="badge-pill badge-blue lesson-exam-type" style="margin-bottom:10px;"><?= e($de['LoaiDe'] ?? 'Trắc nghiệm') ?></span>
                                    <h3 class="lesson-exam-title" style="font-size:1.15rem;font-weight:700;margin-bottom:8px;"><?= e($de['TenDe']) ?></h3>
                                    <div class="lesson-exam-meta" style="font-size:0.9rem;color:var(--text-secondary);margin-bottom:16px;">
                                        Thời gian: <?= (int)$de['ThoiGianGioiHan'] ?> phút
                                        &nbsp;|&nbsp; <?= (int)$de['SoCauHoi'] ?> câu (hiện có <?= (int)($de['SoCauHienCo'] ?? 0) ?>)
                                        &nbsp;|&nbsp; Điểm đạt: <?= e((string)$de['DiemDat']) ?>/10
                                    </div>
                                    <?php if (!$duCau): ?>
                                        <span class="btn btn-outline-sm lesson-exam-insufficient-btn" style="width:100%;cursor:not-allowed;color:#DC2626;">
                                            Kho câu hỏi chưa đủ (<?= (int)($de['SoCauHienCo'] ?? 0) ?>/<?= (int)$de['SoCauHoi'] ?>)
                                        </span>
                                    <?php else: ?>
                                        <a href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$de['MaDe'] ?><?= e($nhomQueryStr) ?>" class="btn btn-primary-lg lesson-exam-start-btn" style="width:100%;">
                                            Bắt đầu làm bài thi →
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
