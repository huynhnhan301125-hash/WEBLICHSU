<?php
require_once APP_ROOT . '/models/DeTracNghiem.php';
require_once APP_ROOT . '/models/LuotLamBai.php';

/**
 * Xử lý nghiệp vụ sinh đề ngẫu nhiên và chấm điểm bài thi trắc nghiệm.
 */
class ExamService {
    private DeTracNghiem $deModel;
    private LuotLamBai   $luotModel;

    public function __construct() {
        $this->deModel   = new DeTracNghiem();
        $this->luotModel = new LuotLamBai();
    }

    /**
     * Kiểm tra đủ số câu hỏi, bốc ngẫu nhiên đề thi và xóa đáp án đúng trước khi gửi ra giao diện.
     */
    public function sinhDe(int $maDe): array {
        $de = $this->deModel->getById($maDe);
        if (!$de) {
            return ['error' => 'Đề thi không tồn tại trong hệ thống.'];
        }

        $soCau   = max(1, (int)($de['SoCauHoi'] ?? 10));
        $tongKho = $this->deModel->countCauHoiByDe($maDe);
        if ($tongKho < $soCau) {
            return [
                'error' => "Đề thi \"{$de['TenDe']}\" yêu cầu {$soCau} câu hỏi nhưng hiện kho chỉ có {$tongKho} câu. Vui lòng quay lại sau!"
            ];
        }

        $cauHoi = $this->deModel->getRandomCauHoi($maDe, $soCau);
        // Xóa đáp án đúng và giải thích để không lộ dữ liệu khi render phòng thi
        foreach ($cauHoi as &$cau) {
            unset($cau['DapAnDung'], $cau['GiaiThich']);
        }
        unset($cau);

        return ['de' => $de, 'cau_hoi' => $cauHoi];
    }

    /**
     * Chấm điểm trên toàn bộ danh sách câu đã bốc (kể cả câu bỏ trống) và lưu chi tiết vào CSDL.
     */
    public function chamDiem(int $maLuotLam, array $cauHoiIds, array $traLoi, int $maDe): float {
        $cauHoiAll = $this->deModel->getCauHoi($maDe);
        $bangDapAn = [];
        foreach ($cauHoiAll as $c) {
            $bangDapAn[(int)$c['MaCauHoi']] = strtoupper(trim((string)$c['DapAnDung']));
        }

        if (empty($cauHoiIds)) {
            $cauHoiIds = array_keys($bangDapAn);
        }

        $dung = 0;
        $tong = count($cauHoiIds);

        foreach ($cauHoiIds as $maCauHoiRaw) {
            $maCauHoi  = (int)$maCauHoiRaw;
            $chonRaw   = isset($traLoi[$maCauHoi]) ? strtoupper(trim((string)$traLoi[$maCauHoi])) : '';
            $dapAnChon = in_array($chonRaw, ['A', 'B', 'C', 'D'], true) ? $chonRaw : null;

            $laDung = ($dapAnChon !== null && isset($bangDapAn[$maCauHoi]) && $bangDapAn[$maCauHoi] === $dapAnChon);
            $this->luotModel->luuChiTiet($maLuotLam, $maCauHoi, $dapAnChon, $laDung);
            if ($laDung) {
                $dung++;
            }
        }

        return $tong > 0 ? round(($dung / $tong) * 10, 2) : 0.0;
    }
}
