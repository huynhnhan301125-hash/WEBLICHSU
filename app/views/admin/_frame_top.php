<?php
/**
 * Khung đầu dùng chung cho các trang quản trị con (hỗ trợ cả trang độc lập lẫn nhúng trong iframe adminFrame).
 */
$isPartial      = !empty($isPartial);
$activeAdminTab = $activeAdminTab ?? 'bai-hoc';
$sectionTitle   = $sectionTitle ?? 'Quản trị hệ thống';
$pageClass      = $pageClass ?? 'admin-subpage';
$containerStyle = $containerStyle ?? '';
$headerClass    = $headerClass ?? 'admin-subpage-header';
$titleClass     = $titleClass ?? 'admin-subpage-title';

$adminTabs = [
    'bai-hoc'      => ['label' => 'Quản lý Bài học & Video', 'url' => BASE_URL . '/admin/bai-hoc?partial=1'],
    'de-thi'       => ['label' => 'Quản lý Đề trắc nghiệm',  'url' => BASE_URL . '/admin/de-thi?partial=1'],
    'nhap-cau-hoi' => ['label' => 'Nhập câu hỏi từ file SQL', 'url' => BASE_URL . '/admin/nhap-cau-hoi?partial=1'],
];
?>
<?php if ($isPartial): ?>
    <?php
    $iframeTitle     = $pageTitle ?? 'Quản trị — Sử Việt';
    $iframeBodyClass = 'admin-iframe-body';
    require APP_ROOT . '/views/layouts/iframe-top.php';
    ?>
    <div class="admin-partial-wrap"<?= $containerStyle ? ' style="' . e($containerStyle) . '"' : '' ?>>
        <nav class="tabs-nav admin-partial-tabs" aria-label="Chuyển mục quản trị">
            <?php foreach ($adminTabs as $tabKey => $tabInfo): ?>
                <a href="<?= e($tabInfo['url']) ?>"
                   class="tab-link <?= $activeAdminTab === $tabKey ? 'active' : '' ?>">
                    <?= e($tabInfo['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <h2 class="<?= e($titleClass) ?>" style="font-size:1.35rem;font-weight:800;margin-bottom:16px;"><?= e($sectionTitle) ?></h2>
<?php else: ?>
<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>
<main class="section-block <?= e($pageClass) ?>">
    <div class="container"<?= $containerStyle ? ' style="' . e($containerStyle) . '"' : '' ?>>
        <div class="<?= e($headerClass) ?>" style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
            <h1 class="<?= e($titleClass) ?>" style="font-size:1.6rem;font-weight:800;"><?= e($sectionTitle) ?></h1>
            <a href="<?= BASE_URL ?>/admin" class="admin-back-link" style="color:var(--primary-blue);font-weight:600;">← Quay về Admin</a>
        </div>
<?php endif; ?>
