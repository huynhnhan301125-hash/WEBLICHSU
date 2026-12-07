<?php
$pageClass      = 'admin-import-page';
$headerClass    = 'admin-import-header';
$titleClass     = 'admin-import-title';
$sectionTitle   = 'Nhập câu hỏi từ file SQL';
$containerStyle = empty($isPartial) ? 'max-width:760px;' : '';
require APP_ROOT . '/views/admin/_frame_top.php';
?>

<div class="feature-card admin-import-card" style="padding:32px;">
    <div class="admin-import-notice" style="background:#EFF6FF;border:1px solid #BFDBFE;color:#1E40AF;padding:16px;border-radius:12px;margin-bottom:24px;font-size:0.95rem;line-height:1.6;">
        <strong>Lưu ý khi nhập dữ liệu:</strong><br>
        - Chỉ hỗ trợ thêm mới câu hỏi vào ngân hàng đề bằng file <code>.sql</code>.<br>
        - Hệ thống tự động chặn các thao tác chỉnh sửa hoặc xóa dữ liệu hiện có.<br>
        - Nếu file gặp lỗi ở bất kỳ dòng nào, toàn bộ thao tác nhập sẽ được hủy bỏ để bảo vệ dữ liệu.
    </div>

    <?php if (!empty($success)): ?>
    <div class="admin-import-success" style="background:#F0FDF4;border:1px solid #BBF7D0;color:#16A34A;padding:14px;border-radius:10px;margin-bottom:20px;font-weight:700;">
        <?= e($success) ?>
    </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
    <div class="admin-import-error" style="background:#FEF2F2;border:1px solid #FECACA;color:#DC2626;padding:14px;border-radius:10px;margin-bottom:20px;font-weight:700;">
        <?= e($error) ?>
    </div>
    <?php endif; ?>

    <form method="post"
          action="<?= BASE_URL ?>/admin/nhap-cau-hoi<?= !empty($isPartial) ? '?partial=1' : '' ?>"
          enctype="multipart/form-data"
          class="admin-import-form">
        <?php if (!empty($isPartial)): ?>
            <input type="hidden" name="partial" value="1">
        <?php endif; ?>
        <div class="admin-import-field" style="margin-bottom:24px;">
            <label class="admin-import-label" style="display:block;font-weight:700;margin-bottom:8px;">Chọn file SQL (.sql):</label>
            <input type="file" name="sql_file" accept=".sql" required
                   class="admin-import-file-input"
                   style="width:100%;padding:14px;border:2px dashed var(--border-color);border-radius:12px;background:var(--bg-subtle);">
            <small class="admin-import-hint" style="color:var(--text-muted);display:block;margin-top:6px;">
                File mẫu chuẩn có sẵn tại thư mục: <code>database/sample-import.sql</code>
            </small>
        </div>
        <button type="submit" class="btn btn-primary-lg admin-import-submit-btn" style="width:100%;">
            Bắt đầu kiểm tra &amp; Nhập dữ liệu
        </button>
    </form>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
