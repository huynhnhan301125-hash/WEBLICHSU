<?php
/**
 * Helper functions dùng chung toàn ứng dụng
 */

/**
 * Escape HTML để ngăn XSS
 */
function e(?string $str): string {
    return htmlspecialchars((string)$str, ENT_QUOTES, 'UTF-8');
}

/**
 * Nhãn hiển thị chuẩn cho Khối lớp
 */
function khoiLopLabel(?string $khoiLop): string {
    $map = [
        '10'     => 'Lớp 10',
        '11'     => 'Lớp 11',
        '12'     => 'Lớp 12',
        'on-thi' => 'Ôn thi THPT & ĐGNL',
    ];
    return $map[$khoiLop ?? ''] ?? 'Lớp ' . ($khoiLop ?: '10');
}

/**
 * Định dạng số giây thành chuỗi phút/giây dễ đọc
 */
function formatDuration(?int $seconds): string {
    $sec = max(0, (int)$seconds);
    if ($sec < 60) {
        return $sec . ' giây';
    }
    $mins = intdiv($sec, 60);
    $rem  = $sec % 60;
    return $mins . ' phút' . ($rem > 0 ? ' ' . $rem . ' giây' : '');
}

/**
 * Lấy thống kê trang chủ từ database
 */
function getSiteStats(): array {
    $stats = ['hoc_vien' => '0', 'cau_hoi' => '0', 'bai_hoc' => '0', 'de_thi' => '0'];
    try {
        require_once APP_ROOT . '/models/TaiKhoan.php';
        require_once APP_ROOT . '/models/BaiHoc.php';
        require_once APP_ROOT . '/models/DeTracNghiem.php';
        $tkModel = new TaiKhoan();
        $bhModel = new BaiHoc();
        $deModel = new DeTracNghiem();
        $stats['hoc_vien'] = number_format($tkModel->countStudents(), 0, ',', '.');
        $stats['bai_hoc']  = number_format($bhModel->countAll(), 0, ',', '.');
        $stats['cau_hoi']  = number_format($deModel->countCauHoi(), 0, ',', '.');
        $stats['de_thi']   = number_format($deModel->countThiThu(), 0, ',', '.');
    } catch (Throwable $e) {
        error_log($e->getMessage());
    }
    return $stats;
}

/**
 * Chuyển đổi URL YouTube thành embed URL (hỗ trợ watch, youtu.be, shorts, embed)
 */
function youtubeEmbed(string $url): string {
    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|shorts\/|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{6,})/', $url, $m)) {
        return 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?controls=1&rel=0';
    }
    return $url;
}

/**
 * Chuẩn hóa đường dẫn phát video theo LoaiNguon (youtube, google_drive, upload/local)
 */
function resolveVideoPlayer(array $video): array {
    $loai = strtolower(trim((string)($video['LoaiNguon'] ?? 'youtube')));
    $url  = trim((string)($video['DuongDan'] ?? ''));

    if ($loai === 'upload' || $loai === 'local' || preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $url)) {
        $src = preg_match('/^https?:\/\//i', $url) ? $url : BASE_URL . '/' . ltrim($url, '/');
        return ['type' => 'video', 'src' => $src];
    }

    if ($loai === 'drive' || $loai === 'google_drive' || strpos($url, 'drive.google.com') !== false) {
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $m)) {
            $url = 'https://drive.google.com/file/d/' . $m[1] . '/preview';
        }
        return ['type' => 'iframe', 'src' => $url];
    }

    return ['type' => 'iframe', 'src' => youtubeEmbed($url)];
}
