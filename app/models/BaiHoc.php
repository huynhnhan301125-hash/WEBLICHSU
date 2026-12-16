<?php
/**
 * Model truy vấn bài học lý thuyết, video bài giảng và đề kiểm tra gắn với bài.
 */
class BaiHoc {
    private ?PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Lấy danh sách bài học (hỗ trợ lọc theo khối lớp và tìm kiếm từ khóa).
     */
    public function getAll(?string $khoiLop = null, ?string $keyword = null, ?int $maLoTrinh = null): array {
        if (!$this->db) return [];

        $sql = "SELECT bh.*,
                       (SELECT COUNT(*) FROM video_bai_giang v WHERE v.MaBaiHoc = bh.MaBaiHoc AND v.TrangThai = 'active') AS SoVideo,
                       (SELECT COUNT(*) FROM de_trac_nghiem d WHERE d.MaBaiHoc = bh.MaBaiHoc) AS SoDeThi,
                       (SELECT GROUP_CONCAT(lt.TenLoTrinh ORDER BY lt.ThuTu SEPARATOR ', ')
                          FROM lo_trinh_bai_hoc ltb
                          JOIN lo_trinh lt ON lt.MaLoTrinh = ltb.MaLoTrinh
                         WHERE ltb.MaBaiHoc = bh.MaBaiHoc) AS TenLoTrinh
                FROM bai_hoc bh
                WHERE 1 = 1";
        $params = [];

        $validLop = ['10', '11', '12', 'on-thi'];
        if ($khoiLop !== null && in_array($khoiLop, $validLop, true)) {
            $sql .= " AND bh.KhoiLop = ?";
            $params[] = $khoiLop;
        }

        if ($maLoTrinh !== null && $maLoTrinh > 0) {
            $sql .= " AND EXISTS (SELECT 1 FROM lo_trinh_bai_hoc ltb2
                                   WHERE ltb2.MaBaiHoc = bh.MaBaiHoc AND ltb2.MaLoTrinh = ?)";
            $params[] = $maLoTrinh;
        }

        if ($keyword !== null && trim($keyword) !== '') {
            $kw = '%' . trim($keyword) . '%';
            $sql .= " AND (bh.TieuDe LIKE ? OR bh.MoTa LIKE ?)";
            $params[] = $kw;
            $params[] = $kw;
        }

        $sql .= " ORDER BY bh.ThuTu ASC, bh.MaBaiHoc ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Lấy thông tin chi tiết một bài học theo mã.
     */
    public function getById(int $id): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare("SELECT * FROM bai_hoc WHERE MaBaiHoc = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Lấy danh sách video của bài học (mặc định chỉ lấy video đang bật).
     */
    public function getVideos(int $maBaiHoc, bool $onlyActive = true): array {
        if (!$this->db) return [];
        $sql = "SELECT * FROM video_bai_giang WHERE MaBaiHoc = ?";
        if ($onlyActive) {
            $sql .= " AND TrangThai = 'active'";
        }
        $sql .= " ORDER BY ThuTu ASC, MaVideo ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$maBaiHoc]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy các đề trắc nghiệm gắn với bài học kèm số câu hỏi hiện có.
     */
    public function getDeTracNghiem(int $maBaiHoc): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT dt.*,
                    (SELECT COUNT(*) FROM cau_hoi ch WHERE ch.MaDe = dt.MaDe) AS SoCauHienCo
             FROM de_trac_nghiem dt
             WHERE dt.MaBaiHoc = ?
             ORDER BY dt.MaDe ASC"
        );
        $stmt->execute([$maBaiHoc]);
        return $stmt->fetchAll();
    }

    /**
     * Đếm tổng số bài học trong hệ thống.
     */
    public function countAll(): int {
        if (!$this->db) return 0;
        return (int)$this->db->query("SELECT COUNT(*) FROM bai_hoc")->fetchColumn();
    }

    // ── Phần quản trị bài học & video (Admin) ───────────────────────────────

    /** Tạo bài học mới, trả về mã bài học vừa tạo. */
    public function create(string $tieuDe, ?string $moTa, string $khoiLop, int $thuTu): int {
        if (!$this->db) return 0;
        if (!in_array($khoiLop, ['10', '11', '12', 'on-thi'], true)) $khoiLop = '10';
        $stmt = $this->db->prepare(
            "INSERT INTO bai_hoc (TieuDe, MoTa, KhoiLop, ThuTu) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$tieuDe, $moTa, $khoiLop, $thuTu]);
        return (int)$this->db->lastInsertId();
    }

    /** Cập nhật thông tin bài học. */
    public function update(int $maBaiHoc, string $tieuDe, ?string $moTa, string $khoiLop, int $thuTu): bool {
        if (!$this->db) return false;
        if (!in_array($khoiLop, ['10', '11', '12', 'on-thi'], true)) $khoiLop = '10';
        $stmt = $this->db->prepare(
            "UPDATE bai_hoc SET TieuDe = ?, MoTa = ?, KhoiLop = ?, ThuTu = ? WHERE MaBaiHoc = ?"
        );
        return $stmt->execute([$tieuDe, $moTa, $khoiLop, $thuTu, $maBaiHoc]);
    }

    /** Xóa bài học (video và dòng gắn lộ trình tự xóa theo CASCADE, đề chuyển MaBaiHoc = NULL). */
    public function delete(int $maBaiHoc): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare("DELETE FROM bai_hoc WHERE MaBaiHoc = ?");
        return $stmt->execute([$maBaiHoc]);
    }

    /** Chi tiết một video theo mã. */
    public function getVideoById(int $maVideo): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare("SELECT * FROM video_bai_giang WHERE MaVideo = ?");
        $stmt->execute([$maVideo]);
        return $stmt->fetch() ?: null;
    }

    /** Thêm video vào bài học. */
    public function createVideo(int $maBaiHoc, string $tieuDe, ?string $moTa, string $loaiNguon, string $duongDan, int $thuTu, string $trangThai): bool {
        if (!$this->db) return false;
        if (!in_array($loaiNguon, ['youtube', 'google_drive', 'upload'], true)) $loaiNguon = 'youtube';
        if (!in_array($trangThai, ['active', 'hidden'], true)) $trangThai = 'active';
        $stmt = $this->db->prepare(
            "INSERT INTO video_bai_giang (MaBaiHoc, TieuDe, MoTa, LoaiNguon, DuongDan, ThuTu, TrangThai)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        return $stmt->execute([$maBaiHoc, $tieuDe, $moTa, $loaiNguon, $duongDan, $thuTu, $trangThai]);
    }

    /** Cập nhật một video (kể cả ẩn/hiện bằng TrangThai). */
    public function updateVideo(int $maVideo, string $tieuDe, ?string $moTa, string $loaiNguon, string $duongDan, int $thuTu, string $trangThai): bool {
        if (!$this->db) return false;
        if (!in_array($loaiNguon, ['youtube', 'google_drive', 'upload'], true)) $loaiNguon = 'youtube';
        if (!in_array($trangThai, ['active', 'hidden'], true)) $trangThai = 'active';
        $stmt = $this->db->prepare(
            "UPDATE video_bai_giang
             SET TieuDe = ?, MoTa = ?, LoaiNguon = ?, DuongDan = ?, ThuTu = ?, TrangThai = ?
             WHERE MaVideo = ?"
        );
        return $stmt->execute([$tieuDe, $moTa, $loaiNguon, $duongDan, $thuTu, $trangThai, $maVideo]);
    }

    /** Xóa một video khỏi bài học. */
    public function deleteVideo(int $maVideo): bool {
        if (!$this->db) return false;
        $stmt = $this->db->prepare("DELETE FROM video_bai_giang WHERE MaVideo = ?");
        return $stmt->execute([$maVideo]);
    }


    /** Số thứ tự hiển thị tiếp theo khi thêm bài học mới. */
    public function getThuTuTiepTheo(): int {
        if (!$this->db) return 1;
        return (int)$this->db->query("SELECT COALESCE(MAX(ThuTu), 0) + 1 FROM bai_hoc")->fetchColumn();
    }
}
