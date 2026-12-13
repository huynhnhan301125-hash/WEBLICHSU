<?php
$sectionTitle = $title;
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
?>

<div class="feature-card admin-form-card" style="max-width:640px;">
    <div class="alert alert-warning" style="margin-bottom:18px;">
        Bạn sắp xóa <strong><?= e(mb_substr($itemName, 0, 160)) ?><?= mb_strlen($itemName) > 160 ? '…' : '' ?></strong>.
        Hành động này không thể hoàn tác.
    </div>
    <?php if (!empty($note)): ?>
    <p style="color:var(--text-secondary);margin-bottom:22px;"><?= e($note) ?></p>
    <?php endif; ?>
    <form method="post" action="<?= BASE_URL . e($action) ?>">
        <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
        <div class="admin-form-actions" style="margin-top:0;">
            <button type="submit" class="btn btn-gradient-sm" style="background:#DC2626;">Xác nhận xóa</button>
            <a href="<?= BASE_URL . e($back) . $partialQuery ?>" class="btn btn-outline-sm">Hủy, quay lại</a>
        </div>
    </form>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
