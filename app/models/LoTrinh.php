<?php
/**
 * Model truy vấn lộ trình học tập và các bài học thuộc lộ trình.
 */
class LoTrinh {
    private ?PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Lấy danh sách lộ trình (kèm số bài học), có thể lọc theo khối lớp.
     */
    public function getAll(?string $khoiLop = null): array {
        if (!$this->db) return [];

        $sql = "SELECT lt.*,
                       (SELECT COUNT(*) FROM lo_trinh_bai_hoc lbh WHERE lbh.MaLoTrinh = lt.MaLoTrinh) AS SoBaiHoc
                FROM lo_trinh lt";
        $params = [];

        $validLop = ['10', '11', '12', 'on-thi'];
        if ($khoiLop !== null && in_array($khoiLop, $validLop, true)) {
            $sql .= " WHERE lt.KhoiLop = ?";
            $params[] = $khoiLop;
        }

        $sql .= " ORDER BY lt.ThuTu ASC, lt.MaLoTrinh ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Lấy chi tiết một lộ trình theo mã.
     */
    public function getById(int $id): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare("SELECT * FROM lo_trinh WHERE MaLoTrinh = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Lấy các bài học thuộc một lộ trình (kèm số video, số đề thi và lọc theo từ khóa).
     */
    public function getBaiHocByLoTrinh(int $maLoTrinh, ?string $keyword = null): array {
        if (!$this->db) return [];

        $sql = "SELECT bh.*, lbh.ThuTu AS ThuTuTrongLo,
                       (SELECT COUNT(*) FROM video_bai_giang v WHERE v.MaBaiHoc = bh.MaBaiHoc AND v.TrangThai = 'active') AS SoVideo,
                       (SELECT COUNT(*) FROM de_trac_nghiem d WHERE d.MaBaiHoc = bh.MaBaiHoc) AS SoDeThi
                FROM bai_hoc bh
                JOIN lo_trinh_bai_hoc lbh ON bh.MaBaiHoc = lbh.MaBaiHoc
                WHERE lbh.MaLoTrinh = ?";
        $params = [$maLoTrinh];

        if ($keyword !== null && trim($keyword) !== '') {
            $kw = '%' . trim($keyword) . '%';
            $sql .= " AND (bh.TieuDe LIKE ? OR bh.MoTa LIKE ?)";
            $params[] = $kw;
            $params[] = $kw;
        }

        $sql .= " ORDER BY lbh.ThuTu ASC, bh.ThuTu ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
