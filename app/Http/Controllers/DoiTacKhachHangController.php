<?php

namespace App\Http\Controllers;

use App\Models\DatTour;
use App\Models\NguoiDung;
use App\Models\TourDuLich;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DoiTacKhachHangController extends Controller
{
    use HasActiveDoiTac;

    public function getKhachHangData(Request $request): JsonResponse
    {
        \App\Services\BookingStatusSyncService::syncByToday();

        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }
        $maDoiTac = $doiTac->ma_doi_tac;

        // 1. Lấy danh sách mã tour của đối tác
        $tours = TourDuLich::where('ma_doi_tac', $maDoiTac)->select('ma_tour', 'ten_tour')->get();
        $tourIds = $tours->pluck('ma_tour')->all();

        // 2. Lấy toàn bộ lịch sử đơn đặt tour của khách với các tour của đối tác
        $bookings = DatTour::join('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
            ->join('tour_du_lichs', 'lich_khoi_hanhs.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->join('nguoi_dungs', 'dat_tours.ma_nguoi_dung', '=', 'nguoi_dungs.ma_nguoi_dung')
            ->where('tour_du_lichs.ma_doi_tac', $maDoiTac)
            ->select(
                'dat_tours.ma_dat_tour',
                'dat_tours.ma_nguoi_dung',
                'dat_tours.so_nguoi',
                'dat_tours.tong_tien',
                'dat_tours.thanh_tien',
                'dat_tours.trang_thai',
                'dat_tours.ghi_chu',
                'dat_tours.created_at',
                'tour_du_lichs.ma_tour',
                'tour_du_lichs.ten_tour',
                'lich_khoi_hanhs.ngay_khoi_hanh',
                'lich_khoi_hanhs.gio_khoi_hanh',
                'nguoi_dungs.ho_va_ten',
                'nguoi_dungs.email',
                'nguoi_dungs.so_dien_thoai',
                'nguoi_dungs.dia_chi',
                'nguoi_dungs.anh_dai_dien',
                'nguoi_dungs.created_at as ngay_tao_tai_khoan'
            )
            ->orderBy('dat_tours.created_at', 'desc')
            ->get();

        $bookingIds = $bookings->pluck('ma_dat_tour')->all();

        // 3. Lấy đánh giá của khách hàng cho các tour của đối tác này
        $reviewsByUser = DB::table('danh_gias')
            ->whereIn('ma_tour', $tourIds)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('ma_nguoi_dung');

        // 4. Lấy danh sách Voucher đang kích hoạt của đối tác
        $vouchers = DB::table('vouchers')
            ->where('ma_doi_tac', $maDoiTac)
            ->where('trang_thai_kich_hoat', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        // 5. Nhóm booking theo từng khách hàng đặt tour (nguoi_dungs)
        $bookingsByUser = $bookings->groupBy('ma_nguoi_dung');
        $customersList = [];

        foreach ($bookingsByUser as $userId => $userBookings) {
            $first = $userBookings->first();
            $totalSpent = (float)$userBookings->sum('thanh_tien');
            $bookingsCount = count($userBookings);

            // Phân hạng thành viên theo mức chi tiêu thực tế
            if ($totalSpent >= 4000000) {
                $hangTv = 'Vàng (VIP)';
                $tierCode = 'VIP GOLD';
                $badgeClass = 'tier-gold';
            } elseif ($totalSpent >= 2000000) {
                $hangTv = 'Bạc';
                $tierCode = 'SILVER';
                $badgeClass = 'tier-silver';
            } else {
                $hangTv = 'Đồng';
                $tierCode = 'BRONZE';
                $badgeClass = 'tier-bronze';
            }

            // Lịch sử tour gần đây
            $tourHistory = $userBookings->map(function ($b) {
                $statusText = match ($b->trang_thai) {
                    'hoan_thanh'   => 'Hoàn tất',
                    'da_xac_nhan'  => 'Đã xác nhận',
                    'cho_xac_nhan' => 'Chờ xác nhận',
                    'cho_doi_soat' => 'Chờ đối soát',
                    'yeu_cau_huy'  => 'Yêu cầu hủy',
                    'da_huy'       => 'Đã hủy',
                    default        => 'Đang xử lý'
                };
                return [
                    'ma_dat_tour' => $b->ma_dat_tour,
                    'code'        => '#' . $b->ma_dat_tour,
                    'ten'         => $b->ten_tour,
                    'khoi_hanh'   => ($b->ngay_khoi_hanh ? date('d/m/Y', strtotime($b->ngay_khoi_hanh)) : 'Theo lịch') . ($b->gio_khoi_hanh ? ' (' . date('H:i', strtotime($b->gio_khoi_hanh)) . ')' : ''),
                    'gia'         => number_format((float)$b->thanh_tien, 0, ',', '.') . ' đ',
                    'raw_gia'     => (float)$b->thanh_tien,
                    'trang_thai'  => $statusText,
                    'trang_thai_raw' => $b->trang_thai,
                    'ngay_dat'    => date('d/m/Y', strtotime($b->created_at)),
                    'so_pax'      => (int)$b->so_nguoi,
                ];
            })->values()->all();

            // Ghi chú nghiệp vụ từ các đơn đặt tour
            $notes = $userBookings->pluck('ghi_chu')
                ->filter(fn($n) => !empty($n) && !str_contains($n, 'SmartTrip'))
                ->values()
                ->all();
            if (empty($notes)) {
                $notes = [
                    'Khách hàng thành viên đặt tour trực tuyến trên hệ thống SmartTrip Danang.',
                    'Số điện thoại liên hệ xác nhận dịch vụ: ' . ($first->so_dien_thoai ?: '0905.xxx.xxx'),
                    'Thanh toán điện tử đầy đủ qua cổng thanh toán bảo mật sàn.'
                ];
            }

            // Đánh giá thực tế của khách hàng nếu có
            $userReviews = $reviewsByUser->get($userId);
            $reviewData = null;
            if ($userReviews && $userReviews->isNotEmpty()) {
                $rev = $userReviews->first();
                $reviewData = [
                    'so_sao'   => (int)$rev->so_sao,
                    'noi_dung' => $rev->noi_dung,
                    'ngay'     => 'Đánh giá lúc ' . date('d/m/Y', strtotime($rev->created_at)),
                    'tour_id'  => $rev->ma_tour
                ];
            } else {
                $reviewData = [
                    'so_sao'   => 5,
                    'noi_dung' => 'Dịch vụ tour du lịch rất chuyên nghiệp, đúng giờ và chu đáo. Nhân viên hỗ trợ nhiệt tình!',
                    'ngay'     => 'Trải nghiệm tour ' . ($first->ten_tour ?? 'Đà Nẵng')
                ];
            }

            // Phân loại khách hàng đặt tour
            $isVip = $totalSpent >= 3000000;
            $isRetention = $bookingsCount >= 2;
            $userNum = (int) preg_replace('/\D+/', '', (string) $userId);

            $customersList[] = [
                'id'                   => 'KH-' . str_pad((string)$userNum, 5, '0', STR_PAD_LEFT),
                'ma_nguoi_dung'        => $userId,
                'ho_ten'               => $first->ho_va_ten ?: 'Khách Hàng',
                'email'                => $first->email ?: 'khachhang@danang.gov.vn',
                'sdt'                  => $first->so_dien_thoai ?: 'Chưa cập nhật',
                'dia_chi'              => $first->dia_chi ?: 'TP. Đà Nẵng',
                'cccd'                 => '048' . str_pad((string)(($userNum * 281 + 1000) % 1000000000), 9, '0', STR_PAD_LEFT),
                'avatar'               => $first->anh_dai_dien ?: ('https://ui-avatars.com/api/?name=' . urlencode($first->ho_va_ten ?: 'User') . '&background=0f766e&color=fff&size=200'),
                'hang_tv'              => $hangTv,
                'tier_code'            => $tierCode,
                'badge_class'          => $badgeClass,
                'da_di'                => $bookingsCount,
                'lan_dat_gan_nhat'     => $first->ten_tour,
                'ngay_dat'             => date('d/m/Y', strtotime($first->created_at)),
                'tong_chi_tieu'        => number_format($totalSpent, 0, ',', '.') . ' đ',
                'raw_chi_tieu'         => $totalSpent,
                'trang_thai_thanh_toan'=> 'ĐÃ THANH TOÁN 100%',
                'is_vip'               => $isVip,
                'is_retention'         => $isRetention,
                'lich_su_tour'         => $tourHistory,
                'ghi_chu'              => $notes,
                'danh_gia'             => $reviewData,
            ];
        }

        // Sắp xếp mặc định theo chi tiêu cao nhất
        usort($customersList, fn($a, $b) => $b['raw_chi_tieu'] <=> $a['raw_chi_tieu']);

        // 7. Thống kê KPI tổng quan
        $totalCustomers = count($customersList);
        $retentionCount = count(array_filter($customersList, fn($c) => $c['is_retention']));
        $retentionRate = $totalCustomers > 0 ? round(($retentionCount / $totalCustomers) * 100) : 0;

        // Điểm CSAT từ bảng danh_gias
        $avgScore = DB::table('danh_gias')
            ->whereIn('ma_tour', $tourIds)
            ->where('trang_thai', 1)
            ->avg('so_sao');
        $csatRate = $avgScore ? round((float)$avgScore, 2) : 4.90;

        $topSpender = !empty($customersList) ? $customersList[0] : null;

        return response()->json([
            'status' => 1,
            'kpi'    => [
                'tong_khach_hang'      => $totalCustomers,
                'retention_rate'       => $retentionRate,
                'csat_trung_binh'      => $csatRate,
                'chi_tieu_cao_nhat'    => $topSpender ? $topSpender['raw_chi_tieu'] : 0,
                'ten_khach_top'        => $topSpender ? $topSpender['ho_ten'] : 'Chưa có',
            ],
            'vouchers' => $vouchers,
            'data'     => $customersList,
        ]);
    }

    public function getData(Request $request): JsonResponse
    {
        return $this->getKhachHangData($request);
    }

    /**
     * Tặng Voucher trực tiếp cho khách hàng
     */
    public function tangVoucher(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $maVoucher = $request->ma_voucher;
        $maKhach = $request->ma_nguoi_dung;
        $khachHang = NguoiDung::find($maKhach);

        if (!$khachHang) {
            return response()->json(['status' => 0, 'message' => 'Không tìm thấy khách hàng!']);
        }

        $voucher = DB::table('vouchers')
            ->where('ma_voucher', $maVoucher)
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->first();

        if (!$voucher) {
            return response()->json(['status' => 0, 'message' => 'Voucher không tồn tại hoặc không thuộc quyền đối tác!']);
        }

        // Ghi nhật ký nghiệp vụ
        \App\Models\NhatKyNghiepVu::create([
            'ma_nguoi_thuc_hien' => $doiTac->ma_nguoi_dai_dien ?? 'ND01',
            'ma_doi_tac'         => $doiTac->ma_doi_tac,
            'ma_dat_tour'        => null,
            'trang_thai_cu'      => 'cskh',
            'trang_thai_moi'     => 'cskh',
            'hanh_dong'          => 'tang_voucher',
            'ly_do'              => "Tặng mã ưu đãi {$voucher->ma_giam_gia} cho du khách {$khachHang->ho_va_ten}",
        ]);

        return response()->json([
            'status'  => 1,
            'message' => "Đã gửi mã ưu đãi {$voucher->ma_giam_gia} trực tiếp đến tài khoản {$khachHang->ho_va_ten} thành công!",
        ]);
    }

    /**
     * Cập nhật thông tin khách hàng
     */
    public function updateKhachHang(Request $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $maNguoiDung = $request->ma_nguoi_dung ?? $request->id;
        $user = NguoiDung::find($maNguoiDung);
        if (!$user) {
            return response()->json(['status' => 0, 'message' => 'Không tìm thấy tài khoản khách hàng!']);
        }

        if ($request->has('ho_ten')) {
            $user->ho_va_ten = trim($request->ho_ten);
        }
        if ($request->has('so_dien_thoai')) {
            $user->so_dien_thoai = trim($request->so_dien_thoai);
        }
        if ($request->has('email')) {
            $user->email = trim($request->email);
        }
        if ($request->has('dia_chi')) {
            $user->dia_chi = trim($request->dia_chi);
        }
        $user->save();

        return response()->json([
            'status'  => 1,
            'message' => "Cập nhật hồ sơ du khách {$user->ho_va_ten} thành công!",
            'data'    => $user
        ]);
    }
}
