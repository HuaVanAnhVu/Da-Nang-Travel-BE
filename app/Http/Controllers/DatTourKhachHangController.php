<?php

namespace App\Http\Controllers;

use App\Jobs\sendMailJob;
use App\Models\ChinhSachHuyTour;
use App\Models\ChiTietHoaDon;
use App\Models\DanhGia;
use App\Models\DatTour;
use App\Models\HoaDon;
use App\Models\HoSoDoiTac;
use App\Models\KhachThamGiaTour;
use App\Models\LichKhoiHanh;
use App\Models\LichSuGiaoDich;
use App\Models\NguoiDung;
use App\Models\ThongBao;
use App\Models\TourDuLich;
use App\Models\Voucher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\PersonalAccessToken;

class DatTourKhachHangController extends Controller
{
    protected function resolveKhachHang(Request $request): ?NguoiDung
    {
        $user = Auth::guard('sanctum')->user();
        if (!$user) {
            $token = $request->bearerToken();
            if ($token) {
                $accessToken = PersonalAccessToken::findToken($token);
                if ($accessToken && $accessToken->tokenable) {
                    $user = $accessToken->tokenable;
                }
            }
        }
        if ($user instanceof NguoiDung) {
            return $user;
        }
        if ($user) {
            return NguoiDung::find($user->ma_nguoi_dung ?? $user->id);
        }
        return null;
    }

    /**
     * Khởi tạo trang đặt tour: tải thông tin tour, các lịch khởi hành sắp tới, voucher hợp lệ, và profile khách
     */
    public function khoiTao(Request $request)
    {
        \App\Services\BookingStatusSyncService::syncByToday();

        $user = $this->resolveKhachHang($request);
        $maTour = $request->ma_tour ?? $request->id;

        $tour = null;
        if ($maTour) {
            $tour = TourDuLich::leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
                ->where('tour_du_lichs.ma_tour', $maTour)
                ->select(
                    'tour_du_lichs.*',
                    'ho_so_doi_tacs.ten_cong_ty',
                    'ho_so_doi_tacs.so_dien_thoai as so_dien_thoai_doanh_nghiep'
                )
                ->first();
        }

        if (!$tour) {
            $tour = TourDuLich::leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
                ->where('tour_du_lichs.trang_thai_duyet', 'da_duyet')
                ->where('tour_du_lichs.trang_thai', 1)
                ->select(
                    'tour_du_lichs.*',
                    'ho_so_doi_tacs.ten_cong_ty',
                    'ho_so_doi_tacs.so_dien_thoai as so_dien_thoai_doanh_nghiep'
                )
                ->first();
        }

        if (!$tour) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy tour phù hợp trên hệ thống.',
            ], 200);
        }

        // Lịch khởi hành còn chỗ (hỗ trợ cả trạng thái 'mo_ban', 'sap_khoi_hanh' và 1)
        $schedules = LichKhoiHanh::where('ma_tour', $tour->ma_tour)
            ->whereIn('trang_thai', ['mo_ban', 'sap_khoi_hanh', 1, '1'])
            ->where('so_cho_con_lai', '>', 0)
            ->orderBy('ngay_khoi_hanh', 'asc')
            ->get()
            ->map(function ($sch) {
                return [
                    'ma_lich_khoi_hanh'     => $sch->ma_lich_khoi_hanh,
                    'ngay_khoi_hanh'        => $sch->ngay_khoi_hanh ? date('d/m/Y', strtotime($sch->ngay_khoi_hanh)) : '',
                    'ngay_ket_thuc_du_kien' => $sch->ngay_ket_thuc_du_kien ? date('d/m/Y', strtotime($sch->ngay_ket_thuc_du_kien)) : '',
                    'ngay_khoi_hanh_raw'    => $sch->ngay_khoi_hanh,
                    'gio_khoi_hanh'         => $sch->gio_khoi_hanh ? substr($sch->gio_khoi_hanh, 0, 5) : '08:00',
                    'so_cho_con_lai'        => (int)$sch->so_cho_con_lai,
                    'tong_so_cho'           => (int)$sch->tong_so_cho,
                    'ma_phuong_tien'        => $sch->ma_phuong_tien ?: 'Xe du lịch chuẩn',
                    'ten_huong_dan_vien'    => $sch->ten_huong_dan_vien ?: 'HDV Du Lịch Đà Nẵng',
                    'sdt_huong_dan_vien'    => $sch->sdt_huong_dan_vien ?: '0905123456',
                ];
            });

        // Vouchers khả dụng từ bảng vouchers
        $vouchers = Voucher::where('trang_thai_kich_hoat', 1)
            ->where(function ($q) use ($tour) {
                $q->whereNull('ma_doi_tac')
                  ->orWhere('ma_doi_tac', $tour->ma_doi_tac);
            })
            ->where(function ($q) {
                $q->whereNull('ngay_ket_thuc')
                  ->orWhere('ngay_ket_thuc', '>=', Carbon::now());
            })
            ->whereColumn('so_lan_da_dung', '<', 'gioi_han_su_dung')
            ->orderBy('gia_tri_giam', 'desc')
            ->get()
            ->map(function ($v) {
                $isPct = $v->loai_giam_gia === 'phan_tram';
                $label = $isPct
                    ? ('Giảm ' . rtrim(rtrim($v->gia_tri_giam, '0'), '.') . '%')
                    : ('Giảm ' . number_format((float)$v->gia_tri_giam, 0, ',', '.') . 'đ');
                return [
                    'ma_voucher'            => $v->ma_voucher,
                    'ma_giam_gia'           => $v->ma_giam_gia,
                    'mo_ta_giam'            => $label,
                    'loai_giam_gia'         => $v->loai_giam_gia,
                    'gia_tri_giam'          => (float)$v->gia_tri_giam,
                    'gia_tri_don_toi_thieu' => (float)($v->gia_tri_don_toi_thieu ?? 0),
                    'giam_toi_da'           => $v->giam_toi_da ? (float)$v->giam_toi_da : null,
                    'con_lai'               => max(0, (int)$v->gioi_han_su_dung - (int)$v->so_lan_da_dung),
                    'han_su_dung'           => $v->ngay_ket_thuc ? date('d/m/Y', strtotime($v->ngay_ket_thuc)) : '',
                ];
            });

        $cancellationPolicies = ChinhSachHuyTour::where('ma_tour', $tour->ma_tour)
            ->orderBy('so_gio_truoc_khoi_hanh', 'desc')
            ->get();

        $tuyenDiems = \App\Models\TuyenDiemTour::join('dia_diems', 'tuyen_diem_tours.ma_dia_diem', '=', 'dia_diems.ma_dia_diem')
            ->where('tuyen_diem_tours.ma_tour', $tour->ma_tour)
            ->orderBy('tuyen_diem_tours.thu_tu', 'asc')
            ->select(
                'tuyen_diem_tours.thu_tu',
                'dia_diems.ma_dia_diem',
                'dia_diems.ten_dia_diem',
                'dia_diems.hinh_anh',
                'dia_diems.dia_chi',
                'dia_diems.vi_do',
                'dia_diems.kinh_do'
            )
            ->get()
            ->map(function ($td) {
                return [
                    'thu_tu'       => (int)$td->thu_tu,
                    'ma_dia_diem'  => $td->ma_dia_diem,
                    'ten_dia_diem' => $td->ten_dia_diem,
                    'hinh_anh'     => $td->hinh_anh ?: 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=400&auto=format&fit=crop&q=80',
                    'dia_chi'      => $td->dia_chi ?: 'Đà Nẵng',
                    'vi_do'        => $td->vi_do ? (float)$td->vi_do : null,
                    'kinh_do'      => $td->kinh_do ? (float)$td->kinh_do : null,
                ];
            });

        $includedList = $tour->noi_dung_bao_gom
            ? array_values(array_filter(array_map('trim', explode("\n", $tour->noi_dung_bao_gom))))
            : ['Xe du lịch đời mới đưa đón tận nơi', 'Vé tham quan các điểm trong lịch trình', 'Hướng dẫn viên chuyên nghiệp', 'Bảo hiểm du lịch trọn tuyến'];

        $durationStr = match ((int)($tour->so_ngay ?? 1)) {
            1       => '1 Ngày',
            2       => '2 Ngày 1 Đêm',
            3       => '3 Ngày 2 Đêm',
            default => ((int)$tour->so_ngay . ' Ngày ' . ((int)$tour->so_ngay - 1) . ' Đêm'),
        };

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy dữ liệu khởi tạo đặt tour thành công.',
            'data'    => [
                'tour' => [
                    'ma_tour'                    => $tour->ma_tour,
                    'ten_tour'                   => $tour->ten_tour,
                    'hinh_anh'                   => $tour->hinh_anh ?: 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?w=800&auto=format&fit=crop&q=80',
                    'mo_ta'                      => $tour->mo_ta,
                    'so_ngay'                    => (int)($tour->so_ngay ?? 1),
                    'duration_label'             => $durationStr,
                    'gia_nguoi_lon'              => (float)$tour->gia_nguoi_lon,
                    'gia_tre_em'                 => (float)($tour->gia_tre_em ?? ($tour->gia_nguoi_lon * 0.7)),
                    'gia_em_be'                  => (float)($tour->gia_em_be ?? 0),
                    'diem_tap_trung'             => $tour->diem_tap_trung ?: 'Khách sạn trung tâm hoặc Sân bay Quốc tế Đà Nẵng',
                    'diem_don_phu'               => $tour->diem_don_phu ?: [],
                    'ten_cong_ty'                => $tour->ten_cong_ty ?: 'SmartTrip Partner Đà Nẵng',
                    'so_dien_thoai_doanh_nghiep' => $tour->so_dien_thoai_doanh_nghiep ?: '1900 6868',
                    'tuyen_diem'                 => $tuyenDiems,
                    'included'                   => $includedList,
                ],
                'schedules'             => $schedules,
                'vouchers'              => $vouchers,
                'cancellation_policies' => $cancellationPolicies,
                'customer'              => $user ? [
                    'ma_nguoi_dung' => $user->ma_nguoi_dung,
                    'ho_ten'        => $user->ho_va_ten,
                    'so_dien_thoai' => $user->so_dien_thoai,
                    'email'         => $user->email,
                    'dia_chi'       => $user->dia_chi,
                ] : null,
            ],
        ], 200);
    }

    /**
     * Kiểm tra và tính toán giảm giá của Voucher
     */
    public function kiemTraVoucher(Request $request)
    {
        $code = strtoupper(trim($request->code ?? $request->ma_giam_gia ?? $request->ma_voucher ?? ''));
        $tongTien = (float)($request->tong_tien ?? 0);

        if (!$code) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng nhập mã ưu đãi.',
            ], 200);
        }

        $voucher = Voucher::where('trang_thai_kich_hoat', 1)
            ->where(function ($q) use ($code) {
                $q->where('ma_giam_gia', $code)
                  ->orWhere('ma_voucher', $code);
            })
            ->first();

        if (!$voucher) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mã ưu đãi không tồn tại hoặc đã ngừng áp dụng.',
            ], 200);
        }

        if ($voucher->ngay_ket_thuc && Carbon::parse($voucher->ngay_ket_thuc)->isPast()) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mã ưu đãi đã hết hạn sử dụng.',
            ], 200);
        }

        if ((int)$voucher->so_lan_da_dung >= (int)$voucher->gioi_han_su_dung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Mã ưu đãi đã hết lượt áp dụng.',
            ], 200);
        }

        $minOrder = (float)($voucher->gia_tri_don_toi_thieu ?? 0);
        if ($tongTien < $minOrder) {
            return response()->json([
                'status'  => 0,
                'message' => 'Đơn hàng tối thiểu để áp dụng mã này là ' . number_format($minOrder, 0, ',', '.') . 'đ.',
            ], 200);
        }

        if ($voucher->loai_giam_gia === 'phan_tram') {
            $discount = ($tongTien * (float)$voucher->gia_tri_giam) / 100;
            if ($voucher->giam_toi_da && $discount > (float)$voucher->giam_toi_da) {
                $discount = (float)$voucher->giam_toi_da;
            }
        } else {
            $discount = (float)($voucher->gia_tri_giam ?? 0);
        }

        $discount = min(round($discount, 0), $tongTien);
        $thanhTien = max(0, $tongTien - $discount);

        return response()->json([
            'status'  => 1,
            'message' => 'Áp dụng mã ' . $voucher->ma_giam_gia . ' thành công!',
            'data'    => [
                'ma_voucher'   => $voucher->ma_voucher,
                'ma_giam_gia'  => $voucher->ma_giam_gia,
                'so_tien_giam' => $discount,
                'thanh_tien'   => $thanhTien,
            ],
        ], 200);
    }

    /**
     * Đặt tour và mô phỏng thanh toán trực tiếp qua DB
     */
    public function datCho(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để tiến hành đặt tour.',
            ], 200);
        }

        $maLichKhoiHanh = $request->ma_lich_khoi_hanh;
        $soNguoi = (int)($request->so_nguoi ?? 1);
        $danhSachKhach = $request->danh_sach_khach ?? [];
        $phuongThuc = $request->phuong_thuc_thanh_toan ?? 'banking';
        $ghiChu = $request->ghi_chu ?? '';

        if (!$maLichKhoiHanh) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng chọn lịch khởi hành của tour.',
            ], 200);
        }

        $lich = LichKhoiHanh::with('tour')->find($maLichKhoiHanh);
        if (!$lich || !$lich->tour) {
            return response()->json([
                'status'  => 0,
                'message' => 'Lịch khởi hành không tồn tại.',
            ], 200);
        }

        if ($lich->so_cho_con_lai < $soNguoi) {
            return response()->json([
                'status'  => 0,
                'message' => "Chỉ còn {$lich->so_cho_con_lai} chỗ trống trên chuyến này.",
            ], 200);
        }

        $tour = $lich->tour;
        $giaNguoiLon = (float)($tour->gia_nguoi_lon ?? 0);
        $giaTreEm = (float)($tour->gia_tre_em ?? ($giaNguoiLon * 0.7));
        $giaEmBe = (float)($tour->gia_em_be ?? 0);

        $tongTien = 0;
        if (!empty($danhSachKhach) && is_array($danhSachKhach)) {
            foreach ($danhSachKhach as $k) {
                $type = $k['loai_khach'] ?? 'nguoi_lon';
                if ($type === 'tre_em') {
                    $tongTien += $giaTreEm;
                } elseif ($type === 'em_be') {
                    $tongTien += $giaEmBe;
                } else {
                    $tongTien += $giaNguoiLon;
                }
            }
            $soNguoi = count($danhSachKhach);
        } else {
            $tongTien = $giaNguoiLon * $soNguoi;
        }

        $soTienGiam = 0;
        $maVoucher = $request->ma_voucher ?? null;
        if ($maVoucher) {
            $voucher = Voucher::find($maVoucher);
            if ($voucher && (int)$voucher->trang_thai_kich_hoat === 1 && (int)$voucher->so_lan_da_dung < (int)$voucher->gioi_han_su_dung) {
                if ($voucher->loai_giam_gia === 'phan_tram') {
                    $soTienGiam = ($tongTien * (float)$voucher->gia_tri_giam) / 100;
                    if ($voucher->giam_toi_da && $soTienGiam > (float)$voucher->giam_toi_da) {
                        $soTienGiam = (float)$voucher->giam_toi_da;
                    }
                } else {
                    $soTienGiam = (float)($voucher->gia_tri_giam ?? 0);
                }
                $soTienGiam = min(round($soTienGiam, 0), $tongTien);
                $voucher->increment('so_lan_da_dung');
            } else {
                $maVoucher = null;
            }
        }

        $thanhTien = max(0, $tongTien - $soTienGiam);
        $isBanking = ($phuongThuc !== 'tien_mat');

        $result = DB::transaction(function () use (
            $user, $lich, $tour, $soNguoi, $tongTien, $soTienGiam, $thanhTien,
            $maVoucher, $ghiChu, $phuongThuc, $danhSachKhach, $giaNguoiLon, $isBanking
        ) {
            $datTour = DatTour::create([
                'ma_nguoi_dung'        => $user->ma_nguoi_dung,
                'ma_lich_khoi_hanh'    => $lich->ma_lich_khoi_hanh,
                'ma_voucher'           => $maVoucher,
                'ngay_ap_dung_voucher' => $maVoucher ? now() : null,
                'so_nguoi'             => $soNguoi,
                'tong_tien'            => $tongTien,
                'so_tien_giam'         => $soTienGiam,
                'thanh_tien'           => $thanhTien,
                'trang_thai'           => 'cho_xac_nhan',
                'ghi_chu'              => $ghiChu,
            ]);

            $lich->decrement('so_cho_con_lai', $soNguoi);
            $maDonHang = $datTour->ma_dat_tour;

            if (!empty($danhSachKhach) && is_array($danhSachKhach)) {
                foreach ($danhSachKhach as $khach) {
                    KhachThamGiaTour::create([
                        'ma_dat_tour'   => $datTour->ma_dat_tour,
                        'ho_ten'        => $khach['ho_ten'] ?? $user->ho_va_ten,
                        'so_dien_thoai' => $khach['so_dien_thoai'] ?? $user->so_dien_thoai,
                        'loai_khach'    => $khach['loai_khach'] ?? 'nguoi_lon',
                        'ghi_chu'       => $khach['ghi_chu'] ?? null,
                    ]);
                }
            } else {
                KhachThamGiaTour::create([
                    'ma_dat_tour'   => $datTour->ma_dat_tour,
                    'ho_ten'        => $user->ho_va_ten,
                    'so_dien_thoai' => $user->so_dien_thoai,
                    'loai_khach'    => 'nguoi_lon',
                ]);
            }

            $hoaDon = HoaDon::create([
                'ma_dat_tour'     => $datTour->ma_dat_tour,
                'tong_tien'       => $thanhTien,
                'trang_thai'      => $isBanking ? 'chua_thanh_toan' : 'da_thanh_toan',
                'ngay_thanh_toan' => $isBanking ? null : now(),
            ]);

            ChiTietHoaDon::create([
                'ma_hoa_don'     => $hoaDon->ma_hoa_don,
                'ten_khoan_muc'  => "Vé tour: {$tour->ten_tour} ({$soNguoi} khách)",
                'loai_khoan_muc' => 'gia_goc',
                'loai_khach'     => 'nguoi_lon',
                'so_luong'       => $soNguoi,
                'don_gia'        => $giaNguoiLon,
                'thanh_tien'     => $tongTien,
            ]);

            if ($soTienGiam > 0) {
                ChiTietHoaDon::create([
                    'ma_hoa_don'     => $hoaDon->ma_hoa_don,
                    'ten_khoan_muc'  => 'Ưu đãi mã giảm giá SmartTrip',
                    'loai_khoan_muc' => 'giam_gia',
                    'so_luong'       => 1,
                    'don_gia'        => -$soTienGiam,
                    'thanh_tien'     => -$soTienGiam,
                ]);
            }

            $methodNormalize = ($phuongThuc === 'tien_mat') ? 'tien_mat' : 'banking';
            LichSuGiaoDich::create([
                'ma_hoa_don'     => $hoaDon->ma_hoa_don,
                'loai_giao_dich' => 'thanh_toan',
                'phuong_thuc'    => $methodNormalize,
                'so_tien'        => $thanhTien,
                'trang_thai'     => $isBanking ? 0 : 1,
            ]);

            $phuongThucText = ($methodNormalize === 'tien_mat') ? 'Tiền mặt khi di chuyển' : 'Banking (Chuyển khoản)';
            $noiDungThongBao = "Đơn đặt tour {$maDonHang} cho tour '{$tour->ten_tour}' (khởi hành {$lich->ngay_khoi_hanh}, {$soNguoi} khách, {$phuongThucText}) đã được xác nhận giữ chỗ thành công.";

            ThongBaoController::taoThongBao(
                $user->ma_nguoi_dung,
                'Đặt tour thành công!',
                $noiDungThongBao,
                'dat_tour',
                'khach_hang'
            );

            // Thông báo thời gian thực cho Đối tác sở hữu tour
            $doiTac = HoSoDoiTac::find($tour->ma_doi_tac);
            if ($doiTac && $doiTac->ma_nguoi_dai_dien) {
                $tenKhachOrder = $user->ho_va_ten ?: (!empty($danhSachKhach[0]['ho_ten']) ? $danhSachKhach[0]['ho_ten'] : 'Khách hàng');
                $noiDungDoiTac = $isBanking
                    ? "Khách hàng {$tenKhachOrder} vừa đặt tour '{$tour->ten_tour}' qua VietQR Banking (Hóa đơn #{$hoaDon->ma_hoa_don}, đơn #{$maDonHang}, số tiền " . number_format((float)$thanhTien, 0, ',', '.') . " đ). Vui lòng kiểm tra giao dịch ngân hàng và xác nhận thanh toán!"
                    : "Khách hàng {$tenKhachOrder} vừa đặt tour '{$tour->ten_tour}' ({$soNguoi} khách, khởi hành {$lich->ngay_khoi_hanh}, tổng " . number_format((float)$thanhTien, 0, ',', '.') . " đ).";

                ThongBaoController::taoThongBao(
                    $doiTac->ma_nguoi_dai_dien,
                    $isBanking ? "Chờ xác nhận thanh toán hóa đơn #{$hoaDon->ma_hoa_don}" : "Đơn đặt tour mới #{$maDonHang}",
                    $noiDungDoiTac,
                    'dat_tour',
                    'doi_tac'
                );
            }

            return [
                'ma_don_hang'      => $maDonHang,
                'noi_dung_tb'      => $noiDungThongBao,
                'phuong_thuc_text' => $phuongThucText,
                'payload'          => [
                    'ma_dat_tour'            => $datTour->ma_dat_tour,
                    'ma_hoa_don'             => $hoaDon->ma_hoa_don,
                    'ten_khach_hang'         => $user->ho_va_ten ?: (!empty($danhSachKhach[0]['ho_ten']) ? $danhSachKhach[0]['ho_ten'] : 'Khach hang'),
                    'thanh_tien'             => $thanhTien,
                    'so_nguoi'               => $soNguoi,
                    'tour_name'              => $tour->ten_tour,
                    'ten_doi_tac'            => $doiTac ? $doiTac->ten_cong_ty : 'SmartTrip Partner',
                    'ngan_hang_ten'          => $doiTac && $doiTac->ngan_hang_ten ? $doiTac->ngan_hang_ten : 'MB Bank',
                    'ngan_hang_so_tk'        => $doiTac && $doiTac->ngan_hang_so_tk ? $doiTac->ngan_hang_so_tk : '0762841204',
                    'phuong_thuc_thanh_toan' => $methodNormalize,
                    'ngay_khoi_hanh'         => date('d/m/Y', strtotime($lich->ngay_khoi_hanh)),
                ],
            ];
        });

        // Gửi email xác nhận sau khi đã trả response để SMTP trên môi trường deploy không làm treo request đặt tour
        if (!empty($user->email)) {
            try {
                sendMailJob::dispatch(
                    $user->email,
                    "[SmartTrip Đà Nẵng] Xác nhận đặt tour thành công #{$result['ma_don_hang']}",
                    'mail.thong_bao_dat_tour',
                    [
                        'ma_dat_tour'    => $result['ma_don_hang'],
                        'tieu_de'        => 'XÁC NHẬN ĐẶT TOUR THÀNH CÔNG',
                        'ho_va_ten'      => $user->ho_va_ten ?? 'Quý khách',
                        'noi_dung'       => $result['noi_dung_tb'],
                        'ten_tour'       => $tour->ten_tour,
                        'ngay_khoi_hanh' => $lich->ngay_khoi_hanh . ($lich->gio_khoi_hanh ? ' • ' . $lich->gio_khoi_hanh : ''),
                        'so_nguoi'       => $soNguoi,
                        'phuong_thuc'    => $result['phuong_thuc_text'],
                        'thanh_tien'     => $thanhTien,
                    ]
                )->afterResponse();
            } catch (\Throwable $mailEx) {
                Log::warning('Không thể gửi mail đặt tour: ' . $mailEx->getMessage());
            }
        }

        return response()->json([
            'status'  => 1,
            'message' => $isBanking ? 'Đã tạo đơn đặt tour, vui lòng hoàn tất quét mã thanh toán!' : 'Đặt tour và xác nhận thanh toán thành công!',
            'data'    => $result['payload'],
        ], 200);
    }

    /**
     * Khách hàng xác nhận đã quét mã VietQR chuyển khoản Banking -> thông báo Đối tác xác nhận thanh toán
     */
    public function xacNhanChuyenKhoan(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json(['status' => 0, 'message' => 'Vui lòng đăng nhập để xác nhận giao dịch.'], 200);
        }

        $maDatTour = $request->ma_dat_tour ?: $request->ma_don_hang;

        $query = DatTour::with(['lichKhoiHanh.tour'])
            ->where('ma_nguoi_dung', $user->ma_nguoi_dung);

        if ($maDatTour) {
            $query->where('ma_dat_tour', $maDatTour);
        } else {
            return response()->json(['status' => 0, 'message' => 'Thiếu mã đơn đặt tour cần xác nhận thanh toán.'], 200);
        }

        $datTour = $query->first();
        if (!$datTour) {
            return response()->json(['status' => 0, 'message' => 'Không tìm thấy đơn đặt tour tương ứng.'], 200);
        }

        $tour = $datTour->lichKhoiHanh ? $datTour->lichKhoiHanh->tour : null;
        $tenTour = $tour ? $tour->ten_tour : 'Tour du lịch Đà Nẵng';
        $doiTac = ($tour && $tour->ma_doi_tac) ? HoSoDoiTac::find($tour->ma_doi_tac) : null;
        $tenDoiTac = $doiTac ? $doiTac->ten_cong_ty : 'Đối tác SmartTrip';

        // Cập nhật ghi chú đã báo chuyển khoản (vẫn giữ trạng thái cho_xac_nhan để đối tác duyệt)
        $mocThoiGian = now()->format('H:i d/m/Y');
        if (!str_contains((string)$datTour->ghi_chu, '[Đã chuyển khoản VietQR')) {
            $datTour->ghi_chu = trim(($datTour->ghi_chu ? $datTour->ghi_chu . ' | ' : '') . "[Đã chuyển khoản VietQR lúc {$mocThoiGian}]");
            $datTour->save();
        }

        // Cập nhật giao dịch gần nhất đang chờ sang trạng thái 1 (đã báo thanh toán)
        $hoaDon = HoaDon::where('ma_dat_tour', $datTour->ma_dat_tour)->first();
        if ($hoaDon) {
            LichSuGiaoDich::where('ma_hoa_don', $hoaDon->ma_hoa_don)->update(['trang_thai' => 1]);
        }

        $soTienText = number_format((float)$datTour->thanh_tien, 0, ',', '.') . ' đ';

        // Gửi thông báo thời gian thực cho Đối tác để đối tác kiểm tra & xác nhận thanh toán
        if ($doiTac && $doiTac->ma_nguoi_dai_dien) {
            ThongBaoController::taoThongBao(
                $doiTac->ma_nguoi_dai_dien,
                "Khách đã chuyển khoản QR đơn #{$datTour->ma_dat_tour}",
                "Khách hàng {$user->ho_va_ten} đã thanh toán {$soTienText} qua mã VietQR (Nội dung: Thanh toan cho {$tenDoiTac}) cho tour '{$tenTour}'. Vui lòng kiểm tra và xác nhận thanh toán cho đơn đặt này.",
                'dat_tour',
                'doi_tac'
            );
        }

        // Thông báo ghi nhận cho Khách hàng
        ThongBaoController::taoThongBao(
            $user->ma_nguoi_dung,
            "Đã gửi xác nhận chuyển khoản #{$datTour->ma_dat_tour}",
            "Hệ thống đã ghi nhận thanh toán {$soTienText} cho đơn #{$datTour->ma_dat_tour} ({$tenTour}) và gửi thông báo tới {$tenDoiTac} xác nhận.",
            'dat_tour',
            'khach_hang'
        );

        return response()->json([
            'status'  => 1,
            'message' => 'Đã ghi nhận giao dịch chuyển khoản và gửi thông báo tới đối tác xác nhận thanh toán!',
            'data'    => [
                'ma_dat_tour' => $datTour->ma_dat_tour,
                'thanh_tien'  => $datTour->thanh_tien,
                'ten_doi_tac' => $tenDoiTac,
            ],
        ], 200);
    }

    /**
     * Lấy thông tin ngân hàng đối tác và đơn đặt mới nhất từ DB để sinh mã VietQR động
     */
    public function thongTinQr(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json(['status' => 0, 'message' => 'Chưa đăng nhập.'], 200);
        }

        $maDatTour = $request->query('ma_dat_tour');
        $maHoaDon = $request->query('ma_hoa_don');

        if (!$maDatTour && $maHoaDon) {
            $hd = HoaDon::where('ma_hoa_don', $maHoaDon)->first();
            if ($hd) {
                $maDatTour = $hd->ma_dat_tour;
            }
        }

        if (!$maDatTour) {
            return response()->json(['status' => 0, 'message' => 'Thiếu mã đơn đặt tour.'], 200);
        }

        $datTour = DatTour::with(['lichKhoiHanh.tour'])
            ->where('ma_dat_tour', $maDatTour)
            ->where('ma_nguoi_dung', $user->ma_nguoi_dung)
            ->first();

        if (!$datTour) {
            return response()->json(['status' => 0, 'message' => 'Không tìm thấy đơn đặt tour.'], 200);
        }

        $tour = $datTour->lichKhoiHanh ? $datTour->lichKhoiHanh->tour : null;
        $doiTac = ($tour && $tour->ma_doi_tac) ? HoSoDoiTac::find($tour->ma_doi_tac) : null;
        $hoaDon = HoaDon::where('ma_dat_tour', $datTour->ma_dat_tour)->first();

        return response()->json([
            'status' => 1,
            'data'   => [
                'ma_dat_tour'      => $datTour->ma_dat_tour,
                'ma_hoa_don'       => $hoaDon ? $hoaDon->ma_hoa_don : ($maHoaDon ?: $datTour->ma_dat_tour),
                'thanh_tien'       => $datTour->thanh_tien,
                'tour_name'        => $tour ? $tour->ten_tour : '',
                'ten_doi_tac'      => $doiTac ? $doiTac->ten_cong_ty : 'SmartTrip Partner',
                'ngan_hang_ten'    => $doiTac && $doiTac->ngan_hang_ten ? $doiTac->ngan_hang_ten : 'MB Bank',
                'ngan_hang_so_tk'  => $doiTac && $doiTac->ngan_hang_so_tk ? $doiTac->ngan_hang_so_tk : '0762841204',
                'ngan_hang_chu_tk' => $doiTac && $doiTac->ngan_hang_chu_tk ? $doiTac->ngan_hang_chu_tk : '',
            ],
        ], 200);
    }

    /**
     * Lấy danh sách toàn bộ đơn đặt tour của khách hàng
     */
    public function danhSach(Request $request)
    {
        \App\Services\BookingStatusSyncService::syncByToday();

        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để xem đơn đặt tour.',
            ], 200);
        }

        $orders = DatTour::where('dat_tours.ma_nguoi_dung', $user->ma_nguoi_dung)
            ->join('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
            ->join('tour_du_lichs', 'lich_khoi_hanhs.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->leftJoin('ho_so_doi_tacs', 'tour_du_lichs.ma_doi_tac', '=', 'ho_so_doi_tacs.ma_doi_tac')
            ->leftJoin('hoa_dons', 'dat_tours.ma_dat_tour', '=', 'hoa_dons.ma_dat_tour')
            ->select(
                'dat_tours.*',
                'tour_du_lichs.ma_tour',
                'tour_du_lichs.ten_tour',
                'tour_du_lichs.hinh_anh',
                'tour_du_lichs.mo_ta',
                'tour_du_lichs.so_ngay',
                'tour_du_lichs.diem_tap_trung',
                'tour_du_lichs.noi_dung_bao_gom',
                'ho_so_doi_tacs.ten_cong_ty',
                'lich_khoi_hanhs.ngay_khoi_hanh',
                'lich_khoi_hanhs.gio_khoi_hanh',
                'lich_khoi_hanhs.ten_huong_dan_vien',
                'lich_khoi_hanhs.sdt_huong_dan_vien',
                'hoa_dons.trang_thai as trang_thai_thanh_toan',
                'hoa_dons.ma_hoa_don'
            )
            ->orderBy('dat_tours.created_at', 'desc')
            ->get();

        $tourIds = $orders->pluck('ma_tour')->unique()->toArray();
        $userReviews = [];
        if (!empty($tourIds)) {
            $revs = DanhGia::where('ma_nguoi_dung', $user->ma_nguoi_dung)
                ->whereIn('ma_tour', $tourIds)
                ->get();
            foreach ($revs as $r) {
                $userReviews[$r->ma_tour] = [
                    'so_sao'   => (int)$r->so_sao,
                    'noi_dung' => $r->noi_dung,
                    'ngay'     => $r->created_at ? date('d/m/Y', strtotime($r->created_at)) : '',
                ];
            }
        }

        $formatted = $orders->map(function ($item) use ($userReviews) {
            $statusMap = [
                'cho_xac_nhan' => ['text' => 'CHỜ XÁC NHẬN', 'badge' => 'badge-warning', 'color' => '#E67E22', 'group' => 'upcoming'],
                'da_xac_nhan'  => ['text' => 'SẮP KHỞI HÀNH', 'badge' => 'badge-upcoming-pill', 'color' => '#27AE60', 'group' => 'upcoming'],
                'tu_choi'      => ['text' => 'BỊ TỪ CHỐI', 'badge' => 'badge-danger', 'color' => '#E74C3C', 'group' => 'cancelled'],
                'da_huy'       => ['text' => 'ĐÃ HỦY / HOÀN TIỀN', 'badge' => 'badge-secondary', 'color' => '#95A5A6', 'group' => 'cancelled'],
                'hoan_thanh'   => ['text' => 'ĐÃ HOÀN THÀNH', 'badge' => 'badge-completed-pill', 'color' => '#2980B9', 'group' => 'completed'],
            ];

            $st = $statusMap[$item->trang_thai] ?? ['text' => strtoupper($item->trang_thai), 'badge' => 'badge-info', 'color' => '#126782', 'group' => 'upcoming'];

            $canCancel = in_array($item->trang_thai, ['cho_xac_nhan', 'da_xac_nhan']) &&
                         Carbon::parse($item->ngay_khoi_hanh)->isFuture();

            $soNgay = (int)($item->so_ngay ?? 1);
            $durationLabel = $soNgay === 1 ? '1 Ngày' : "{$soNgay} Ngày " . ($soNgay - 1) . ' Đêm';

            return [
                'id'                    => $item->ma_dat_tour,
                'ma_dat_tour'           => $item->ma_dat_tour,
                'ma_tour'               => $item->ma_tour,
                'ten_tour'              => $item->ten_tour,
                'mo_ta'                 => $item->mo_ta ?: 'Trải nghiệm du lịch trọn gói tại thành phố Đà Nẵng.',
                'hinh_anh'              => $item->hinh_anh ?: 'https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?w=700&auto=format&fit=crop&q=80',
                'duration_label'        => $durationLabel,
                'ten_cong_ty'           => $item->ten_cong_ty ?: 'SmartTrip Partner Đà Nẵng',
                'so_nguoi'              => (int)$item->so_nguoi,
                'tong_tien'             => (float)$item->tong_tien,
                'so_tien_giam'          => (float)$item->so_tien_giam,
                'thanh_tien'            => (float)$item->thanh_tien,
                'trang_thai'            => $item->trang_thai,
                'tab_group'             => $st['group'],
                'trang_thai_text'       => $st['text'],
                'trang_thai_badge'      => $st['badge'],
                'trang_thai_color'      => $st['color'],
                'trang_thai_thanh_toan' => $item->trang_thai_thanh_toan ?? 'da_thanh_toan',
                'ngay_khoi_hanh'        => $item->ngay_khoi_hanh ? date('d/m/Y', strtotime($item->ngay_khoi_hanh)) : '',
                'gio_khoi_hanh'         => $item->gio_khoi_hanh ? substr($item->gio_khoi_hanh, 0, 5) : '08:00',
                'ngay_dat'              => date('d/m/Y H:i', strtotime($item->created_at)),
                'can_cancel'            => $canCancel,
                'ly_do_huy'             => $item->ly_do_huy,
                'so_tien_hoan_lai'      => (float)($item->so_tien_hoan_lai ?? 0),
                'ti_le_hoan_chot'       => (float)($item->ti_le_hoan_chot ?? 0),
                'ten_hdv'               => $item->ten_huong_dan_vien ?: 'HDV SmartTrip',
                'sdt_hdv'               => $item->sdt_huong_dan_vien ?: '0905 123 456',
                'diem_tap_trung'        => $item->diem_tap_trung ?: 'Trung tâm TP Đà Nẵng',
                'bao_gom'               => $item->noi_dung_bao_gom ?: 'Bao gồm vé tham quan, xe đưa đón & bảo hiểm',
                'user_review'           => $userReviews[$item->ma_tour] ?? null,
            ];
        });

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy danh sách đơn đặt tour thành công.',
            'data'    => $formatted,
            'total'   => $formatted->count(),
        ], 200);
    }

    /**
     * Chi tiết đơn đặt tour
     */
    public function chiTiet(Request $request)
    {
        \App\Services\BookingStatusSyncService::syncByToday();

        $id = $request->ma_dat_tour ?? $request->id;

        $order = DatTour::with(['lichKhoiHanh.tour', 'lichKhoiHanh.tour.doiTac'])
            ->where('dat_tours.ma_dat_tour', $id)
            ->first();

        if (!$order) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy thông tin đơn đặt tour.',
            ], 200);
        }

        $passengers = KhachThamGiaTour::where('ma_dat_tour', $order->ma_dat_tour)->get();
        $invoice = HoaDon::where('ma_dat_tour', $order->ma_dat_tour)->first();
        $transactions = $invoice ? LichSuGiaoDich::where('ma_hoa_don', $invoice->ma_hoa_don)->get() : [];

        return response()->json([
            'status'  => 1,
            'message' => 'Lấy chi tiết đơn đặt tour thành công.',
            'data'    => [
                'order'        => $order,
                'passengers'   => $passengers,
                'invoice'      => $invoice,
                'transactions' => $transactions,
            ],
        ], 200);
    }

    /**
     * Khách hàng yêu cầu hủy đơn và tính hoàn tiền theo chính sách
     */
    public function huyDon(Request $request)
    {
        $user = $this->resolveKhachHang($request);
        if (!$user) {
            return response()->json([
                'status'  => 0,
                'message' => 'Vui lòng đăng nhập để thực hiện thao tác này.',
            ], 200);
        }

        $maDatTour = $request->ma_dat_tour ?? $request->id;
        $lyDoHuy = $request->ly_do_huy ?? 'Kế hoạch cá nhân thay đổi';

        $datTour = DatTour::with('lichKhoiHanh')->find($maDatTour);
        if (!$datTour) {
            return response()->json([
                'status'  => 0,
                'message' => 'Không tìm thấy đơn đặt tour.',
            ], 200);
        }

        if ((string)$datTour->ma_nguoi_dung !== $user->ma_nguoi_dung) {
            return response()->json([
                'status'  => 0,
                'message' => 'Bạn không có quyền thao tác trên đơn hàng này.',
            ], 200);
        }

        if (in_array($datTour->trang_thai, ['da_huy', 'tu_choi', 'hoan_thanh'])) {
            return response()->json([
                'status'  => 0,
                'message' => 'Đơn hàng ở trạng thái hiện tại không thể yêu cầu hủy.',
            ], 200);
        }

        $lich = $datTour->lichKhoiHanh;
        $gioKhoiHanh = Carbon::parse($lich->ngay_khoi_hanh . ' ' . ($lich->gio_khoi_hanh ?? '08:00:00'));
        $gioConLai = now()->diffInHours($gioKhoiHanh, false);

        $tiLeHoanTien = 0;
        $policies = ChinhSachHuyTour::where('ma_tour', $lich->ma_tour)
            ->orderBy('so_gio_truoc_khoi_hanh', 'desc')
            ->get();

        if ($policies->isNotEmpty()) {
            foreach ($policies as $p) {
                if ($gioConLai >= $p->so_gio_truoc_khoi_hanh) {
                    $tiLeHoanTien = (float)$p->ti_le_hoan_tien;
                    break;
                }
            }
        } else {
            if ($gioConLai >= 72) {
                $tiLeHoanTien = 100;
            } elseif ($gioConLai >= 24) {
                $tiLeHoanTien = 70;
            } else {
                $tiLeHoanTien = 0;
            }
        }

        $soTienHoan = round(($datTour->thanh_tien * $tiLeHoanTien) / 100, 2);

        DB::transaction(function () use ($datTour, $lich, $lyDoHuy, $tiLeHoanTien, $soTienHoan, $user) {
            $datTour->update([
                'trang_thai'       => 'da_huy',
                'ly_do_huy'        => $lyDoHuy,
                'ngay_huy'         => now(),
                'ti_le_hoan_chot'  => $tiLeHoanTien,
                'so_tien_hoan_lai' => $soTienHoan,
            ]);

            $lich->increment('so_cho_con_lai', $datTour->so_nguoi);

            $hoaDon = HoaDon::where('ma_dat_tour', $datTour->ma_dat_tour)->first();
            if ($hoaDon) {
                $hoaDon->update(['trang_thai' => 'hoan_tien']);
                if ($soTienHoan > 0) {
                    LichSuGiaoDich::create([
                        'ma_hoa_don'     => $hoaDon->ma_hoa_don,
                        'loai_giao_dich' => 'hoan_tien',
                        'phuong_thuc'    => 'banking',
                        'so_tien'        => $soTienHoan,
                        'trang_thai'     => 1,
                    ]);
                }
            }

            ThongBao::create([
                'ma_nguoi_nhan'  => $user->ma_nguoi_dung,
                'tieu_de'        => 'Đã hủy đơn đặt tour',
                'noi_dung'       => "Đơn hàng {$datTour->ma_dat_tour} đã được hủy thành công. Tỉ lệ hoàn: {$tiLeHoanTien}%, số tiền hoàn lại: " . number_format($soTienHoan, 0, ',', '.') . 'đ.',
                'loai_thong_bao' => 'dat_tour',
                'trang_thai'     => 0,
            ]);
        });

        return response()->json([
            'status'  => 1,
            'message' => "Hủy tour thành công! Tỉ lệ hoàn: {$tiLeHoanTien}%, số tiền được hoàn trả: " . number_format($soTienHoan, 0, ',', '.') . 'đ.',
            'data'    => [
                'ti_le_hoan'       => $tiLeHoanTien,
                'so_tien_hoan_lai' => $soTienHoan,
            ],
        ], 200);
    }
}
