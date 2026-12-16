<?php
/**
 * Phần đầu trang (Navbar) dùng chung cho toàn bộ website.
 */
$isHomePage  = $isHomePage ?? false;
$pageTitle   = $pageTitle  ?? 'Sử Việt — Luyện thi Lịch Sử THPT & ĐGNL online miễn phí';
$currentUser = Auth::getCurrentUser();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=20261216g">
    <?= $extraHead ?? '' ?>
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="<?= BASE_URL ?>/" class="brand-logo">
                <span class="logo-icon">QN</span>
                <span class="logo-text">Sử Việt</span>
            </a>

            <?php if ($isHomePage): ?>
            <nav class="pill-nav" aria-label="Điều hướng trang chủ">
                <a href="#hero" class="pill-link">Trang chủ</a>
                <a href="#lop-hoc" class="pill-link">Chọn lớp học</a>
                <a href="#lo-trinh" class="pill-link">Lộ trình</a>
                <a href="#tai-lieu" class="pill-link">Tài liệu</a>
                <a href="#thi-thu" class="pill-link">Thi trắc nghiệm</a>
                <a href="#huong-dan" class="pill-link">Hướng dẫn</a>
            </nav>
            <?php else: ?>
            <nav class="pill-nav subpage-nav" aria-label="Điều hướng trang con">
                <a href="<?= BASE_URL ?>/" class="pill-link">← Trang chủ</a>
                <?php if ($currentUser): ?>
                <a href="<?= BASE_URL ?>/hoc-vien" class="pill-link">Học tập</a>
                <a href="<?= BASE_URL ?>/hoc-vien/bang-xep-hang" class="pill-link">Bảng xếp hạng</a>
                <?php if ($currentUser['vai_tro'] === 'hocvien'): ?>
                <a href="<?= BASE_URL ?>/hoc-vien/tham-gia-nhom" class="pill-link">Tham gia nhóm</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/hoc-vien/ho-so" class="pill-link">Hồ sơ</a>
                <?php if ($currentUser['vai_tro'] === 'giaovien'): ?>
                <a href="<?= BASE_URL ?>/giao-vien" class="pill-link">Nhóm của tôi</a>
                <?php endif; ?>
                <?php if ($currentUser['vai_tro'] === 'admin'): ?>
                <a href="<?= BASE_URL ?>/giao-vien" class="pill-link">Nhóm học tập</a>
                <a href="<?= BASE_URL ?>/admin" class="pill-link">Quản trị</a>
                <?php endif; ?>
                <?php endif; ?>
            </nav>
            <?php endif; ?>

            <!-- Header actions -->
            <div class="header-actions">
                <?php if ($currentUser): ?>
                    <?php if ($isHomePage && $currentUser['vai_tro'] === 'admin'): ?>
                    <a href="<?= BASE_URL ?>/admin" class="btn btn-outline-sm"
                       style="background:var(--primary-blue);border-color:var(--primary-blue);color:#fff;">Quản trị</a>
                    <?php endif; ?>
                    <a href="<?= BASE_URL ?>/hoc-vien/ho-so"
                       class="btn btn-outline-sm header-profile-btn"
                       title="Xem hồ sơ cá nhân">
                        <span class="header-profile-name"><?= e($currentUser['ho_ten']) ?></span>
                    </a>
                    <a href="<?= BASE_URL ?>/dang-xuat" class="btn btn-outline-sm header-logout-btn">Đăng xuất</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/dang-nhap" class="btn btn-outline-sm">Đăng nhập</a>
                    <a href="<?= BASE_URL ?>/dang-ky" class="btn btn-gradient-sm">Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>
    </header>
