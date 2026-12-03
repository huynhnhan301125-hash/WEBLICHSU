<?php
require_once APP_ROOT . '/models/LoTrinh.php';
require_once APP_ROOT . '/models/DeTracNghiem.php';

/**
 * Điều khiển trang chủ công khai.
 */
class HomeController extends Controller {
    /**
     * Lấy số liệu tổng quan, lộ trình học và 1 đề thi mẫu để hiển thị Trang chủ.
     */
    public function index(): void {
        $stats        = getSiteStats();
        $loTrinhModel = new LoTrinh();
        $deModel      = new DeTracNghiem();

        $loTrinhList = $loTrinhModel->getAll();
        $deList      = $deModel->getAll();

        $featuredDe = null;
        foreach ($deList as $de) {
            if (($de['LoaiDe'] ?? '') === 'ThiThu') {
                $featuredDe = $de;
                break;
            }
        }
        if (!$featuredDe && !empty($deList)) {
            $featuredDe = $deList[0];
        }

        $this->render('home/index', [
            'pageTitle'   => 'Sử Việt — Học Lịch Sử THPT & ĐGNL online',
            'stats'       => $stats,
            'lo_trinh'    => $loTrinhList,
            'featured_de' => $featuredDe,
            'isHomePage'  => true,
        ]);
    }
}
