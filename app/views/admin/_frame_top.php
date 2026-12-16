<?php
/**
 * Khung quản trị dùng chung: thanh trên + thanh điều hướng bên trái (sidebar)
 * theo khung mẫu, màu sắc đồng nhất với giao diện học viên (nền sáng,
 * xanh dương thương hiệu --primary-blue, gradient xanh–tím của Sử Việt).
 */
$activeAdminTab = $activeAdminTab ?? 'tong-quan';
$sectionTitle   = $sectionTitle ?? 'Quản trị hệ thống';
$pageTitle      = $pageTitle ?? 'Quản trị — Sử Việt';
$currentUser    = Auth::getCurrentUser();
// Không còn dùng iframe: các link/form trong trang con không cần hậu tố partial
$partialQuery = '';
$partialAmp   = '';
$isPartial    = false;

$adminMenu = [
    'tong-quan'    => ['label' => 'Tổng quan',              'url' => BASE_URL . '/admin'],
    'lo-trinh'     => ['label' => 'Lộ trình',     'url' => BASE_URL . '/admin/lo-trinh'],
    'bai-hoc'      => ['label' => 'Bài học',      'url' => BASE_URL . '/admin/bai-hoc'],
    'de-thi'       => ['label' => 'Đề trắc nghiệm', 'url' => BASE_URL . '/admin/de-thi'],
    'nhap-cau-hoi' => ['label' => 'Nhập câu hỏi SQL',       'url' => BASE_URL . '/admin/nhap-cau-hoi'],
    'tai-khoan'    => ['label' => 'Tài khoản',    'url' => BASE_URL . '/admin/tai-khoan'],
    'nhom-hoc-tap' => ['label' => 'Nhóm học tập',           'url' => BASE_URL . '/admin/nhom-hoc-tap'],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=20261216f">
</head>
<body class="admin-shell-body">
    <!-- Thanh trên -->
    <header class="admin-topbar">
        <a href="<?= BASE_URL ?>/admin" class="admin-topbar-brand">
            <span class="logo-icon">QN</span>
            <span>ADMIN — Sử Việt</span>
        </a>
        <div class="admin-topbar-actions">
            <?php if ($currentUser): ?>
            <span class="admin-topbar-user"><?= e($currentUser['ho_ten']) ?></span>
            <a href="<?= BASE_URL ?>/dang-xuat" class="btn btn-outline-sm">Đăng xuất</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="admin-layout">
        <!-- Thanh điều hướng bên trái -->
        <aside class="admin-sidebar">
            <nav aria-label="Điều hướng quản trị">
                <?php foreach ($adminMenu as $tabKey => $item): ?>
                <a href="<?= e($item['url']) ?>"
                   class="admin-side-link <?= $activeAdminTab === $tabKey ? 'active' : '' ?>">
                    <?= e($item['label']) ?>
                </a>
                <?php endforeach; ?>
                <div class="admin-side-divider"></div>
                <div class="admin-side-heading">Xem trang web</div>
                <a href="<?= BASE_URL ?>/giao-vien" class="admin-side-link">Khu vực Giáo viên</a>
                <a href="<?= BASE_URL ?>/hoc-vien" class="admin-side-link">Trang học viên</a>
                <a href="<?= BASE_URL ?>/" class="admin-side-link">Trang chủ</a>
            </nav>
        </aside>

        <!-- Nội dung chính -->
        <main class="admin-content">
            <h1 class="admin-content-title"><?= e($sectionTitle) ?></h1>
