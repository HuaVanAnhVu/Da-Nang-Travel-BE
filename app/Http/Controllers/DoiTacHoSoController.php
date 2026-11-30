<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateHoSoDoanhNghiepRequest;
use App\Models\NguoiDung;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DoiTacHoSoController extends Controller
{
    use HasActiveDoiTac;

    public function getHoSoData(Request $request): JsonResponse
    {
        \App\Services\BookingStatusSyncService::syncByToday();

        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $rep = NguoiDung::find($doiTac->ma_nguoi_dai_dien);

        // Thống kê tour & đơn hàng liên quan của đối tác
        $soTour = DB::table('tour_du_lichs')
            ->where('ma_doi_tac', $doiTac->ma_doi_tac)
            ->whereNull('deleted_at')
            ->count();

        $stats = DB::table('dat_tours')
            ->join('lich_khoi_hanhs', 'dat_tours.ma_lich_khoi_hanh', '=', 'lich_khoi_hanhs.ma_lich_khoi_hanh')
            ->join('tour_du_lichs', 'lich_khoi_hanhs.ma_tour', '=', 'tour_du_lichs.ma_tour')
            ->where('tour_du_lichs.ma_doi_tac', $doiTac->ma_doi_tac)
            ->whereNull('tour_du_lichs.deleted_at')
            ->select(
                DB::raw('COUNT(*) as tong_don'),
                DB::raw('SUM(thanh_tien) as tong_doanh_thu')
            )
            ->first();

        // Tọa độ văn phòng mặc định nếu chưa lưu
        $defaultLat = in_array((string) $doiTac->ma_doi_tac, ['DT04', '4'], true) ? 16.071728 : 16.068214;
        $defaultLng = in_array((string) $doiTac->ma_doi_tac, ['DT04', '4'], true) ? 108.225542 : 108.223847;

        $lat = !empty($doiTac->vi_do) ? (float)$doiTac->vi_do : $defaultLat;
        $lng = !empty($doiTac->kinh_do) ? (float)$doiTac->kinh_do : $defaultLng;

        return response()->json([
            'status' => 1,
            'data'   => [
                'ma_doi_tac'               => $doiTac->ma_doi_tac,
                'ten_cong_ty'              => $doiTac->ten_cong_ty,
                'ten_phap_nhan'            => $doiTac->ten_cong_ty,
                'ten_viet_tat'             => $doiTac->ten_cong_ty,
                'ma_so_thue'               => $doiTac->ma_so_thue,
                'so_giay_phep'             => $doiTac->so_giay_phep ?: '48-0' . $doiTac->ma_doi_tac . '8/2022/TCDL-GP LHQT',
                'pham_vi_hoat_dong'        => $doiTac->pham_vi_hoat_dong ?: 'Kinh doanh lữ hành nội địa & Quốc tế đón khách Đà Nẵng (Inbound & Outbound)',
                'dia_chi'                  => $doiTac->dia_chi,
                'dia_chi_tru_so'           => $doiTac->dia_chi,
                'vi_do'                    => $lat,
                'kinh_do'                  => $lng,
                'toa_do'                   => "{$lat}° N, {$lng}° E",
                'email_lien_he'            => $doiTac->email_lien_he,
                'email'                    => $doiTac->email_lien_he,
                'website'                  => $doiTac->website ?: 'danangtrip.vn',
                'so_dien_thoai'            => $doiTac->so_dien_thoai,
                'dien_thoai_ban'           => $doiTac->dien_thoai_ban ?: '0236 3888 999',
                'hotline_dieu_hanh'        => $doiTac->hotline_dieu_hanh ?: ($doiTac->so_dien_thoai ?: '0905 888 234'),
                'chuc_vu'                  => $doiTac->chuc_vu ?: 'Tổng Giám Đốc Điều Hành',
                'nguoi_dai_dien'           => $rep ? $rep->ho_va_ten : 'Ông Trần Văn Bảo',
                'email_dai_dien'           => $rep ? $rep->email : $doiTac->email_lien_he,
                'sdt_dai_dien'             => $rep ? $rep->so_dien_thoai : $doiTac->so_dien_thoai,
                'ngan_hang_ten'            => $doiTac->ngan_hang_ten ?: 'MB Bank',
                'ngan_hang_so_tk'          => $doiTac->ngan_hang_so_tk ?: '0762841204',
                'ngan_hang_chu_tk'         => $doiTac->ngan_hang_chu_tk ?: strtoupper($doiTac->ten_cong_ty),
                'ngan_hang_chi_nhanh'      => $doiTac->ngan_hang_chi_nhanh ?: 'Chi nhánh Đà Nẵng',
                'gio_mo_cua'               => $doiTac->gio_mo_cua ?: '08:00 - 18:00 (Hàng ngày, Hỗ trợ điều hành 24/7)',
                'gioi_thieu'               => $doiTac->gioi_thieu ?: 'Đơn vị đối tác lữ hành uy tín tại Đà Nẵng, chuyên cung cấp các dịch vụ trải nghiệm văn hóa, du ngoạn sông Hàn và tour sinh thái cao cấp.',
                'giay_phep_kinh_doanh_url' => $doiTac->giay_phep_kinh_doanh_url ?: 'https://storage.travel.vn/gp/gp_luhanh.pdf',
                'trang_thai_duyet'         => $doiTac->trang_thai_duyet ?: 'da_duyet',
                'ngay_duyet'               => $doiTac->ngay_duyet ? date('d/m/Y', strtotime($doiTac->ngay_duyet)) : '15/01/2022',
                'kyc_level'                => 'KYC LEVEL 3 DIAMOND',
                'so_tour_hoat_dong'        => $soTour,
                'so_don_da_phuc_vu'        => (int)($stats->tong_don ?? 0),
                'tong_doanh_thu'           => number_format((float)($stats->tong_doanh_thu ?? 0), 0, ',', '.'),
            ]
        ]);
    }

    public function getData(Request $request): JsonResponse
    {
        return $this->getHoSoData($request);
    }

    public function updateHoSo(UpdateHoSoDoanhNghiepRequest $request): JsonResponse
    {
        $doiTac = $this->getActiveDoiTac($request);
        if (!$doiTac) {
            return $this->unauthorizedPartnerResponse();
        }

        $fields = [
            'ten_cong_ty'         => $request->ten_cong_ty ?? $request->ten_phap_nhan ?? $doiTac->ten_cong_ty,
            'ma_so_thue'          => $request->ma_so_thue ?? $doiTac->ma_so_thue,
            'dia_chi'             => $request->dia_chi ?? $request->dia_chi_tru_so ?? $doiTac->dia_chi,
            'email_lien_he'       => $request->email_lien_he ?? $request->email ?? $doiTac->email_lien_he,
            'so_dien_thoai'       => $request->so_dien_thoai ?? $doiTac->so_dien_thoai,
            'vi_do'               => $request->has('vi_do') ? $request->vi_do : $doiTac->vi_do,
            'kinh_do'             => $request->has('kinh_do') ? $request->kinh_do : $doiTac->kinh_do,
            'website'             => $request->website ?? $doiTac->website,
            'so_giay_phep'        => $request->so_giay_phep ?? $doiTac->so_giay_phep,
            'pham_vi_hoat_dong'   => $request->pham_vi_hoat_dong ?? $doiTac->pham_vi_hoat_dong,
            'chuc_vu'             => $request->chuc_vu ?? $doiTac->chuc_vu,
            'dien_thoai_ban'      => $request->dien_thoai_ban ?? $doiTac->dien_thoai_ban,
            'hotline_dieu_hanh'   => $request->hotline_dieu_hanh ?? $doiTac->hotline_dieu_hanh,
            'ngan_hang_ten'       => $request->ngan_hang_ten ?? $doiTac->ngan_hang_ten,
            'ngan_hang_so_tk'     => $request->ngan_hang_so_tk ?? $doiTac->ngan_hang_so_tk,
            'ngan_hang_chu_tk'    => $request->ngan_hang_chu_tk ?? $doiTac->ngan_hang_chu_tk,
            'ngan_hang_chi_nhanh' => $request->ngan_hang_chi_nhanh ?? $doiTac->ngan_hang_chi_nhanh,
            'gio_mo_cua'          => $request->gio_mo_cua ?? $doiTac->gio_mo_cua,
            'gioi_thieu'          => $request->gioi_thieu ?? $doiTac->gioi_thieu,
        ];

        $doiTac->update($fields);

        // Nếu có cập nhật người đại diện
        if ($request->filled('nguoi_dai_dien') && $doiTac->ma_nguoi_dai_dien) {
            $user = NguoiDung::find($doiTac->ma_nguoi_dai_dien);
            if ($user) {
                $user->ho_va_ten = $request->nguoi_dai_dien;
                $user->save();
            }
        }

        return response()->json([
            'status'  => 1,
            'message' => 'Cập nhật hồ sơ và định vị vị trí công ty thành công!',
            'data'    => $doiTac,
        ]);
    }

    public function update(UpdateHoSoDoanhNghiepRequest $request): JsonResponse
    {
        return $this->updateHoSo($request);
    }
}
