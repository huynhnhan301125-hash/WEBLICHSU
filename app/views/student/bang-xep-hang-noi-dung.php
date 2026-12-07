<?php
$iframeTitle     = 'Bảng xếp hạng theo đề';
$iframeBodyClass = 'leaderboard-iframe-body';
require APP_ROOT . '/views/layouts/iframe-top.php';
?>
    <?php if (empty($de_list)): ?>
        <div class="feature-card leaderboard-empty" style="padding:36px;text-align:center;color:var(--text-muted);">
            Hiện chưa có đề thi nào bật Bảng xếp hạng.
        </div>
    <?php else: ?>
        <!-- Chọn đề thi cần xem BXH (thuần HTML GET trong iframe, không JS) -->
        <div class="feature-card leaderboard-filter-card" style="padding:20px;margin-bottom:24px;">
            <form method="get" action="<?= BASE_URL ?>/hoc-vien/bang-xep-hang" class="search-bar leaderboard-filter-form" style="margin-bottom:14px;">
                <input type="hidden" name="partial" value="1">
                <select name="de" class="form-control leaderboard-select">
                    <?php foreach ($de_list as $d): ?>
                        <option value="<?= (int)$d['MaDe'] ?>" <?= (int)$d['MaDe'] === (int)$selected_de_id ? 'selected' : '' ?>>
                            <?= e($d['TenDe']) ?> (Top <?= min(100, max(1, (int)$d['SoViTriBXH'])) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary-lg leaderboard-submit-btn" style="padding:10px 22px;font-size:0.95rem;">
                    Xem bảng xếp hạng
                </button>
            </form>

            <div class="leaderboard-quick-tabs" style="display:flex;flex-wrap:wrap;gap:8px;">
                <?php foreach ($de_list as $d): ?>
                    <a href="<?= BASE_URL ?>/hoc-vien/bang-xep-hang?partial=1&amp;de=<?= (int)$d['MaDe'] ?>"
                       class="tab-link leaderboard-quick-tab <?= (int)$d['MaDe'] === (int)$selected_de_id ? 'active' : '' ?>"
                       style="font-size:0.83rem;padding:6px 14px;">
                        <?= e($d['TenDe']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if ($selected_de): ?>
            <div class="feature-card leaderboard-table-card" style="padding:0;overflow:hidden;">
                <div class="leaderboard-exam-header" style="padding:18px 22px;border-bottom:1px solid var(--border-color);display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                    <div class="leaderboard-exam-info">
                        <strong class="leaderboard-exam-title" style="font-size:1.1rem;"><?= e($selected_de['TenDe']) ?></strong>
                        <div class="leaderboard-exam-limit" style="font-size:0.85rem;color:var(--text-muted);">
                            Hiển thị tối đa <?= min(100, max(1, (int)$selected_de['SoViTriBXH'])) ?> vị trí đứng đầu
                        </div>
                    </div>
                    <a href="<?= BASE_URL ?>/hoc-vien/phong-thi/<?= (int)$selected_de['MaDe'] ?>" target="_top" class="btn btn-primary-lg leaderboard-try-btn" style="padding:9px 18px;font-size:0.9rem;">
                        Thử sức với đề này →
                    </a>
                </div>

                <?php if (empty($bxh)): ?>
                    <div class="leaderboard-no-scores" style="padding:36px;text-align:center;color:var(--text-muted);">
                        Chưa có học viên nào nộp bài cho đề thi này. Hãy là người đầu tiên ghi danh!
                    </div>
                <?php else: ?>
                    <div class="table-wrap leaderboard-table-wrap">
                        <table class="data-table leaderboard-table">
                            <thead>
                                <tr>
                                    <th class="leaderboard-col-rank" style="text-align:center;width:80px;">Hạng</th>
                                    <th class="leaderboard-col-student" style="text-align:left;">Học viên</th>
                                    <th class="leaderboard-col-score" style="text-align:center;">Điểm cao nhất</th>
                                    <th class="leaderboard-col-duration" style="text-align:center;">Thời gian làm</th>
                                    <th class="leaderboard-col-date" style="text-align:right;">Ngày đạt thành tích</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($bxh as $rank => $item): ?>
                                    <?php $isMe = ((int)($item['MaTaiKhoan'] ?? 0) === (int)($user['id'] ?? 0)); ?>
                                    <tr class="leaderboard-row <?= $isMe ? 'leaderboard-row-me' : '' ?>" style="<?= $isMe ? 'background:var(--primary-blue-soft);' : '' ?>">
                                        <td class="leaderboard-rank-cell" style="text-align:center;font-weight:800;font-size:1.05rem;">
                                            #<?= $rank + 1 ?>
                                        </td>
                                        <td class="leaderboard-student-cell">
                                            <strong class="leaderboard-student-name"><?= e($item['HoTen']) ?></strong>
                                            <?php if ($isMe): ?>
                                                <span class="badge-pill badge-blue leaderboard-me-badge" style="font-size:0.72rem;padding:2px 8px;margin-left:6px;">Bạn</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="leaderboard-score-cell" style="text-align:center;font-weight:800;color:#10B981;">
                                            <?= number_format((float)$item['DiemCao'], 2) ?>/10
                                        </td>
                                        <td class="leaderboard-duration-cell" style="text-align:center;font-size:0.9rem;">
                                            <?= e(formatDuration((int)$item['ThoiGianNhanh'])) ?>
                                        </td>
                                        <td class="leaderboard-date-cell" style="text-align:right;font-size:0.85rem;color:var(--text-muted);">
                                            <?= !empty($item['ThoiGianNopBai']) ? date('d/m/Y H:i', strtotime($item['ThoiGianNopBai'])) : '—' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
<?php require APP_ROOT . '/views/layouts/iframe-bottom.php'; ?>
