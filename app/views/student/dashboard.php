<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block student-dashboard-page">
    <div class="container">
        <!-- Đầu trang Dashboard -->
        <div class="dashboard-header" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
            <div class="dashboard-header-info">
                <h1 class="dashboard-title" style="font-size:1.8rem;font-weight:800;margin-bottom:4px;">Chào mừng, <?= e($user['ho_ten']) ?>!</h1>
                <p class="dashboard-subtitle" style="color:var(--text-secondary);">Chọn lớp học, theo dõi lộ trình, xem video bài giảng và luyện thi trắc nghiệm.</p>
            </div>
            <div class="dashboard-header-actions" style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="<?= BASE_URL ?>/hoc-vien/bang-xep-hang" class="btn btn-outline-sm dashboard-bxh-btn">Bảng xếp hạng</a>
                <a href="<?= BASE_URL ?>/hoc-vien?lop=on-thi&tab=de-thi" class="btn btn-primary-lg dashboard-exam-bank-btn" style="font-size:0.9rem;padding:10px 20px;">
                    Kho đề thi thử
                </a>
            </div>
        </div>

        <!-- Khối Thống kê tiến độ học tập (UC-HV-15) -->
        <section class="stats-grid dashboard-stats" style="margin-bottom:28px;">
            <div class="stat-card stat-card-progress" style="text-align:left;padding:20px;">
                <div class="stat-card-kicker" style="font-size:0.85rem;color:var(--text-muted);font-weight:700;">TIẾN ĐỘ HOÀN THÀNH</div>
                <div class="stat-number" style="color:var(--primary-blue);font-size:1.9rem;"><?= (int)$thong_ke['tien_do_pct'] ?>%</div>
                <div class="progress-track" style="margin-top:8px;">
                    <div class="progress-fill" style="width:<?= (int)$thong_ke['tien_do_pct'] ?>%;"></div>
                </div>
            </div>
            <div class="stat-card stat-purple stat-card-completed" style="text-align:left;padding:20px;">
                <div class="stat-card-kicker" style="font-size:0.85rem;color:var(--text-muted);font-weight:700;">BÀI HỌC ĐÃ ĐẠT</div>
                <div class="stat-number" style="color:#7C3AED;font-size:1.9rem;">
                    <?= (int)$thong_ke['so_bai_hoan_thanh'] ?> / <?= (int)$thong_ke['so_bai_tong'] ?>
                </div>
                <div class="stat-label" style="font-size:0.85rem;">Bài có ít nhất 1 lượt đạt điểm</div>
            </div>
            <div class="stat-card stat-amber stat-card-average" style="text-align:left;padding:20px;">
                <div class="stat-card-kicker" style="font-size:0.85rem;color:var(--text-muted);font-weight:700;">ĐIỂM TRUNG BÌNH</div>
                <div class="stat-number" style="color:#F59E0B;font-size:1.9rem;">
                    <?= $thong_ke['diem_trung_binh'] !== null ? number_format((float)$thong_ke['diem_trung_binh'], 2) . '/10' : '—' ?>
                </div>
                <div class="stat-label" style="font-size:0.85rem;">Tính trên các lượt đã nộp</div>
            </div>
            <div class="stat-card stat-cyan stat-card-attempts" style="text-align:left;padding:20px;">
                <div class="stat-card-kicker" style="font-size:0.85rem;color:var(--text-muted);font-weight:700;">SỐ LƯỢT ĐÃ THI</div>
                <div class="stat-number" style="color:#06B6D4;font-size:1.9rem;"><?= (int)$thong_ke['tong_luot_thi'] ?></div>
                <div class="stat-label" style="font-size:0.85rem;">Lượt làm bài hoàn tất</div>
            </div>
        </section>

        <!-- Bộ lọc Chọn lớp (Luồng: Chọn lớp -> Lộ trình / Bài học) -->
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
                ?>
                <?php foreach ($lopOptions as $key => $opt): ?>
                    <?php
                    $targetTab = ($key === 'on-thi') ? 'de-thi' : (($tab === 'de-thi' && $key !== 'on-thi') ? 'lo-trinh' : $tab);
                    ?>
                    <a href="<?= BASE_URL ?>/hoc-vien?lop=<?= e($key) ?>&tab=<?= e($targetTab) ?>"
                       class="class-chip <?= $lop === $key ? 'active' : '' ?>">
                        <span class="class-chip-label"><?= e($opt['label']) ?></span>
                        <span class="badge-pill class-chip-badge <?= $lop === $key ? 'badge-blue' : 'badge-muted' ?>" style="font-size:0.74rem;padding:3px 9px;">
                            <?= e($opt['badge']) ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Thanh tìm kiếm bài học (UC-HV-07 - 100% GET thuần PHP) -->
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
                    <a href="<?= BASE_URL ?>/hoc-vien?lop=<?= e($lop) ?>&tab=<?= e($tab) ?>" class="btn btn-outline-sm search-clear-btn">
                        Xóa bộ lọc
                    </a>
                <?php endif; ?>
            </form>
        </section>

        <!-- Thanh Tab điều hướng thuần PHP -->
        <nav class="tabs-nav" aria-label="Chuyển danh mục học tập">
            <?php $qParam = $keyword !== '' ? '&q=' . urlencode($keyword) : ''; ?>
            <a href="<?= BASE_URL ?>/hoc-vien?lop=<?= e($lop) ?>&tab=lo-trinh<?= $qParam ?>"
               class="tab-link <?= $tab === 'lo-trinh' ? 'active' : '' ?>">
                Theo Lộ trình (<?= count($lo_trinh) ?>)
            </a>
            <a href="<?= BASE_URL ?>/hoc-vien?lop=<?= e($lop) ?>&tab=tat-ca<?= $qParam ?>"
               class="tab-link <?= $tab === 'tat-ca' ? 'active' : '' ?>">
                Danh sách Bài học (<?= count($tat_ca_bai) ?>)
            </a>
            <a href="<?= BASE_URL ?>/hoc-vien?lop=<?= e($lop) ?>&tab=de-thi"
               class="tab-link <?= $tab === 'de-thi' ? 'active' : '' ?>">
                Kho Đề trắc nghiệm (<?= count($danh_sach_de) ?>)
            </a>
            <a href="<?= BASE_URL ?>/hoc-vien?lop=<?= e($lop) ?>&tab=lich-su"
               class="tab-link <?= $tab === 'lich-su' ? 'active' : '' ?>">
                Lịch sử làm bài (<?= count($lich_su) ?>)
            </a>
        </nav>

        <!-- TAB 1: THEO LỘ TRÌNH -->
        <?php if ($tab === 'lo-trinh'): ?>
            <section class="roadmap-section">
                <?php if (!empty($selected_lo_trinh)): ?>
                    <div class="alert alert-info roadmap-filter-banner" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                        <span class="roadmap-filter-label">Đang xem riêng: <strong><?= e($selected_lo_trinh['TenLoTrinh']) ?></strong></span>
                        <a href="<?= BASE_URL ?>/hoc-vien?lop=<?= e($lop) ?>&tab=lo-trinh" class="roadmap-filter-reset" style="text-decoration:underline;">← Xem tất cả lộ trình</a>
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
                                                Vào học &amp; Thi →
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

        <!-- TAB 2: TẤT CẢ BÀI HỌC & TÌM KIẾM -->
        <?php elseif ($tab === 'tat-ca'): ?>
            <section class="lessons-section">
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
                                        Học bài →
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

        <!-- TAB 3: KHO ĐỀ TRẮC NGHIỆM / ÔN THI -->
        <?php elseif ($tab === 'de-thi'): ?>
            <section class="exams-section">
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

        <!-- TAB 4: LỊCH SỬ LÀM BÀI (UC-HV-13) -->
        <?php else: ?>
            <section class="history-section">
                <?php if (empty($lich_su)): ?>
                    <div class="feature-card history-empty" style="padding:32px;text-align:center;color:var(--text-muted);">
                        <p class="history-empty-text" style="margin-bottom:12px;">Bạn chưa hoàn thành lượt làm bài nào.</p>
                        <a href="<?= BASE_URL ?>/hoc-vien?lop=on-thi&tab=de-thi" class="btn btn-primary-lg history-empty-cta" style="font-size:0.9rem;padding:10px 20px;">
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
        <?php endif; ?>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
