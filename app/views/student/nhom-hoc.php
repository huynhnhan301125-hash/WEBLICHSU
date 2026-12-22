<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block student-group-page">
    <div class="container">
        <div class="group-back-wrap" style="margin-bottom:20px;">
            <a href="<?= BASE_URL ?>/hoc-vien?tab=nhom-hoc" class="group-back-link" style="color:var(--primary-blue);font-weight:600;display:inline-flex;align-items:center;gap:6px;">
                ← Quay lại Nhóm của tôi
            </a>
        </div>

        <?php if (empty($nhom)): ?>
            <div class="feature-card group-not-found-card" style="padding:40px;text-align:center;">
                <h1 class="group-not-found-title" style="font-size:1.6rem;font-weight:800;margin-bottom:10px;">Không thể truy cập nhóm học tập</h1>
                <p class="group-not-found-desc" style="color:var(--text-secondary);margin-bottom:20px;">
                    Nhóm này không tồn tại, đã đóng hoặc bạn chưa tham gia vào nhóm.
                </p>
                <a href="<?= BASE_URL ?>/hoc-vien?tab=nhom-hoc" class="btn btn-primary-lg">Quay về Bảng học tập</a>
            </div>
        <?php else: ?>
            <?php $maNhom = (int)$nhom['MaNhom']; ?>

            <!-- Thông tin tổng quan Nhóm -->
            <section class="feature-card group-header-card" style="padding:28px;margin-bottom:28px;">
                <div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;">
                    <div style="flex:1;min-width:260px;">
                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
                            <span class="badge-pill badge-purple">GV: <?= e($nhom['TenGiaoVien']) ?></span>
                            <span class="badge-pill badge-blue">Mã nhóm: <?= e($nhom['MaThamGia']) ?></span>
                            <span class="badge-pill badge-muted"><?= (int)($nhom['SoThanhVien'] ?? 0) ?> học viên</span>
                        </div>
                        <h1 class="group-title" style="font-size:1.85rem;font-weight:800;margin-bottom:8px;"><?= e($nhom['TenNhom']) ?></h1>
                        <?php if (!empty($nhom['MoTa'])): ?>
                            <p class="group-desc" style="color:var(--text-secondary);font-size:1rem;line-height:1.65;">
                                <?= nl2br(e($nhom['MoTa'])) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div style="min-width:230px;display:flex;flex-direction:column;gap:12px;align-items:flex-end;">
                        <div style="width:100%;background:var(--bg-subtle);padding:14px 16px;border-radius:14px;border:1px solid var(--border-color);">
                            <div style="display:flex;justify-content:space-between;font-size:0.85rem;font-weight:700;margin-bottom:6px;">
                                <span>Tiến độ bài học nhóm</span>
                                <span style="color:var(--primary-blue);"><?= (int)$so_bai_dat ?> / <?= (int)$tong_bai ?> bài (<?= (int)$tien_do_pct ?>%)</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-fill" style="width:<?= (int)$tien_do_pct ?>%;"></div>
                            </div>
                        </div>

                        <form method="post" action="<?= BASE_URL ?>/hoc-vien/nhom/roi" style="margin:0;">
                            <input type="hidden" name="ma_nhom" value="<?= $maNhom ?>">
                            <button type="submit" class="btn btn-outline-sm" style="color:#DC2626;border-color:#FECACA;">
                                Rời khỏi nhóm này
                            </button>
                        </form>
                    </div>
                </div>
            </section>

            <!-- 1. Danh sách Bài học giáo viên đã chọn cho nhóm -->
            <section class="group-lessons-section" style="margin-bottom:36px;">
                <div class="section-title-bar" style="margin-bottom:16px;">
                    <h2 class="section-title">Bài học trong nhóm (<?= count($bai_hoc) ?>)</h2>
                </div>

                <?php if (empty($bai_hoc)): ?>
                    <div class="feature-card" style="padding:28px;text-align:center;color:var(--text-muted);">
                        Giáo viên chưa lựa chọn bài học nào từ kho cho nhóm này.
                    </div>
                <?php else: ?>
                    <div class="topics-grid-3">
                        <?php foreach ($bai_hoc as $idx => $bh): ?>
                            <?php $daHoanThanh = in_array((int)$bh['MaBaiHoc'], $completed_ids ?? [], true); ?>
                            <div class="topic-card" style="display:flex;flex-direction:column;justify-content:space-between;gap:14px;">
                                <div class="topic-card-body">
                                    <div class="topic-card-badges" style="display:flex;align-items:center;justify-content:space-between;gap:6px;margin-bottom:10px;flex-wrap:wrap;">
                                        <span class="badge-pill badge-purple">Bài #<?= $idx + 1 ?></span>
                                        <span class="badge-pill badge-blue"><?= e(khoiLopLabel($bh['KhoiLop'] ?? '10')) ?></span>
                                    </div>
                                    <h3 class="topic-card-title" style="font-size:1.08rem;font-weight:800;margin-bottom:8px;">
                                        <?= e($bh['TieuDe']) ?>
                                    </h3>
                                    <?php if (!empty($bh['MoTa'])): ?>
                                        <p class="topic-card-desc" style="font-size:0.88rem;color:var(--text-secondary);margin-bottom:10px;">
                                            <?= e(mb_substr($bh['MoTa'], 0, 115)) ?><?= mb_strlen($bh['MoTa']) > 115 ? '…' : '' ?>
                                        </p>
                                    <?php endif; ?>
                                    <div class="topic-card-meta" style="font-size:0.82rem;color:var(--text-muted);">
                                        <?= (int)($bh['SoVideo'] ?? 0) ?> video &nbsp;|&nbsp; <?= (int)($bh['SoDeThi'] ?? 0) ?> đề thi
                                    </div>
                                </div>
                                <div class="topic-card-footer" style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding-top:10px;border-top:1px solid var(--border-color);">
                                    <?php if ($daHoanThanh): ?>
                                        <span class="badge-pill badge-green" style="font-size:0.75rem;">Đã đạt</span>
                                    <?php else: ?>
                                        <span class="badge-pill badge-muted" style="font-size:0.75rem;">Chưa đạt</span>
                                    <?php endif; ?>
                                    <a href="<?= BASE_URL ?>/hoc-vien/bai-hoc/<?= (int)$bh['MaBaiHoc'] ?>?nhom=<?= $maNhom ?>" class="pill-cta">
                                        Vào học &amp; Thi →
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- 2. Danh sách Video bài giảng giáo viên đã chọn cho nhóm -->
            <section id="nhom-video" class="group-videos-section" style="margin-bottom:36px;">
                <div class="section-title-bar" style="margin-bottom:16px;">
                    <h2 class="section-title">Video bài giảng trong nhóm (<?= count($videos ?? []) ?>)</h2>
                </div>

                <?php if (!empty($just_watched_video)): ?>
                    <div class="alert alert-success" style="margin-bottom:16px;">
                        Đã xác nhận hoàn thành xem video bài giảng!
                    </div>
                <?php endif; ?>

                <?php if (empty($videos)): ?>
                    <div class="feature-card" style="padding:28px;text-align:center;color:var(--text-muted);">
                        Giáo viên chưa lựa chọn video riêng nào cho nhóm này (bạn vẫn có thể xem video gắn trong từng bài học phía trên).
                    </div>
                <?php else: ?>
                    <div class="feature-grid-2">
                        <?php foreach ($videos as $video): ?>
                            <?php
                            $player    = resolveVideoPlayer($video);
                            $daXemVid  = in_array((int)$video['MaVideo'], $watched_video_ids ?? [], true);
                            ?>
                            <div class="feature-card" style="padding:22px;display:flex;flex-direction:column;justify-content:space-between;gap:14px;">
                                <div>
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;flex-wrap:wrap;">
                                        <?php if (!empty($video['KhoiLop'])): ?>
                                            <span class="badge-pill badge-blue"><?= e(khoiLopLabel($video['KhoiLop'])) ?></span>
                                        <?php endif; ?>
                                        <span class="badge-pill <?= $daXemVid ? 'badge-green' : 'badge-muted' ?>">
                                            <?= $daXemVid ? 'Đã xác nhận xem' : 'Chưa xác nhận xem' ?>
                                        </span>
                                    </div>
                                    <h3 style="font-size:1.08rem;font-weight:800;margin-bottom:6px;"><?= e($video['TieuDe']) ?></h3>
                                    <?php if (!empty($video['TenBaiHoc'])): ?>
                                        <div style="font-size:0.85rem;color:var(--text-muted);margin-bottom:10px;">
                                            Thuộc bài: <strong><?= e($video['TenBaiHoc']) ?></strong>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($player['type'] === 'video'): ?>
                                        <video controls class="lesson-video-player" style="width:100%;max-height:260px;border-radius:12px;background:#000;">
                                            <source src="<?= e($player['src']) ?>">
                                            Trình duyệt của bạn không hỗ trợ thẻ video HTML5.
                                        </video>
                                    <?php else: ?>
                                        <div style="position:relative;aspect-ratio:16/9;overflow:hidden;border-radius:12px;background:#000;">
                                            <iframe src="<?= e($player['src']) ?>"
                                                    style="position:absolute;inset:0;width:100%;height:100%;border:none;display:block;"
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                                    allowfullscreen
                                                    referrerpolicy="strict-origin-when-cross-origin"
                                                loading="lazy">
                                            </iframe>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;justify-content:space-between;padding-top:10px;border-top:1px solid var(--border-color);">
                                    <form method="post" action="<?= BASE_URL ?>/hoc-vien/xac-nhan-video" style="margin:0;">
                                        <input type="hidden" name="ma_video" value="<?= (int)$video['MaVideo'] ?>">
                                        <input type="hidden" name="ma_bai_hoc" value="<?= (int)$video['MaBaiHoc'] ?>">
                                        <input type="hidden" name="redirect_nhom" value="<?= $maNhom ?>">
                                        <button type="submit" class="btn <?= $daXemVid ? 'btn-outline-sm' : 'btn-primary-lg' ?>" style="<?= $daXemVid ? '' : 'padding:8px 14px;font-size:0.85rem;' ?>">
                                            <?= $daXemVid ? 'Đã xem video' : 'Xác nhận đã xem' ?>
                                        </button>
                                    </form>
                                    <?php if (!empty($video['MaBaiHoc'])): ?>
                                        <a href="<?= BASE_URL ?>/hoc-vien/bai-hoc/<?= (int)$video['MaBaiHoc'] ?>?nhom=<?= $maNhom ?>" class="pill-cta">
                                            Mở bài học →
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- 3. Danh sách Đề trắc nghiệm giáo viên đã chọn cho nhóm -->
            <section class="group-exams-section">
                <div class="section-title-bar" style="margin-bottom:16px;">
                    <h2 class="section-title">Đề trắc nghiệm của nhóm (<?= count($de_thi) ?>)</h2>
                </div>

                <?php if (empty($de_thi)): ?>
                    <div class="feature-card" style="padding:28px;text-align:center;color:var(--text-muted);">
                        Giáo viên chưa lựa chọn đề kiểm tra nào cho nhóm này.
                    </div>
                <?php else: ?>
                    <div class="feature-grid-2">
                        <?php foreach ($de_thi as $de): ?>
                            <?php $duCau = (int)($de['SoCauHienCo'] ?? 0) >= (int)($de['SoCauHoi'] ?? 1); ?>
                            <div class="feature-card" style="padding:24px;display:flex;flex-direction:column;justify-content:space-between;gap:14px;">
                                <div>
                                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;flex-wrap:wrap;">
                                        <span class="badge-pill <?= ($de['LoaiDe'] ?? '') === 'ThiThu' ? 'badge-amber' : 'badge-blue' ?>">
                                            <?= ($de['LoaiDe'] ?? '') === 'ThiThu' ? 'Thi thử' : 'Trắc nghiệm' ?>
                                        </span>
                                        <?php if (!empty($de['KhoiLop'])): ?>
                                            <span class="badge-pill badge-purple"><?= e(khoiLopLabel($de['KhoiLop'])) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <h3 style="font-size:1.12rem;font-weight:800;margin-bottom:6px;"><?= e($de['TenDe']) ?></h3>
                                    <?php if (!empty($de['TenBaiHoc'])): ?>
                                        <div style="font-size:0.86rem;color:var(--text-muted);margin-bottom:10px;">
                                            Gắn với bài: <strong><?= e($de['TenBaiHoc']) ?></strong>
                                        </div>
                                    <?php endif; ?>
                                    <div style="font-size:0.9rem;color:var(--text-secondary);">
                                        <?= (int)$de['SoCauHoi'] ?> câu (kho hiện có <?= (int)($de['SoCauHienCo'] ?? 0) ?>)
                                        &nbsp;|&nbsp; <?= (int)$de['ThoiGianGioiHan'] ?> phút
                                        &nbsp;|&nbsp; Đạt: <?= e((string)$de['DiemDat']) ?>/10
                                    </div>
                                </div>
                                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                                    <?php if (!empty($de['MaBaiHoc'])): ?>
                                        <a href="<?= BASE_URL ?>/hoc-vien/bai-hoc/<?= (int)$de['MaBaiHoc'] ?>?nhom=<?= $maNhom ?>" class="btn btn-outline-sm">
                                            Xem bài học
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($duCau): ?>
                                        <a href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$de['MaDe'] ?>?nhom=<?= $maNhom ?>" class="btn btn-primary-lg" style="padding:9px 18px;font-size:0.9rem;">
                                            Vào phòng thi →
                                        </a>
                                    <?php else: ?>
                                        <span class="badge-pill badge-red">Kho câu hỏi chưa đủ (<?= (int)($de['SoCauHienCo'] ?? 0) ?>/<?= (int)$de['SoCauHoi'] ?>)</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
