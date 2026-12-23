<?php require_once APP_ROOT . '/views/layouts/header.php'; ?>

<main class="section-block teacher-group-detail-page">
    <div class="container">
        <p style="margin-bottom:14px;"><a href="<?= BASE_URL ?>/giao-vien" class="btn btn-outline-sm">← Danh sách nhóm</a></p>
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:8px;">
            <h1 style="font-size:1.7rem;font-weight:800;"><?= e($nhom['TenNhom']) ?></h1>
            <div class="admin-actions">
                <a class="admin-action-btn admin-action-sua" href="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>/sua">Sửa nhóm</a>
                <a class="admin-action-btn admin-action-xoa" href="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>/xoa">Xóa nhóm</a>
            </div>
        </div>
        <p style="color:var(--text-secondary);margin-bottom:20px;">
            Giáo viên: <?= e($nhom['TenGiaoVien']) ?>
            <?php if (!empty($nhom['MoTa'])): ?> · <?= e($nhom['MoTa']) ?><?php endif; ?>
        </p>

        <?php require APP_ROOT . '/views/teacher/_flash.php'; ?>

        <!-- Mã tham gia & trạng thái nhóm -->
        <div class="feature-card admin-account-card" style="margin-bottom:24px;">
            <div class="admin-account-avatar" style="font-size:1rem;">SV</div>
            <div style="flex:1;">
                <div style="font-weight:800;font-size:1.25rem;letter-spacing:0.08em;">
                    Mã tham gia: <span id="ma-tham-gia"><?= e($nhom['MaThamGia']) ?></span>
                    <button type="button" id="nut-sao-chep-ma" class="admin-action-btn admin-action-thuong"
                            style="margin-left:8px;vertical-align:middle;">Sao chép</button>
                    <?php if ($nhom['TrangThai'] === 'closed'): ?>
                    <span class="badge-pill badge-red" style="margin-left:8px;letter-spacing:0;">Đã đóng</span>
                    <?php else: ?>
                    <span class="badge-pill badge-green" style="margin-left:8px;letter-spacing:0;">Đang mở</span>
                    <?php endif; ?>
                </div>
                <div style="color:var(--text-secondary);font-size:0.9rem;">
                    Học viên vào mục <strong>Tham gia nhóm</strong> và nhập mã này để vào nhóm.
                    <?= $nhom['TrangThai'] === 'closed' ? 'Nhóm đã đóng nên mã tạm thời không dùng được.' : '' ?>
                </div>
            </div>
            <div class="admin-actions">
                <form method="post" action="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>/tao-lai-ma"
                      onsubmit="return confirm('Tạo mã tham gia mới? Mã cũ <?= e($nhom['MaThamGia']) ?> sẽ không dùng được nữa.');">
                    <button type="submit" class="btn btn-outline-sm">Tạo lại mã</button>
                </form>
                <form method="post" action="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>/dong-mo"
                      <?= $nhom['TrangThai'] !== 'closed' ? 'onsubmit="return confirm(\'Đóng nhóm ' . e(addslashes($nhom['TenNhom'])) . '? Học viên sẽ không tham gia bằng mã được nữa.\');"' : '' ?>>
                    <button type="submit" class="btn btn-outline-sm">
                        <?= $nhom['TrangThai'] === 'closed' ? 'Mở lại nhóm' : 'Đóng nhóm' ?>
                    </button>
                </form>
            </div>
        </div>

        <!-- Bài học & đề thi đã gắn cho nhóm -->
        <div class="feature-card admin-form-card" style="margin-bottom:24px;">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
                <h2 style="font-size:1.1rem;font-weight:700;">Bài học &amp; đề thi của nhóm</h2>
                <a href="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>/chon-bai" class="btn btn-gradient-sm">Lựa chọn bài</a>
            </div>
            <?php if (empty($bai_hoc_gan) && empty($de_thi_gan)): ?>
            <p style="color:var(--text-muted);">Chưa gắn bài học/đề thi nào. Bấm <strong>Lựa chọn bài</strong> để chọn từ kho chung (lọc theo khối lớp).</p>
            <?php else: ?>
            <?php if (!empty($bai_hoc_gan)): ?>
            <p style="margin-bottom:8px;"><strong>Bài học (<?= count($bai_hoc_gan) ?>):</strong>
                <?php foreach ($bai_hoc_gan as $bh): ?>
                <span class="badge-pill badge-blue" style="margin:2px;"><?= e($bh['TieuDe']) ?> (<?= e(khoiLopLabel($bh['KhoiLop'] ?? null)) ?>)</span>
                <?php endforeach; ?>
            </p>
            <?php endif; ?>
            <?php if (!empty($de_thi_gan)): ?>
            <p><strong>Đề thi (<?= count($de_thi_gan) ?>):</strong>
                <?php foreach ($de_thi_gan as $de): ?>
                <span class="badge-pill badge-purple" style="margin:2px;"><?= e($de['TenDe']) ?></span>
                <?php endforeach; ?>
            </p>
            <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- Thêm học viên vào nhóm -->
        <div class="feature-card admin-form-card" style="margin-bottom:24px;">
            <h2 style="font-size:1.1rem;font-weight:700;margin-bottom:14px;">Thêm học viên vào nhóm</h2>
            <?php if ($nhom['TrangThai'] === 'closed'): ?>
            <div class="alert alert-warning">Nhóm đang đóng — mở lại nhóm để thêm học viên.</div>
            <?php else: ?>
            <form method="post" action="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>/them-truc-tiep"
                  class="admin-filter-form" style="margin-bottom:14px;">
                <input type="text" name="dinh_danh" class="form-control" style="min-width:460px;flex:1;" required
                       placeholder="Thêm trực tiếp: nhập đúng tên đăng nhập hoặc email học viên…">
                <button type="submit" class="btn btn-gradient-sm">Thêm trực tiếp</button>
            </form>
            <form method="get" action="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>"
                  class="admin-filter-form" style="margin-bottom:<?= ($keyword ?? '') !== '' ? '16px' : '0' ?>;">
                <input type="text" name="q" class="form-control" style="min-width:460px;flex:1;"
                       placeholder="Hoặc tìm học viên theo họ tên, tên đăng nhập, email…"
                       value="<?= e($keyword ?? '') ?>">
                <button type="submit" class="btn btn-outline-sm">Tìm học viên</button>
            </form>
            <?php if (($keyword ?? '') !== ''): ?>
                <?php if (empty($ket_qua_tim)): ?>
                <p style="color:var(--text-muted);">Không tìm thấy học viên nào khớp “<?= e($keyword) ?>” (người đã có trong nhóm sẽ không hiện lại).</p>
                <?php else: ?>
                <div class="table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr><th>Học viên</th><th>Email</th><th style="width:150px;">Thao tác</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ket_qua_tim as $hv): ?>
                            <tr>
                                <td>
                                    <div class="admin-cell-title"><?= e($hv['HoTen']) ?></div>
                                    <div class="admin-cell-sub"><?= e($hv['TenDangNhap']) ?></div>
                                </td>
                                <td class="admin-cell-sub"><?= e($hv['Email']) ?></td>
                                <td>
                                    <form method="post" action="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>/them-thanh-vien">
                                        <input type="hidden" name="ma_tai_khoan" value="<?= (int)$hv['MaTaiKhoan'] ?>">
                                        <button type="submit" class="btn btn-outline-sm">+ Thêm vào nhóm</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- Thành viên & tiến độ -->
        <h2 style="font-size:1.15rem;font-weight:700;margin-bottom:14px;">
            Học viên trong nhóm &amp; tiến độ (<?= count($thanh_vien) ?>)
        </h2>
        <div class="feature-card" style="padding:0;overflow:hidden;margin-bottom:24px;">
            <div class="table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width:50px;">STT</th>
                            <th>Học viên</th>
                            <th class="admin-cell-center">Lượt thi</th>
                            <th class="admin-cell-center">Điểm TB</th>
                            <th class="admin-cell-center">Điểm cao nhất</th>
                            <th class="admin-cell-center">Đề đã đạt</th>
                            <th class="admin-cell-center">Video đã xem</th>
                            <th>Làm bài gần nhất</th>
                            <th style="width:270px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($thanh_vien as $i => $tv): ?>
                        <tr>
                            <td class="admin-cell-id"><?= $i + 1 ?></td>
                            <td>
                                <div class="admin-cell-title"><?= e($tv['HoTen']) ?></div>
                                <div class="admin-cell-sub"><?= e($tv['TenDangNhap']) ?> · vào nhóm <?= e(date('d/m/Y', strtotime($tv['NgayThamGia']))) ?>
                                    <?php if ($tv['TrangThai'] !== 'active'): ?>
                                    <span class="badge-pill badge-red" style="margin-left:6px;">Tài khoản đã khóa</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="admin-cell-center"><?= (int)$tv['TongLuotThi'] ?></td>
                            <td class="admin-cell-center"><?= $tv['DiemTrungBinh'] !== null ? e(number_format((float)$tv['DiemTrungBinh'], 2)) : '—' ?></td>
                            <td class="admin-cell-center"><?= $tv['DiemCaoNhat'] !== null ? e(number_format((float)$tv['DiemCaoNhat'], 2)) : '—' ?></td>
                            <td class="admin-cell-center"><?= (int)$tv['SoDeDaDat'] ?></td>
                            <td class="admin-cell-center"><?= (int)$tv['SoVideoDaXem'] ?></td>
                            <td class="admin-cell-sub"><?= !empty($tv['LanLamGanNhat']) ? e(date('d/m/Y H:i', strtotime($tv['LanLamGanNhat']))) : 'Chưa làm bài' ?></td>
                            <td>
                                <div class="admin-actions">
                                    <a class="admin-action-btn admin-action-thuong" href="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>/hoc-vien/<?= (int)$tv['MaTaiKhoan'] ?>">Chi tiết</a>
                                    <form method="post" action="<?= BASE_URL ?>/giao-vien/nhom/<?= (int)$nhom['MaNhom'] ?>/xoa-thanh-vien" class="admin-inline-form"
                                          onsubmit="return confirm('Loại học viên <?= e(addslashes($tv['HoTen'])) ?> khỏi nhóm?');">
                                        <input type="hidden" name="ma_tai_khoan" value="<?= (int)$tv['MaTaiKhoan'] ?>">
                                        <button type="submit" class="admin-action-btn admin-action-xoa">Loại khỏi nhóm</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($thanh_vien)): ?>
                        <tr><td colspan="9" class="admin-empty-cell">Nhóm chưa có học viên nào. Gửi mã tham gia <?= e($nhom['MaThamGia']) ?> cho học viên hoặc thêm trực tiếp ở trên.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <a href="<?= BASE_URL ?>/giao-vien" class="btn btn-outline-sm">← Quay lại danh sách nhóm</a>
    </div>
</main>

<script>
// Nút Sao chép mã tham gia
(function () {
    var nut = document.getElementById('nut-sao-chep-ma');
    if (!nut) return;
    nut.addEventListener('click', function () {
        var ma = document.getElementById('ma-tham-gia').textContent.trim();
        function xong() {
            nut.textContent = 'Đã sao chép';
            setTimeout(function () { nut.textContent = 'Sao chép'; }, 1500);
        }
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(ma).then(xong);
        } else {
            var o = document.createElement('textarea');
            o.value = ma;
            document.body.appendChild(o);
            o.select();
            document.execCommand('copy');
            document.body.removeChild(o);
            xong();
        }
    });
})();
</script>
<?php require_once APP_ROOT . '/views/layouts/footer.php'; ?>
