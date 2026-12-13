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

    // ── Phần quản trị tài khoản & phân quyền ────────────────────────────────

    /**
     * Danh sách tài khoản cho Admin (lọc theo vai trò, trạng thái, từ khóa).
     */
    public function getAllAdmin(?string $vaiTro = null, ?string $trangThai = null, ?string $keyword = null): array {
        if (!$this->db) return [];
        $sql = "SELECT MaTaiKhoan, TenDangNhap, HoTen, Email, VaiTro, TrangThai, NgayTao
                FROM tai_khoan WHERE 1 = 1";
        $params = [];
        if ($vaiTro !== null && in_array($vaiTro, ['admin', 'giaovien', 'hocvien'], true)) {
            $sql .= " AND VaiTro = ?";
            $params[] = $vaiTro;
        }
        if ($trangThai !== null && in_array($trangThai, ['active', 'locked'], true)) {
            $sql .= " AND TrangThai = ?";
            $params[] = $trangThai;
        }
        if ($keyword !== null && trim($keyword) !== '') {
            $kw = '%' . trim($keyword) . '%';
            $sql .= " AND (TenDangNhap LIKE ? OR HoTen LIKE ? OR Email LIKE ?)";
            $params[] = $kw; $params[] = $kw; $params[] = $kw;
        }
        $sql .= " ORDER BY FIELD(VaiTro, 'admin', 'giaovien', 'hocvien'), MaTaiKhoan ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Tạo tài khoản với vai trò chỉ định (Admin tạo giáo viên/admin/học viên).
     */
    public function createWithRole(string $tenDangNhap, string $matKhau, string $hoTen, string $email, string $vaiTro): bool {
        if (!$this->db) return false;
        if (!in_array($vaiTro, ['admin', 'giaovien', 'hocvien'], true)) $vaiTro = 'hocvien';
        $hash = password_hash($matKhau, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            "INSERT INTO tai_khoan (TenDangNhap, MatKhau, HoTen, Email, VaiTro, TrangThai) VALUES (?, ?, ?, ?, ?, 'active')"
        );
        return $stmt->execute([$tenDangNhap, $hash, $hoTen, $email, $vaiTro]);
    }

    /**
     * Đổi vai trò tài khoản (phân quyền admin / giáo viên / học viên).
     */
    public function updateRole(int $maTaiKhoan, string $vaiTro): bool {
        if (!$this->db) return false;
        if (!in_array($vaiTro, ['admin', 'giaovien', 'hocvien'], true)) return false;
        $stmt = $this->db->prepare("UPDATE tai_khoan SET VaiTro = ? WHERE MaTaiKhoan = ?");
        return $stmt->execute([$vaiTro, $maTaiKhoan]);
    }

    /**
     * Khóa hoặc mở khóa tài khoản (active / locked).
     */
    public function updateStatus(int $maTaiKhoan, string $trangThai): bool {
        if (!$this->db) return false;
        if (!in_array($trangThai, ['active', 'locked'], true)) return false;
        $stmt = $this->db->prepare("UPDATE tai_khoan SET TrangThai = ? WHERE MaTaiKhoan = ?");
        return $stmt->execute([$trangThai, $maTaiKhoan]);
    }

    /**
     * Đếm tài khoản theo vai trò (phục vụ thẻ thống kê trang tổng quan).
     */
    public function countByRole(string $vaiTro): int {
        if (!$this->db) return 0;
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM tai_khoan WHERE VaiTro = ?");
        $stmt->execute([$vaiTro]);
        return (int)$stmt->fetchColumn();
    }

    /**
     * Tìm học viên để thêm vào nhóm (loại trừ người đã có trong nhóm).
     */
    public function searchStudents(string $keyword, int $excludeGroupId = 0, int $limit = 20): array {
        if (!$this->db) return [];
        $kw = '%' . trim($keyword) . '%';
        $stmt = $this->db->prepare(
            "SELECT tk.MaTaiKhoan, tk.TenDangNhap, tk.HoTen, tk.Email
             FROM tai_khoan tk
             WHERE tk.VaiTro = 'hocvien' AND tk.TrangThai = 'active'
               AND (tk.TenDangNhap LIKE ? OR tk.HoTen LIKE ? OR tk.Email LIKE ?)
               AND tk.MaTaiKhoan NOT IN (SELECT MaTaiKhoan FROM thanh_vien_nhom WHERE MaNhom = ?)
             ORDER BY tk.HoTen ASC
             LIMIT ?"
        );
        $stmt->bindValue(1, $kw);
        $stmt->bindValue(2, $kw);
        $stmt->bindValue(3, $kw);
        $stmt->bindValue(4, $excludeGroupId, PDO::PARAM_INT);
        $stmt->bindValue(5, max(1, min(50, $limit)), PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
