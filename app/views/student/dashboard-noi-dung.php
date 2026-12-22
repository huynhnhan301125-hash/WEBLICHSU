    <!-- Bộ lọc Chọn lớp (bấm lọc chỉ tải lại khung dashboardFrame) -->
    <section class="class-filter-section" style="margin-bottom:24px;">
        <div class="class-filter-heading" style="font-size:0.85rem;font-weight:800;color:var(--text-muted);text-transform:uppercase;margin-bottom:10px;">
            1. Chọn lớp / Chế độ học tập
        </div>
        <div class="class-filter-grid">
            <?php
            $lopOptions = [
                'all'    => ['label' => 'Tất cả các lớp',    'badge' => 'Tất cả'],
                '10'     => ['label' => 'Lịch sử Lớp 10',     'badge' => 'Cổ - Trung đại'],
                '11'     => ['label' => 'Lịch sử Lớp 11',     'badge' => 'Cận đại'],
                '12'     => ['label' => 'Lịch sử Lớp 12',     'badge' => 'Hiện đại'],
                'on-thi' => ['label' => 'Ôn thi THPT & ĐGNL', 'badge' => 'Luyện đề'],
            ];
            $qParam = $keyword !== '' ? '&q=' . urlencode($keyword) : '';
            ?>
            <?php foreach ($lopOptions as $key => $opt): ?>
                <?php
                $targetTab = ($key === 'on-thi') ? 'de-thi' : (($tab === 'de-thi' && $key !== 'on-thi') ? 'lo-trinh' : $tab);
                ?>
                <a href="<?= BASE_URL ?>/hoc-vien?lop=<?= e($key) ?>&amp;tab=<?= e($targetTab) ?><?= e($qParam) ?>"
                   class="class-chip <?= $lop === $key ? 'active' : '' ?>">
                    <span class="class-chip-label"><?= e($opt['label']) ?></span>
                    <span class="badge-pill class-chip-badge <?= $lop === $key ? 'badge-blue' : 'badge-muted' ?>" style="font-size:0.74rem;padding:3px 9px;">
                        <?= e($opt['badge']) ?>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Thanh tìm kiếm bài học (UC-HV-07 - GET thuần PHP trong iframe) -->
        <form method="get" action="<?= BASE_URL ?>/hoc-vien" class="search-bar">
            <input type="hidden" name="lop" value="<?= e($lop) ?>">
            <input type="hidden" name="tab" value="<?= $tab === 'lo-trinh' ? 'lo-trinh' : 'tat-ca' ?>">
            <input type="text" name="q" class="form-control search-input"
                   placeholder="Nhập tên bài học hoặc từ khóa lịch sử cần tìm (VD: Bạch Đằng, Điện Biên Phủ...)"
                   value="<?= e($keyword) ?>">
            <button type="submit" class="btn btn-primary-lg search-submit-btn" style="padding:10px 22px;font-size:0.95rem;">
                Tìm bài học
            </button>
            <?php if ($keyword !== '' || !empty($selected_lo_trinh)): ?>
                <a href="<?= BASE_URL ?>/hoc-vien?lop=<?= e($lop) ?>&amp;tab=<?= e($tab) ?>" class="btn btn-outline-sm search-clear-btn">
                    Xóa bộ lọc
                </a>
            <?php endif; ?>
        </form>
    </section>

    <!-- Chuyển 5 Tab bằng CSS Radio thuần (bấm chuyển tức thì, không reload) -->
    <div class="dash-tabs-container">
        <input type="radio" name="dash_tab" id="dash-tab-lo-trinh" class="dash-tab-radio" <?= $tab === 'lo-trinh' ? 'checked' : '' ?>>
        <input type="radio" name="dash_tab" id="dash-tab-tat-ca" class="dash-tab-radio" <?= $tab === 'tat-ca' ? 'checked' : '' ?>>
        <input type="radio" name="dash_tab" id="dash-tab-de-thi" class="dash-tab-radio" <?= $tab === 'de-thi' ? 'checked' : '' ?>>
        <input type="radio" name="dash_tab" id="dash-tab-nhom-hoc" class="dash-tab-radio" <?= $tab === 'nhom-hoc' ? 'checked' : '' ?>>
        <input type="radio" name="dash_tab" id="dash-tab-lich-su" class="dash-tab-radio" <?= $tab === 'lich-su' ? 'checked' : '' ?>>

        <nav class="tabs-nav" aria-label="Chuyển danh mục học tập">
            <label for="dash-tab-lo-trinh" class="tab-link tab-label-lo-trinh">
                Theo Lộ trình (<?= count($lo_trinh) ?>)
            </label>
            <label for="dash-tab-tat-ca" class="tab-link tab-label-tat-ca">
                Danh sách Bài học (<?= count($tat_ca_bai) ?>)
            </label>
            <label for="dash-tab-de-thi" class="tab-link tab-label-de-thi">
                Kho Đề trắc nghiệm (<?= count($danh_sach_de) ?>)
            </label>
            <label for="dash-tab-nhom-hoc" class="tab-link tab-label-nhom-hoc">
                Nhóm của tôi (<?= count($nhom_hoc ?? []) + count($nhom_giao_vien ?? []) ?>)
            </label>
            <label for="dash-tab-lich-su" class="tab-link tab-label-lich-su">
                Lịch sử làm bài (<?= count($lich_su) ?>)
            </label>
        </nav>

        <div class="dash-tab-panels">
            <!-- TAB 1: THEO LỘ TRÌNH -->
            <section class="roadmap-section dash-tab-panel dash-panel-lo-trinh">
                <?php if (!empty($selected_lo_trinh)): ?>
                    <div class="alert alert-info roadmap-filter-banner" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                        <span class="roadmap-filter-label">Đang xem riêng: <strong><?= e($selected_lo_trinh['TenLoTrinh']) ?></strong></span>
                        <a href="<?= BASE_URL ?>/hoc-vien?lop=<?= e($lop) ?>&amp;tab=lo-trinh" class="roadmap-filter-reset" style="text-decoration:underline;">← Xem tất cả lộ trình</a>
                    </div>
                <?php endif; ?>

                <?php if (empty($lo_trinh)): ?>
                    <div class="feature-card roadmap-empty" style="padding:32px;text-align:center;color:var(--text-muted);">
                        Chưa có lộ trình học nào phù hợp với bộ lọc hiện tại.
                    </div>
                <?php else: ?>
                    <div class="roadmap-list" style="display:flex;flex-direction:column;gap:24px;">
                        <?php foreach ($lo_trinh as $lt): ?>
                        <div class="feature-card roadmap-card" style="padding:24px;">
                            <div class="roadmap-card-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
                                <div class="roadmap-badges" style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                    <span class="badge-pill badge-blue roadmap-order-badge">Lộ trình #<?= (int)$lt['ThuTu'] ?></span>
                                    <?php if (!empty($lt['KhoiLop'])): ?>
                                        <span class="badge-pill badge-purple roadmap-grade-badge"><?= e(khoiLopLabel($lt['KhoiLop'])) ?></span>
                                    <?php endif; ?>
                                </div>
                                <span class="roadmap-lesson-count" style="font-size:0.85rem;color:var(--text-muted);font-weight:600;">
                                    <?= count($lt['danh_sach_bai']) ?> bài học
                                </span>
                            </div>
                            <h2 class="roadmap-title" style="font-size:1.3rem;font-weight:800;margin-bottom:8px;"><?= e($lt['TenLoTrinh']) ?></h2>
                            <p class="roadmap-desc" style="font-size:0.95rem;color:var(--text-secondary);margin-bottom:18px;"><?= e($lt['MoTa'] ?? '') ?></p>

                            <?php if (empty($lt['danh_sach_bai'])): ?>
                                <div class="roadmap-lessons-empty" style="padding:14px;border-radius:10px;background:var(--bg-subtle);color:var(--text-muted);font-size:0.9rem;">
                                    <?= $keyword !== '' ? 'Không có bài học nào trong lộ trình này khớp từ khóa tìm kiếm.' : 'Chưa có bài học nào trong lộ trình này.' ?>
                                </div>
                            <?php else: ?>
                                <div class="roadmap-lessons-list" style="background:var(--bg-subtle);border-radius:12px;padding:12px;border:1px solid var(--border-color);display:flex;flex-direction:column;gap:8px;">
                                    <?php foreach ($lt['danh_sach_bai'] as $bai): ?>
                                        <?php $daHoanThanh = in_array((int)$bai['MaBaiHoc'], $completed_ids, true); ?>
                                        <div class="roadmap-lesson-item" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;background:var(--bg-card);padding:12px 14px;border-radius:10px;border:1px solid var(--border-color);">
                                            <div class="roadmap-lesson-info" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                                                <div class="roadmap-lesson-text">
                                                    <div class="roadmap-lesson-title" style="font-weight:700;font-size:0.95rem;"><?= e($bai['TieuDe']) ?></div>
                                                    <div class="roadmap-lesson-meta" style="font-size:0.8rem;color:var(--text-muted);">
                                                        <?= (int)($bai['SoVideo'] ?? 0) ?> video &nbsp;·&nbsp; <?= (int)($bai['SoDeThi'] ?? 0) ?> đề kiểm tra
                                                    </div>
                                                </div>
                                                <?php if ($daHoanThanh): ?>
                                                    <span class="badge-pill badge-green roadmap-lesson-status" style="font-size:0.74rem;padding:3px 10px;">Đã hoàn thành</span>
                                                <?php endif; ?>
                                            </div>
                                            <a href="<?= BASE_URL ?>/hoc-vien/bai-hoc/<?= (int)$bai['MaBaiHoc'] ?>" class="pill-cta roadmap-lesson-cta">
                                                <?= (int)($bai['SoDeThi'] ?? 0) > 0 ? 'Vào học &amp; Thi →' : 'Vào học' ?>
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                        <?php foreach (($nhom_giao_vien ?? []) as $ngv): ?>
                            <div class="feature-card group-card" style="padding:24px;display:flex;flex-direction:column;justify-content:space-between;gap:14px;">
                                <div class="group-card-body">
                                    <div class="group-card-badges" style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;flex-wrap:wrap;">
                                        <span class="badge-pill badge-purple group-card-teacher">GV: <?= e($ngv['TenGiaoVien']) ?></span>
                                        <span class="badge-pill badge-blue group-card-code">Mã: <?= e($ngv['MaThamGia']) ?></span>
                                    </div>
                                    <h3 class="group-card-title" style="font-size:1.15rem;font-weight:800;margin-bottom:8px;"><?= e($ngv['TenNhom']) ?></h3>
                                    <?php if (!empty($ngv['MoTa'])): ?>
                                        <p class="group-card-desc" style="font-size:0.88rem;color:var(--text-secondary);margin-bottom:12px;">
                                            <?= e($ngv['MoTa']) ?>
                                        </p>
                                    <?php endif; ?>
                                    <div class="group-card-meta" style="font-size:0.85rem;color:var(--text-muted);">
                                        <?= (int)($ngv['SoBaiHocGan'] ?? 0) ?> bài học
                                        &nbsp;|&nbsp; <?= (int)($ngv['SoDeThiGan'] ?? 0) ?> đề kiểm tra
                                        &nbsp;|&nbsp; <?= (int)($ngv['SoThanhVien'] ?? 0) ?> học viên
                                    </div>
                                    <?php if (!empty($ngv['bai_hoc_gan'])): ?>
                                    <p style="margin-top:10px;">
                                        <?php foreach ($ngv['bai_hoc_gan'] as $bh): ?>
                                        <a class="badge-pill badge-blue" style="margin:2px;text-decoration:none;" href="<?= BASE_URL ?>/hoc-vien/bai-hoc/<?= (int)$bh['MaBaiHoc'] ?>"><?= e($bh['TieuDe']) ?></a>
                                        <?php endforeach; ?>
                                    </p>
                                    <?php endif; ?>
                                    <?php if (!empty($ngv['de_thi_gan'])): ?>
                                    <p style="margin-top:6px;">
                                        <?php foreach ($ngv['de_thi_gan'] as $de): ?>
                                        <a class="badge-pill badge-purple" style="margin:2px;text-decoration:none;" href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$de['MaDe'] ?>"><?= e($de['TenDe']) ?></a>
                                        <?php endforeach; ?>
                                    </p>
                                    <?php endif; ?>
                                </div>
                                <div class="group-card-footer" style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding-top:12px;border-top:1px solid var(--border-color);flex-wrap:wrap;">
                                    <span style="font-size:0.8rem;color:var(--text-muted);">
                                        Tham gia: <?= !empty($ngv['NgayThamGia']) ? date('d/m/Y', strtotime($ngv['NgayThamGia'])) : '—' ?>
                                    </span>
                                    <span class="badge-pill badge-green">Nhóm giáo viên</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- TAB 2: TẤT CẢ BÀI HỌC & TÌM KIẾM -->
            <section class="lessons-section dash-tab-panel dash-panel-tat-ca">
                <?php if (empty($tat_ca_bai)): ?>
                    <div class="feature-card lessons-empty" style="padding:32px;text-align:center;color:var(--text-muted);">
                        Không tìm thấy bài học phù hợp<?= $keyword !== '' ? ' với từ khóa "' . e($keyword) . '"' : '' ?>.
                    </div>
                <?php else: ?>
                    <div class="topics-grid-3">
                        <?php foreach ($tat_ca_bai as $bai): ?>
                            <?php $daHoanThanh = in_array((int)$bai['MaBaiHoc'], $completed_ids, true); ?>
                            <div class="topic-card" style="display:flex;flex-direction:column;justify-content:space-between;gap:14px;">
                                <div class="topic-card-body">
                                    <div class="topic-card-badges" style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;flex-wrap:wrap;">
                                        <span class="badge-pill badge-purple topic-card-order">Bài #<?= (int)$bai['ThuTu'] ?></span>
                                        <?php if (!empty($bai['KhoiLop'])): ?>
                                            <span class="badge-pill badge-blue topic-card-grade"><?= e(khoiLopLabel($bai['KhoiLop'])) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <h3 class="topic-card-title" style="font-size:1.08rem;font-weight:800;margin-bottom:8px;"><?= e($bai['TieuDe']) ?></h3>
                                    <p class="topic-card-desc" style="font-size:0.88rem;color:var(--text-secondary);margin-bottom:10px;">
                                        <?= e(mb_substr($bai['MoTa'] ?? '', 0, 110)) ?><?= mb_strlen($bai['MoTa'] ?? '') > 110 ? '…' : '' ?>
                                    </p>
                                    <div class="topic-card-meta" style="font-size:0.82rem;color:var(--text-muted);">
                                        <?= (int)($bai['SoVideo'] ?? 0) ?> video &nbsp;|&nbsp; <?= (int)($bai['SoDeThi'] ?? 0) ?> đề thi
                                    </div>
                                </div>
                                <div class="topic-card-footer" style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding-top:10px;border-top:1px solid var(--border-color);">
                                    <?php if ($daHoanThanh): ?>
                                        <span class="badge-pill badge-green topic-card-status" style="font-size:0.75rem;">Đã đạt</span>
                                    <?php else: ?>
                                        <span class="badge-pill badge-muted topic-card-status" style="font-size:0.75rem;">Chưa đạt</span>
                                    <?php endif; ?>
                                    <a href="<?= BASE_URL ?>/hoc-vien/bai-hoc/<?= (int)$bai['MaBaiHoc'] ?>" class="pill-cta topic-card-cta">
                                        <?= (int)($bai['SoDeThi'] ?? 0) > 0 ? 'Học bài →' : 'Vào học' ?>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- TAB 3: KHO ĐỀ TRẮC NGHIỆM / ÔN THI -->
            <section class="exams-section dash-tab-panel dash-panel-de-thi">
                <?php if (empty($danh_sach_de)): ?>
                    <div class="feature-card exams-empty" style="padding:32px;text-align:center;color:var(--text-muted);">
                        Chưa có đề thi trắc nghiệm nào trong mục này.
                    </div>
                <?php else: ?>
                    <div class="feature-grid-2 exams-grid">
                        <?php foreach ($danh_sach_de as $de): ?>
                            <?php $duCau = (int)($de['SoCauHienCo'] ?? 0) >= (int)($de['SoCauHoi'] ?? 1); ?>
                            <div class="feature-card exam-card" style="padding:24px;display:flex;flex-direction:column;justify-content:space-between;gap:14px;">
                                <div class="exam-card-body">
                                    <div class="exam-card-badges" style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;flex-wrap:wrap;">
                                        <span class="badge-pill exam-card-type <?= ($de['LoaiDe'] ?? '') === 'ThiThu' ? 'badge-amber' : 'badge-blue' ?>">
                                            <?= ($de['LoaiDe'] ?? '') === 'ThiThu' ? 'Thi thử' : 'Trắc nghiệm bài học' ?>
                                        </span>
                                        <?php if (!empty($de['KhoiLop'])): ?>
                                            <span class="badge-pill badge-purple exam-card-grade"><?= e(khoiLopLabel($de['KhoiLop'])) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <h3 class="exam-card-title" style="font-size:1.15rem;font-weight:800;margin-bottom:6px;"><?= e($de['TenDe']) ?></h3>
                                    <?php if (!empty($de['TenBaiHoc'])): ?>
                                        <div class="exam-card-lesson" style="font-size:0.86rem;color:var(--text-muted);margin-bottom:10px;">
                                            Thuộc bài: <strong><?= e($de['TenBaiHoc']) ?></strong>
                                        </div>
                                    <?php endif; ?>
                                    <div class="exam-card-meta" style="font-size:0.9rem;color:var(--text-secondary);">
                                        <?= (int)$de['SoCauHoi'] ?> câu (kho hiện có <?= (int)($de['SoCauHienCo'] ?? 0) ?>)
                                        &nbsp;|&nbsp; <?= (int)$de['ThoiGianGioiHan'] ?> phút
                                        &nbsp;|&nbsp; Đạt: <?= e((string)$de['DiemDat']) ?>/10
                                    </div>
                                </div>
                                <div class="exam-card-footer" style="display:flex;gap:10px;flex-wrap:wrap;">
                                    <?php if (!empty($de['MaBaiHoc'])): ?>
                                        <a href="<?= BASE_URL ?>/hoc-vien/bai-hoc/<?= (int)$de['MaBaiHoc'] ?>" class="btn btn-outline-sm exam-card-lesson-btn">
                                            Xem bài học
                                        </a>
                                    <?php endif; ?>
                                    <?php if ($duCau): ?>
                                        <a href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$de['MaDe'] ?>" class="btn btn-primary-lg exam-card-start-btn" style="padding:9px 18px;font-size:0.9rem;">
                                            Vào phòng thi →
                                        </a>
                                    <?php else: ?>
                                        <span class="badge-pill badge-red exam-card-warning">Kho câu hỏi chưa đủ (<?= (int)($de['SoCauHienCo'] ?? 0) ?>/<?= (int)$de['SoCauHoi'] ?>)</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- TAB 4: NHÓM HỌC TẬP CỦA GIÁO VIÊN -->
            <section class="groups-section dash-tab-panel dash-panel-nhom-hoc">
                <?php if (!empty($group_flash['message'])): ?>
                    <div class="alert <?= ($group_flash['type'] ?? '') === 'error' ? 'alert-error' : 'alert-success' ?> group-flash-alert">
                        <?= e($group_flash['message']) ?>
                    </div>
                <?php endif; ?>

                <div class="feature-card group-join-card" style="padding:20px;margin-bottom:24px;">
                    <div class="group-join-header" style="margin-bottom:12px;">
                        <h2 class="group-join-title" style="font-size:1.1rem;font-weight:800;margin-bottom:4px;">Tham gia nhóm học tập</h2>
                        <p class="group-join-desc" style="font-size:0.88rem;color:var(--text-secondary);">
                            Nhập mã nhóm do giáo viên cung cấp để học các bài giảng, video và đề kiểm tra của lớp.
                        </p>
                    </div>
                    <form method="post" action="<?= BASE_URL ?>/hoc-vien/nhom/tham-gia" class="search-bar group-join-form">
                        <input type="hidden" name="partial" value="1">
                        <input type="text"
                               name="ma_tham_gia"
                               class="form-control group-join-input"
                               placeholder="Nhập mã nhóm (VD: SU10A2)..."
                               maxlength="20"
                               required
                               style="text-transform:uppercase;">
                        <button type="submit" class="btn btn-primary-lg group-join-btn" style="padding:10px 22px;font-size:0.95rem;">
                            Tham gia nhóm
                        </button>
                    </form>
                </div>

                <?php if (empty($nhom_hoc) && empty($nhom_giao_vien)): ?>
                    <div class="feature-card groups-empty" style="padding:32px;text-align:center;color:var(--text-muted);">
                        Bạn chưa tham gia nhóm học tập nào. Hãy nhập mã nhóm từ giáo viên ở khung phía trên để bắt đầu.
                    </div>
                <?php else: ?>
                    <div class="feature-grid-2 groups-grid">
                        <?php foreach ($nhom_hoc as $nh): ?>
                            <div class="feature-card group-card" style="padding:24px;display:flex;flex-direction:column;justify-content:space-between;gap:14px;">
                                <div class="group-card-body">
                                    <div class="group-card-badges" style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;flex-wrap:wrap;">
                                        <span class="badge-pill badge-purple group-card-teacher">GV: <?= e($nh['TenGiaoVien']) ?></span>
                                        <span class="badge-pill badge-blue group-card-code">Mã: <?= e($nh['MaThamGia']) ?></span>
                                    </div>
                                    <h3 class="group-card-title" style="font-size:1.15rem;font-weight:800;margin-bottom:8px;"><?= e($nh['TenNhom']) ?></h3>
                                    <?php if (!empty($nh['MoTa'])): ?>
                                        <p class="group-card-desc" style="font-size:0.88rem;color:var(--text-secondary);margin-bottom:12px;">
                                            <?= e($nh['MoTa']) ?>
                                        </p>
                                    <?php endif; ?>
                                    <div class="group-card-meta" style="font-size:0.85rem;color:var(--text-muted);">
                                        <?= (int)($nh['SoBaiHoc'] ?? 0) ?> bài học
                                        &nbsp;|&nbsp; <?= (int)($nh['SoVideo'] ?? 0) ?> video
                                        &nbsp;|&nbsp; <?= (int)($nh['SoDeThi'] ?? 0) ?> đề kiểm tra
                                        &nbsp;|&nbsp; <?= (int)($nh['SoThanhVien'] ?? 0) ?> học viên
                                    </div>
                                </div>
                                <div class="group-card-footer" style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding-top:12px;border-top:1px solid var(--border-color);flex-wrap:wrap;">
                                    <span style="font-size:0.8rem;color:var(--text-muted);">
                                        Tham gia: <?= !empty($nh['NgayThamGia']) ? date('d/m/Y', strtotime($nh['NgayThamGia'])) : '—' ?>
                                    </span>
                                    <a href="<?= BASE_URL ?>/hoc-vien/nhom/<?= (int)$nh['MaNhom'] ?>" target="_top" class="btn btn-primary-lg group-card-cta" style="padding:9px 18px;font-size:0.9rem;">
                                        Vào học nhóm →
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- TAB 5: LỊCH SỬ LÀM BÀI (UC-HV-13) -->
            <section class="history-section dash-tab-panel dash-panel-lich-su">
                <?php if (empty($lich_su)): ?>
                    <div class="feature-card history-empty" style="padding:32px;text-align:center;color:var(--text-muted);">
                        <p class="history-empty-text" style="margin-bottom:12px;">Bạn chưa hoàn thành lượt làm bài nào.</p>
                        <a href="<?= BASE_URL ?>/hoc-vien?lop=on-thi&amp;tab=de-thi" class="btn btn-primary-lg history-empty-cta" style="font-size:0.9rem;padding:10px 20px;">
                            Chọn đề thi để bắt đầu →
                        </a>
                    </div>
                <?php else: ?>
                    <div class="feature-card table-wrap history-table-card" style="padding:0;">
                        <table class="data-table history-table">
                            <thead>
                                <tr>
                                    <th class="history-col-exam" style="text-align:left;">Đề thi</th>
                                    <th class="history-col-score" style="text-align:center;">Điểm</th>
                                    <th class="history-col-duration" style="text-align:center;">Thời gian làm</th>
                                    <th class="history-col-date" style="text-align:right;">Ngày nộp</th>
                                    <th class="history-col-actions" style="text-align:center;">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($lich_su as $ls): ?>
                                    <?php
                                    $diemDat = (float)($ls['DiemDat'] ?? 5.0);
                                    $dat     = (float)$ls['Diem'] >= $diemDat;
                                    ?>
                                    <tr class="history-row">
                                        <td class="history-exam-cell">
                                            <div class="history-exam-title" style="font-weight:700;"><?= e($ls['TenDe']) ?></div>
                                            <?php if (!empty($ls['LaLuotTotNhat'])): ?>
                                                <span class="badge-pill badge-amber history-best-badge" style="font-size:0.72rem;padding:2px 8px;margin-top:4px;">Lượt tốt nhất</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="history-score-cell" style="text-align:center;">
                                            <span class="history-score-value" style="font-weight:800;color:<?= $dat ? '#10B981' : '#EF4444' ?>;">
                                                <?= number_format((float)$ls['Diem'], 2) ?>/10
                                            </span>
                                        </td>
                                        <td class="history-duration-cell" style="text-align:center;font-size:0.9rem;">
                                            <?= e(formatDuration((int)($ls['ThoiGianLamBai'] ?? 0))) ?>
                                        </td>
                                        <td class="history-date-cell" style="text-align:right;font-size:0.85rem;color:var(--text-muted);">
                                            <?= !empty($ls['ThoiGianNopBai']) ? date('d/m/Y H:i', strtotime($ls['ThoiGianNopBai'])) : '—' ?>
                                        </td>
                                        <td class="history-actions-cell" style="text-align:center;white-space:nowrap;">
                                            <a href="<?= BASE_URL ?>/hoc-vien/ket-qua?luot=<?= (int)$ls['MaLuotLam'] ?>" class="history-detail-link" style="color:var(--primary-blue);font-weight:700;font-size:0.85rem;">
                                                Xem chi tiết
                                            </a>
                                            <?php if ((int)($ls['SoCauSai'] ?? 0) > 0): ?>
                                                &nbsp;|&nbsp;
                                                <a href="<?= BASE_URL ?>/hoc-vien/on-cau-sai/<?= (int)$ls['MaLuotLam'] ?>" class="history-wrong-link" style="color:#DC2626;font-weight:700;font-size:0.85rem;">
                                                    Ôn câu sai (<?= (int)$ls['SoCauSai'] ?>)
                                                </a>
                                            <?php endif; ?>
                                            &nbsp;|&nbsp;
                                            <a href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$ls['MaDe'] ?>" class="history-retry-link" style="color:var(--text-secondary);font-weight:600;font-size:0.85rem;">
                                                Làm lại
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>
