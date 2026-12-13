<?php
/**
 * Quản lý phiên đăng nhập (Session) và kiểm tra phân quyền truy cập.
 */
class Auth {
    /**
     * Khởi động PHP Session nếu chưa được mở.
     */
    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) session_start();
    }

    /**
     * Kiểm tra người dùng hiện tại đã đăng nhập hay chưa.
     */
    public static function isLoggedIn(): bool {
        self::start();
        return !empty($_SESSION['tai_khoan_id']);
    }

    /**
     * Kiểm tra người dùng hiện tại có quyền Quản trị viên (admin) hay không.
     */
    public static function isAdmin(): bool {
        self::start();
        return !empty($_SESSION['vai_tro']) && $_SESSION['vai_tro'] === 'admin';
    }

    /**
     * Kiểm tra người dùng hiện tại có vai trò Giáo viên hay không.
     */
    public static function isTeacher(): bool {
        self::start();
        return !empty($_SESSION['vai_tro']) && $_SESSION['vai_tro'] === 'giaovien';
    }

    /**
     * Trang chính tương ứng với từng vai trò sau khi đăng nhập.
     */
    public static function homePath(): string {
        if (self::isAdmin()) return '/admin';
        if (self::isTeacher()) return '/giao-vien';
        return '/hoc-vien';
    }

    /**
     * Bắt buộc đăng nhập và đối chiếu lại trạng thái tài khoản trong CSDL trước khi cho vào trang.
     */
    public static function requireLogin(): void {
        if (!self::isLoggedIn()) {
            header('Location: ' . BASE_URL . '/dang-nhap');
            exit;
        }
        $db = Database::getInstance();
        if ($db) {
            try {
                $stmt = $db->prepare("SELECT TrangThai, HoTen, VaiTro FROM tai_khoan WHERE MaTaiKhoan = ? LIMIT 1");
                $stmt->execute([$_SESSION['tai_khoan_id']]);
                $row = $stmt->fetch();
                // Nếu tài khoản vừa bị Admin khóa khi đang mở sẵn phiên, lập tức đăng xuất
                if (!$row || $row['TrangThai'] !== 'active') {
                    self::logout();
                    header('Location: ' . BASE_URL . '/dang-nhap?locked=1');
                    exit;
                }
                $_SESSION['ho_ten']  = $row['HoTen'];
                $_SESSION['vai_tro'] = $row['VaiTro'];
            } catch (Throwable $e) {
                error_log($e->getMessage());
            }
        }
    }

    /**
     * Chặn người dùng không phải Admin truy cập các trang quản trị.
     */
    public static function requireAdmin(): void {
        self::requireLogin();
        if (!self::isAdmin()) {
            header('Location: ' . BASE_URL . '/');
            exit;
        }
    }

    /**
     * Chặn người dùng không phải Giáo viên (Admin được vào thay để kiểm tra).
     */
    public static function requireTeacher(): void {
        self::requireLogin();
        if (!self::isTeacher() && !self::isAdmin()) {
            header('Location: ' . BASE_URL . '/');
            exit;
        }
    }

    /**
     * Lưu thông tin tài khoản vào Session sau khi đăng nhập thành công.
     */
    public static function login(array $taiKhoan): void {
        self::start();
        // Đổi mới ID phiên để chống tấn công Session Fixation
        session_regenerate_id(true);
        $_SESSION['tai_khoan_id']   = $taiKhoan['MaTaiKhoan'];
        $_SESSION['ten_dang_nhap']  = $taiKhoan['TenDangNhap'];
        $_SESSION['ho_ten']         = $taiKhoan['HoTen'];
        $_SESSION['vai_tro']        = $taiKhoan['VaiTro'];
    }

    /**
     * Cập nhật lại họ tên trong Session ngay sau khi học viên đổi hồ sơ.
     */
    public static function updateSessionHoTen(string $hoTen): void {
        self::start();
        $_SESSION['ho_ten'] = $hoTen;
    }

    /**
     * Xóa toàn bộ phiên đăng nhập khi đăng xuất.
     */
    public static function logout(): void {
        self::start();
        session_destroy();
    }

    /**
     * Trả về thông tin tài khoản đang đăng nhập (hoặc null nếu là khách).
     */
    public static function getCurrentUser(): ?array {
        self::start();
        if (!self::isLoggedIn()) return null;
        return [
            'id'            => $_SESSION['tai_khoan_id'],
            'ten_dang_nhap' => $_SESSION['ten_dang_nhap'],
            'ho_ten'        => $_SESSION['ho_ten'],
            'vai_tro'       => $_SESSION['vai_tro'],
        ];
    }
}
