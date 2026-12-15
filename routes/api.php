<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NguoiDungController;
use App\Http\Controllers\TaiKhoanAdminController;
use App\Http\Controllers\ChucVuController;
use App\Http\Controllers\ChucNangController;
use App\Http\Controllers\DoiTacController;
use App\Http\Controllers\TourController;
use App\Http\Controllers\TheSoThichController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\DanhGiaController;
use App\Http\Controllers\BaoCaoLoiController;
use App\Http\Controllers\ThongKeController;
use App\Http\Controllers\DiaDiemController;
use App\Http\Controllers\DanhMucDiaDiemController;
use App\Http\Controllers\CauHinhHeThongController;
use App\Http\Controllers\PhanQuyenController;
use App\Http\Controllers\TrangChuController;
use App\Http\Controllers\DiaDiemBanDoController;
use App\Http\Controllers\ThoiTietController;
use App\Http\Controllers\TimKiemDiaDiemController;
use App\Http\Controllers\CongDoiTacController;
use App\Http\Controllers\DoiTacDanhGiaController;
use App\Http\Controllers\DoiTacDiaDiemController;
use App\Http\Controllers\DoiTacHoSoController;
use App\Http\Controllers\DoiTacKhachHangController;
use App\Http\Controllers\DoiTacLichKhoiHanhController;
use App\Http\Controllers\DoiTacTourController;
use App\Http\Controllers\DoiTacTaiKhoanController;
use App\Http\Controllers\DoiTacThongKeController;
use App\Http\Controllers\DoiTacTuyenDiemController;
use App\Http\Controllers\DoiTacVoucherController;
use App\Http\Controllers\DoiTacDatTourController;
use App\Http\Controllers\DoiTacHuongDanVienController;
use App\Http\Controllers\DoiTacPhuongTienController;
use App\Http\Controllers\ThongBaoController;
use App\Http\Controllers\TroLyAiController;
use App\Http\Controllers\DiaDiemYeuThichController;
use App\Http\Controllers\DatTourKhachHangController;
use App\Http\Controllers\SoThichDuKhachController;
use App\Http\Controllers\LichTrinhController;

/*
|--------------------------------------------------------------------------
| API Routes — Da Nang Smart Trip Planner
|--------------------------------------------------------------------------
|
| Tuân thủ tuyệt đối quy chuẩn BE/CODING_STYLE.md & BE/GIT_WORKFLOW.md:
| 1. URL dùng kebab-case tiếng Việt (Mục 2.5)
| 2. Thứ tự HTTP Method & Action CRUD chuẩn (Mục 3.1, 3.2):
|    - Lấy danh sách:      GET  /get-data          (getData)       checkLogin:1
|    - Thêm mới:           POST /store             (store)         checkLogin:2
|    - Xoá:                POST /delete            (destroy)       checkLogin:3
|    - Cập nhật:           POST /update            (update)        checkLogin:4
|    - Đổi trạng thái:     POST /change-status     (changeStatus)  checkLogin:5
| 3. Action nghiệp vụ đặc biệt: GET/POST /ten-hanh-dong tiếng Việt (kebab-case)
| 4. Tuyệt đối không dùng URL tiếng Anh và loại bỏ hoàn toàn các route dư thừa
| 5. Bảo vệ route bằng middleware checkLogin:{id_chuc_nang} phân quyền theo vai trò
|
*/

// ─── TRANG CHỦ PUBLIC API (Không cần middleware) ──────────
Route::prefix('trang-chu')->group(function () {
    Route::get('/get-data',             [TrangChuController::class, 'getData']);
    Route::get('/tim-kiem',             [TrangChuController::class, 'timKiem']);
    Route::post('/tim-kiem',            [TrangChuController::class, 'timKiem']);
});
// ─── BẢN ĐỒ DU LỊCH PUBLIC API ──────────
Route::prefix('ban-do')->group(function () {
    Route::get('/get-data', [ DiaDiemBanDoController::class, 'getData'
    ]);
});
Route::prefix('thoi-tiet')->group(function () {
    Route::get('/get-data', [
        ThoiTietController::class,
        'getData'
    ]);
    Route::get('/valhalla-route', [ThoiTietController::class, 'getValhallaRoute']);
});
Route::prefix('geoapify')->group(function () {
    Route::get('/goi-y', [TimKiemDiaDiemController::class, 'goiYDiaChi']);
});
Route::get('/dia-diem/goi-y-dia-chi', [TimKiemDiaDiemController::class, 'goiYDiaChi']);

// ─── AI ASSISTANT API (Dành cho Lập Lịch Trình AI Travel Planner & Chatbot) ──────────
Route::prefix('ai')->group(function () {
    Route::post('/goi-y-lich-trinh',    [TroLyAiController::class, 'goiYLichTrinh'])->middleware('throttle:10,1');
    Route::post('/chat',                [TroLyAiController::class, 'send'])->middleware('throttle:10,1');
});

Route::post('/chat', [TroLyAiController::class, 'send'])
    ->middleware('throttle:10,1');

// ─── AUTHENTICATION (Không cần middleware - Mục 3.1) ──────────
Route::post('/dang-ky',             [NguoiDungController::class, 'dangKy']);
Route::post('/xac-thuc',            [NguoiDungController::class, 'xacThuc']);
Route::post('/gui-lai-ma',          [NguoiDungController::class, 'guiLaiMa']);
Route::post('/quen-mat-khau',       [NguoiDungController::class, 'quenMatKhau']);
Route::post('/dat-mat-khau-moi',    [NguoiDungController::class, 'datMatKhauMoi']);
Route::post('/dang-nhap',           [NguoiDungController::class, 'dangNhap']);
Route::get('/kiem-tra-dang-nhap',   [NguoiDungController::class, 'kiemTraDangNhap']);
Route::post('/dang-xuat',           [NguoiDungController::class, 'dangXuat']);

// ─── THÔNG BÁO HỆ THỐNG & NGƯỜI DÙNG ─────────────────────────
Route::prefix('thong-bao')->middleware('checkLogin')->group(function () {
    Route::get('/get-data',                 [ThongBaoController::class, 'getData']);
    Route::post('/danh-dau-da-doc',         [ThongBaoController::class, 'danhDauDaDoc']);
    Route::post('/danh-dau-tat-ca-da-doc',  [ThongBaoController::class, 'danhDauTatCaDaDoc']);
    Route::post('/delete',                  [ThongBaoController::class, 'destroy']);
});

// ─── ADMIN ROUTES (Cần đăng nhập & Phân quyền checkLogin theo 12 chức năng chuẩn) ─────
Route::prefix('admin')->group(function () {

    // Chức năng 1: Quản lý Người Dùng & Tài Khoản (quan_ly_nguoi_dung)
    Route::prefix('tai-khoan-admin')->group(function () {
        Route::get('/get-data',         [TaiKhoanAdminController::class, 'getData'])->middleware('checkLogin:1');
        Route::get('/xuat-danh-sach',   [TaiKhoanAdminController::class, 'xuatDanhSach'])->middleware('checkLogin:1');
        Route::post('/store',           [TaiKhoanAdminController::class, 'store'])->middleware('checkLogin:1');
        Route::post('/delete',          [TaiKhoanAdminController::class, 'destroy'])->middleware('checkLogin:1');
        Route::post('/update',          [TaiKhoanAdminController::class, 'update'])->middleware('checkLogin:1');
        Route::post('/change-status',   [TaiKhoanAdminController::class, 'changeStatus'])->middleware('checkLogin:1');
    });

    // Hồ Sơ Cá Nhân Quản Trị Viên (Admin Profile & Security)
    Route::prefix('ho-so-ca-nhan')->middleware('checkLogin')->group(function () {
        Route::get('/get-data',                 [TaiKhoanAdminController::class, 'getHoSoCaNhan']);
        Route::post('/update',                  [TaiKhoanAdminController::class, 'updateHoSoCaNhan']);
        Route::post('/doi-mat-khau',            [TaiKhoanAdminController::class, 'doiMatKhauCaNhan']);
        Route::post('/gui-ma-doi-mat-khau',     [TaiKhoanAdminController::class, 'guiMaDoiMatKhau']);
        Route::post('/xac-nhan-doi-mat-khau',   [TaiKhoanAdminController::class, 'xacNhanDoiMatKhau']);
    });

    // Chức năng 1: Quản lý Người Dùng (quan_ly_nguoi_dung)
    Route::prefix('nguoi-dung')->group(function () {
        Route::get('/get-data',         [NguoiDungController::class, 'getData'])->middleware('checkLogin:1');
        Route::get('/select',           [NguoiDungController::class, 'getSelect'])->middleware('checkLogin:1');
        Route::post('/store',           [NguoiDungController::class, 'store'])->middleware('checkLogin:1');
        Route::post('/delete',          [NguoiDungController::class, 'destroy'])->middleware('checkLogin:1');
        Route::post('/update',          [NguoiDungController::class, 'update'])->middleware('checkLogin:1');
        Route::post('/change-status',   [NguoiDungController::class, 'changeStatus'])->middleware('checkLogin:1');
    });

    // Chức năng 2: Phân quyền Chức Vụ & Vai Trò (quan_ly_phan_quyen)
    Route::prefix('chuc-vu')->group(function () {
        Route::get('/get-data',         [ChucVuController::class, 'getData'])->middleware('checkLogin:2');
        Route::post('/store',           [ChucVuController::class, 'store'])->middleware('checkLogin:2');
        Route::post('/delete',          [ChucVuController::class, 'destroy'])->middleware('checkLogin:2');
        Route::post('/update',          [ChucVuController::class, 'update'])->middleware('checkLogin:2');
        Route::post('/change-status',   [ChucVuController::class, 'changeStatus'])->middleware('checkLogin:2');
    });

    // Chức năng 2: Quản lý Chức Năng Hệ Thống (quan_ly_phan_quyen)
    Route::prefix('chuc-nang')->group(function () {
        Route::get('/get-data',         [ChucNangController::class, 'getData'])->middleware('checkLogin:2');
        Route::post('/store',           [ChucNangController::class, 'store'])->middleware('checkLogin:2');
        Route::post('/delete',          [ChucNangController::class, 'destroy'])->middleware('checkLogin:2');
        Route::post('/update',          [ChucNangController::class, 'update'])->middleware('checkLogin:2');
        Route::post('/change-status',   [ChucNangController::class, 'changeStatus'])->middleware('checkLogin:2');
    });

    // Chức năng 2: Phân Quyền RBAC (quan_ly_phan_quyen)
    Route::prefix('phan-quyen')->group(function () {
        Route::get('/get-data',          [PhanQuyenController::class, 'getData'])->middleware('checkLogin:2');
        Route::get('/danh-sach-da-cap',  [PhanQuyenController::class, 'getQuyenDaCap'])->middleware('checkLogin:2');
        Route::post('/store',            [PhanQuyenController::class, 'store'])->middleware('checkLogin:2');
        Route::post('/delete',           [PhanQuyenController::class, 'destroy'])->middleware('checkLogin:2');
        Route::post('/cap-quyen',        [PhanQuyenController::class, 'capQuyen'])->middleware('checkLogin:2');
        Route::post('/xoa-quyen',        [PhanQuyenController::class, 'xoaQuyen'])->middleware('checkLogin:2');
        Route::post('/sao-chep',         [PhanQuyenController::class, 'saoChepQuyen'])->middleware('checkLogin:2');
        Route::post('/khoi-phuc-mac-dinh', [PhanQuyenController::class, 'khoiPhucMacDinh'])->middleware('checkLogin:2');
    });

    // Chức năng 3: Phê Duyệt & Quản Lý Đối Tác (duyet_doi_tac & quan_ly_nguoi_dung)
    Route::prefix('doi-tac')->group(function () {
        Route::get('/get-data',         [DoiTacController::class, 'getData'])->middleware('checkLogin:3,1');
        Route::post('/store',           [DoiTacController::class, 'store'])->middleware('checkLogin:3,1');
        Route::post('/delete',          [DoiTacController::class, 'destroy'])->middleware('checkLogin:3,1');
        Route::post('/update',          [DoiTacController::class, 'update'])->middleware('checkLogin:3,1');
        Route::post('/change-status',   [DoiTacController::class, 'changeStatus'])->middleware('checkLogin:3,1');
        Route::post('/duyet',           [DoiTacController::class, 'duyetDoiTac'])->middleware('checkLogin:3');
    });

    // Chức năng 4: Quản Lý Tour & 5: Duyệt Tour (quan_ly_tour & duyet_tour)
    Route::prefix('tour')->group(function () {
        Route::get('/get-data',         [TourController::class, 'getData'])->middleware('checkLogin:4,5');
        Route::post('/store',           [TourController::class, 'store'])->middleware('checkLogin:4');
        Route::post('/delete',          [TourController::class, 'destroy'])->middleware('checkLogin:4');
        Route::post('/update',          [TourController::class, 'update'])->middleware('checkLogin:4');
        Route::post('/change-status',   [TourController::class, 'changeStatus'])->middleware('checkLogin:4');
        Route::post('/duyet',           [TourController::class, 'duyetTour'])->middleware('checkLogin:5');
    });

    // Chức năng 4 & 6: Quản lý Tag Phân Loại Tour & Điểm Đến (quan_ly_tour & quan_ly_dia_diem)
    Route::prefix('tag')->group(function () {
        Route::get('/get-data',         [TheSoThichController::class, 'getData'])->middleware('checkLogin:4,6');
        Route::post('/store',           [TheSoThichController::class, 'store'])->middleware('checkLogin:4,6');
        Route::post('/delete',          [TheSoThichController::class, 'destroy'])->middleware('checkLogin:4,6');
        Route::post('/update',          [TheSoThichController::class, 'update'])->middleware('checkLogin:4,6');
    });

    // Chức năng 6: Quản Lý Điểm Đến (quan_ly_dia_diem) & 7: Duyệt Điểm Đến (duyet_dia_diem)
    Route::prefix('kiem-duyet-dia-diem')->group(function () {
        Route::get('/get-data',         [DiaDiemController::class, 'getData'])->middleware('checkLogin:6,7');
        Route::post('/store',           [DiaDiemController::class, 'store'])->middleware('checkLogin:6');
        Route::post('/update',          [DiaDiemController::class, 'update'])->middleware('checkLogin:6');
        Route::post('/duyet',           [DiaDiemController::class, 'duyetDiaDiem'])->middleware('checkLogin:7');
        Route::post('/delete',          [DiaDiemController::class, 'destroy'])->middleware('checkLogin:6');
        Route::post('/change-status',   [DiaDiemController::class, 'changeStatus'])->middleware('checkLogin:6');
    });

    Route::prefix('dia-diem')->group(function () {
        Route::get('/get-data',         [DiaDiemController::class, 'getData'])->middleware('checkLogin:6,7');
        Route::post('/store',           [DiaDiemController::class, 'store'])->middleware('checkLogin:6');
        Route::post('/update',          [DiaDiemController::class, 'update'])->middleware('checkLogin:6');
        Route::post('/duyet',           [DiaDiemController::class, 'duyetDiaDiem'])->middleware('checkLogin:7');
        Route::post('/delete',          [DiaDiemController::class, 'destroy'])->middleware('checkLogin:6');
        Route::post('/change-status',   [DiaDiemController::class, 'changeStatus'])->middleware('checkLogin:6');
    });

    Route::prefix('kho-dia-diem')->group(function () {
        Route::get('/get-data',         [DiaDiemController::class, 'getData'])->middleware('checkLogin:6,7');
        Route::post('/store',           [DiaDiemController::class, 'store'])->middleware('checkLogin:6');
        Route::post('/update',          [DiaDiemController::class, 'update'])->middleware('checkLogin:6');
        Route::post('/delete',          [DiaDiemController::class, 'destroy'])->middleware('checkLogin:6');
        Route::post('/change-status',   [DiaDiemController::class, 'changeStatus'])->middleware('checkLogin:6');
    });

    Route::prefix('de-xuat-dia-diem')->group(function () {
        Route::get('/get-data',         [DiaDiemController::class, 'getData'])->middleware('checkLogin:6,7');
        Route::post('/duyet',           [DiaDiemController::class, 'duyetDiaDiem'])->middleware('checkLogin:7');
        Route::post('/store',           [DiaDiemController::class, 'store'])->middleware('checkLogin:6');
        Route::post('/update',          [DiaDiemController::class, 'update'])->middleware('checkLogin:6');
        Route::post('/delete',          [DiaDiemController::class, 'destroy'])->middleware('checkLogin:6');
    });

    Route::prefix('danh-muc-dia-diem')->group(function () {
        Route::get('/get-data',         [DanhMucDiaDiemController::class, 'getData'])->middleware('checkLogin:6');
        Route::post('/store',           [DanhMucDiaDiemController::class, 'store'])->middleware('checkLogin:6');
        Route::post('/update',          [DanhMucDiaDiemController::class, 'update'])->middleware('checkLogin:6');
        Route::post('/delete',          [DanhMucDiaDiemController::class, 'destroy'])->middleware('checkLogin:6');
    });

    // Chức năng 8: Quản Lý Voucher (quan_ly_voucher)
    Route::prefix('voucher')->group(function () {
        Route::get('/get-data',         [VoucherController::class, 'getData'])->middleware('checkLogin:8');
        Route::post('/store',           [VoucherController::class, 'store'])->middleware('checkLogin:8');
        Route::post('/delete',          [VoucherController::class, 'destroy'])->middleware('checkLogin:8');
        Route::post('/update',          [VoucherController::class, 'update'])->middleware('checkLogin:8');
        Route::post('/change-status',   [VoucherController::class, 'changeStatus'])->middleware('checkLogin:8');
    });

    // Chức năng 11: Kiểm Duyệt Đánh Giá (kiem_duyet_danh_gia)
    Route::prefix('danh-gia')->group(function () {
        Route::get('/get-data',         [DanhGiaController::class, 'getData'])->middleware('checkLogin:11');
        Route::post('/delete',          [DanhGiaController::class, 'destroy'])->middleware('checkLogin:11');
        Route::post('/change-status',   [DanhGiaController::class, 'changeStatus'])->middleware('checkLogin:11');
    });

    // Chức năng 11: Báo Cáo Vi Phạm & Khiếu Nại (kiem_duyet_danh_gia)
    Route::prefix('bao-cao-loi')->group(function () {
        Route::get('/get-data',         [BaoCaoLoiController::class, 'getData'])->middleware('checkLogin:11');
        Route::post('/store',           [BaoCaoLoiController::class, 'store'])->middleware('checkLogin:11');
        Route::post('/delete',          [BaoCaoLoiController::class, 'destroy'])->middleware('checkLogin:11');
        Route::post('/update',          [BaoCaoLoiController::class, 'update'])->middleware('checkLogin:11');
        Route::post('/change-status',   [BaoCaoLoiController::class, 'changeStatus'])->middleware('checkLogin:11');
    });

    Route::prefix('bao-cao-vi-pham')->group(function () {
        Route::get('/get-data',         [BaoCaoLoiController::class, 'getData'])->middleware('checkLogin:11');
        Route::post('/store',           [BaoCaoLoiController::class, 'store'])->middleware('checkLogin:11');
        Route::post('/delete',          [BaoCaoLoiController::class, 'destroy'])->middleware('checkLogin:11');
        Route::post('/update',          [BaoCaoLoiController::class, 'update'])->middleware('checkLogin:11');
        Route::post('/change-status',   [BaoCaoLoiController::class, 'changeStatus'])->middleware('checkLogin:11');
    });

    // Chức năng 12: Thống Kê Doanh Thu (thong_ke_doanh_thu)
    Route::prefix('thong-ke')->group(function () {
        Route::get('/get-data',         [ThongKeController::class, 'getData'])->middleware('checkLogin:12');
        Route::get('/chan-trang',       [ThongKeController::class, 'chanTrangAdmin'])->middleware('checkLogin');
    });

    // Cấu hình tham số AI & Hệ thống
    Route::prefix('thuat-toan-ai')->group(function () {
        Route::get('/get-data',         [CauHinhHeThongController::class, 'getData'])->middleware('checkLogin:1');
        Route::post('/update',          [CauHinhHeThongController::class, 'update'])->middleware('checkLogin:1');
        Route::post('/simulate',        [CauHinhHeThongController::class, 'simulate'])->middleware('checkLogin:1');
    });

    Route::prefix('cau-hinh-he-thong')->group(function () {
        Route::get('/get-data',         [CauHinhHeThongController::class, 'getData'])->middleware('checkLogin:1');
        Route::post('/update',          [CauHinhHeThongController::class, 'update'])->middleware('checkLogin:1');
    });

});

// ─── PARTNER PORTAL API (Đối Tác Quản Lý Dịch Vụ & Tour Du Lịch) ──────────
Route::prefix('doi-tac')->middleware('checkLogin')->group(function () {

    // 1. Thống Kê Kinh Doanh
    Route::prefix('thong-ke')->group(function () {
        Route::get('/get-data',             [DoiTacThongKeController::class, 'getThongKe']);
        Route::get('/chan-trang',           [DoiTacThongKeController::class, 'chanTrangDoiTac']);
    });

    // 2. Quản Lý Tour Du Lịch
    Route::prefix('tour')->group(function () {
        Route::get('/get-data',             [DoiTacTourController::class, 'getTourData']);
        Route::post('/store',               [DoiTacTourController::class, 'storeTour']);
        Route::post('/update',              [DoiTacTourController::class, 'updateTour']);
        Route::post('/delete',              [DoiTacTourController::class, 'destroyTour']);
        Route::post('/change-status',       [DoiTacTourController::class, 'changeStatusTour']);
    });

    // 3. Tuyến Điểm Tập Trung & Bản Đồ Valhalla
    Route::prefix('tuyen-diem')->group(function () {
        Route::get('/get-data',             [DoiTacTuyenDiemController::class, 'getTuyenDiemData']);
        Route::post('/store',               [DoiTacTuyenDiemController::class, 'storeTuyenDiem']);
        Route::post('/update',              [DoiTacTuyenDiemController::class, 'updateTuyenDiem']);
        Route::post('/cap-nhat-thu-tu',     [DoiTacTuyenDiemController::class, 'capNhatThuTu']);
        Route::post('/update-hub',          [DoiTacTuyenDiemController::class, 'updateHub']);
        Route::post('/them-diem-don-phu',   [DoiTacTuyenDiemController::class, 'themDiemDonPhu']);
        Route::post('/xoa-diem-don-phu',    [DoiTacTuyenDiemController::class, 'xoaDiemDonPhu']);
        Route::post('/delete',              [DoiTacTuyenDiemController::class, 'destroyTuyenDiem']);
    });

    // 4. Lịch Khởi Hành
    Route::prefix('lich-khoi-hanh')->group(function () {
        Route::get('/get-data',             [DoiTacLichKhoiHanhController::class, 'getLichKhoiHanhData']);
        Route::get('/get-danh-sach-khach',  [DoiTacLichKhoiHanhController::class, 'getDanhSachKhach']);
        Route::get('/get-nhat-ky-hoan-tien', [DoiTacLichKhoiHanhController::class, 'getNhatKyHoanTien']);
        Route::post('/store',               [DoiTacLichKhoiHanhController::class, 'storeLichKhoiHanh']);
        Route::post('/update',              [DoiTacLichKhoiHanhController::class, 'updateLichKhoiHanh']);
        Route::post('/delete',              [DoiTacLichKhoiHanhController::class, 'destroyLichKhoiHanh']);
    });

    // 5. Đề Xuất Địa Điểm (POI GIS)
    Route::prefix('de-xuat-dia-diem')->group(function () {
        Route::get('/get-data',             [DoiTacDiaDiemController::class, 'getDeXuatDiaDiemData']);
        Route::post('/store',               [DoiTacDiaDiemController::class, 'storeDeXuatDiaDiem']);
        Route::post('/delete',              [DoiTacDiaDiemController::class, 'destroyDeXuatDiaDiem']);
    });

    // 6. Xử Lý Đặt Tour & Check-in QR
    Route::prefix('dat-tour')->group(function () {
        Route::get('/get-data',             [DoiTacDatTourController::class, 'getDatTourData']);
        Route::post('/xac-nhan',            [DoiTacDatTourController::class, 'xacNhanDatTour']);
        Route::post('/tu-choi',             [DoiTacDatTourController::class, 'tuChoiDatTour']);
        Route::post('/check-in',            [DoiTacDatTourController::class, 'checkInDatTour']);
        Route::post('/hoan-tien',           [DoiTacDatTourController::class, 'pheDuyetHoanTien']);
        Route::post('/gui-lai-ve',          [DoiTacDatTourController::class, 'guiLaiVe']);
    });

    // 7. Khách Hàng CRM
    Route::prefix('khach-hang')->group(function () {
        Route::get('/get-data',             [DoiTacKhachHangController::class, 'getKhachHangData']);
        Route::post('/tang-voucher',        [DoiTacKhachHangController::class, 'tangVoucher']);
        Route::post('/update',              [DoiTacKhachHangController::class, 'updateKhachHang']);
    });

    // 8. Voucher & Khuyến Mãi
    Route::prefix('voucher')->group(function () {
        Route::get('/get-data',             [DoiTacVoucherController::class, 'getVoucherData']);
        Route::post('/store',               [DoiTacVoucherController::class, 'storeVoucher']);
        Route::post('/update',              [DoiTacVoucherController::class, 'updateVoucher']);
        Route::post('/nang-quota',          [DoiTacVoucherController::class, 'nangQuotaVoucher']);
        Route::post('/delete',              [DoiTacVoucherController::class, 'destroyVoucher']);
        Route::post('/change-status',       [DoiTacVoucherController::class, 'changeStatusVoucher']);
    });

    // 9. Đánh Giá & Nhận Xét
    Route::prefix('danh-gia')->group(function () {
        Route::get('/get-data',             [DoiTacDanhGiaController::class, 'getDanhGiaData']);
        Route::post('/phan-hoi',            [DoiTacDanhGiaController::class, 'phanHoiDanhGia']);
    });

    // 10. Quản Lý Hướng Dẫn Viên & Nhân Sự
    Route::prefix('huong-dan-vien')->group(function () {
        Route::get('/get-data',             [DoiTacHuongDanVienController::class, 'getData']);
        Route::post('/store',               [DoiTacHuongDanVienController::class, 'store']);
        Route::post('/update',              [DoiTacHuongDanVienController::class, 'update']);
        Route::post('/change-status',       [DoiTacHuongDanVienController::class, 'changeStatus']);
        Route::post('/delete',              [DoiTacHuongDanVienController::class, 'destroy']);
    });

    // 11. Quản Lý Phương Tiện Vận Chuyển Tour
    Route::prefix('phuong-tien')->group(function () {
        Route::get('/get-data',             [DoiTacPhuongTienController::class, 'getData']);
        Route::post('/store',               [DoiTacPhuongTienController::class, 'store']);
        Route::post('/update',              [DoiTacPhuongTienController::class, 'update']);
        Route::post('/change-status',       [DoiTacPhuongTienController::class, 'changeStatus']);
        Route::post('/delete',              [DoiTacPhuongTienController::class, 'destroy']);
    });

    // 12. Hồ Sơ Doanh Nghiệp
    Route::prefix('ho-so')->group(function () {
        Route::get('/get-data',             [DoiTacHoSoController::class, 'getHoSoData']);
        Route::post('/update',              [DoiTacHoSoController::class, 'updateHoSo']);
    });

    // 13. Tài Khoản & Bảo Mật
    Route::prefix('tai-khoan')->group(function () {
        Route::get('/get-data',                 [DoiTacTaiKhoanController::class, 'getTaiKhoanData']);
        Route::post('/doi-mat-khau',            [DoiTacTaiKhoanController::class, 'doiMatKhau']);
        Route::post('/gui-ma-doi-mat-khau',     [DoiTacTaiKhoanController::class, 'guiMaDoiMatKhau']);
        Route::post('/xac-nhan-doi-mat-khau',   [DoiTacTaiKhoanController::class, 'xacNhanDoiMatKhau']);
        Route::post('/update-profile',          [DoiTacTaiKhoanController::class, 'updateProfile']);
        Route::post('/them-nhan-vien',          [DoiTacTaiKhoanController::class, 'themNhanVien']);
        Route::post('/cap-nhat-nhan-vien',      [DoiTacTaiKhoanController::class, 'capNhatNhanVien']);
        Route::post('/doi-trang-thai-nhan-vien', [DoiTacTaiKhoanController::class, 'doiTrangThaiNhanVien']);
        Route::post('/xoa-nhan-vien',           [DoiTacTaiKhoanController::class, 'xoaNhanVien']);
        Route::post('/toggle-2fa',              [DoiTacTaiKhoanController::class, 'toggle2FA']);
        Route::post('/thu-hoi-phien',           [DoiTacTaiKhoanController::class, 'thuHoiPhien']);
    });
});

// ─── KHÁCH HÀNG PUBLIC API (Không cần đăng nhập) ──────────
Route::prefix('khach-hang')->group(function () {
    // 1. Địa Điểm & Khám Phá
    Route::prefix('dia-diem')->group(function () {
        Route::get('/get-data',             [DiaDiemController::class, 'getDataCongKhai']);
        Route::get('/chi-tiet',             [DiaDiemController::class, 'chiTietDiaDiem']);
    });

    // 2. Tour & Trải Nghiệm
    Route::prefix('tour')->group(function () {
        Route::get('/get-data',             [TourController::class, 'getDataCongKhai']);
        Route::get('/chi-tiet',             [TourController::class, 'chiTietTour']);
    });

    // 3. Đánh Giá Công Khai
    Route::prefix('danh-gia')->group(function () {
        Route::get('/get-data',             [DanhGiaController::class, 'getDataCongKhai']);
    });

    // 4. Lập Lịch Trình AI & Cộng Đồng
    Route::prefix('lich-trinh')->group(function () {
        Route::post('/goi-y',               [LichTrinhController::class, 'goiYLichTrinh']);
        Route::get('/chi-tiet',             [LichTrinhController::class, 'chiTiet']);
        Route::get('/cong-dong',            [LichTrinhController::class, 'danhSach']);
    });

    // 5. Public AI Travel Planner Engine (đồng bộ 100% với Admin Thuật Toán AI)
    Route::prefix('ai')->group(function () {
        Route::get('/init',                 [CauHinhHeThongController::class, 'getPublicPlannerData']);
        Route::post('/chay-thuat-toan',     [CauHinhHeThongController::class, 'chayThuatToanKhachHang']);
    });
});

// ─── KHÁCH HÀNG PRIVATE API (Yêu cầu đăng nhập qua middleware checkLogin) ──────────
Route::prefix('khach-hang')->middleware('checkLogin')->group(function () {
    // 1. Điểm Đến Yêu Thích
    Route::prefix('dia-diem-yeu-thich')->group(function () {
        Route::get('/get-data',             [DiaDiemYeuThichController::class, 'getData']);
        Route::post('/toggle',              [DiaDiemYeuThichController::class, 'toggle']);
        Route::post('/delete',              [DiaDiemYeuThichController::class, 'destroy']);
    });

    // 2. Đặt Tour & Thanh Toán Mô Phỏng
    Route::prefix('dat-tour')->group(function () {
        Route::get('/khoi-tao',             [DatTourKhachHangController::class, 'khoiTao']);
        Route::post('/giu-cho',             [DatTourKhachHangController::class, 'giuChoTam']);
        Route::post('/huy-giu-cho',         [DatTourKhachHangController::class, 'huyGiuCho']);
        Route::post('/kiem-tra-voucher',    [DatTourKhachHangController::class, 'kiemTraVoucher']);
        Route::post('/dat-cho',                 [DatTourKhachHangController::class, 'datCho']);
        Route::get('/thong-tin-qr',             [DatTourKhachHangController::class, 'thongTinQr']);
        Route::post('/xac-nhan-chuyen-khoan',   [DatTourKhachHangController::class, 'xacNhanChuyenKhoan']);
        Route::get('/danh-sach',                [DatTourKhachHangController::class, 'danhSach']);
        Route::get('/chi-tiet',             [DatTourKhachHangController::class, 'chiTiet']);
        Route::post('/huy-don',             [DatTourKhachHangController::class, 'huyDon']);
        Route::post('/xoa-don',             [DatTourKhachHangController::class, 'xoaDonDaHuy']);
    });

    // 3. Hồ Sơ Sở Thích
    Route::prefix('so-thich')->group(function () {
        Route::get('/get-data',             [SoThichDuKhachController::class, 'getData']);
        Route::post('/luu',                 [SoThichDuKhachController::class, 'luuSoThich']);
    });

    // 4. Lịch Trình Cá Nhân
    Route::prefix('lich-trinh')->group(function () {
        Route::get('/danh-sach',            [LichTrinhController::class, 'danhSach']);
        Route::post('/luu',                 [LichTrinhController::class, 'luuLichTrinh']);
        Route::post('/sao-chep',            [LichTrinhController::class, 'saoChep']);
        Route::post('/chia-se',             [LichTrinhController::class, 'chiaSe']);
        Route::post('/delete',              [LichTrinhController::class, 'destroy']);
    });

    // 5. Báo Cáo Sự Cố & Khiếu Nại
    Route::prefix('bao-cao-su-co')->group(function () {
        Route::get('/get-data',             [BaoCaoLoiController::class, 'getDataKhachHang']);
        Route::post('/store',               [BaoCaoLoiController::class, 'storeKhachHang']);
    });

    // 6. Gửi Đánh Giá POI / Tour
    Route::prefix('danh-gia')->group(function () {
        Route::post('/store',               [DanhGiaController::class, 'storeKhachHang']);
    });

    // 7. Thông Tin Cá Nhân & Bảo Mật
    Route::prefix('ho-so')->group(function () {
        Route::get('/get-data',             [NguoiDungController::class, 'getHoSoKhachHang']);
        Route::post('/update',              [NguoiDungController::class, 'capNhatHoSoKhachHang']);
    });

    // 8. Đăng Ký Trở Thành Đối Tác (Nâng cấp từ tài khoản Khách hàng)
    Route::prefix('dang-ky-doi-tac')->group(function () {
        Route::get('/trang-thai',           [DoiTacController::class, 'trangThaiDangKyDoiTac']);
        Route::post('/gui-duyet',           [DoiTacController::class, 'dangKyDoiTacKhachHang']);
    });

    Route::prefix('bao-mat')->group(function () {
        Route::get('/get-data',                 [NguoiDungController::class, 'getBaoMatKhachHang']);
        Route::post('/doi-mat-khau',            [NguoiDungController::class, 'doiMatKhauKhachHang']);
        Route::post('/gui-ma-doi-mat-khau',     [NguoiDungController::class, 'guiMaDoiMatKhauKhachHang']);
        Route::post('/xac-nhan-doi-mat-khau',   [NguoiDungController::class, 'xacNhanDoiMatKhauKhachHang']);
        Route::post('/thu-hoi-phien',           [NguoiDungController::class, 'thuHoiPhienKhachHang']);
    });
});

