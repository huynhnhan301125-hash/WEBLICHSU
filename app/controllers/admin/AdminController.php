<?php
require_once APP_ROOT . '/models/BaiHoc.php';
require_once APP_ROOT . '/models/DeTracNghiem.php';
require_once APP_ROOT . '/models/TaiKhoan.php';
require_once APP_ROOT . '/models/LoTrinh.php';
require_once APP_ROOT . '/models/CauHoi.php';
require_once APP_ROOT . '/models/NhomHocTap.php';

/**
 * Điều khiển các chức năng dành cho Quản trị viên (Admin).
 * Khung quản trị theo mẫu trang tổng quan + các mục danh sách (lọc, tìm kiếm,
 * thêm/sửa/xóa) tải cục bộ trong iframe adminFrame.
 */
class AdminController extends Controller {

    /** Kiểm tra request hiện tại có đang chạy bên trong iframe quản trị hay không. */
    private function isPartialRequest(): bool {
        return !empty($_GET['partial']) || !empty($_POST['partial']);
    }

    /** Dữ liệu dùng chung cho mọi trang con quản trị (tab đang mở, thông báo). */
    private function frameData(string $tab): array {
        $messages = [
            'created'  => 'Đã thêm mới thành công.',
            'updated'  => 'Đã cập nhật thành công.',
            'deleted'  => 'Đã xóa thành công.',
            'role'     => 'Đã đổi vai trò tài khoản.',
            'locked'   => 'Đã khóa tài khoản.',
            'unlocked' => 'Đã mở khóa tài khoản.',
            'closed'   => 'Đã đóng nhóm học tập.',
            'reopened' => 'Đã mở lại nhóm học tập.',
        ];
        $errors = [
            'invalid'  => 'Dữ liệu nhập chưa hợp lệ, vui lòng kiểm tra lại.',
            'notfound' => 'Không tìm thấy dữ liệu yêu cầu.',
            'self'     => 'Không thể tự khóa hoặc tự hạ quyền tài khoản của chính mình.',
            'dup'      => 'Tên đăng nhập hoặc email đã tồn tại.',
        ];
        return [
            'isPartial'      => false,
            'activeAdminTab' => $tab,
            'isHomePage'     => false,
            'flash'          => $messages[$_GET['msg'] ?? ''] ?? null,
            'flashError'     => $errors[$_GET['err'] ?? ''] ?? null,
        ];
    }

    /** Chuyển hướng về một mục quản trị, giữ nguyên chế độ iframe nếu đang dùng. */
    private function backTo(string $path, string $msg = 'updated'): void {
        $query = [];
        if ($this->isPartialRequest()) $query['partial'] = 1;
        if ($msg !== '') $query['msg'] = $msg;
        $this->redirect($path . ($query ? '?' . http_build_query($query) : ''));
    }

    /** Chuyển hướng kèm mã lỗi. */
    private function backWithError(string $path, string $err = 'invalid'): void {
        $query = [];
        if ($this->isPartialRequest()) $query['partial'] = 1;
        $query['err'] = $err;
        $this->redirect($path . '?' . http_build_query($query));
    }

    // ── Trang tổng quan ─────────────────────────────────────────────────────

    /**
     * Trang tổng quan: thông tin tài khoản, thẻ thống kê và khung quản trị.
     */
    public function dashboard(): void {
        Auth::requireAdmin();
        $bhModel = new BaiHoc();
        $deModel = new DeTracNghiem();
        $tkModel = new TaiKhoan();
        $ltModel = new LoTrinh();
        $nhModel = new NhomHocTap();


        $currentUser = Auth::getCurrentUser();

        // Thống kê chia ô kiểu trang tổng quan mẫu
        $dsBaiHoc = $bhModel->getAll();
        $baiCoVideo = count(array_filter($dsBaiHoc, fn($b) => (int)($b['SoVideo'] ?? 0) > 0));
        $dsDe = $deModel->getAll();
        $deHienBXH = count(array_filter($dsDe, fn($d) => (int)($d['HienThiBXH'] ?? 0) === 1));
        $dsTaiKhoan = $tkModel->getAllAdmin();
        $demTaiKhoan = function (string $vaiTro) use ($dsTaiKhoan): array {
            $ds = array_filter($dsTaiKhoan, fn($t) => $t['VaiTro'] === $vaiTro);
            $hoatDong = count(array_filter($ds, fn($t) => $t['TrangThai'] === 'active'));
            return ['tong' => count($ds), 'hoat_dong' => $hoatDong, 'dung' => count($ds) - $hoatDong];
        };
        $dsNhom = $nhModel->getAllAdmin();
        $nhomHoatDong = count(array_filter($dsNhom, fn($n) => $n['TrangThai'] === 'active'));

        $this->render('admin/dashboard', [
            'pageTitle'    => 'Quản trị hệ thống — Sử Việt',
            'currentUser'  => $currentUser,
            'tai_khoan'    => $tkModel->findById((int)$currentUser['id']),
            'so_lo_trinh'  => $ltModel->countAll(),
            'so_cau_hoi'   => $deModel->countCauHoi(),
            'thong_ke'     => [
                'bai_hoc'   => ['tong' => count($dsBaiHoc), 'co_video' => $baiCoVideo, 'chua_video' => count($dsBaiHoc) - $baiCoVideo],
                'de_thi'    => ['tong' => count($dsDe), 'hien_bxh' => $deHienBXH, 'an_bxh' => count($dsDe) - $deHienBXH],
                'admin'     => $demTaiKhoan('admin'),
                'giao_vien' => $demTaiKhoan('giaovien'),
                'hoc_vien'  => $demTaiKhoan('hocvien'),
                'nhom'      => ['tong' => count($dsNhom), 'hoat_dong' => $nhomHoatDong, 'dung' => count($dsNhom) - $nhomHoatDong],
            ],
            'activeAdminTab' => 'tong-quan',
            'isHomePage'   => false,
        ]);
    }

    // ── Quản lý Lộ trình ────────────────────────────────────────────────────

    /** Danh sách lộ trình (lọc theo khối lớp, tìm theo tên). */
    public function danhSachLoTrinh(): void {
        Auth::requireAdmin();
        $khoiLop = $_GET['khoi_lop'] ?? null;
        $keyword = trim($_GET['q'] ?? '');
        $list = (new LoTrinh())->getAll($khoiLop ?: null);
        if ($keyword !== '') {
            $list = array_values(array_filter($list, function ($lt) use ($keyword) {
                return mb_stripos($lt['TenLoTrinh'], $keyword) !== false;
            }));
        }
        $this->render('admin/lo-trinh', array_merge($this->frameData('lo-trinh'), [
            'pageTitle' => 'Quản lý lộ trình — Admin',
            'lo_trinh'  => $list,
            'khoi_lop'  => $khoiLop,
            'keyword'   => $keyword,
        ]));
    }

    /** Form thêm/sửa lộ trình (kèm chọn bài học gắn vào lộ trình). */
    public function formLoTrinh($id = null): void {
        Auth::requireAdmin();
        $ltModel = new LoTrinh();
        $loTrinh = $id !== null ? $ltModel->getById((int)$id) : null;
        if ($id !== null && !$loTrinh) {
            $this->backWithError('/admin/lo-trinh', 'notfound');
            return;
        }
        $this->render('admin/lo-trinh-form', array_merge($this->frameData('lo-trinh'), [
            'pageTitle'       => ($loTrinh ? 'Sửa lộ trình' : 'Thêm lộ trình') . ' — Admin',
            'lo_trinh'        => $loTrinh,
            'bai_hoc'         => (new BaiHoc())->getAll(),
            'bai_hoc_da_chon' => $loTrinh ? $ltModel->getBaiHocIds((int)$loTrinh['MaLoTrinh']) : [],
            'lo_trinh_khac'   => $ltModel->getTenLoTrinhKhacTheoBaiHoc($loTrinh ? (int)$loTrinh['MaLoTrinh'] : 0),
        ]));
    }

    /** Lưu lộ trình (thêm mới hoặc cập nhật) và gắn bài học. */
    public function luuLoTrinh(): void {
        Auth::requireAdmin();
        $id        = (int)($_POST['ma_lo_trinh'] ?? 0);
        $ten       = trim($_POST['ten_lo_trinh'] ?? '');
        $moTa      = trim($_POST['mo_ta'] ?? '') ?: null;
        $khoiLop   = $_POST['khoi_lop'] ?? '10';
        $thuTu     = max(1, (int)($_POST['thu_tu'] ?? 1));
        $baiHocIds = array_map('intval', $_POST['bai_hoc'] ?? []);

        if ($ten === '') {
            $ltModel = new LoTrinh();
            $this->render('admin/lo-trinh-form', array_merge($this->frameData('lo-trinh'), [
                'pageTitle'       => ($id ? 'Sửa lộ trình' : 'Thêm lộ trình') . ' — Admin',
                'lo_trinh'        => ['MaLoTrinh' => $id, 'TenLoTrinh' => $ten, 'MoTa' => $moTa, 'KhoiLop' => $khoiLop, 'ThuTu' => $thuTu],
                'bai_hoc'         => (new BaiHoc())->getAll(),
                'bai_hoc_da_chon' => $baiHocIds,
                'lo_trinh_khac'   => $ltModel->getTenLoTrinhKhacTheoBaiHoc($id),
                'flashError'      => 'Vui lòng nhập tên lộ trình.',
            ]));
            return;
        }
        $ltModel = new LoTrinh();
        if ($id > 0) {
            $ltModel->update($id, $ten, $moTa, $khoiLop, $thuTu);
            $ltModel->setBaiHoc($id, $baiHocIds);
            $this->backTo('/admin/lo-trinh', 'updated');
        } else {
            $newId = $ltModel->create($ten, $moTa, $khoiLop, $thuTu);
            if ($newId > 0) $ltModel->setBaiHoc($newId, $baiHocIds);
            $this->backTo('/admin/lo-trinh', 'created');
        }
    }

    // ── Quản lý Bài học & Video ─────────────────────────────────────────────

    /** Danh sách bài học (lọc theo khối lớp, tìm theo từ khóa). */
    public function danhSachBaiHoc(): void {
        Auth::requireAdmin();
        $khoiLop   = $_GET['khoi_lop'] ?? null;
        $keyword   = trim($_GET['q'] ?? '');
        $maLoTrinh = (int)($_GET['lo_trinh'] ?? 0);
        $this->render('admin/bai-hoc', array_merge($this->frameData('bai-hoc'), [
            'pageTitle'  => 'Quản lý bài học — Admin',
            'bai_hoc'    => (new BaiHoc())->getAll($khoiLop ?: null, $keyword ?: null, $maLoTrinh ?: null),
            'khoi_lop'   => $khoiLop,
            'keyword'    => $keyword,
            'lo_trinh'   => (new LoTrinh())->getAll(),
            'ma_lo_trinh'=> $maLoTrinh,
        ]));
    }

    /** Form thêm/sửa bài học. */
    public function formBaiHoc($id = null): void {
        Auth::requireAdmin();
        $baiHoc = $id !== null ? (new BaiHoc())->getById((int)$id) : null;
        if ($id !== null && !$baiHoc) {
            $this->backWithError('/admin/bai-hoc', 'notfound');
            return;
        }
        $ltModel = new LoTrinh();
        $this->render('admin/bai-hoc-form', array_merge($this->frameData('bai-hoc'), [
            'pageTitle'        => ($baiHoc ? 'Sửa bài học' : 'Thêm bài học') . ' — Admin',
            'bai_hoc'          => $baiHoc,
            'lo_trinh'         => $ltModel->getAll(),
            'ma_lo_trinh_chon' => $baiHoc ? $ltModel->getMaLoTrinhCuaBaiHoc((int)$baiHoc['MaBaiHoc']) : null,
            'thu_tu_tiep_theo' => (new BaiHoc())->getThuTuTiepTheo(),
        ]));
    }

    /** Lưu bài học (thêm mới hoặc cập nhật). */
    public function luuBaiHoc(): void {
        Auth::requireAdmin();
        $id      = (int)($_POST['ma_bai_hoc'] ?? 0);
        $tieuDe  = trim($_POST['tieu_de'] ?? '');
        $moTa    = trim($_POST['mo_ta'] ?? '') ?: null;
        $khoiLop    = $_POST['khoi_lop'] ?? '10';
        $thuTu      = max(1, (int)($_POST['thu_tu'] ?? 1));
        $maLoTrinh   = (int)($_POST['ma_lo_trinh'] ?? 0);
        $maLoTrinhCu = (int)($_POST['ma_lo_trinh_cu'] ?? 0);

        if ($tieuDe === '') {
            $ltModel = new LoTrinh();
            $this->render('admin/bai-hoc-form', array_merge($this->frameData('bai-hoc'), [
                'pageTitle'        => ($id ? 'Sửa bài học' : 'Thêm bài học') . ' — Admin',
                'bai_hoc'          => ['MaBaiHoc' => $id, 'TieuDe' => $tieuDe, 'MoTa' => $moTa, 'KhoiLop' => $khoiLop, 'ThuTu' => $thuTu],
                'lo_trinh'         => $ltModel->getAll(),
                'ma_lo_trinh_chon' => $maLoTrinh ?: null,
                'ma_lo_trinh_cu'   => $maLoTrinhCu,
                'thu_tu_tiep_theo' => $thuTu,
                'flashError'       => 'Vui lòng nhập tiêu đề bài học.',
            ]));
            return;
        }
        $bhModel = new BaiHoc();
        if ($id > 0) {
            $bhModel->update($id, $tieuDe, $moTa, $khoiLop, $thuTu);
            $maBaiHoc = $id;
            $msg = 'updated';
        } else {
            $maBaiHoc = $bhModel->create($tieuDe, $moTa, $khoiLop, $thuTu);
            $msg = 'created';
        }
        // Chỉ khi ô "Lộ trình" thay đổi mới đụng tới liên kết:
        // gỡ khỏi đúng lộ trình cũ đang hiện trong ô (trừ lộ trình Ôn thi) rồi gắn vào lộ trình mới.
        if ($maBaiHoc > 0 && $maLoTrinh !== $maLoTrinhCu) {
            $ltModel = new LoTrinh();
            if ($maLoTrinhCu > 0) {
                $loTrinhCu = $ltModel->getById($maLoTrinhCu);
                if ($loTrinhCu && ($loTrinhCu['KhoiLop'] ?? '') !== 'on-thi') {
                    $ltModel->goBaiHocKhoiLoTrinh($maLoTrinhCu, $maBaiHoc);
                }
            }
            if ($maLoTrinh > 0) {
                $ltModel->ganMotBaiHoc($maLoTrinh, $maBaiHoc);
            }
        }
        $this->backTo('/admin/bai-hoc', $msg);
    }

    /** Danh sách video của một bài học. */
    public function danhSachVideo($maBaiHoc): void {
        Auth::requireAdmin();
        $bhModel = new BaiHoc();
        $baiHoc  = $bhModel->getById((int)$maBaiHoc);
        if (!$baiHoc) {
            $this->backWithError('/admin/bai-hoc', 'notfound');
            return;
        }
        $this->render('admin/video', array_merge($this->frameData('bai-hoc'), [
            'pageTitle' => 'Video bài giảng — Admin',
            'bai_hoc'   => $baiHoc,
            'videos'    => $bhModel->getVideos((int)$maBaiHoc, false),
        ]));
    }

    /** Form thêm/sửa video của bài học. */
    public function formVideo($maBaiHoc, $maVideo = null): void {
        Auth::requireAdmin();
        $bhModel = new BaiHoc();
        $baiHoc  = $bhModel->getById((int)$maBaiHoc);
        $video   = $maVideo !== null ? $bhModel->getVideoById((int)$maVideo) : null;
        if (!$baiHoc || ($maVideo !== null && !$video)) {
            $this->backWithError('/admin/bai-hoc', 'notfound');
            return;
        }
        $this->render('admin/video-form', array_merge($this->frameData('bai-hoc'), [
            'pageTitle' => ($video ? 'Sửa video' : 'Thêm video') . ' — Admin',
            'bai_hoc'   => $baiHoc,
            'video'     => $video,
        ]));
    }

    /** Lưu video (thêm mới hoặc cập nhật). */
    public function luuVideo(): void {
        Auth::requireAdmin();
        $maBaiHoc  = (int)($_POST['ma_bai_hoc'] ?? 0);
        $maVideo   = (int)($_POST['ma_video'] ?? 0);
        $tieuDe    = trim($_POST['tieu_de'] ?? '');
        $moTa      = trim($_POST['mo_ta'] ?? '') ?: null;
        $loaiNguon = $_POST['loai_nguon'] ?? 'youtube';
        $duongDan  = trim($_POST['duong_dan'] ?? '');
        $thuTu     = max(1, (int)($_POST['thu_tu'] ?? 1));
        $trangThai = $_POST['trang_thai'] ?? 'active';

        $loi = null;
        if ($tieuDe === '') {
            $loi = 'Vui lòng nhập tiêu đề video.';
        } elseif ($duongDan === '') {
            $loi = 'Vui lòng nhập đường dẫn video.';
        } elseif ($loaiNguon === 'youtube' && !preg_match('#(youtube\.com/|youtu\.be/)#i', $duongDan)) {
            $loi = 'Loại nguồn đang chọn là YouTube nhưng đường dẫn không phải link YouTube (youtube.com hoặc youtu.be).';
        } elseif ($loaiNguon === 'google_drive' && stripos($duongDan, 'drive.google.com') === false) {
            $loi = 'Loại nguồn đang chọn là Google Drive nhưng đường dẫn không phải link drive.google.com.';
        } elseif ($loaiNguon === 'upload' && preg_match('#^https?://#i', $duongDan)) {
            $loi = 'Loại nguồn "File tải lên" cần đường dẫn file trên máy chủ, không phải link http/https. Nếu là link YouTube hoặc Google Drive, hãy đổi Loại nguồn tương ứng.';
        }
        if ($maBaiHoc <= 0) {
            $this->backWithError('/admin/bai-hoc', 'notfound');
            return;
        }
        if ($loi !== null) {
            $this->render('admin/video-form', array_merge($this->frameData('bai-hoc'), [
                'pageTitle'  => ($maVideo ? 'Sửa video' : 'Thêm video') . ' — Admin',
                'bai_hoc'    => (new BaiHoc())->getById($maBaiHoc),
                'video'      => ['MaVideo' => $maVideo, 'TieuDe' => $tieuDe, 'MoTa' => $moTa,
                                 'LoaiNguon' => $loaiNguon, 'DuongDan' => $duongDan,
                                 'ThuTu' => $thuTu, 'TrangThai' => $trangThai],
                'flashError' => $loi,
            ]));
            return;
        }
        $bhModel = new BaiHoc();
        if ($maVideo > 0) {
            $bhModel->updateVideo($maVideo, $tieuDe, $moTa, $loaiNguon, $duongDan, $thuTu, $trangThai);
            $this->backTo("/admin/bai-hoc/$maBaiHoc/video", 'updated');
        } else {
            $bhModel->createVideo($maBaiHoc, $tieuDe, $moTa, $loaiNguon, $duongDan, $thuTu, $trangThai);
            $this->backTo("/admin/bai-hoc/$maBaiHoc/video", 'created');
        }
    }

    // ── Quản lý Đề trắc nghiệm & Câu hỏi ───────────────────────────────────

    /** Danh sách đề trắc nghiệm (lọc theo khối lớp và loại đề). */
    public function danhSachDe(): void {
        Auth::requireAdmin();
        $khoiLop = $_GET['khoi_lop'] ?? null;
        $loaiDe  = $_GET['loai_de'] ?? null;
        $this->render('admin/de-trac-nghiem', array_merge($this->frameData('de-thi'), [
            'pageTitle' => 'Quản lý đề trắc nghiệm — Admin',
            'de_list'   => (new DeTracNghiem())->getAll($khoiLop ?: null, $loaiDe ?: null),
            'khoi_lop'  => $khoiLop,
            'loai_de'   => $loaiDe,
        ]));
    }

    /** Form thêm/sửa đề trắc nghiệm. */
    public function formDe($id = null): void {
        Auth::requireAdmin();
        $de = $id !== null ? (new DeTracNghiem())->getById((int)$id) : null;
        if ($id !== null && !$de) {
            $this->backWithError('/admin/de-thi', 'notfound');
            return;
        }
        $this->render('admin/de-form', array_merge($this->frameData('de-thi'), [
            'pageTitle' => ($de ? 'Sửa đề trắc nghiệm' : 'Thêm đề trắc nghiệm') . ' — Admin',
            'de'        => $de,
            'bai_hoc'   => (new BaiHoc())->getAll(),
        ]));
    }

    /** Lưu đề trắc nghiệm (thêm mới hoặc cập nhật). */
    public function luuDe(): void {
        Auth::requireAdmin();
        $id = (int)($_POST['ma_de'] ?? 0);
        $data = [
            'TenDe'           => trim($_POST['ten_de'] ?? ''),
            'LoaiDe'          => trim($_POST['loai_de'] ?? 'TracNghiem') ?: 'TracNghiem',
            'MaBaiHoc'        => !empty($_POST['ma_bai_hoc']) ? (int)$_POST['ma_bai_hoc'] : null,
            'SoCauHoi'        => (int)($_POST['so_cau_hoi'] ?? 10),
            'ThoiGianGioiHan' => (int)($_POST['thoi_gian_gioi_han'] ?? 15),
            'DiemDat'         => (float)($_POST['diem_dat'] ?? 5),
            'HienThiBXH'      => !empty($_POST['hien_thi_bxh']) ? 1 : 0,
            'SoViTriBXH'      => max(1, min(100, (int)($_POST['so_vi_tri_bxh'] ?? 10))),
        ];
        $loi = null;
        if ($data['TenDe'] === '') {
            $loi = 'Vui lòng nhập tên đề.';
        } elseif ($data['LoaiDe'] === 'TracNghiem' && empty($data['MaBaiHoc'])) {
            $loi = 'Đề loại "Trắc nghiệm theo bài học" bắt buộc chọn bài học gắn kèm.';
        } elseif ($data['SoCauHoi'] <= 0) {
            $loi = 'Số câu mỗi lượt thi phải lớn hơn 0.';
        } elseif ($data['ThoiGianGioiHan'] <= 0) {
            $loi = 'Thời gian làm bài phải lớn hơn 0 phút.';
        } elseif ($data['DiemDat'] < 0 || $data['DiemDat'] > 10) {
            $loi = 'Điểm đạt phải nằm trong khoảng từ 0 đến 10.';
        }
        if ($loi !== null) {
            $this->render('admin/de-form', array_merge($this->frameData('de-thi'), [
                'pageTitle'  => ($id ? 'Sửa đề trắc nghiệm' : 'Thêm đề trắc nghiệm') . ' — Admin',
                'de'         => array_merge($data, ['MaDe' => $id]),
                'bai_hoc'    => (new BaiHoc())->getAll(),
                'flashError' => $loi,
            ]));
            return;
        }
        $deModel = new DeTracNghiem();
        if ($id > 0) {
            $deModel->update($id, $data);
            $this->backTo('/admin/de-thi', 'updated');
        } else {
            $newId = $deModel->create($data);
            // Thêm đề xong chuyển sang trang thêm câu hỏi cho đề vừa tạo
            $this->backTo($newId > 0 ? "/admin/de-thi/$newId/cau-hoi/them" : '/admin/de-thi', 'created');
        }
    }

    /** Danh sách câu hỏi thuộc một đề. */
    public function danhSachCauHoi($maDe): void {
        Auth::requireAdmin();
        $de = (new DeTracNghiem())->getById((int)$maDe);
        if (!$de) {
            $this->backWithError('/admin/de-thi', 'notfound');
            return;
        }
        $this->render('admin/cau-hoi', array_merge($this->frameData('de-thi'), [
            'pageTitle' => 'Câu hỏi của đề — Admin',
            'de'        => $de,
            'cau_hoi'   => (new CauHoi())->getByDe((int)$maDe),
        ]));
    }

    /** Form thêm/sửa một câu hỏi. */
    public function formCauHoi($maDe, $maCauHoi = null): void {
        Auth::requireAdmin();
        $de     = (new DeTracNghiem())->getById((int)$maDe);
        $cauHoi = $maCauHoi !== null ? (new CauHoi())->getById((int)$maCauHoi) : null;
        if (!$de || ($maCauHoi !== null && !$cauHoi)) {
            $this->backWithError('/admin/de-thi', 'notfound');
            return;
        }
        $this->render('admin/cau-hoi-form', array_merge($this->frameData('de-thi'), [
            'pageTitle' => ($cauHoi ? 'Sửa câu hỏi' : 'Thêm câu hỏi') . ' — Admin',
            'de'        => $de,
            'cau_hoi'   => $cauHoi,
        ]));
    }

    /** Lưu câu hỏi (thêm mới hoặc cập nhật). */
    public function luuCauHoi(): void {
        Auth::requireAdmin();
        $maDe     = (int)($_POST['ma_de'] ?? 0);
        $maCauHoi = (int)($_POST['ma_cau_hoi'] ?? 0);
        $data = [
            'MaDe'      => $maDe,
            'NoiDung'   => trim($_POST['noi_dung'] ?? ''),
            'DapAnA'    => trim($_POST['dap_an_a'] ?? ''),
            'DapAnB'    => trim($_POST['dap_an_b'] ?? ''),
            'DapAnC'    => trim($_POST['dap_an_c'] ?? ''),
            'DapAnD'    => trim($_POST['dap_an_d'] ?? ''),
            'DapAnDung' => strtoupper(trim($_POST['dap_an_dung'] ?? 'A')),
            'GiaiThich' => trim($_POST['giai_thich'] ?? '') ?: null,
            'DoKho'     => $_POST['do_kho'] ?? 'TrungBinh',
        ];
        if ($maDe <= 0 || $data['NoiDung'] === '' || $data['DapAnA'] === '' || $data['DapAnB'] === ''
            || $data['DapAnC'] === '' || $data['DapAnD'] === ''
            || !in_array($data['DapAnDung'], ['A', 'B', 'C', 'D'], true)) {
            $this->backWithError("/admin/de-thi/$maDe/cau-hoi");
            return;
        }
        if (!in_array($data['DoKho'], ['De', 'TrungBinh', 'Kho'], true)) $data['DoKho'] = 'TrungBinh';
        $chModel = new CauHoi();
        if ($maCauHoi > 0) {
            $chModel->update($maCauHoi, $data);
            $this->backTo("/admin/de-thi/$maDe/cau-hoi", 'updated');
        } else {
            $chModel->create($data);
            $this->backTo("/admin/de-thi/$maDe/cau-hoi", 'created');
        }
    }

    // ── Quản lý Tài khoản & Phân quyền ──────────────────────────────────────

    /** Danh sách tài khoản (lọc theo vai trò, trạng thái; tìm theo từ khóa). */
    public function danhSachTaiKhoan(): void {
        Auth::requireAdmin();
        $vaiTro    = $_GET['vai_tro'] ?? null;
        $trangThai = $_GET['trang_thai'] ?? null;
        $keyword   = trim($_GET['q'] ?? '');
        $this->render('admin/tai-khoan', array_merge($this->frameData('tai-khoan'), [
            'pageTitle'  => 'Quản lý tài khoản & phân quyền — Admin',
            'tai_khoan'  => (new TaiKhoan())->getAllAdmin($vaiTro ?: null, $trangThai ?: null, $keyword ?: null),
            'vai_tro'    => $vaiTro,
            'trang_thai' => $trangThai,
            'keyword'    => $keyword,
            'currentId'  => (int)Auth::getCurrentUser()['id'],
        ]));
    }

    /** Form tạo tài khoản mới (chọn vai trò admin/giáo viên/học viên). */
    public function formTaiKhoan(): void {
        Auth::requireAdmin();
        $this->render('admin/tai-khoan-form', array_merge($this->frameData('tai-khoan'), [
            'pageTitle' => 'Thêm tài khoản — Admin',
        ]));
    }

    /** Tạo tài khoản mới với vai trò được chọn. */
    public function luuTaiKhoan(): void {
        Auth::requireAdmin();
        $tenDangNhap = trim($_POST['ten_dang_nhap'] ?? '');
        $hoTen       = trim($_POST['ho_ten'] ?? '');
        $email       = trim($_POST['email'] ?? '');
        $matKhau     = $_POST['mat_khau'] ?? '';
        $vaiTro      = $_POST['vai_tro'] ?? 'hocvien';

        $tkModel = new TaiKhoan();
        if ($tenDangNhap === '' || $hoTen === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($matKhau) < 6) {
            $this->backWithError('/admin/tai-khoan/them');
            return;
        }
        if ($tkModel->findByTenDangNhap($tenDangNhap) || $tkModel->findByEmail($email)) {
            $this->backWithError('/admin/tai-khoan/them', 'dup');
            return;
        }
        $tkModel->createWithRole($tenDangNhap, $matKhau, $hoTen, $email, $vaiTro);
        $this->backTo('/admin/tai-khoan', 'created');
    }

    /** Đổi vai trò một tài khoản (phân quyền). */
    public function doiVaiTro(): void {
        Auth::requireAdmin();
        $id     = (int)($_POST['ma_tai_khoan'] ?? 0);
        $vaiTro = $_POST['vai_tro'] ?? '';
        if ($id === (int)Auth::getCurrentUser()['id']) {
            $this->backWithError('/admin/tai-khoan', 'self');
            return;
        }
        (new TaiKhoan())->updateRole($id, $vaiTro);
        $this->backTo('/admin/tai-khoan', 'role');
    }

    /** Khóa hoặc mở khóa một tài khoản. */
    public function doiTrangThai(): void {
        Auth::requireAdmin();
        $id        = (int)($_POST['ma_tai_khoan'] ?? 0);
        $trangThai = $_POST['trang_thai'] ?? '';
        if ($id === (int)Auth::getCurrentUser()['id']) {
            $this->backWithError('/admin/tai-khoan', 'self');
            return;
        }
        (new TaiKhoan())->updateStatus($id, $trangThai);
        $this->backTo('/admin/tai-khoan', $trangThai === 'locked' ? 'locked' : 'unlocked');
    }

    // ── Nhóm học tập (Admin xem toàn bộ) ────────────────────────────────────

    /** Danh sách mọi nhóm học tập do các giáo viên tạo. */
    public function danhSachNhom(): void {
        Auth::requireAdmin();
        $keyword = trim($_GET['q'] ?? '');
        $this->render('admin/nhom-hoc-tap', array_merge($this->frameData('nhom-hoc-tap'), [
            'pageTitle' => 'Nhóm học tập — Admin',
            'nhom'      => (new NhomHocTap())->getAllAdmin($keyword ?: null),
            'keyword'   => $keyword,
        ]));
    }

    /** Admin đóng hoặc mở lại một nhóm học tập bất kỳ. */
    public function doiTrangThaiNhom($id): void {
        Auth::requireAdmin();
        $nhModel = new NhomHocTap();
        $nhom = $nhModel->getById((int)$id);
        if (!$nhom) {
            $this->backWithError('/admin/nhom-hoc-tap', 'notfound');
            return;
        }
        $moi = ($nhom['TrangThai'] === 'closed') ? 'active' : 'closed';
        $nhModel->updateStatus((int)$id, $moi);
        $this->backTo('/admin/nhom-hoc-tap', $moi === 'closed' ? 'closed' : 'reopened');
    }

    // ── Xóa dữ liệu (trang xác nhận dùng chung) ─────────────────────────────

    /**
     * Trang xác nhận xóa dùng chung cho mọi mục quản trị (không dùng JavaScript).
     * $loai: lo-trinh | bai-hoc | video | de-thi | cau-hoi | nhom
     */
    public function xacNhanXoa(string $loai, $id, $parentId = null): void {
        Auth::requireAdmin();
        $id = (int)$id;
        $parentId = $parentId !== null ? (int)$parentId : null;
        $map = [
            'lo-trinh' => ['tab' => 'lo-trinh', 'title' => 'Xóa lộ trình',
                'item' => (new LoTrinh())->getById($id), 'nameKey' => 'TenLoTrinh',
                'action' => "/admin/lo-trinh/$id/xoa", 'back' => '/admin/lo-trinh',
                'note' => 'Các bài học vẫn còn, chỉ gỡ khỏi lộ trình này.'],
            'bai-hoc' => ['tab' => 'bai-hoc', 'title' => 'Xóa bài học',
                'item' => (new BaiHoc())->getById($id), 'nameKey' => 'TieuDe',
                'action' => "/admin/bai-hoc/$id/xoa", 'back' => '/admin/bai-hoc',
                'note' => 'Video của bài sẽ bị xóa theo; đề gắn với bài sẽ thành đề độc lập.'],
            'video' => ['tab' => 'bai-hoc', 'title' => 'Xóa video',
                'item' => (new BaiHoc())->getVideoById($id), 'nameKey' => 'TieuDe',
                'action' => "/admin/bai-hoc/$parentId/video/$id/xoa", 'back' => "/admin/bai-hoc/$parentId/video",
                'note' => 'Lượt xem video của học viên đối với video này cũng bị xóa.'],
            'de-thi' => ['tab' => 'de-thi', 'title' => 'Xóa đề trắc nghiệm',
                'item' => (new DeTracNghiem())->getById($id), 'nameKey' => 'TenDe',
                'action' => "/admin/de-thi/$id/xoa", 'back' => '/admin/de-thi',
                'note' => 'Toàn bộ câu hỏi và lượt làm bài của đề sẽ bị xóa theo.'],
            'cau-hoi' => ['tab' => 'de-thi', 'title' => 'Xóa câu hỏi',
                'item' => (new CauHoi())->getById($id), 'nameKey' => 'NoiDung',
                'action' => "/admin/de-thi/$parentId/cau-hoi/$id/xoa", 'back' => "/admin/de-thi/$parentId/cau-hoi",
                'note' => 'Chi tiết trả lời của các lượt thi chứa câu này cũng bị xóa.'],
            'nhom' => ['tab' => 'nhom-hoc-tap', 'title' => 'Xóa nhóm học tập',
                'item' => (new NhomHocTap())->getById($id), 'nameKey' => 'TenNhom',
                'action' => "/admin/nhom-hoc-tap/$id/xoa", 'back' => '/admin/nhom-hoc-tap',
                'note' => 'Học viên sẽ bị loại khỏi nhóm; tài khoản học viên vẫn còn.'],
        ];
        if (!isset($map[$loai]) || !$map[$loai]['item']) {
            $this->backWithError('/admin', 'notfound');
            return;
        }
        $cfg = $map[$loai];
        $this->render('admin/xac-nhan-xoa', array_merge($this->frameData($cfg['tab']), [
            'pageTitle' => $cfg['title'] . ' — Admin',
            'title'     => $cfg['title'],
            'itemName'  => (string)($cfg['item'][$cfg['nameKey']] ?? ('#' . $id)),
            'note'      => $cfg['note'],
            'action'    => $cfg['action'],
            'back'      => $cfg['back'],
        ]));
    }

    /** Thực thi xóa theo loại đối tượng sau khi đã xác nhận. */
    public function thucHienXoa(string $loai, $id, $parentId = null): void {
        Auth::requireAdmin();
        $id = (int)$id;
        $parentId = $parentId !== null ? (int)$parentId : null;
        switch ($loai) {
            case 'lo-trinh':
                (new LoTrinh())->delete($id);
                $this->backTo('/admin/lo-trinh', 'deleted');
                break;
            case 'bai-hoc':
                (new BaiHoc())->delete($id);
                $this->backTo('/admin/bai-hoc', 'deleted');
                break;
            case 'video':
                (new BaiHoc())->deleteVideo($id);
                $this->backTo("/admin/bai-hoc/$parentId/video", 'deleted');
                break;
            case 'de-thi':
                (new DeTracNghiem())->delete($id);
                $this->backTo('/admin/de-thi', 'deleted');
                break;
            case 'cau-hoi':
                (new CauHoi())->delete($id);
                $this->backTo("/admin/de-thi/$parentId/cau-hoi", 'deleted');
                break;
            case 'nhom':
                (new NhomHocTap())->delete($id);
                $this->backTo('/admin/nhom-hoc-tap', 'deleted');
                break;
            default:
                $this->backWithError('/admin', 'notfound');
        }
    }

    // Các hàm bọc ngắn cho route xóa từng mục (chuyển vào 2 hàm dùng chung ở trên)
    public function xacNhanXoaLoTrinh($id): void { $this->xacNhanXoa('lo-trinh', $id); }
    public function thucHienXoaLoTrinh($id): void { $this->thucHienXoa('lo-trinh', $id); }
    public function xacNhanXoaBaiHoc($id): void { $this->xacNhanXoa('bai-hoc', $id); }
    public function thucHienXoaBaiHoc($id): void { $this->thucHienXoa('bai-hoc', $id); }
    public function xacNhanXoaVideo($maBaiHoc, $maVideo): void { $this->xacNhanXoa('video', $maVideo, $maBaiHoc); }
    public function thucHienXoaVideo($maBaiHoc, $maVideo): void { $this->thucHienXoa('video', $maVideo, $maBaiHoc); }
    public function xacNhanXoaDe($id): void { $this->xacNhanXoa('de-thi', $id); }
    public function thucHienXoaDe($id): void { $this->thucHienXoa('de-thi', $id); }
    public function xacNhanXoaCauHoi($maDe, $maCauHoi): void { $this->xacNhanXoa('cau-hoi', $maCauHoi, $maDe); }
    public function thucHienXoaCauHoi($maDe, $maCauHoi): void { $this->thucHienXoa('cau-hoi', $maCauHoi, $maDe); }
    public function xacNhanXoaNhomAdmin($id): void { $this->xacNhanXoa('nhom', $id); }
    public function thucHienXoaNhomAdmin($id): void { $this->thucHienXoa('nhom', $id); }

    // ── Nhập câu hỏi từ file SQL (giữ nguyên logic hiện có) ─────────────────

    /** Render trang nhập câu hỏi SQL (dùng chung cho form ban đầu và kết quả xử lý). */
    private function renderImportForm(?string $success = null, ?string $error = null): void {
        $this->render('admin/nhap-cau-hoi', array_merge($this->frameData('nhap-cau-hoi'), [
            'success'   => $success,
            'error'     => $error,
            'pageTitle' => 'Nhập câu hỏi từ file SQL — Admin',
        ]));
    }

    /** Hiển thị form nhập ngân hàng câu hỏi từ file SQL. */
    public function nhapCauHoiForm(): void {
        Auth::requireAdmin();
        $this->renderImportForm();
    }

    /** Kiểm duyệt bảo mật file SQL tải lên (chỉ cho phép INSERT INTO cau_hoi) và thực thi trong Transaction. */
    public function xuLyNhapCauHoi(): void {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_FILES['sql_file']['tmp_name'])) {
            $this->renderImportForm(null, 'Vui lòng chọn file SQL hợp lệ.');
            return;
        }

        $file = $_FILES['sql_file'];
        if (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'sql') {
            $this->renderImportForm(null, 'Chỉ chấp nhận định dạng file .sql');
            return;
        }

        $content = file_get_contents($file['tmp_name']);
        if (!$content) {
            $this->renderImportForm(null, 'File tải lên rỗng hoặc không thể đọc được.');
            return;
        }

        $db = Database::getInstance();
        if (!$db) {
            $this->renderImportForm(null, 'Không thể kết nối cơ sở dữ liệu để thực thi.');
            return;
        }

        $statements = array_filter(array_map('trim', explode(';', $content)));
        $imported   = 0;
        $success    = null;
        $error      = null;

        $db->beginTransaction();
        try {
            foreach ($statements as $index => $sql) {
                $cleanSql = preg_replace('/--.*$/m', '', $sql);
                $cleanSql = trim((string)preg_replace('/\/\*.*?\*\//s', '', $cleanSql));
                if ($cleanSql === '') continue;

                if (preg_match('/\b(DROP|UPDATE|DELETE|ALTER|TRUNCATE|CREATE|GRANT|REVOKE|RENAME)\b/i', $cleanSql)) {
                    throw new Exception("Lỗi bảo mật ở câu lệnh #" . ($index + 1) . ": Phát hiện câu lệnh cấm! Hệ thống chỉ chấp nhận câu lệnh INSERT.");
                }
                if (!preg_match('/^INSERT\s+INTO\s+[`]?cau_hoi[`]?/i', $cleanSql)) {
                    throw new Exception("Lỗi ở câu lệnh #" . ($index + 1) . ": Chỉ cho phép chèn dữ liệu vào bảng `cau_hoi`.");
                }

                $db->exec($cleanSql);
                $imported++;
            }
            $db->commit();
            $success = "Đã nhập thành công $imported câu hỏi vào ngân hàng câu hỏi an toàn!";
        } catch (Throwable $e) {
            $db->rollBack();
            $error = $e->getMessage();
        }

        $this->renderImportForm($success, $error);
    }
}
