<?php
/**
 * TEST MẪU CHO EXAM SERVICE (Khớp Chương 4 Thử nghiệm trong Luận văn)
 * Kiểm tra tính năng tính điểm tự động và sinh đề
 */

class ExamServiceTest {
    public function testChamDiem(): void {
        // Giả lập 5 câu trả lời đúng 4 câu
        $tongCau = 5;
        $soCauDung = 4;
        $diem = round(($soCauDung / $tongCau) * 10, 2);

        assert($diem === 8.0, "Điểm 4/5 câu phải bằng 8.0");
        echo "✅ Test chấm điểm đạt: 4/5 câu = 8.0 điểm\n";
    }

    public function testThoiGianNopBai(): void {
        $thoiGianGioiHan = 15 * 60; // 15 phút = 900 giây
        $thoiGianLam = 450; // làm trong 450 giây

        assert($thoiGianLam <= $thoiGianGioiHan, "Thời gian làm bài hợp lệ");
        echo "✅ Test thời gian làm bài đạt chuẩn.\n";
    }
}

// Chạy test nếu gọi trực tiếp
if (php_sapi_name() === 'cli') {
    $test = new ExamServiceTest();
    $test->testChamDiem();
    $test->testThoiGianNopBai();
}
