<?php
/**
 * Model thao tác dữ liệu tài khoản trên bảng `tai_khoan`.
 */
class TaiKhoan {
    private ?PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Lấy thông tin tài khoản theo mã ID.
     */
    public function findById(int $id): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare("SELECT * FROM tai_khoan WHERE MaTaiKhoan = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Tìm tài khoản theo tên đăng nhập (dùng kiểm tra trùng khi đăng ký).
     */
    public function findByTenDangNhap(string $tenDangNhap): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare("SELECT * FROM tai_khoan WHERE TenDangNhap = ? LIMIT 1");
        $stmt->execute([$tenDangNhap]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Tìm tài khoản theo địa chỉ email.
     */
    public function findByEmail(string $email): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare("SELECT * FROM tai_khoan WHERE Email = ? LIMIT 1");
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Tìm tài khoản bằng tên đăng nhập hoặc email (phục vụ đăng nhập).
     */
    public function findByLoginIdentifier(string $identifier): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare(
            "SELECT * FROM tai_khoan WHERE TenDangNhap = ? OR Email = ? LIMIT 1"
        );
        $stmt->execute([$identifier, $identifier]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Kiểm tra email đã thuộc về tài khoản khác chưa khi học viên cập nhật hồ sơ.
     */
    public function emailExistsForOther(string $email, int $excludeId): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare(
            "SELECT 1 FROM tai_khoan WHERE Email = ? AND MaTaiKhoan != ? LIMIT 1"
        );
        $stmt->execute([$email, $excludeId]);
        return (bool)$stmt->fetchColumn();
    }

    /**
     * Tạo mới tài khoản học viên và mã hóa mật khẩu bằng Bcrypt.
     */
    public function create(string $tenDangNhap, string $matKhau, string $hoTen, string $email): bool {
        if (!$this->db) return false;
        $hash = password_hash($matKhau, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            "INSERT INTO tai_khoan (TenDangNhap, MatKhau, HoTen, Email, VaiTro, TrangThai) VALUES (?, ?, ?, ?, 'hocvien', 'active')"
        );
        return $stmt->execute([$tenDangNhap, $hash, $hoTen, $email]);
    }

    /**
     * Cập nhật họ tên và email của tài khoản.
     */
    public function updateProfile(int $maTaiKhoan, string $hoTen, string $email): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare(
            "UPDATE tai_khoan SET HoTen = ?, Email = ? WHERE MaTaiKhoan = ?"
        );
        return $stmt->execute([$hoTen, $email, $maTaiKhoan]);
    }

    /**
     * Mã hóa và cập nhật mật khẩu mới cho tài khoản.
     */
    public function updatePassword(int $maTaiKhoan, string $plainPassword): bool {
        if (!$this->db) return false;
        $hash = password_hash($plainPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            "UPDATE tai_khoan SET MatKhau = ? WHERE MaTaiKhoan = ?"
        );
        return $stmt->execute([$hash, $maTaiKhoan]);
    }

    /**
     * Đếm tổng số tài khoản học viên.
     */
    public function countStudents(): int {
        if (!$this->db) return 0;
        return (int)$this->db->query("SELECT COUNT(*) FROM tai_khoan WHERE VaiTro = 'hocvien'")->fetchColumn();
    }
}
