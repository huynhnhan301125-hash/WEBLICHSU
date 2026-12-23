<?php if (!empty($flash)): ?>
    <div class="alert alert-success" style="margin-bottom:16px;"><?= e($flash) ?></div>
<?php endif; ?>
<?php if (!empty($flashError)): ?>
    <div class="alert alert-error" style="margin-bottom:16px;"><?= e($flashError) ?></div>
<?php endif; ?>
