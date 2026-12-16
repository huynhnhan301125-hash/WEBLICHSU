<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main>
    <!-- 1. Trang chủ Hero -->
    <section class="hero-section" id="hero">
        <div class="container hero-grid">
            <!-- Cột Trái -->
            <div class="hero-content">
                <div class="exam-badges">
                    <span class="badge-pill badge-blue">THPT QUỐC GIA</span>
                    <span class="badge-pill badge-purple">ĐÁNH GIÁ NĂNG LỰC</span>
                </div>
                <h1 class="hero-title">
                    Nắm vững Lịch sử Việt Nam.
                </h1>
                <p class="hero-desc">
                    Sự kiện, nhân vật, video bài giảng, đề trắc nghiệm... với lời giải &amp; dẫn chứng sử liệu chi tiết. Chế độ phòng thi sát với cấu trúc đề thi thật.
                </p>
                <div class="hero-cta-group">
                    <a href="<?= BASE_URL ?>/hoc-vien" class="btn btn-primary-lg"><?= Auth::isLoggedIn() ? 'Vào học' : 'Bắt đầu học miễn phí →' ?></a>
                    <a href="#lo-trinh" class="btn btn-secondary-lg">Xem thử một lộ trình</a>
                </div>
                <?php if (!Auth::isLoggedIn()): ?>
                <div class="hero-note">
                    Đăng ký miễn phí, bắt đầu ngay với kho tư liệu Lịch sử phân kỳ trực quan.
                </div>
                <?php endif; ?>
            </div>

            <!-- Cột Phải: Linh vật Trâu Việt Nam -->
            <div class="hero-visual">
                <span class="floating-chip chip-top-left">Sự kiện</span>
                <span class="floating-chip chip-top-right">Nhân vật &amp; Thuật ngữ</span>
                <span class="floating-chip chip-mid-left">Video bài giảng</span>
                <span class="floating-chip chip-mid-right">Đọc hiểu sử liệu</span>

                <div class="mascot-frame">
                    <img src="<?= BASE_URL ?>/assets/img/TrauVN.png" alt="Linh vật Trâu Việt Nam Lịch sử">
                </div>

                <div class="floating-status-card">
                    <div class="floating-status-text">
                        <div class="floating-status-kicker" style="font-size:0.72rem;font-weight:800;color:#2563EB;letter-spacing:0.05em;">ĐANG LUYỆN</div>
                        <div class="floating-status-title" style="font-size:0.9rem;font-weight:700;">Chuyên đề 5 · Cách mạng Tháng Tám 1945</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Khối Số liệu thống kê -->
    <section id="so-lieu" class="section-block home-stats-section">
        <div class="container">
            <h2 class="section-heading-center">Học tập và tiến bộ hằng ngày.</h2>
            <div class="stats-grid home-stats-grid">
                <div class="stat-card home-stat-students">
                    <div class="stat-number" style="color:#2563EB;"><?= e($stats['hoc_vien'] ?? '5.460+') ?></div>
                    <div class="stat-label">Học viên</div>
                </div>
                <div class="stat-card stat-purple home-stat-questions">
                    <div class="stat-number" style="color:#7C3AED;"><?= e($stats['cau_hoi'] ?? '16.100+') ?></div>
                    <div class="stat-label">Câu hỏi trắc nghiệm</div>
                </div>
                <div class="stat-card stat-amber home-stat-lessons">
                    <div class="stat-number" style="color:#F59E0B;"><?= e($stats['bai_hoc'] ?? '48') ?></div>
                    <div class="stat-label">Bài học</div>
                </div>
                <div class="stat-card stat-cyan home-stat-exams">
                    <div class="stat-number" style="color:#06B6D4;"><?= e($stats['de_thi'] ?? '73') ?></div>
                    <div class="stat-label">Đề thi thử</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Chọn lớp học -->
    <section id="lop-hoc" class="section-block section-bg-subtle home-classes-section">
        <div class="container">
            <div class="section-title-bar home-classes-header" style="margin-bottom:28px;">
                <h2 class="section-title">Chọn lớp học phù hợp với bạn</h2>
            </div>
            <div class="stats-grid home-classes-grid" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));">
                <!-- Thẻ Lớp 10 -->
                <div class="feature-card home-class-card home-class-10" style="padding:24px;border-top:4px solid #2563EB;">
                    <div class="home-class-card-top" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                        <span class="badge-pill badge-blue home-class-badge">LỚP 10</span>
                    </div>
                    <h3 class="home-class-title" style="font-size:1.25rem;font-weight:800;margin-bottom:8px;">Lịch sử Cổ &amp; Trung đại</h3>
                    <p class="home-class-desc" style="font-size:0.92rem;color:var(--text-secondary);margin-bottom:18px;">
                        Khám phá các nền văn minh phương Đông, phương Tây và thời kỳ Dựng nước Văn Lang - Âu Lạc.
                    </p>
                    <a href="<?= BASE_URL ?>/hoc-vien?lop=10" class="pill-cta home-class-cta" style="display:inline-block;">Vào học Lớp 10 →</a>
                </div>

                <!-- Thẻ Lớp 11 -->
                <div class="feature-card home-class-card home-class-11" style="padding:24px;border-top:4px solid #7C3AED;">
                    <div class="home-class-card-top" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                        <span class="badge-pill badge-purple home-class-badge">LỚP 11</span>
                    </div>
                    <h3 class="home-class-title" style="font-size:1.25rem;font-weight:800;margin-bottom:8px;">Lịch sử Cận – Hiện đại</h3>
                    <p class="home-class-desc" style="font-size:0.92rem;color:var(--text-secondary);margin-bottom:18px;">
                        Cách mạng công nghiệp, Chiến tranh thế giới và các phong trào yêu nước chống thực dân Pháp.
                    </p>
                    <a href="<?= BASE_URL ?>/hoc-vien?lop=11" class="pill-cta home-class-cta" style="display:inline-block;">Vào học Lớp 11 →</a>
                </div>

                <!-- Thẻ Lớp 12 -->
                <div class="feature-card home-class-card home-class-12" style="padding:24px;border-top:4px solid #F59E0B;">
                    <div class="home-class-card-top" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                        <span class="badge-pill badge-amber home-class-badge">LỚP 12</span>
                    </div>
                    <h3 class="home-class-title" style="font-size:1.25rem;font-weight:800;margin-bottom:8px;">Lịch sử Việt Nam (1919–2000)</h3>
                    <p class="home-class-desc" style="font-size:0.92rem;color:var(--text-secondary);margin-bottom:18px;">
                        Trọng tâm kiến thức thi THPT: Hai cuộc kháng chiến chống Pháp, chống Mỹ và công cuộc Đổi mới.
                    </p>
                    <a href="<?= BASE_URL ?>/hoc-vien?lop=12" class="pill-cta home-class-cta" style="display:inline-block;">Vào học Lớp 12 →</a>
                </div>

                <!-- Thẻ Luyện Thi -->
                <div class="feature-card home-class-card home-class-exam" style="padding:24px;border-top:4px solid #10B981;">
                    <div class="home-class-card-top" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                        <span class="badge-pill badge-green home-class-badge">ÔN THI</span>
                    </div>
                    <h3 class="home-class-title" style="font-size:1.25rem;font-weight:800;margin-bottom:8px;">Luyện Thi THPT &amp; ĐGNL</h3>
                    <p class="home-class-desc" style="font-size:0.92rem;color:var(--text-secondary);margin-bottom:18px;">
                        Bộ đề thi chuẩn cấu trúc mới, giới hạn thời gian thực tế, kèm phân tích dẫn chứng chi tiết.
                    </p>
                    <a href="<?= BASE_URL ?>/hoc-vien?lop=on-thi" class="pill-cta home-class-cta" style="display:inline-block;">Vào luyện đề thi →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Lộ trình học tập -->
    <section id="lo-trinh" class="section-block home-roadmap-section">
        <div class="container">
            <div class="section-title-bar home-roadmap-header" style="margin-bottom:28px;">
                <h2 class="section-title">Lộ trình học Lịch Sử theo thời kỳ</h2>
                <a href="<?= BASE_URL ?>/hoc-vien" class="pill-cta home-roadmap-all-link">Xem toàn bộ lộ trình →</a>
            </div>
            <?php if (empty($lo_trinh)): ?>
                <div class="feature-card home-roadmap-empty" style="padding:24px;text-align:center;color:var(--text-muted);">
                    Hệ thống đang cập nhật lộ trình học tập. Vui lòng quay lại sau!
                </div>
            <?php else: ?>
                <?php $badgeStyles = ['badge-blue', 'badge-purple', 'badge-amber']; ?>
                <div class="stats-grid home-roadmap-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));">
                    <?php foreach ($lo_trinh as $idx => $lt): ?>
                    <div class="feature-card home-roadmap-card" style="padding:24px;display:flex;flex-direction:column;justify-content:space-between;">
                        <div class="home-roadmap-card-body">
                            <div class="home-roadmap-card-top" style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px;flex-wrap:wrap;">
                                <span class="badge-pill home-roadmap-badge <?= $badgeStyles[$idx % 3] ?>">LỘ TRÌNH <?= (int)($lt['ThuTu'] ?? ($idx + 1)) ?></span>
                                <span class="home-roadmap-meta" style="font-size:0.82rem;color:var(--text-muted);font-weight:600;">
                                    <?php if (!empty($lt['KhoiLop'])): ?>
                                        <?= e(khoiLopLabel($lt['KhoiLop'])) ?> ·
                                    <?php endif; ?>
                                    <?= (int)($lt['SoBaiHoc'] ?? 0) ?> bài học
                                </span>
                            </div>
                            <h3 class="home-roadmap-title" style="font-size:1.15rem;font-weight:800;margin-bottom:8px;"><?= e($lt['TenLoTrinh']) ?></h3>
                            <p class="home-roadmap-desc" style="font-size:0.92rem;color:var(--text-secondary);margin-bottom:16px;">
                                <?= e($lt['MoTa'] ?? 'Lộ trình hệ thống kiến thức Lịch sử trọng tâm theo chủ đề.') ?>
                            </p>
                        </div>
                        <div class="home-roadmap-card-footer">
                            <a href="<?= BASE_URL ?>/hoc-vien?lotrinh=<?= (int)$lt['MaLoTrinh'] ?>" class="btn btn-outline-sm home-roadmap-cta">
                                Vào lộ trình này →
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- 4. Tài liệu sử liệu -->
    <section id="tai-lieu" class="section-block section-bg-subtle home-doc-section">
        <div class="container">
            <div class="section-title-bar home-doc-header">
                <h2 class="section-title">Nắm vững Nhân vật, Thuật ngữ và Sự kiện nền tảng</h2>
            </div>
            <div class="feature-grid-2 home-doc-grid">
                <!-- Thẻ 1: Nhân vật & Thuật ngữ -->
                <article class="feature-card home-doc-card">
                    <div class="feature-card-header home-doc-card-header">
                        <span class="home-doc-tag" style="background:#FCE7F3;color:#EC4899;padding:8px 12px;border-radius:12px;font-weight:800;">Nhân vật &amp; Thuật ngữ</span>
                        <a href="<?= BASE_URL ?>/hoc-vien?tab=tat-ca" class="pill-cta home-doc-cta">Vào học bài giảng →</a>
                    </div>
                    <div class="feature-card-body home-doc-card-body">
                        <div class="home-doc-kicker" style="font-size:0.78rem;font-weight:700;color:#EC4899;text-transform:uppercase;">Tóm tắt nhanh</div>
                        <h3 class="home-doc-title" style="font-size:1.5rem;font-weight:800;margin:4px 0;">Chiếu dời đô (Thiên đô chiếu)</h3>
                        <div class="home-doc-meta" style="font-size:0.9rem;color:var(--text-muted);margin-bottom:12px;">[Năm 1010 · Vua Lý Thái Tổ] · Thuyết minh</div>
                        <p class="home-doc-summary" style="font-weight:600;margin-bottom:14px;">Văn kiện chính trị quyết định dời kinh đô từ Hoa Lư (Ninh Bình) về thành Đại La (đổi tên là Thăng Long).</p>
                        <div class="reasoning-box home-doc-quote-box" style="border-left-color:#EC4899;">
                            <div class="home-doc-quote-label" style="font-size:0.78rem;font-weight:800;color:#EC4899;">TRÍCH DẪN GHI NHỚ NHANH</div>
                            <p class="home-doc-quote-text" style="font-style:italic;margin:6px 0;">"Thành Đại La ở vào nơi trung tâm trời đất, được cái thế rồng cuộn hổ ngồi..."</p>
                            <div class="home-doc-quote-tip" style="font-size:0.85rem;margin-top:8px;"><strong>Mẹo nhớ:</strong> Năm <strong>1010</strong> = Mở đầu kỷ nguyên văn hiến Thăng Long dưới triều Lý.</div>
                        </div>
                    </div>
                </article>

                <!-- Thẻ 2: Sự kiện & Mốc thời gian -->
                <article class="feature-card home-event-card">
                    <div class="feature-card-header home-event-card-header">
                        <span class="home-event-tag" style="background:#EEF2FF;color:#6366F1;padding:8px 12px;border-radius:12px;font-weight:800;">Sự kiện &amp; Mốc thời gian</span>
                        <a href="<?= BASE_URL ?>/hoc-vien?tab=tat-ca" class="pill-cta home-event-cta">Vào luyện bài tập →</a>
                    </div>
                    <div class="feature-card-body home-event-card-body">
                        <div class="home-event-kicker" style="font-size:0.78rem;font-weight:700;color:#6366F1;text-transform:uppercase;">Câu hỏi minh họa</div>
                        <p class="home-event-question" style="font-weight:700;margin:8px 0 12px;">Thắng lợi quân sự nào của quân dân Việt Nam đã giáng đòn quyết định, buộc thực dân Pháp phải ký Hiệp định Genève năm 1954?</p>
                        <div class="quiz-options-group">
                            <div class="quiz-option">A. Chiến dịch Việt Bắc thu - đông (1947)</div>
                            <div class="quiz-option correct">B. Chiến dịch Điện Biên Phủ (1954)</div>
                            <div class="quiz-option">C. Chiến dịch Biên giới thu - đông (1950)</div>
                            <div class="quiz-option">D. Cuộc Tiến công chiến lược Đông - Xuân 1953–1954</div>
                        </div>
                        <div class="home-event-answer" style="font-size:0.88rem;font-weight:700;color:#10B981;margin:8px 0;">Đáp án chính xác: B</div>
                        <div class="reasoning-box home-event-reasoning">
                            <div class="home-event-reasoning-title" style="font-size:0.78rem;font-weight:800;color:#6366F1;margin-bottom:6px;">CÁCH SUY LUẬN 3 BƯỚC</div>
                            <div class="home-event-reasoning-step" style="font-size:0.86rem;"><strong>1. Xác định mốc thời gian:</strong> Hiệp định Genève được ký tháng 7/1954.</div>
                            <div class="home-event-reasoning-step" style="font-size:0.86rem;"><strong>2. Phân tích tính chất:</strong> "Thắng lợi quân sự quyết định" đập tan Kế hoạch Navarre.</div>
                            <div class="home-event-reasoning-step" style="font-size:0.86rem;"><strong>3. Kết luận:</strong> Chọn <strong>B — Chiến dịch Điện Biên Phủ (7/5/1954)</strong>.</div>
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- 5. Thi trắc nghiệm -->
    <?php
    $examListUrl = BASE_URL . '/hoc-vien?lop=on-thi';
    $examStartUrl = $examListUrl;
    if (!empty($featured_de)) {
        $examStartUrl = !empty($featured_de['MaBaiHoc'])
            ? BASE_URL . '/hoc-vien/bai-hoc/' . (int)$featured_de['MaBaiHoc']
            : BASE_URL . '/hoc-vien/phong-thi/' . (int)$featured_de['MaDe'];
    }
    ?>
    <section id="thi-thu" class="section-block home-exam-section">
        <div class="container">
            <div class="section-title-bar home-exam-header">
                <h2 class="section-title">Luyện tập và Thi thử theo format phòng thi online</h2>
                <a href="<?= $examListUrl ?>" class="btn home-exam-bank-btn" style="background:#F59E0B;color:#FFF;padding:10px 20px;">Vào kho đề thi →</a>
            </div>
            <div class="exam-mockup-card home-exam-mockup">
                <div class="exam-topbar home-exam-topbar">
                    <div class="home-exam-title-wrap">
                        <strong class="home-exam-title"><?= e($featured_de['TenDe'] ?? 'Đọc hiểu Tư liệu Lịch sử · Đề Minh Họa THPT') ?></strong>
                    </div>
                    <div class="home-exam-counter">Câu 1 / <?= (int)($featured_de['SoCauHoi'] ?? 40) ?></div>
                    <div class="home-exam-actions" style="display:flex;align-items:center;gap:12px;">
                        <span class="home-exam-duration"><strong>Thời gian: <?= (int)($featured_de['ThoiGianGioiHan'] ?? 15) ?> phút</strong></span>
                        <a href="<?= $examStartUrl ?>" class="btn home-exam-start-btn" style="background:#F59E0B;color:#0F172A;padding:6px 16px;font-size:0.85rem;font-weight:800;">Bắt đầu thi</a>
                    </div>
                </div>
                <div class="exam-body-grid home-exam-body">
                    <div class="home-exam-passage" style="background:var(--bg-subtle);padding:20px;border-radius:14px;border:1px solid var(--border-color);">
                        <div class="home-exam-passage-label" style="font-size:0.8rem;font-weight:700;color:var(--text-muted);margin-bottom:8px;">TƯ LIỆU PHÂN TÍCH CÂU 1</div>
                        <p class="home-exam-passage-text" style="font-weight:600;">"Chiến thắng Bạch Đằng năm 938 của Ngô Quyền đã chấm dứt hoàn toàn hơn 1.000 năm Bắc thuộc, mở ra thời kỳ độc lập tự chủ lâu dài cho dân tộc Việt Nam."</p>
                    </div>
                    <div class="home-exam-question-wrap">
                        <div class="home-exam-question-text" style="font-weight:700;margin-bottom:10px;">Chọn nhận định đúng nhất về ý nghĩa lịch sử của Chiến thắng Bạch Đằng (938):</div>
                        <div class="quiz-options-group">
                            <div class="quiz-option">A. Mở đầu thời kỳ đấu tranh giành quyền tự chủ thời Bắc thuộc</div>
                            <div class="quiz-option correct">B. Chấm dứt vĩnh viễn ách đô hộ phong kiến phương Bắc, mở ra kỷ nguyên độc lập</div>
                            <div class="quiz-option">C. Đánh bại hoàn toàn âm mưu xâm lược của đế chế Mông - Nguyên</div>
                            <div class="quiz-option">D. Thống nhất đất nước sau loạn 12 sứ quân</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Hướng dẫn ôn tập -->
    <section id="huong-dan" class="section-block section-bg-subtle home-guide-section">
        <div class="container">
            <div class="section-title-bar home-guide-header" style="margin-bottom:28px;">
                <h2 class="section-title">Quy trình học và Ôn thi 4 bước hiệu quả</h2>
            </div>
            <div class="stats-grid home-guide-grid">
                <div class="feature-card home-guide-step" style="padding:24px;">
                    <div class="home-guide-step-icon" style="font-size:0.85rem;font-weight:800;color:var(--primary-blue);text-transform:uppercase;margin-bottom:8px;">Bước 1</div>
                    <h3 class="home-guide-step-title" style="font-size:1.15rem;font-weight:800;margin-bottom:6px;">Chọn Lộ trình</h3>
                    <p class="home-guide-step-desc" style="font-size:0.9rem;color:var(--text-secondary);">Chọn lớp học hoặc chủ đề thời kỳ lịch sử bạn đang cần củng cố kiến thức.</p>
                </div>
                <div class="feature-card home-guide-step" style="padding:24px;">
                    <div class="home-guide-step-icon" style="font-size:0.85rem;font-weight:800;color:var(--primary-blue);text-transform:uppercase;margin-bottom:8px;">Bước 2</div>
                    <h3 class="home-guide-step-title" style="font-size:1.15rem;font-weight:800;margin-bottom:6px;">Xem Video bài giảng</h3>
                    <p class="home-guide-step-desc" style="font-size:0.9rem;color:var(--text-secondary);">Theo dõi các video bài giảng súc tích giúp ghi nhớ nhanh các mốc sự kiện chính.</p>
                </div>
                <div class="feature-card home-guide-step" style="padding:24px;">
                    <div class="home-guide-step-icon" style="font-size:0.85rem;font-weight:800;color:var(--primary-blue);text-transform:uppercase;margin-bottom:8px;">Bước 3</div>
                    <h3 class="home-guide-step-title" style="font-size:1.15rem;font-weight:800;margin-bottom:6px;">Luyện trắc nghiệm</h3>
                    <p class="home-guide-step-desc" style="font-size:0.9rem;color:var(--text-secondary);">Làm bài trắc nghiệm tính giờ theo chuẩn cấu trúc đề thi để rèn phản xạ tư duy.</p>
                </div>
                <div class="feature-card home-guide-step" style="padding:24px;">
                    <div class="home-guide-step-icon" style="font-size:0.85rem;font-weight:800;color:var(--primary-blue);text-transform:uppercase;margin-bottom:8px;">Bước 4</div>
                    <h3 class="home-guide-step-title" style="font-size:1.15rem;font-weight:800;margin-bottom:6px;">Xem Kết quả &amp; BXH</h3>
                    <p class="home-guide-step-desc" style="font-size:0.9rem;color:var(--text-secondary);">Nhận kết quả và lời giải tức thì, lưu tiến độ và thi đua trên bảng xếp hạng.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. BANNER CTA CUỐI TRANG -->
    <section class="section-block home-cta-section">
        <div class="container">
            <div class="cta-banner">
                <div class="home-cta-content">
                    <span class="badge-pill badge-blue home-cta-badge" style="margin-bottom:12px;">BẮT ĐẦU NGAY</span>
                    <h2 class="home-cta-title" style="font-size:2rem;font-weight:800;margin-bottom:10px;">Hiểu cội nguồn, vươn biển lớn.</h2>
                    <p class="home-cta-desc" style="color:var(--text-secondary);margin-bottom:20px;">Lộ trình phân kỳ rõ ràng, mạch lạc, đa dạng video bài giảng <br>và đề trắc nghiệm giúp bạn nhớ lâu từng sự kiện.</p>
                    <?php if (Auth::isLoggedIn()): ?>
                    <a href="<?= BASE_URL ?>/hoc-vien" class="btn btn-primary-lg home-cta-btn">Vào học</a>
                    <?php else: ?>
                    <a href="<?= BASE_URL ?>/dang-ky" class="btn btn-primary-lg home-cta-btn">Bắt đầu học miễn phí →</a>
                    <?php endif; ?>
                </div>
                <div class="mascot-frame home-cta-mascot" style="width:180px;height:180px;flex-shrink:0;">
                    <img src="<?= BASE_URL ?>/assets/img/TrauVN.png" alt="Trâu Việt Nam Lịch sử">
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
