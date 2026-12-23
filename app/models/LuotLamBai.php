<?php
/**
 * Model quản lý lượt làm bài, chi tiết câu trả lời, tiến độ và bảng xếp hạng.
 */
class LuotLamBai {
    private ?PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Khởi tạo một lượt làm bài mới khi học viên vào phòng thi.
     */
    public function batDauLam(int $maTaiKhoan, int $maDe): int {
        if (!$this->db) return 0;
        $stmt = $this->db->prepare(
            "INSERT INTO luot_lam_bai (MaTaiKhoan, MaDe, ThoiGianBatDau) VALUES (?, ?, NOW())"
        );
        $stmt->execute([$maTaiKhoan, $maDe]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Lưu kết quả trả lời của từng câu hỏi trong lượt làm bài.
     */
    public function luuChiTiet(int $maLuotLam, int $maCauHoi, ?string $dapAnChon, bool $laCauDung): void {
        if (!$this->db) return;
        $stmt = $this->db->prepare(
            "INSERT INTO chi_tiet_tra_loi (MaLuotLam, MaCauHoi, DapAnChon, LaCauDung) VALUES (?, ?, ?, ?)"
        );
        $stmt->execute([$maLuotLam, $maCauHoi, $dapAnChon, $laCauDung ? 1 : 0]);
    }

    /**
     * Cập nhật điểm số, thời gian làm và thời điểm nộp bài khi hoàn tất.
     */
    public function nopBai(int $maLuotLam, float $diem, int $thoiGianLam): void {
        if (!$this->db) return;
        $stmt = $this->db->prepare(
            "UPDATE luot_lam_bai SET ThoiGianNopBai = NOW(), ThoiGianLamBai = ?, Diem = ? WHERE MaLuotLam = ?"
        );
        $stmt->execute([$thoiGianLam, $diem, $maLuotLam]);
    }

    /**
     * Tìm mã lượt làm bài tốt nhất cho từng đề của một học viên (ưu tiên điểm cao, cùng điểm chọn nhanh nhất).
     */
    public function getBestAttemptIdsByUser(int $maTaiKhoan): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT llb.MaDe, llb.MaLuotLam
             FROM luot_lam_bai llb
             WHERE llb.MaTaiKhoan = ?
               AND llb.Diem IS NOT NULL
               AND llb.ThoiGianNopBai IS NOT NULL
               AND NOT EXISTS (
                   SELECT 1 FROM luot_lam_bai llb2
                   WHERE llb2.MaTaiKhoan = llb.MaTaiKhoan
                     AND llb2.MaDe = llb.MaDe
                     AND llb2.Diem IS NOT NULL
                     AND llb2.ThoiGianNopBai IS NOT NULL
                     AND (
                         llb2.Diem > llb.Diem
                         OR (llb2.Diem = llb.Diem AND COALESCE(llb2.ThoiGianLamBai, 999999) < COALESCE(llb.ThoiGianLamBai, 999999))
                         OR (llb2.Diem = llb.Diem AND COALESCE(llb2.ThoiGianLamBai, 999999) = COALESCE(llb.ThoiGianLamBai, 999999) AND llb2.MaLuotLam < llb.MaLuotLam)
                     )
               )"
        );
        $stmt->execute([$maTaiKhoan]);
        $map = [];
        foreach ($stmt->fetchAll() as $row) {
            $map[(int)$row['MaDe']] = (int)$row['MaLuotLam'];
        }
        return $map;
    }

    /**
     * Lấy lịch sử các lượt đã nộp của học viên, gắn cờ lượt tốt nhất theo từng đề.
     */
    public function getLichSu(int $maTaiKhoan, int $limit = 30): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT llb.*, dt.TenDe, dt.DiemDat, dt.LoaiDe,
                    (SELECT COUNT(*) FROM chi_tiet_tra_loi c WHERE c.MaLuotLam = llb.MaLuotLam AND c.LaCauDung = 0) AS SoCauSai
             FROM luot_lam_bai llb
             JOIN de_trac_nghiem dt ON llb.MaDe = dt.MaDe
             WHERE llb.MaTaiKhoan = ?
               AND llb.Diem IS NOT NULL
               AND llb.ThoiGianNopBai IS NOT NULL
             ORDER BY llb.ThoiGianNopBai DESC, llb.MaLuotLam DESC
             LIMIT ?"
        );
        $stmt->bindValue(1, $maTaiKhoan, PDO::PARAM_INT);
        $stmt->bindValue(2, max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $bestMap = $this->getBestAttemptIdsByUser($maTaiKhoan);
        foreach ($rows as &$r) {
            $r['LaLuotTotNhat'] = isset($bestMap[(int)$r['MaDe']]) && $bestMap[(int)$r['MaDe']] === (int)$r['MaLuotLam'];
        }
        unset($r);
        return $rows;
    }

    /**
     * Lấy thông tin một lượt làm bài kèm cấu hình đề thi tương ứng.
     */
    public function getById(int $maLuotLam): ?array {
        if (!$this->db) return null;
        $stmt = $this->db->prepare(
            "SELECT llb.*, dt.TenDe, dt.DiemDat, dt.SoCauHoi, dt.ThoiGianGioiHan,
                    dt.HienThiBXH, dt.SoViTriBXH, dt.MaBaiHoc, dt.LoaiDe
             FROM luot_lam_bai llb
             JOIN de_trac_nghiem dt ON llb.MaDe = dt.MaDe
             WHERE llb.MaLuotLam = ?"
        );
        $stmt->execute([$maLuotLam]);
        return $stmt->fetch() ?: null;
    }

    /**
     * Lấy chi tiết từng câu đã làm (kèm đáp án đúng và lời giải) để xem kết quả.
     */
    public function getChiTietTraLoi(int $maLuotLam): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT cttl.*, ch.NoiDung, ch.DapAnA, ch.DapAnB, ch.DapAnC, ch.DapAnD,
                    ch.DapAnDung, ch.GiaiThich, ch.DoKho
             FROM chi_tiet_tra_loi cttl
             JOIN cau_hoi ch ON cttl.MaCauHoi = ch.MaCauHoi
             WHERE cttl.MaLuotLam = ?
             ORDER BY cttl.MaChiTiet ASC"
        );
        $stmt->execute([$maLuotLam]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy riêng danh sách các câu làm sai hoặc bỏ trống trong một lượt thi.
     */
    public function getCauSaiByLuot(int $maLuotLam): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT cttl.*, ch.NoiDung, ch.DapAnA, ch.DapAnB, ch.DapAnC, ch.DapAnD,
                    ch.DapAnDung, ch.GiaiThich, ch.DoKho
             FROM chi_tiet_tra_loi cttl
             JOIN cau_hoi ch ON cttl.MaCauHoi = ch.MaCauHoi
             WHERE cttl.MaLuotLam = ? AND cttl.LaCauDung = 0
             ORDER BY cttl.MaChiTiet ASC"
        );
        $stmt->execute([$maLuotLam]);
        return $stmt->fetchAll();
    }

    /**
     * Lấy danh sách mã bài học mà học viên đã có ít nhất một lượt thi đạt điểm chuẩn.
     */
    public function getCompletedBaiHocIds(int $maTaiKhoan): array {
        if (!$this->db) return [];
        $stmt = $this->db->prepare(
            "SELECT DISTINCT dt.MaBaiHoc
             FROM luot_lam_bai llb
             JOIN de_trac_nghiem dt ON llb.MaDe = dt.MaDe
             WHERE llb.MaTaiKhoan = ?
               AND llb.ThoiGianNopBai IS NOT NULL
               AND llb.Diem IS NOT NULL
               AND dt.MaBaiHoc IS NOT NULL
               AND llb.Diem >= dt.DiemDat"
        );
        $stmt->execute([$maTaiKhoan]);
        return array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    /**
     * Tính toán các chỉ số tiến độ học tập (% hoàn thành, số bài đạt, điểm trung bình, số lượt thi).
     */
    public function getThongKeHocTap(int $maTaiKhoan): array {
        $result = [
            'so_bai_tong'       => 0,
            'so_bai_hoan_thanh' => 0,
            'tien_do_pct'       => 0,
            'tong_luot_thi'     => 0,
            'diem_trung_binh'   => null,
        ];
        if (!$this->db) return $result;

        $totalLessons = (int)$this->db->query("SELECT COUNT(DISTINCT MaBaiHoc) FROM de_trac_nghiem WHERE MaBaiHoc IS NOT NULL")->fetchColumn();
        $completedIds = $this->getCompletedBaiHocIds($maTaiKhoan);

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS tong_luot, AVG(Diem) AS diem_tb
             FROM luot_lam_bai
             WHERE MaTaiKhoan = ? AND ThoiGianNopBai IS NOT NULL AND Diem IS NOT NULL"
        );
        $stmt->execute([$maTaiKhoan]);
        $agg = $stmt->fetch();

        $doneCount = count($completedIds);
        $result['so_bai_tong']       = $totalLessons;
        $result['so_bai_hoan_thanh'] = $doneCount;
        $result['tien_do_pct']       = $totalLessons > 0 ? min(100, (int)round(($doneCount / $totalLessons) * 100)) : 0;
        $result['tong_luot_thi']     = (int)($agg['tong_luot'] ?? 0);
        $result['diem_trung_binh']   = ($result['tong_luot_thi'] > 0 && $agg['diem_tb'] !== null)
            ? round((float)$agg['diem_tb'], 2)
            : null;

        return $result;
    }

    /**
     * Lấy bảng xếp hạng theo đề thi: mỗi học viên chỉ giữ đúng 1 lượt tốt nhất và loại tài khoản bị khóa.
     */
    public function getBangXepHang(int $maDe, int $limit = 10): array {
        if (!$this->db) return [];
        $safeLimit = min(100, max(1, $limit));

        // Dùng NOT EXISTS để giữ trọn vẹn cặp (Diem, ThoiGianLamBai) của đúng 1 lượt tốt nhất thay vì MAX/MIN chéo lượt
        $stmt = $this->db->prepare(
            "SELECT llb.MaTaiKhoan, tk.HoTen, tk.TenDangNhap,
                    llb.Diem AS DiemCao, llb.ThoiGianLamBai AS ThoiGianNhanh, llb.ThoiGianNopBai
             FROM luot_lam_bai llb
             JOIN tai_khoan tk ON llb.MaTaiKhoan = tk.MaTaiKhoan
             WHERE llb.MaDe = ?
               AND llb.Diem IS NOT NULL
               AND llb.ThoiGianNopBai IS NOT NULL
               AND tk.TrangThai = 'active'
               AND NOT EXISTS (
                   SELECT 1 FROM luot_lam_bai llb2
                   WHERE llb2.MaDe = llb.MaDe
                     AND llb2.MaTaiKhoan = llb.MaTaiKhoan
                     AND llb2.Diem IS NOT NULL
                     AND llb2.ThoiGianNopBai IS NOT NULL
                     AND (
                         llb2.Diem > llb.Diem
                         OR (llb2.Diem = llb.Diem AND COALESCE(llb2.ThoiGianLamBai, 999999) < COALESCE(llb.ThoiGianLamBai, 999999))
                         OR (llb2.Diem = llb.Diem AND COALESCE(llb2.ThoiGianLamBai, 999999) = COALESCE(llb.ThoiGianLamBai, 999999) AND llb2.MaLuotLam < llb.MaLuotLam)
                     )
               )
             ORDER BY llb.Diem DESC, llb.ThoiGianLamBai ASC, llb.MaLuotLam ASC
             LIMIT ?"
        );
        $stmt->bindValue(1, $maDe, PDO::PARAM_INT);
        $stmt->bindValue(2, $safeLimit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Lấy bảng xếp hạng riêng trong phạm vi thành viên của một nhóm học tập.
     */
    public function getBangXepHangNhom(int $maDe, int $maNhom, int $limit = 10): array {
        if (!$this->db) return [];
        $safeLimit = min(100, max(1, $limit));

        $stmt = $this->db->prepare(
            "SELECT llb.MaTaiKhoan, tk.HoTen, tk.TenDangNhap,
                    llb.Diem AS DiemCao, llb.ThoiGianLamBai AS ThoiGianNhanh, llb.ThoiGianNopBai
             FROM luot_lam_bai llb
             JOIN tai_khoan tk ON llb.MaTaiKhoan = tk.MaTaiKhoan
             JOIN nhom_hoc_vien nhv ON tk.MaTaiKhoan = nhv.MaTaiKhoan AND nhv.MaNhom = ?
             WHERE llb.MaDe = ?
               AND llb.Diem IS NOT NULL
               AND llb.ThoiGianNopBai IS NOT NULL
               AND tk.TrangThai = 'active'
               AND NOT EXISTS (
                   SELECT 1 FROM luot_lam_bai llb2
                   WHERE llb2.MaDe = llb.MaDe
                     AND llb2.MaTaiKhoan = llb.MaTaiKhoan
                     AND llb2.Diem IS NOT NULL
                     AND llb2.ThoiGianNopBai IS NOT NULL
                     AND (
                         llb2.Diem > llb.Diem
                         OR (llb2.Diem = llb.Diem AND COALESCE(llb2.ThoiGianLamBai, 999999) < COALESCE(llb.ThoiGianLamBai, 999999))
                         OR (llb2.Diem = llb.Diem AND COALESCE(llb2.ThoiGianLamBai, 999999) = COALESCE(llb.ThoiGianLamBai, 999999) AND llb2.MaLuotLam < llb.MaLuotLam)
                     )
               )
             ORDER BY llb.Diem DESC, llb.ThoiGianLamBai ASC, llb.MaLuotLam ASC
             LIMIT ?"
        );
        $stmt->bindValue(1, $maNhom, PDO::PARAM_INT);
        $stmt->bindValue(2, $maDe, PDO::PARAM_INT);
        $stmt->bindValue(3, $safeLimit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
