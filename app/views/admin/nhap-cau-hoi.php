<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block">
    <div class="container" style="max-width:760px;">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
            <h1 style="font-size:1.6rem;font-weight:800;">📥 Nhập câu hỏi từ file SQL</h1>
            <a href="<?= BASE_URL ?>/admin" style="color:var(--primary-blue);font-weight:600;">← Quay về Admin</a>
        </div>

        <div class="feature-card" style="padding:32px;">
            <div style="background:#EFF6FF;border:1px solid #BFDBFE;color:#1E40AF;padding:16px;border-radius:12px;margin-bottom:24px;font-size:0.95rem;line-height:1.6;">
                <strong>🛡️ Cơ chế kiểm duyệt an toàn (Bảo mật đồ án):</strong><br>
                - Hệ thống <strong>chỉ chấp nhận các câu lệnh <code>INSERT INTO cau_hoi</code></strong>.<br>
                - Tự động từ chối và chặn đứng mọi câu lệnh nguy hiểm (<code>DROP</code>, <code>UPDATE</code>, <code>DELETE</code>, <code>ALTER</code>...).<br>
                - Toàn bộ quá trình thực hiện trong transaction, nếu có bất kỳ lỗi nào sẽ tự động hủy (rollback) toàn bộ dữ liệu.
            </div>

            <?php if (!empty($success)): ?>
            <div style="background:#F0FDF4;border:1px solid #BBF7D0;color:#16A34A;padding:14px;border-radius:10px;margin-bottom:20px;font-weight:700;">
                ✅ <?= e($success) ?>
            </div>
            <?php endif; ?>

            <?php if (!empty($error)): ?>
            <div style="background:#FEF2F2;border:1px solid #FECACA;color:#DC2626;padding:14px;border-radius:10px;margin-bottom:20px;font-weight:700;">
                ⚠️ <?= e($error) ?>
            </div>
            <?php endif; ?>

            <form method="post" action="<?= BASE_URL ?>/admin/nhap-cau-hoi" enctype="multipart/form-data">
                <div style="margin-bottom:24px;">
                    <label style="display:block;font-weight:700;margin-bottom:8px;">Chọn file SQL (.sql):</label>
                    <input type="file" name="sql_file" accept=".sql" required
                           style="width:100%;padding:14px;border:2px dashed var(--border-color);border-radius:12px;background:var(--bg-subtle);">
                    <small style="color:var(--text-muted);display:block;margin-top:6px;">
                        File mẫu chuẩn có sẵn tại thư mục: <code>database/sample-import.sql</code>
                    </small>
                </div>
                <button type="submit" class="btn btn-primary-lg" style="width:100%;">
                    🚀 Bắt đầu kiểm tra &amp; Nhập dữ liệu
                </button>
            </form>
        </div>
    </div>
</main>

<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
