<?php
$sectionTitle = 'Nhóm học tập (do giáo viên tạo)';
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
?>

<div class="admin-toolbar">
    <form method="get" action="<?= BASE_URL ?>/admin/nhom-hoc-tap" class="admin-filter-form">
        <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
        <input type="text" name="q" class="form-control" placeholder="Tìm tên nhóm, mã tham gia, giáo viên…" value="<?= e($keyword ?? '') ?>">
        <button type="submit" class="btn btn-outline-sm">Tìm</button>
    </form>
    <a href="<?= BASE_URL ?>/giao-vien" target="_top" class="btn btn-gradient-sm">Khu vực Giáo viên</a>
</div>

<div class="feature-card" style="padding:0;overflow:hidden;">
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:50px;">ID</th>
                    <th>Nhóm</th>
                    <th>Giáo viên phụ trách</th>
                    <th class="admin-cell-center" style="width:100px;">Học viên</th>
                    <th class="admin-cell-center" style="width:130px;">Bài / Đề đã gắn</th>
                    <th style="width:110px;">Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th style="width:260px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($nhom as $n): ?>
                <tr>
                    <td class="admin-cell-id">#<?= (int)$n['MaNhom'] ?></td>
                    <td>
                        <div class="admin-cell-title"><?= e($n['TenNhom']) ?></div>
                        <div class="admin-cell-sub">Mã tham gia: <strong><?= e($n['MaThamGia']) ?></strong></div>
                    </td>
                    <td>
                        <div><?= e($n['TenGiaoVien']) ?></div>
                        <div class="admin-cell-sub"><?= e($n['TenDangNhapGV']) ?></div>
                    </td>
                    <td class="admin-cell-center"><?= (int)$n['SoThanhVien'] ?></td>
                    <td class="admin-cell-center"><?= (int)$n['SoBaiHocGan'] ?> bài · <?= (int)$n['SoDeThiGan'] ?> đề</td>
                    <td>
                        <?php if (($n['TrangThai'] ?? 'active') === 'closed'): ?>
                        <span class="badge-pill badge-red">Đã đóng</span>
                        <?php else: ?>
                        <span class="badge-pill badge-green">Đang mở</span>
                        <?php endif; ?>
                    </td>
                    <td class="admin-cell-sub"><?= e(date('d/m/Y', strtotime($n['NgayTao']))) ?></td>
                    <td>
                        <div class="admin-actions">
                            <a class="admin-action-link" href="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$n['MaNhom'] ?>" target="_top">Thành viên &amp; tiến độ</a>
                            <form method="post" action="<?= BASE_URL ?>/admin/nhom-hoc-tap/<?= (int)$n['MaNhom'] ?>/dong-mo" class="admin-inline-form">
                                <?php if (!empty($isPartial)): ?><input type="hidden" name="partial" value="1"><?php endif; ?>
                                <button type="submit" class="btn btn-outline-sm">
                                    <?= ($n['TrangThai'] ?? 'active') === 'closed' ? 'Mở lại' : 'Đóng nhóm' ?>
                                </button>
                            </form>
                            <a class="admin-action-link admin-action-danger" href="<?= BASE_URL ?>/admin/nhom-hoc-tap/<?= (int)$n['MaNhom'] ?>/xoa<?= $partialQuery ?>">Xóa</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($nhom)): ?>
                <tr><td colspan="8" class="admin-empty-cell">Chưa có nhóm học tập nào. Giáo viên đăng nhập và tạo nhóm ở khu vực Giáo viên (/giao-vien).</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
