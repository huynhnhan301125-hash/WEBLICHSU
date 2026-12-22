<?php
require_once APP_ROOT . '/models/TaiKhoan.php';
require_once APP_ROOT . '/models/LoTrinh.php';
require_once APP_ROOT . '/models/BaiHoc.php';
require_once APP_ROOT . '/models/LuotXemVideo.php';
require_once APP_ROOT . '/models/DeTracNghiem.php';
require_once APP_ROOT . '/models/LuotLamBai.php';
require_once APP_ROOT . '/models/NhomHoc.php';
require_once APP_ROOT . '/models/NhomHocTap.php';
require_once APP_ROOT . '/services/ExamService.php';

/**
 * Điều khiển toàn bộ luồng học tập, xem video, làm bài thi và xem kết quả của Học viên.
 */
class StudentController extends Controller {

    /**
     * Hiển thị Bảng học tập: thống kê tiến độ và nhúng iframe nội dung để lọc/tìm kiếm không reload toàn trang.
     */
    public function dashboard(): void {
        Auth::requireLogin();
        $user   = Auth::getCurrentUser();
        $userId = (int)$user['id'];

        $lop = trim($_GET['lop'] ?? 'all');
        if (!in_array($lop, ['all', '10', '11', '12', 'on-thi'], true)) {
            $lop = 'all';
        }
        $filterLop = ($lop !== 'all') ? $lop : null;
        $loTrinhId = (int)($_GET['lotrinh'] ?? 0);
        $keyword   = trim($_GET['q'] ?? '');
        $tab       = trim($_GET['tab'] ?? '');
        if ($tab === '') {
            $tab = ($keyword !== '') ? 'tat-ca' : (($lop === 'on-thi') ? 'de-thi' : 'lo-trinh');
        }
        if (!in_array($tab, ['lo-trinh', 'tat-ca', 'de-thi', 'nhom-hoc', 'lich-su'], true)) {
            $tab = 'lo-trinh';
        }

        $luotModel = new LuotLamBai();

        $loTrinhModel = new LoTrinh();
        $bhModel      = new BaiHoc();
        $deModel      = new DeTracNghiem();
        $nhomModel    = new NhomHoc();

        $selectedLoTrinh = $loTrinhId > 0 ? $loTrinhModel->getById($loTrinhId) : null;
        $danhSachLoTrinh = $loTrinhId > 0
            ? ($selectedLoTrinh ? [$selectedLoTrinh] : [])
            : $loTrinhModel->getAll($filterLop);

        foreach ($danhSachLoTrinh as &$lt) {
            $lt['danh_sach_bai'] = $loTrinhModel->getBaiHocByLoTrinh((int)$lt['MaLoTrinh'], $keyword);
        }
        unset($lt);

        $groupFlash = $_SESSION['student_group_flash'] ?? null;
        unset($_SESSION['student_group_flash']);

        $this->render('student/dashboard', [
            'pageTitle'         => 'Bảng học tập — Sử Việt',
            'user'              => $user,
            'thong_ke'          => $luotModel->getThongKeHocTap($userId),
            'isHomePage'        => false,
            'lop'               => $lop,
            'tab'               => $tab,
            'keyword'           => $keyword,
            'selected_lo_trinh' => $selectedLoTrinh,
            'lo_trinh'          => $danhSachLoTrinh,
            'tat_ca_bai'        => $bhModel->getAll($filterLop, $keyword),
            'danh_sach_de'      => $deModel->getAll($filterLop),
            'nhom_hoc'          => $nhomModel->getNhomCuaHocVien($userId),
            'nhom_giao_vien'    => (new NhomHocTap())->getNhomCuaHocVien($userId),
            'group_flash'       => $groupFlash,
            'lich_su'           => $luotModel->getLichSu($userId, 30),
            'completed_ids'     => $luotModel->getCompletedBaiHocIds($userId),
        ]);
    }

    /**
     * Xử lý học viên nhập mã tham gia nhóm học tập do giáo viên tạo.
     */
    public function thamGiaNhom(): void {
        Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/hoc-vien?tab=nhom-hoc');
            return;
        }

        $user      = Auth::getCurrentUser();
        $userId    = (int)$user['id'];
        $maThamGia = strtoupper(trim((string)($_POST['ma_tham_gia'] ?? '')));
        $isPartial = !empty($_POST['partial']);

        if ($maThamGia === '') {
            $_SESSION['student_group_flash'] = [
                'type'    => 'error',
                'message' => 'Vui lòng nhập mã tham gia nhóm do giáo viên cung cấp.',
            ];
            $this->redirect($isPartial ? '/hoc-vien?partial=1&tab=nhom-hoc' : '/hoc-vien?tab=nhom-hoc');
            return;
        }

        $nhomModel = new NhomHoc();
        $nhom      = $nhomModel->findByMaThamGia($maThamGia);

        // Mã SV-XXXX là nhóm giáo viên: nối hai hệ thống nhóm tại đây
        if (!$nhom) {
            $nhomGVModel = new NhomHocTap();
            $nhomGV      = $nhomGVModel->findByJoinCode($maThamGia);
            if ($nhomGV && $nhomGV['TrangThai'] === 'active') {
                $maNhomGV = (int)$nhomGV['MaNhom'];
                if ($nhomGVModel->isMember($maNhomGV, $userId)) {
                    $_SESSION['student_group_flash'] = [
                        'type'    => 'success',
                        'message' => 'Bạn đã tham gia nhóm "' . $nhomGV['TenNhom'] . '" trước đó rồi.',
                    ];
                } else {
                    $nhomGVModel->addMember($maNhomGV, $userId);
                    $_SESSION['student_group_flash'] = [
                        'type'    => 'success',
                        'message' => 'Tham gia thành công nhóm "' . $nhomGV['TenNhom'] . '" (GV: ' . $nhomGV['TenGiaoVien'] . ').',
                    ];
                }
                $this->redirect('/hoc-vien?tab=nhom-hoc');
                return;
            }
        }

        if (!$nhom) {
            $_SESSION['student_group_flash'] = [
                'type'    => 'error',
                'message' => 'Không tìm thấy nhóm đang hoạt động với mã "' . $maThamGia . '". Vui lòng kiểm tra lại.',
            ];
            $this->redirect($isPartial ? '/hoc-vien?partial=1&tab=nhom-hoc' : '/hoc-vien?tab=nhom-hoc');
            return;
        }

        $maNhom = (int)$nhom['MaNhom'];
        if ($nhomModel->isThanhVien($maNhom, $userId)) {
            $_SESSION['student_group_flash'] = [
                'type'    => 'success',
                'message' => 'Bạn đã tham gia nhóm "' . $nhom['TenNhom'] . '" trước đó rồi.',
            ];
            $this->redirect($isPartial ? '/hoc-vien?partial=1&tab=nhom-hoc' : '/hoc-vien?tab=nhom-hoc');
            return;
        }

        $nhomModel->thamGiaNhom($maNhom, $userId);
        $_SESSION['student_group_flash'] = [
            'type'    => 'success',
            'message' => 'Tham gia thành công nhóm "' . $nhom['TenNhom'] . '" (GV: ' . $nhom['TenGiaoVien'] . ').',
        ];
        $this->redirect($isPartial ? '/hoc-vien?partial=1&tab=nhom-hoc' : '/hoc-vien?tab=nhom-hoc');
    }

    /**
     * Hiển thị chi tiết một nhóm học tập và danh sách bài học, đề thi giáo viên giao cho nhóm.
     */
    public function xemNhom(int $maNhom): void {
        Auth::requireLogin();
        $user      = Auth::getCurrentUser();
        $userId    = (int)$user['id'];
        $nhomModel = new NhomHoc();
        $nhom      = $nhomModel->getByIdForHocVien($maNhom, $userId);

        if (!$nhom) {
            http_response_code(403);
            $this->render('student/nhom-hoc', [
                'pageTitle'  => 'Không thể truy cập nhóm — Sử Việt',
                'nhom'       => null,
                'bai_hoc'    => [],
                'videos'     => [],
                'de_thi'     => [],
                'isHomePage' => false,
            ]);
            return;
        }

        $luotModel       = new LuotLamBai();
        $lxvModel        = new LuotXemVideo();
        $baiHocNhom      = $nhomModel->getBaiHocTrongNhom($maNhom);
        $videoNhom       = $nhomModel->getVideoTrongNhom($maNhom);
        $deThiNhom       = $nhomModel->getDeThiTrongNhom($maNhom);
        $completedIds    = $luotModel->getCompletedBaiHocIds($userId);
        $watchedVideoIds = $lxvModel->getAllWatchedVideoIds($userId);

        $soBaiDat = 0;
        foreach ($baiHocNhom as $bh) {
            if (in_array((int)$bh['MaBaiHoc'], $completedIds, true)) {
                $soBaiDat++;
            }
        }
        $tongBai = count($baiHocNhom);

        $this->render('student/nhom-hoc', [
            'pageTitle'         => e($nhom['TenNhom']) . ' — Nhóm học tập',
            'nhom'              => $nhom,
            'bai_hoc'           => $baiHocNhom,
            'videos'            => $videoNhom,
            'de_thi'            => $deThiNhom,
            'completed_ids'     => $completedIds,
            'watched_video_ids' => $watchedVideoIds,
            'just_watched_video'=> isset($_GET['watched_video']),
            'so_bai_dat'        => $soBaiDat,
            'tong_bai'          => $tongBai,
            'tien_do_pct'       => $tongBai > 0 ? min(100, (int)round(($soBaiDat / $tongBai) * 100)) : 0,
            'isHomePage'        => false,
        ]);
    }

    /**
     * Xử lý học viên rời khỏi một nhóm học tập.
     */
    public function roiNhom(): void {
        Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/hoc-vien?tab=nhom-hoc');
            return;
        }

        $user      = Auth::getCurrentUser();
        $userId    = (int)$user['id'];
        $maNhom    = (int)($_POST['ma_nhom'] ?? 0);
        $nhomModel = new NhomHoc();

        if ($maNhom > 0) {
            $nhomModel->roiNhom($maNhom, $userId);
            $_SESSION['student_group_flash'] = [
                'type'    => 'success',
                'message' => 'Bạn đã rời khỏi nhóm học tập.',
            ];
        }

        $this->redirect('/hoc-vien?tab=nhom-hoc');
    }

    /**
     * Hiển thị trang hồ sơ cá nhân và đổi mật khẩu.
     */
    public function hoSo(): void {
        Auth::requireLogin();
        $user     = Auth::getCurrentUser();
        $tkModel  = new TaiKhoan();
        $taiKhoan = $tkModel->findById((int)$user['id']);

        $this->render('student/ho-so', [
            'pageTitle'  => 'Hồ sơ cá nhân — Sử Việt',
            'tai_khoan'  => $taiKhoan,
            'isHomePage' => false,
        ]);
    }

    /**
     * Xử lý cập nhật thông tin cá nhân hoặc đổi mật khẩu của học viên.
     */
    public function capNhatHoSo(): void {
        Auth::requireLogin();
        $user     = Auth::getCurrentUser();
        $userId   = (int)$user['id'];
        $tkModel  = new TaiKhoan();
        $taiKhoan = $tkModel->findById($userId);

        if (!$taiKhoan) {
            $this->redirect('/dang-xuat');
            return;
        }

        $action  = $_POST['form_action'] ?? 'update_profile';
        $errors  = [];
        $success = null;

        if ($action === 'update_profile') {
            $hoTen = trim($_POST['ho_ten'] ?? '');
            $email = trim($_POST['email'] ?? '');

            if ($hoTen === '') {
                $errors[] = 'Họ và tên không được để trống.';
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Địa chỉ email không hợp lệ.';
            } elseif ($tkModel->emailExistsForOther($email, $userId)) {
                $errors[] = 'Email này đã được sử dụng bởi tài khoản khác.';
            }

            if (empty($errors)) {
                $tkModel->updateProfile($userId, $hoTen, $email);
                Auth::updateSessionHoTen($hoTen);
                $taiKhoan = $tkModel->findById($userId);
                $success  = 'Đã cập nhật thông tin cá nhân thành công!';
            }
        } elseif ($action === 'change_password') {
            $matKhauCu  = $_POST['mat_khau_cu'] ?? '';
            $matKhauMoi = $_POST['mat_khau_moi'] ?? '';
            $xacNhan    = $_POST['xac_nhan_mat_khau'] ?? '';

            $matchedOld = password_verify($matKhauCu, $taiKhoan['MatKhau']) || ($taiKhoan['MatKhau'] === $matKhauCu);
            if (!$matchedOld) {
                $errors[] = 'Mật khẩu hiện tại không chính xác.';
            }
            if (strlen($matKhauMoi) < 6) {
                $errors[] = 'Mật khẩu mới phải có tối thiểu 6 ký tự.';
            }
            if ($matKhauMoi !== $xacNhan) {
                $errors[] = 'Xác nhận mật khẩu mới không khớp.';
            }

            if (empty($errors)) {
                $tkModel->updatePassword($userId, $matKhauMoi);
                $taiKhoan = $tkModel->findById($userId);
                $success  = 'Đổi mật khẩu thành công!';
            }
        }

        $this->render('student/ho-so', [
            'pageTitle'  => 'Hồ sơ cá nhân — Sử Việt',
            'tai_khoan'  => $taiKhoan,
            'errors'     => $errors,
            'success'    => $success,
            'isHomePage' => false,
        ]);
    }

    /**
     * Hiển thị chi tiết bài học (hoặc riêng khung xác nhận video & bài tập khi ?partial=exam).
     */
    public function xemBaiHoc(int $id): void {
        Auth::requireLogin();
        $user      = Auth::getCurrentUser();
        $userId    = (int)$user['id'];
        $partial   = $_GET['partial'] ?? '';
        $bhModel   = new BaiHoc();
        $nhomModel = new NhomHoc();
        $baiHoc    = $bhModel->getById($id);

        if (!$baiHoc) {
            http_response_code(404);
            $this->render($partial === 'exam' ? 'student/bai-hoc-bai-tap' : 'student/bai-hoc', [
                'pageTitle'  => 'Không tìm thấy bài học — Sử Việt',
                'bai_hoc'    => null,
                'videos'     => [],
                'de_thi'     => [],
                'isHomePage' => false,
            ]);
            return;
        }

        $nhomId = (int)($_GET['nhom'] ?? 0);
        if ($nhomId > 0 && !$nhomModel->isThanhVien($nhomId, $userId)) {
            $nhomId = 0;
        }

        $videos = $bhModel->getVideos($id, true);
        $deThi  = $bhModel->getDeTracNghiem($id);

        if ($partial === 'exam') {
            $lxvModel = new LuotXemVideo();
            $this->render('student/bai-hoc-bai-tap', [
                'bai_hoc'           => $baiHoc,
                'videos'            => $videos,
                'de_thi'            => $deThi,
                'nhom_id'           => $nhomId,
                'watched_video_ids' => $lxvModel->getWatchedVideoIds($userId, $id),
                'da_mo_khoa'        => $lxvModel->daXemVideoTrongBai($userId, $id),
                'just_watched'      => isset($_GET['watched']),
                'need_video'        => isset($_GET['need_video']),
            ]);
            return;
        }

        $examFlags = [];
        if ($nhomId > 0) {
            $examFlags['nhom'] = (string)$nhomId;
        }
        if (isset($_GET['watched'])) {
            $examFlags['watched'] = '1';
        }
        if (isset($_GET['need_video'])) {
            $examFlags['need_video'] = '1';
        }
        $examQs = $examFlags ? ('&' . http_build_query($examFlags)) : '';

        $this->render('student/bai-hoc', [
            'pageTitle'       => e($baiHoc['TieuDe']) . ' — Sử Việt',
            'bai_hoc'         => $baiHoc,
            'videos'          => $videos,
            'de_thi'          => $deThi,
            'nhom_id'         => $nhomId,
            'exam_iframe_src' => BASE_URL . '/hoc-vien/bai-hoc/' . $id . '?partial=exam' . $examQs,
            'isHomePage'      => false,
        ]);
    }

    /**
     * Ghi nhận học viên đã xem video bài giảng để mở khóa làm bài kiểm tra.
     */
    public function xacNhanVideo(): void {
        Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/hoc-vien');
            return;
        }

        $user         = Auth::getCurrentUser();
        $userId       = (int)$user['id'];
        $maVideo      = (int)($_POST['ma_video'] ?? 0);
        $maBaiHoc     = (int)($_POST['ma_bai_hoc'] ?? 0);
        $nhomId       = (int)($_POST['nhom'] ?? 0);
        $redirectNhom = (int)($_POST['redirect_nhom'] ?? 0);
        $isPartial    = !empty($_POST['partial']);

        $lxvModel = new LuotXemVideo();
        $video    = $lxvModel->findVideoById($maVideo);

        if ($redirectNhom > 0) {
            if ($video) {
                $lxvModel->ghiNhanXem($userId, $maVideo);
            }
            $this->redirect('/hoc-vien/nhom/' . $redirectNhom . '?watched_video=1#nhom-video');
            return;
        }

        $nhomParam = $nhomId > 0 ? '&nhom=' . $nhomId : '';
        if (!$video || (int)$video['MaBaiHoc'] !== $maBaiHoc) {
            $this->redirect($isPartial ? '/hoc-vien/bai-hoc/' . $maBaiHoc . '?partial=exam' . $nhomParam : '/hoc-vien');
            return;
        }

        $lxvModel->ghiNhanXem($userId, $maVideo);
        $this->redirect($isPartial
            ? '/hoc-vien/bai-hoc/' . $maBaiHoc . '?partial=exam&watched=1' . $nhomParam
            : '/hoc-vien/bai-hoc/' . $maBaiHoc . '?watched=1' . $nhomParam . '#bai-tap');
    }

    /**
     * Mở giao diện phòng thi: kiểm tra điều kiện xem video, khôi phục lượt đang làm dở hoặc sinh đề mới.
     */
    public function phongThi(int $maDe): void {
        Auth::requireLogin();
        $user      = Auth::getCurrentUser();
        $userId    = (int)$user['id'];
        $deModel   = new DeTracNghiem();
        $luotModel = new LuotLamBai();
        $nhomModel = new NhomHoc();

        $de = $deModel->getById($maDe);
        if (!$de) {
            $this->render('student/phong-thi', [
                'pageTitle'  => 'Không tìm thấy đề thi — Sử Việt',
                'exam_error' => 'Đề trắc nghiệm bạn chọn không tồn tại.',
                'isHomePage' => false,
            ]);
            return;
        }

        $nhomId = (int)($_GET['nhom'] ?? 0);
        if ($nhomId > 0 && !$nhomModel->isThanhVien($nhomId, $userId)) {
            $nhomId = 0;
        }

        // Chặn mở phòng thi trực tiếp bằng URL nếu bài học có video mà học viên chưa xem
        if (!empty($de['MaBaiHoc'])) {
            $lxvModel = new LuotXemVideo();
            if (!$lxvModel->daXemVideoTrongBai($userId, (int)$de['MaBaiHoc'])) {
                $nhomParam = $nhomId > 0 ? '&nhom=' . $nhomId : '';
                $this->redirect('/hoc-vien/bai-hoc/' . (int)$de['MaBaiHoc'] . '?need_video=1' . $nhomParam);
                return;
            }
        }

        // Giữ lại lượt đang làm dở trong Session để tránh F5 bị sinh lại đề và reset thời gian
        $maLuotLam = (int)($_SESSION['exam_active_by_de'][$maDe] ?? 0);
        $attempt   = $maLuotLam ? ($_SESSION['exam_attempts'][$maLuotLam] ?? null) : null;

        $canResume = false;
        if ($attempt && (int)$attempt['ma_tai_khoan'] === $userId && time() < (int)$attempt['het_han']) {
            $luotDb = $luotModel->getById($maLuotLam);
            if ($luotDb && $luotDb['ThoiGianNopBai'] === null) {
                $canResume = true;
            }
        }

        if (!$canResume) {
            if ($attempt && (int)$attempt['ma_tai_khoan'] === $userId && time() >= (int)$attempt['het_han']) {
                $luotDb = $luotModel->getById($maLuotLam);
                if ($luotDb && $luotDb['ThoiGianNopBai'] === null) {
                    $this->chotVaChamDiem($maLuotLam, false);
                }
            }

            $service = new ExamService();
            $data    = $service->sinhDe($maDe);
            if (!empty($data['error'])) {
                $this->render('student/phong-thi', [
                    'pageTitle'  => 'Chưa thể mở đề thi — Sử Việt',
                    'de'         => $de,
                    'exam_error' => $data['error'],
                    'isHomePage' => false,
                ]);
                return;
            }

            $maLuotLam = $luotModel->batDauLam($userId, $maDe);
            $limitSec  = max(1, (int)($de['ThoiGianGioiHan'] ?? 15)) * 60;
            $now       = time();

            $attempt = [
                'ma_luot_lam'        => $maLuotLam,
                'ma_tai_khoan'       => $userId,
                'ma_de'              => $maDe,
                'cau_hoi_ids'        => array_map(fn($c) => (int)$c['MaCauHoi'], $data['cau_hoi']),
                'tra_loi'            => [],
                'bat_dau'            => $now,
                'het_han'            => $now + $limitSec,
                'thoi_gian_gioi_han' => $limitSec,
            ];

            $_SESSION['exam_attempts'][$maLuotLam] = $attempt;
            $_SESSION['exam_active_by_de'][$maDe]  = $maLuotLam;
        }

        if ($nhomId > 0) {
            $_SESSION['exam_group_context'][$maLuotLam] = $nhomId;
        }

        $soGiayConLai = max(1, (int)$attempt['het_han'] - time());
        $bxh = [];
        if (!empty($de['HienThiBXH'])) {
            $limitBxh = min(10, max(1, (int)($de['SoViTriBXH'] ?? 5)));
            $bxh = $nhomId > 0
                ? $luotModel->getBangXepHangNhom($maDe, $nhomId, $limitBxh)
                : $luotModel->getBangXepHang($maDe, $limitBxh);
        }

        $this->render('student/phong-thi', [
            'pageTitle'       => 'Phòng thi — ' . e($de['TenDe']),
            'de'              => $de,
            'ma_luot_lam'     => $maLuotLam,
            'nhom_id'         => $nhomId,
            'tong_cau'        => count($attempt['cau_hoi_ids']),
            'so_giay_con_lai' => $soGiayConLai,
            'gio_het_han'     => date('H:i:s', (int)$attempt['het_han']),
            'bxh'             => $bxh,
            'isHomePage'      => false,
        ]);
    }

    /**
     * Hiển thị từng câu hỏi bên trong <iframe> để không làm reset đồng hồ đếm ngược ở trang cha.
     */
    public function cauHoiIframe(): void {
        Auth::requireLogin();
        $user      = Auth::getCurrentUser();
        $userId    = (int)$user['id'];
        $maLuotLam = (int)($_GET['luot'] ?? 0);
        $cauIndex  = max(1, (int)($_GET['cau'] ?? 1));

        $attempt = $_SESSION['exam_attempts'][$maLuotLam] ?? null;
        if (!$attempt || (int)$attempt['ma_tai_khoan'] !== $userId) {
            $this->render('student/phong-thi-cau-hoi', [
                'expired'     => true,
                'ma_luot_lam' => $maLuotLam,
                'message'     => 'Phiên làm bài này đã kết thúc hoặc đã được nộp.',
            ]);
            return;
        }

        if (time() >= (int)$attempt['het_han']) {
            $this->render('student/phong-thi-cau-hoi', [
                'expired'     => true,
                'ma_luot_lam' => $maLuotLam,
                'message'     => 'Đã hết thời gian làm bài! Vui lòng bấm xem kết quả.',
            ]);
            return;
        }

        $deModel   = new DeTracNghiem();
        $questions = $deModel->getCauHoiByIds($attempt['cau_hoi_ids']);
        $total     = count($questions);

        if ($total === 0) {
            $this->render('student/phong-thi-cau-hoi', [
                'expired'     => true,
                'ma_luot_lam' => $maLuotLam,
                'message'     => 'Không tải được danh sách câu hỏi.',
            ]);
            return;
        }

        if ($cauIndex > $total) {
            $cauIndex = $total;
        }

        $currentQuestion = $questions[$cauIndex - 1];
        unset($currentQuestion['DapAnDung'], $currentQuestion['GiaiThich']);

        $this->render('student/phong-thi-cau-hoi', [
            'expired'     => false,
            'ma_luot_lam' => $maLuotLam,
            'cau_so'      => $cauIndex,
            'tong_cau'    => $total,
            'cau_hoi'     => $currentQuestion,
            'cau_hoi_ids' => $attempt['cau_hoi_ids'],
            'tra_loi'     => $attempt['tra_loi'],
            'just_saved'  => isset($_GET['saved']),
        ]);
    }

    /**
     * Lưu đáp án 1 chạm vào Session và tự động chuyển sang câu hỏi kế tiếp trong <iframe>.
     */
    public function luuCauHoiIframe(): void {
        Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/hoc-vien');
            return;
        }

        $user       = Auth::getCurrentUser();
        $userId     = (int)$user['id'];
        $maLuotLam  = (int)($_POST['ma_luot_lam'] ?? 0);
        $cauHienTai = max(1, (int)($_POST['cau_hien_tai'] ?? 1));
        $maCauHoi   = (int)($_POST['ma_cau_hoi'] ?? 0);
        $dapAn      = strtoupper(trim((string)($_POST['dap_an'] ?? '')));

        $attempt = $_SESSION['exam_attempts'][$maLuotLam] ?? null;
        if (!$attempt || (int)$attempt['ma_tai_khoan'] !== $userId) {
            $this->redirect('/hoc-vien/cau-hoi?luot=' . $maLuotLam);
            return;
        }

        if (time() >= (int)$attempt['het_han']) {
            $this->redirect('/hoc-vien/cau-hoi?luot=' . $maLuotLam);
            return;
        }

        if ($maCauHoi > 0 && in_array($maCauHoi, $attempt['cau_hoi_ids'], true) && in_array($dapAn, ['A', 'B', 'C', 'D'], true)) {
            $_SESSION['exam_attempts'][$maLuotLam]['tra_loi'][$maCauHoi] = $dapAn;
        }

        $total   = count($attempt['cau_hoi_ids']);
        $nextCau = ($cauHienTai < $total) ? ($cauHienTai + 1) : $total;

        $this->redirect('/hoc-vien/cau-hoi?luot=' . $maLuotLam . '&cau=' . $nextCau . '&saved=1');
    }

    /**
     * Xử lý nộp bài thủ công khi học viên bấm nút hoàn thành.
     */
    public function nopBai(): void {
        Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/hoc-vien');
            return;
        }
        $maLuotLam = (int)($_POST['ma_luot_lam'] ?? 0);
        if ($maLuotLam <= 0 && !empty($_SESSION['exam_attempts'])) {
            $keys = array_keys($_SESSION['exam_attempts']);
            $maLuotLam = (int)end($keys);
        }
        $this->chotVaChamDiem($maLuotLam, true);
    }

    /**
     * Tự động nộp bài khi hết thời gian làm bài (được gọi qua meta refresh).
     */
    public function tuDongNop(): void {
        Auth::requireLogin();
        $maLuotLam = (int)($_GET['luot'] ?? 0);
        $this->chotVaChamDiem($maLuotLam, true);
    }

    /**
     * Chốt điểm lượt làm bài, chống chấm trùng nếu đã nộp và xóa phiên thi tạm.
     */
    private function chotVaChamDiem(int $maLuotLam, bool $redirectToResult): void {
        $user   = Auth::getCurrentUser();
        $userId = (int)$user['id'];

        if ($maLuotLam <= 0) {
            if ($redirectToResult) {
                $this->redirect('/hoc-vien');
            }
            return;
        }

        $luotModel = new LuotLamBai();
        $luot      = $luotModel->getById($maLuotLam);
        if (!$luot || ((int)$luot['MaTaiKhoan'] !== $userId && !Auth::isAdmin())) {
            if ($redirectToResult) {
                $this->redirect('/hoc-vien');
            }
            return;
        }

        if ($luot['ThoiGianNopBai'] !== null) {
            unset($_SESSION['exam_attempts'][$maLuotLam]);
            unset($_SESSION['exam_active_by_de'][(int)$luot['MaDe']]);
            if ($redirectToResult) {
                $this->redirect('/hoc-vien/ket-qua?luot=' . $maLuotLam);
            }
            return;
        }

        $attempt = $_SESSION['exam_attempts'][$maLuotLam] ?? null;
        $maDe    = (int)$luot['MaDe'];

        if ($attempt) {
            $cauHoiIds   = $attempt['cau_hoi_ids'];
            $traLoi      = $attempt['tra_loi'];
            $batDau      = (int)$attempt['bat_dau'];
            $maxGiay     = (int)$attempt['thoi_gian_gioi_han'];
            $thoiGianLam = min($maxGiay, max(1, time() - $batDau));
        } else {
            $deModel     = new DeTracNghiem();
            $allQ        = $deModel->getCauHoi($maDe);
            $cauHoiIds   = array_map(fn($c) => (int)$c['MaCauHoi'], $allQ);
            $traLoi      = $_POST['tra_loi'] ?? [];
            $maxGiay     = max(1, (int)($luot['ThoiGianGioiHan'] ?? 15)) * 60;
            $thoiGianLam = min($maxGiay, max(1, time() - strtotime((string)$luot['ThoiGianBatDau'])));
        }

        $service = new ExamService();
        $diem    = $service->chamDiem($maLuotLam, $cauHoiIds, $traLoi, $maDe);
        $luotModel->nopBai($maLuotLam, $diem, $thoiGianLam);

        unset($_SESSION['exam_attempts'][$maLuotLam]);
        unset($_SESSION['exam_active_by_de'][$maDe]);

        if ($redirectToResult) {
            $this->redirect('/hoc-vien/ket-qua?luot=' . $maLuotLam);
        }
    }

    /**
     * Hiển thị điểm số và chi tiết từng câu đúng/sai/bỏ trống sau khi nộp bài.
     */
    public function ketQua(): void {
        Auth::requireLogin();
        $user      = Auth::getCurrentUser();
        $userId    = (int)$user['id'];
        $maLuotLam = (int)($_GET['luot'] ?? 0);

        if (!$maLuotLam) {
            $this->redirect('/hoc-vien');
            return;
        }

        $luotModel = new LuotLamBai();
        $luot      = $luotModel->getById($maLuotLam);

        // Chặn xem trộm kết quả của học viên khác qua tham số URL
        if (!$luot || ((int)$luot['MaTaiKhoan'] !== $userId && !Auth::isAdmin())) {
            $this->redirect('/hoc-vien');
            return;
        }

        $chiTiet   = $luotModel->getChiTietTraLoi($maLuotLam);
        $soDung    = 0;
        $soSai     = 0;
        $soBoTrong = 0;

        foreach ($chiTiet as $item) {
            if (!empty($item['LaCauDung'])) {
                $soDung++;
            } elseif ($item['DapAnChon'] === null || $item['DapAnChon'] === '') {
                $soBoTrong++;
            } else {
                $soSai++;
            }
        }

        $nhomId    = (int)($_GET['nhom'] ?? ($_SESSION['exam_group_context'][$maLuotLam] ?? 0));
        $nhomModel = new NhomHoc();
        if ($nhomId > 0 && !$nhomModel->isThanhVien($nhomId, $userId)) {
            $nhomId = 0;
        }

        $bxh = [];
        if (!empty($luot['HienThiBXH'])) {
            $limitBxh = min(100, max(1, (int)($luot['SoViTriBXH'] ?? 10)));
            $bxh = $nhomId > 0
                ? $luotModel->getBangXepHangNhom((int)$luot['MaDe'], $nhomId, $limitBxh)
                : $luotModel->getBangXepHang((int)$luot['MaDe'], $limitBxh);
        }

        $this->render('student/ket-qua', [
            'pageTitle'  => 'Kết quả bài thi — Sử Việt',
            'luot'       => $luot,
            'chi_tiet'   => $chiTiet,
            'so_dung'    => $soDung,
            'so_sai'     => $soSai,
            'so_bo_trong'=> $soBoTrong,
            'bxh'        => $bxh,
            'nhom_id'    => $nhomId,
            'isHomePage' => false,
        ]);
    }

    /**
     * Lọc và hiển thị các câu làm sai hoặc bỏ trống để học viên ôn tập lại.
     */
    public function onCauSai(int $maLuotLam): void {
        Auth::requireLogin();
        $user      = Auth::getCurrentUser();
        $userId    = (int)$user['id'];
        $luotModel = new LuotLamBai();
        $luot      = $luotModel->getById($maLuotLam);

        if (!$luot || ((int)$luot['MaTaiKhoan'] !== $userId && !Auth::isAdmin())) {
            $this->redirect('/hoc-vien');
            return;
        }

        $nhomId    = (int)($_GET['nhom'] ?? ($_SESSION['exam_group_context'][$maLuotLam] ?? 0));
        $cauSai    = $luotModel->getCauSaiByLuot($maLuotLam);

        $this->render('student/on-cau-sai', [
            'pageTitle'  => 'Ôn lại câu làm sai — Sử Việt',
            'luot'       => $luot,
            'cau_sai'    => $cauSai,
            'nhom_id'    => $nhomId,
            'isHomePage' => false,
        ]);
    }

    /**
     * Hiển thị bảng xếp hạng thành tích theo đề thi (vỏ trang hoặc nội dung iframe khi ?partial=1).
     */
    public function bangXepHang(): void {
        Auth::requireLogin();
        $selectedDeId = (int)($_GET['de'] ?? 0);

        if (empty($_GET['partial'])) {
            $this->render('student/bang-xep-hang', [
                'pageTitle'  => 'Bảng xếp hạng — Sử Việt',
                'iframe_src' => BASE_URL . '/hoc-vien/bang-xep-hang?partial=1' . ($selectedDeId > 0 ? '&de=' . $selectedDeId : ''),
                'isHomePage' => false,
            ]);
            return;
        }

        $deModel    = new DeTracNghiem();
        $luotModel  = new LuotLamBai();
        $deList     = $deModel->getAllForBXH();
        $selectedDe = null;

        foreach ($deList as $d) {
            if ((int)$d['MaDe'] === $selectedDeId) {
                $selectedDe = $d;
                break;
            }
        }
        if (!$selectedDe && !empty($deList)) {
            $selectedDe   = $deList[0];
            $selectedDeId = (int)$selectedDe['MaDe'];
        }

        $bxh = $selectedDe
            ? $luotModel->getBangXepHang($selectedDeId, min(100, max(1, (int)($selectedDe['SoViTriBXH'] ?? 10))))
            : [];

        $this->render('student/bang-xep-hang-noi-dung', [
            'user'           => Auth::getCurrentUser(),
            'de_list'        => $deList,
            'selected_de'    => $selectedDe,
            'selected_de_id' => $selectedDeId,
            'bxh'            => $bxh,
        ]);
    }
}
