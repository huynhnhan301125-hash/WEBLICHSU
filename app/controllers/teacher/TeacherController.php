<?php
require_once APP_ROOT . '/models/NhomHocTap.php';
require_once APP_ROOT . '/models/TaiKhoan.php';
require_once APP_ROOT . '/models/BaiHoc.php';
require_once APP_ROOT . '/models/DeTracNghiem.php';
require_once APP_ROOT . '/models/LuotLamBai.php';

/**
 * Phân hệ Giáo viên (/giao-vien/...), tách biệt hẳn với Admin.
 * - Quản lý nhóm học viên: tạo/sửa/đóng nhóm, mã tham gia tự sinh (SV-XXXX),
 *   thêm học viên trực tiếp theo tên đăng nhập/email, xem tiến độ & điểm.
 * - Lựa chọn bài học & đề thi 'chung' gắn vào nhóm (không sửa dữ liệu gốc).
 * Admin cũng vào được khu vực này để kiểm tra (thấy mọi nhóm).
 */
class TeacherController extends Controller {

    /** Mã tài khoản của giáo viên đang đăng nhập. */
    private function teacherId(): int {
        return (int)Auth::getCurrentUser()['id'];
    }

    /** Thông báo dùng chung cho các trang giáo viên. */
    private function flashData(): array {
        $messages = [
            'created'  => 'Đã tạo nhóm học tập. Hãy gửi mã tham gia cho học viên.',
            'updated'  => 'Đã cập nhật nhóm thành công.',
            'deleted'  => 'Đã xóa nhóm học tập.',
            'added'    => 'Đã thêm học viên vào nhóm.',
            'removed'  => 'Đã loại học viên khỏi nhóm.',
            'closed'   => 'Đã đóng nhóm — học viên mới không tham gia được nữa.',
            'reopened' => 'Đã mở lại nhóm.',
            'newcode'  => 'Đã tạo mã tham gia mới (mã cũ hết hiệu lực).',
            'assigned' => 'Đã cập nhật bài học & đề thi gắn cho nhóm.',
            'joined'   => 'Tham gia nhóm thành công!',
        ];
        $errors = [
            'invalid'   => 'Dữ liệu nhập chưa hợp lệ, vui lòng kiểm tra lại.',
            'notfound'  => 'Không tìm thấy nhóm học tập yêu cầu.',
            'forbidden' => 'Bạn không có quyền thao tác trên nhóm này.',
            'closed'    => 'Nhóm đã đóng, không thêm học viên được. Hãy mở lại nhóm trước.',
            'nostudent' => 'Không tìm thấy học viên với tên đăng nhập/email này (hoặc tài khoản không phải học viên/đang bị khóa).',
            'already'   => 'Học viên này đã có trong nhóm.',
            'badcode'   => 'Mã tham gia không đúng hoặc nhóm đã đóng.',
        ];
        return [
            'flash'      => $messages[$_GET['msg'] ?? ''] ?? null,
            'flashError' => $errors[$_GET['err'] ?? ''] ?? null,
            'isHomePage' => false,
        ];
    }

    /**
     * Lấy nhóm và kiểm tra quyền sở hữu (giáo viên chỉ thao tác nhóm của mình,
     * Admin thao tác được mọi nhóm). Trả về null nếu không có quyền/không tồn tại.
     */
    private function ownedGroup(int $maNhom): ?array {
        $nhom = (new NhomHocTap())->getById($maNhom);
        if (!$nhom) return null;
        if (!Auth::isAdmin() && (int)$nhom['MaGiaoVien'] !== $this->teacherId()) return null;
        return $nhom;
    }

    /** Trang tổng quan giáo viên: thẻ thống kê và danh sách nhóm của tôi. */
    public function dashboard(): void {
        Auth::requireTeacher();
        $keyword = trim($_GET['q'] ?? '');
        $nhom = Auth::isAdmin() && empty($_GET['cua_toi'])
            ? (new NhomHocTap())->getAllAdmin($keyword ?: null)
            : (new NhomHocTap())->getByTeacher($this->teacherId(), $keyword ?: null);

        $tongThanhVien = 0;
        foreach ($nhom as $n) $tongThanhVien += (int)$n['SoThanhVien'];

        $this->render('teacher/dashboard', array_merge($this->flashData(), [
            'pageTitle'       => 'Khu vực Giáo viên — Sử Việt',
            'nhom'            => $nhom,
            'keyword'         => $keyword,
            'tong_thanh_vien' => $tongThanhVien,
            'is_admin'        => Auth::isAdmin(),
        ]));
    }

    /** Form tạo nhóm mới / sửa nhóm. */
    public function formNhom($id = null): void {
        Auth::requireTeacher();
        $nhom = $id !== null ? $this->ownedGroup((int)$id) : null;
        if ($id !== null && !$nhom) {
            $this->redirect('/giao-vien?err=notfound');
            return;
        }
        $this->render('teacher/nhom-form', array_merge($this->flashData(), [
            'pageTitle'     => ($nhom ? 'Sửa nhóm học tập' : 'Tạo nhóm học tập') . ' — Sử Việt',
            'nhom'          => $nhom,
            'is_admin'      => Auth::isAdmin(),
            'ds_giao_vien'  => Auth::isAdmin() ? (new TaiKhoan())->getAllAdmin('giaovien', 'active') : [],
        ]));
    }

    /** Lưu nhóm (tạo mới — tự sinh mã tham gia — hoặc cập nhật). */
    public function luuNhom(): void {
        Auth::requireTeacher();
        $id      = (int)($_POST['ma_nhom'] ?? 0);
        $tenNhom = trim($_POST['ten_nhom'] ?? '');
        $moTa    = trim($_POST['mo_ta'] ?? '') ?: null;

        if ($tenNhom === '') {
            $this->redirect('/giao-vien/nhom' . ($id ? "/$id/sua" : '/them') . '?err=invalid');
            return;
        }
        $nhModel = new NhomHocTap();
        if ($id > 0) {
            if (!$this->ownedGroup($id)) {
                $this->redirect('/giao-vien?err=forbidden');
                return;
            }
            $nhModel->update($id, $tenNhom, $moTa);
            $this->redirect("/giao-vien/nhom/$id?msg=updated");
        } else {
            $maGiaoVien = $this->teacherId();
            if (Auth::isAdmin() && (int)($_POST['ma_giao_vien'] ?? 0) > 0) {
                $gv = (new TaiKhoan())->findById((int)$_POST['ma_giao_vien']);
                if ($gv && $gv['VaiTro'] === 'giaovien') {
                    $maGiaoVien = (int)$gv['MaTaiKhoan'];
                }
            }
            $newId = $nhModel->create($maGiaoVien, $tenNhom, $moTa);
            $this->redirect($newId > 0 ? "/giao-vien/nhom/$newId?msg=created" : '/giao-vien?err=invalid');
        }
    }

    /** Đóng hoặc mở lại nhóm. */
    public function dongMoNhom($id): void {
        Auth::requireTeacher();
        $nhom = $this->ownedGroup((int)$id);
        if (!$nhom) {
            $this->redirect('/giao-vien?err=forbidden');
            return;
        }
        $moi = ($nhom['TrangThai'] === 'closed') ? 'active' : 'closed';
        (new NhomHocTap())->updateStatus((int)$id, $moi);
        $this->redirect("/giao-vien/nhom/$id?msg=" . ($moi === 'closed' ? 'closed' : 'reopened'));
    }

    /** Tạo lại mã tham gia cho nhóm. */
    public function taoLaiMa($id): void {
        Auth::requireTeacher();
        if (!$this->ownedGroup((int)$id)) {
            $this->redirect('/giao-vien?err=forbidden');
            return;
        }
        (new NhomHocTap())->regenerateJoinCode((int)$id);
        $this->redirect("/giao-vien/nhom/$id?msg=newcode");
    }

    /**
     * Chi tiết nhóm: mã tham gia, thành viên kèm tiến độ & điểm,
     * bài học/đề thi đã gắn, tìm học viên để thêm.
     */
    public function chiTietNhom($id): void {
        Auth::requireTeacher();
        $nhom = $this->ownedGroup((int)$id);
        if (!$nhom) {
            $this->redirect('/giao-vien?err=notfound');
            return;
        }
        $keyword   = trim($_GET['q'] ?? '');
        $ketQuaTim = $keyword !== ''
            ? (new TaiKhoan())->searchStudents($keyword, (int)$id)
            : [];
        $nhModel = new NhomHocTap();

        $this->render('teacher/nhom-chi-tiet', array_merge($this->flashData(), [
            'pageTitle'    => 'Nhóm ' . $nhom['TenNhom'] . ' — Sử Việt',
            'nhom'         => $nhom,
            'thanh_vien'   => $nhModel->getMemberProgress((int)$id),
            'bai_hoc_gan'  => $nhModel->getAssignedBaiHoc((int)$id),
            'de_thi_gan'   => $nhModel->getAssignedDe((int)$id),
            'keyword'      => $keyword,
            'ket_qua_tim'  => $ketQuaTim,
        ]));
    }

    /** Kiểm tra nhóm còn mở và học viên hợp lệ trước khi thêm vào nhóm. */
    private function addStudentToGroup(array $nhom, ?array $hocVien): string {
        if ($nhom['TrangThai'] === 'closed') return 'closed';
        if (!$hocVien || $hocVien['VaiTro'] !== 'hocvien' || $hocVien['TrangThai'] !== 'active') {
            return 'nostudent';
        }
        $nhModel = new NhomHocTap();
        if ($nhModel->isMember((int)$nhom['MaNhom'], (int)$hocVien['MaTaiKhoan'])) return 'already';
        $nhModel->addMember((int)$nhom['MaNhom'], (int)$hocVien['MaTaiKhoan']);
        return '';
    }

    /** Thêm học viên vào nhóm từ kết quả tìm kiếm. */
    public function themThanhVien($id): void {
        Auth::requireTeacher();
        $nhom = $this->ownedGroup((int)$id);
        if (!$nhom) {
            $this->redirect('/giao-vien?err=forbidden');
            return;
        }
        $hocVien = (new TaiKhoan())->findById((int)($_POST['ma_tai_khoan'] ?? 0));
        $err = $this->addStudentToGroup($nhom, $hocVien);
        $this->redirect("/giao-vien/nhom/$id?" . ($err ? "err=$err" : 'msg=added'));
    }

    /** Thêm học viên trực tiếp bằng tên đăng nhập hoặc email chính xác. */
    public function themThanhVienTrucTiep($id): void {
        Auth::requireTeacher();
        $nhom = $this->ownedGroup((int)$id);
        if (!$nhom) {
            $this->redirect('/giao-vien?err=forbidden');
            return;
        }
        $dinhDanh = trim($_POST['dinh_danh'] ?? '');
        $hocVien  = $dinhDanh !== '' ? (new TaiKhoan())->findByLoginIdentifier($dinhDanh) : null;
        $err = $this->addStudentToGroup($nhom, $hocVien);
        $this->redirect("/giao-vien/nhom/$id?" . ($err ? "err=$err" : 'msg=added'));
    }

    /** Loại một học viên khỏi nhóm. */
    public function xoaThanhVien($id): void {
        Auth::requireTeacher();
        if (!$this->ownedGroup((int)$id)) {
            $this->redirect('/giao-vien?err=forbidden');
            return;
        }
        (new NhomHocTap())->removeMember((int)$id, (int)($_POST['ma_tai_khoan'] ?? 0));
        $this->redirect("/giao-vien/nhom/$id?msg=removed");
    }

    /**
     * Trang lựa chọn bài cho nhóm: danh sách Bài học & Đề thi 'chung'
     * (lọc theo khối lớp), tích chọn để gắn vào nhóm.
     */
    public function chonBai($id): void {
        Auth::requireTeacher();
        $nhom = $this->ownedGroup((int)$id);
        if (!$nhom) {
            $this->redirect('/giao-vien?err=notfound');
            return;
        }
        $khoiLop = $_GET['khoi_lop'] ?? null;
        $nhModel = new NhomHocTap();
        $this->render('teacher/chon-bai', array_merge($this->flashData(), [
            'pageTitle'       => 'Chọn bài cho nhóm ' . $nhom['TenNhom'] . ' — Sử Việt',
            'nhom'            => $nhom,
            'khoi_lop'        => $khoiLop,
            'bai_hoc'         => (new BaiHoc())->getAll($khoiLop ?: null),
            'de_thi'          => (new DeTracNghiem())->getAll($khoiLop ?: null),
            'bai_hoc_da_chon' => $nhModel->getAssignedBaiHocIds((int)$id),
            'de_da_chon'      => $nhModel->getAssignedDeIds((int)$id),
        ]));
    }

    /**
     * Lưu lựa chọn bài/đề cho nhóm. Khi đang lọc theo khối lớp, chỉ thay đổi
     * các mục thuộc khối đang xem; mục đã gắn ở khối khác được giữ nguyên.
     */
    public function luuChonBai($id): void {
        Auth::requireTeacher();
        $nhom = $this->ownedGroup((int)$id);
        if (!$nhom) {
            $this->redirect('/giao-vien?err=forbidden');
            return;
        }
        $khoiLop   = $_POST['khoi_lop'] ?? '';
        $chonBai   = array_map('intval', $_POST['bai_hoc'] ?? []);
        $chonDe    = array_map('intval', $_POST['de_thi'] ?? []);
        $nhModel   = new NhomHocTap();

        if ($khoiLop !== '') {
            // Giữ lại các mục đã gắn ngoài khối lớp đang lọc
            $baiTrongKhoi = array_map(fn($b) => (int)$b['MaBaiHoc'], (new BaiHoc())->getAll($khoiLop));
            $deTrongKhoi  = array_map(fn($d) => (int)$d['MaDe'], (new DeTracNghiem())->getAll($khoiLop));
            $chonBai = array_merge(array_diff($nhModel->getAssignedBaiHocIds((int)$id), $baiTrongKhoi), $chonBai);
            $chonDe  = array_merge(array_diff($nhModel->getAssignedDeIds((int)$id), $deTrongKhoi), $chonDe);
        }
        $nhModel->setAssigned((int)$id, $chonBai, $chonDe);
        $this->redirect("/giao-vien/nhom/$id?msg=assigned");
    }

    /** Tiến độ & lịch sử làm bài chi tiết của một học viên trong nhóm. */
    public function tienDoHocVien($id, $maTaiKhoan): void {
        Auth::requireTeacher();
        $nhom = $this->ownedGroup((int)$id);
        if (!$nhom || !(new NhomHocTap())->isMember((int)$id, (int)$maTaiKhoan)) {
            $this->redirect('/giao-vien?err=notfound');
            return;
        }
        $hocVien  = (new TaiKhoan())->findById((int)$maTaiKhoan);
        $llbModel = new LuotLamBai();
        $this->render('teacher/tien-do-hoc-vien', array_merge($this->flashData(), [
            'pageTitle' => 'Tiến độ học viên — Sử Việt',
            'nhom'      => $nhom,
            'hoc_vien'  => $hocVien,
            'thong_ke'  => $llbModel->getThongKeHocTap((int)$maTaiKhoan),
            'lich_su'   => $llbModel->getLichSu((int)$maTaiKhoan, 50),
        ]));
    }

    /** Trang xác nhận xóa nhóm (không dùng JavaScript). */
    public function xacNhanXoaNhom($id): void {
        Auth::requireTeacher();
        $nhom = $this->ownedGroup((int)$id);
        if (!$nhom) {
            $this->redirect('/giao-vien?err=notfound');
            return;
        }
        $this->render('teacher/xac-nhan-xoa', array_merge($this->flashData(), [
            'pageTitle' => 'Xóa nhóm học tập — Sử Việt',
            'nhom'      => $nhom,
        ]));
    }

    /** Thực thi xóa nhóm sau khi đã xác nhận. */
    public function xoaNhom($id): void {
        Auth::requireTeacher();
        if (!$this->ownedGroup((int)$id)) {
            $this->redirect('/giao-vien?err=forbidden');
            return;
        }
        (new NhomHocTap())->delete((int)$id);
        $this->redirect('/giao-vien?msg=deleted');
    }

    // ── Học viên tham gia nhóm bằng mã tham gia ─────────────────────────────

    /** Form học viên nhập mã tham gia nhóm (SV-XXXX). */
    public function thamGiaNhomForm(): void {
        Auth::requireLogin();
        $this->render('teacher/tham-gia-nhom', array_merge($this->flashData(), [
            'pageTitle' => 'Tham gia nhóm học tập — Sử Việt',
        ]));
    }

    /** Xử lý học viên tham gia nhóm bằng mã tham gia. */
    public function thamGiaNhom(): void {
        Auth::requireLogin();
        $user = Auth::getCurrentUser();
        $nhom = (new NhomHocTap())->findByJoinCode($_POST['ma_tham_gia'] ?? '');
        if (!$nhom || $nhom['TrangThai'] === 'closed') {
            $this->redirect('/hoc-vien/tham-gia-nhom?err=badcode');
            return;
        }
        $hocVien = (new TaiKhoan())->findById((int)$user['id']);
        $err = $this->addStudentToGroup($nhom, $hocVien);
        if ($err === 'already') {
            $this->redirect('/hoc-vien/tham-gia-nhom?err=already');
            return;
        }
        if ($err !== '') {
            $this->redirect('/hoc-vien/tham-gia-nhom?err=badcode');
            return;
        }
        $this->redirect('/hoc-vien/tham-gia-nhom?msg=joined');
    }
}
