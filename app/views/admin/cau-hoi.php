<?php
$sectionTitle = 'Câu hỏi của đề — ' . $de['TenDe'];
require APP_ROOT . '/views/admin/_frame_top.php';
require APP_ROOT . '/views/admin/_flash.php';
$doKhoLabel = ['De' => 'Dễ', 'TrungBinh' => 'Trung bình', 'Kho' => 'Khó'];
?>

<div class="admin-toolbar">
    <a href="<?= BASE_URL ?>/admin/de-thi<?= $partialQuery ?>" class="btn btn-outline-sm">← Danh sách đề</a>
    <span class="admin-cell-sub">
        Ngân hàng hiện có <strong><?= count($cau_hoi) ?></strong> câu · mỗi lượt thi rút <strong><?= (int)$de['SoCauHoi'] ?></strong> câu
        <?php if (count($cau_hoi) <= (int)$de['SoCauHoi']): ?>
        <span class="badge-pill badge-amber" style="margin-left:6px;">Nên bổ sung câu dự trữ</span>
        <?php endif; ?>
    </span>
    <a href="<?= BASE_URL ?>/admin/de-thi/<?= (int)$de['MaDe'] ?>/cau-hoi/them<?= $partialQuery ?>" class="btn btn-gradient-sm">+ Thêm câu hỏi</a>
</div>

<div class="feature-card" style="padding:0;overflow:hidden;">
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Nội dung câu hỏi</th>
                    <th style="width:110px;">Đáp án đúng</th>
                    <th style="width:120px;">Độ khó</th>
                    <th style="width:130px;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cau_hoi as $ch): ?>
                <tr>
                    <td class="admin-cell-id">#<?= (int)$ch['MaCauHoi'] ?></td>
                    <td>
                        <div class="admin-cell-title"><?= e(mb_substr($ch['NoiDung'], 0, 140)) ?><?= mb_strlen($ch['NoiDung']) > 140 ? '…' : '' ?></div>
                        <div class="admin-cell-sub">
                            A. <?= e(mb_substr($ch['DapAnA'], 0, 40)) ?> · B. <?= e(mb_substr($ch['DapAnB'], 0, 40)) ?> ·
                            C. <?= e(mb_substr($ch['DapAnC'], 0, 40)) ?> · D. <?= e(mb_substr($ch['DapAnD'], 0, 40)) ?>
                        </div>
                    </td>
                    <td><span class="badge-pill badge-green"><?= e($ch['DapAnDung']) ?></span></td>
                    <td><span class="badge-pill badge-purple"><?= e($doKhoLabel[$ch['DoKho']] ?? $ch['DoKho']) ?></span></td>
                    <td>
                        <div class="admin-actions">
                            <a class="admin-action-link" href="<?= BASE_URL ?>/admin/de-thi/<?= (int)$de['MaDe'] ?>/cau-hoi/<?= (int)$ch['MaCauHoi'] ?>/sua<?= $partialQuery ?>">Sửa</a>
                            <a class="admin-action-link admin-action-danger" href="<?= BASE_URL ?>/admin/de-thi/<?= (int)$de['MaDe'] ?>/cau-hoi/<?= (int)$ch['MaCauHoi'] ?>/xoa<?= $partialQuery ?>">Xóa</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($cau_hoi)): ?>
                <tr><td colspan="5" class="admin-empty-cell">Đề này chưa có câu hỏi nào. Thêm tay tại đây hoặc nhập hàng loạt bằng file SQL.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require APP_ROOT . '/views/admin/_frame_bottom.php'; ?>
