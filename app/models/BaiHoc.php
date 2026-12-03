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
    public function getAll(?string $khoiLop = null, ?string $keyword = null): array {
        if (!$this->db) return [];

        $sql = "SELECT bh.*,
                       (SELECT COUNT(*) FROM video_bai_giang v WHERE v.MaBaiHoc = bh.MaBaiHoc AND v.TrangThai = 'active') AS SoVideo,
                       (SELECT COUNT(*) FROM de_trac_nghiem d WHERE d.MaBaiHoc = bh.MaBaiHoc) AS SoDeThi
                FROM bai_hoc bh
                WHERE 1 = 1";
        $params = [];

        $validLop = ['10', '11', '12', 'on-thi'];
        if ($khoiLop !== null && in_array($khoiLop, $validLop, true)) {
            $sql .= " AND bh.KhoiLop = ?";
            $params[] = $khoiLop;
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
}
