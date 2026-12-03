<?php
/**
 * Model thao tác ngân hàng câu hỏi trên bảng `cau_hoi` (dùng cho quản trị câu hỏi).
 */
class CauHoi {
    private ?PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Lấy danh sách câu hỏi thuộc một đề trắc nghiệm.
     */
    public function getByDe(int $maDe): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare("SELECT * FROM cau_hoi WHERE MaDe = ? ORDER BY MaCauHoi ASC");
        $stmt->execute([$maDe]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy chi tiết một câu hỏi theo mã ID.
     */
    public function getById(int $id): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare("SELECT * FROM cau_hoi WHERE MaCauHoi = ?");
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}
