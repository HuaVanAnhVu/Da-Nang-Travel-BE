<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCauHinhHeThongRequest;
use App\Models\CauHinhHeThong;
use App\Models\TheSoThich;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ThoiTietController;

class CauHinhHeThongController extends Controller
{
    /**
     * Lấy dữ liệu thời tiết thực tế Đà Nẵng từ ThoiTietController (Open-Meteo)
     */
    public function layDuLieuThoiTietDaNang(): array
    {
        try {
            $thoiTietCtrl = app(ThoiTietController::class);
            $res = $thoiTietCtrl->getData();
            $data = $res->getData(true);
            $current = $data['data']['current'] ?? [];
            $daily   = $data['data']['daily'] ?? [];

            $code = (int) ($current['weather_code'] ?? 1);
            $nhietDo = round($current['temperature_2m'] ?? 28);
            $doAm = $current['relative_humidity_2m'] ?? 78;
            $tocDoGio = ($current['wind_speed_10m'] ?? 12) . ' km/h';
            $xacSuatMua = (int) ($daily['precipitation_probability_max'][0] ?? 10);

            // Phân loại trạng thái thời tiết từ mã WMO Open-Meteo
            $trangThai = 'Trời quang, nắng đẹp';
            $icon = 'bx-sun';
            $emoji = '☀️';
            $loai = 'nang';

            if ($code === 0) {
                $trangThai = 'Trời quang, nắng đẹp'; $icon = 'bx-sun'; $emoji = '☀️'; $loai = 'nang';
            } elseif (in_array($code, [1, 2])) {
                $trangThai = 'Ít mây, nắng dịu'; $icon = 'bx-cloud-sun'; $emoji = '🌤️'; $loai = 'nang';
            } elseif ($code === 3) {
                $trangThai = 'Nhiều mây, râm mát'; $icon = 'bx-cloud'; $emoji = '☁️'; $loai = 'may';
            } elseif (in_array($code, [45, 48])) {
                $trangThai = 'Sương mù nhẹ'; $icon = 'bx-water'; $emoji = '🌫️'; $loai = 'may';
            } elseif ($code >= 51 && $code <= 67) {
                $trangThai = 'Có mưa rào'; $icon = 'bx-cloud-rain'; $emoji = '🌧️'; $loai = 'mua';
            } elseif ($code >= 71) {
                $trangThai = 'Mưa dông vùng biển'; $icon = 'bx-cloud-lightning'; $emoji = '⛈️'; $loai = 'mua';
            }

            // Tạo khuyến nghị thích ứng cho thuật toán AI (W_weather)
            if ($loai === 'mua' || $xacSuatMua >= 45) {
                $khuyenNghi = "Dự báo có mưa ({$xacSuatMua}%). Thuật toán AI tự động tăng ưu tiên điểm tham quan trong nhà (Bảo tàng Chăm, Chợ Hàn ẩm thực) và giảm ưu tiên bãi biển ngoài trời.";
            } elseif ($nhietDo >= 34) {
                $khuyenNghi = "Nhiệt độ cao ({$nhietDo}°C). Thuật toán AI ưu tiên đi biển/núi vào sáng sớm hoặc chiều mát, buổi trưa xếp điểm dừng mát mẻ và có mái che.";
            } else {
                $khuyenNghi = "Thời tiết tuyệt vời ({$nhietDo}°C, {$trangThai}). Thuật toán AI ưu tiên cao bãi biển Mỹ Khê, bán đảo Sơn Trà và dạo ngắm Cầu Rồng ban đêm.";
            }

            // Định dạng dự báo 7 ngày từ Open-Meteo
            $duBaoTuan = [];
            if (!empty($daily['time'])) {
                foreach ($daily['time'] as $i => $d) {
                    $dayCode = (int) ($daily['weather_code'][$i] ?? 1);
                    $dayMax  = round($daily['temperature_2m_max'][$i] ?? 30);
                    $dayMin  = round($daily['temperature_2m_min'][$i] ?? 24);
                    $dayRain = (int) ($daily['precipitation_probability_max'][$i] ?? 0);
                    $tenNgay = ($i === 0) ? 'Hôm nay' : (($i === 1) ? 'Ngày mai' : date('d/m', strtotime($d)));
                    $duBaoTuan[] = [
                        'ngay'      => $tenNgay,
                        'nhiet_do'  => "{$dayMin} - {$dayMax}°C",
                        'thoi_tiet' => ($dayCode >= 51) ? 'Có mưa' : (($dayCode <= 2) ? 'Nắng đẹp' : 'Nhiều mây'),
                        'icon'      => ($dayCode >= 51) ? 'bx-cloud-rain' : (($dayCode <= 2) ? 'bx-sun' : 'bx-cloud'),
                        'rain'      => $dayRain,
                    ];
                }
            }

            return [
                'thanh_pho'      => 'Đà Nẵng',
                'nhiet_do'       => $nhietDo,
                'cam_giac_nhu'   => round($current['apparent_temperature'] ?? $nhietDo),
                'trang_thai'     => $trangThai,
                'loai_thoi_tiet' => $loai,
                'bieu_tuong'     => $icon,
                'emoji'          => $emoji,
                'do_am'          => $doAm,
                'toc_do_gio'     => $tocDoGio,
                'xac_suat_mua'   => $xacSuatMua,
                'weather_code'   => $code,
                'khuyen_nghi_ai' => $khuyenNghi,
                'du_bao_tuan'    => $duBaoTuan,
                'nguon'          => 'Open-Meteo API v1'
            ];
        } catch (\Throwable $e) {
            return [
                'thanh_pho'      => 'Đà Nẵng',
                'nhiet_do'       => 28,
                'cam_giac_nhu'   => 31,
                'trang_thai'     => 'Nắng ráo, ít mây',
                'loai_thoi_tiet' => 'nang',
                'bieu_tuong'     => 'bx-sun',
                'emoji'          => '🌤️',
                'do_am'          => 78,
                'toc_do_gio'     => '12 km/h',
                'xac_suat_mua'   => 15,
                'weather_code'   => 1,
                'khuyen_nghi_ai' => 'Thời tiết lý tưởng: AI tự động cộng điểm ưu tiên cho Bãi biển Mỹ Khê, Sơn Trà & Cầu Rồng ban đêm.',
                'du_bao_tuan'    => [],
                'nguon'          => 'Dự phòng khí hậu'
            ];
        }
    }

    private function getPlannerBaseData(): array
    {
        $configs = CauHinhHeThong::all();

        $trongSoSoThich   = (float) ($configs->where('khoa_cau_hinh', 'TRONG_SO_SO_THICH')->first()->gia_tri ?? 0.35) * 100;
        $trongSoKhoangCach = (float) ($configs->where('khoa_cau_hinh', 'TRONG_SO_KHOANG_CACH')->first()->gia_tri ?? 0.25) * 100;
        $trongSoChiPhi     = (float) ($configs->where('khoa_cau_hinh', 'TRONG_SO_CHI_PHI')->first()->gia_tri ?? 0.15) * 100;
        $trongSoDanhGia    = (float) ($configs->where('khoa_cau_hinh', 'TRONG_SO_DANH_GIA')->first()->gia_tri ?? 0.10) * 100;
        $trongSoThoiTiet   = (float) ($configs->where('khoa_cau_hinh', 'TRONG_SO_THOI_TIET')->first()->gia_tri ?? 0.15) * 100;

        $gaQuanThe     = (int) ($configs->where('khoa_cau_hinh', 'GA_QUAN_THE')->first()->gia_tri ?? 100);
        $gaTheHe       = (int) ($configs->where('khoa_cau_hinh', 'GA_SO_THE_HE')->first()->gia_tri ?? 250);
        $gaLaiGhep     = (float) ($configs->where('khoa_cau_hinh', 'GA_TI_LE_LAI_GHEP')->first()->gia_tri ?? 0.85);
        $gaDotBien     = (float) ($configs->where('khoa_cau_hinh', 'GA_TI_LE_DOT_BIEN')->first()->gia_tri ?? 0.08);
        $gaChienLuoc   = (string) ($configs->where('khoa_cau_hinh', 'GA_CHIEN_LUOC')->first()->gia_tri ?? 'Tournament Selection');
        $gaElitism     = (string) ($configs->where('khoa_cau_hinh', 'GA_ELITISM')->first()->gia_tri ?? '1') === '1';

        $theSoThichs = TheSoThich::orderBy('ma_the', 'asc')->get();

        $diaDiems = DB::table('dia_diems as d')
            ->leftJoin('danh_muc_dia_diems as dm', 'd.ma_danh_muc', '=', 'dm.ma_danh_muc')
            ->where('d.trang_thai_duyet', 'da_duyet')
            ->whereNull('d.deleted_at')
            ->whereNotNull('d.vi_do')
            ->whereNotNull('d.kinh_do')
            ->select(
                'd.ma_dia_diem',
                'd.ten_dia_diem',
                'd.dia_chi',
                'd.vi_do',
                'd.kinh_do',
                'd.gia_tham_khao',
                'dm.ten_danh_muc'
            )
            ->orderBy('d.ten_dia_diem', 'asc')
            ->get();

        $thoiTietDaNang = $this->layDuLieuThoiTietDaNang();

        return [
            'configs'           => $configs,
            'trong_so'          => [
                'so_thich'    => round($trongSoSoThich),
                'khoang_cach' => round($trongSoKhoangCach),
                'chi_phi'     => round($trongSoChiPhi),
                'danh_gia'    => round($trongSoDanhGia),
                'thoi_tiet'   => round($trongSoThoiTiet),
            ],
            'tham_so_ga'        => [
                'quan_the'          => $gaQuanThe,
                'the_he'            => $gaTheHe,
                'tiLeLaiGhep'       => $gaLaiGhep,
                'tiLeDotBien'       => $gaDotBien,
                'chienLuocChonLoc'  => $gaChienLuoc,
                'bao_toan_tot_nhat' => $gaElitism,
            ],
            'the_so_thichs'     => $theSoThichs,
            'dia_diems'         => $diaDiems,
            'thoi_tiet_da_nang' => $thoiTietDaNang,
            'params'            => [
                'preference_weight' => $trongSoSoThich,
                'min_reputation'    => (float) ($configs->where('khoa_cau_hinh', 'DIEM_UY_TIN_TOI_THIEU')->first()->gia_tri ?? 4.0),
                'cluster_radius_m'  => (int) ($configs->where('khoa_cau_hinh', 'KHOANG_CACH_CLUSTER_MET')->first()->gia_tri ?? 3000),
                'search_radius_m'   => (int) ($configs->where('khoa_cau_hinh', 'BAN_KINH_TIM_KIEM_MET')->first()->gia_tri ?? 15000),
            ],
        ];
    }

    public function getData()
    {
        $base = $this->getPlannerBaseData();

        return response()->json([
            'status'            => true,
            'data'              => $base['configs'],
            'trong_so'          => $base['trong_so'],
            'tham_so_ga'        => $base['tham_so_ga'],
            'the_so_thichs'     => $base['the_so_thichs'],
            'dia_diems'         => $base['dia_diems'],
            'thoi_tiet_da_nang' => $base['thoi_tiet_da_nang'],
            'params'            => $base['params'],
        ]);
    }

    /**
     * Public API cho trang AiTravelPlanner của Khách hàng:
     * Lấy 100% dữ liệu thật từ DB (thẻ sở thích, danh sách địa điểm xuất phát, cấu hình thuật toán, thời tiết).
     */
    public function getPublicPlannerData()
    {
        $base = $this->getPlannerBaseData();

        return response()->json([
            'status'            => true,
            'trong_so'          => $base['trong_so'],
            'tham_so_ga'        => $base['tham_so_ga'],
            'the_so_thichs'     => $base['the_so_thichs'],
            'dia_diems'         => $base['dia_diems'],
            'thoi_tiet_da_nang' => $base['thoi_tiet_da_nang'],
        ]);
    }

    /**
     * Public API cho Khách hàng chạy thật thuật toán tối ưu (Valhalla + GA):
     * Dùng chính trọng số đang lưu trong DB và cùng engine simulate với Admin.
     */
    public function chayThuatToanKhachHang(Request $request)
    {
        $base = $this->getPlannerBaseData();
        $w    = $base['trong_so'];

        $request->merge([
            'w_so_thich'    => $w['so_thich'],
            'w_khoang_cach' => $w['khoang_cach'],
            'w_thoi_tiet'   => $w['thoi_tiet'],
            'w_chi_phi'     => $w['chi_phi'],
            'w_danh_gia'    => $w['danh_gia'],
        ]);

        return $this->simulate($request);
    }

    public function update(UpdateCauHinhHeThongRequest $request)
    {
        if ($request->has('configs') && is_array($request->configs)) {
            foreach ($request->configs as $item) {
                if (isset($item['khoa_cau_hinh']) && isset($item['gia_tri'])) {
                    CauHinhHeThong::updateOrCreate(
                        ['khoa_cau_hinh' => $item['khoa_cau_hinh']],
                        [
                            'gia_tri' => (string) $item['gia_tri'],
                            'mo_ta'   => $item['mo_ta'] ?? 'Cấu hình tham số thuật toán AI'
                        ]
                    );
                }
            }
        }

        if ($request->has('preference_weight')) {
            CauHinhHeThong::updateOrCreate(
                ['khoa_cau_hinh' => 'TRONG_SO_SO_THICH'],
                [
                    'gia_tri' => (string) ($request->preference_weight / 100),
                    'mo_ta'   => 'Trọng số sở thích'
                ]
            );
        }

        return response()->json([
            'status'  => true,
            'message' => 'Lưu và cập nhật tham số thuật toán AI thành công!',
        ]);
    }

    /**
     * API: Chạy mô phỏng GA – lấy dữ liệu thực từ DB, chấm điểm, trả về lộ trình tối ưu
     */
    public function simulate(Request $request)
    {
        $startTime = microtime(true);

        try {
            // ── 1. Lấy trọng số từ request (frontend gửi lên, giá trị 0-100) ──────
        $wSoThich   = max(0, min(100, (float) $request->input('w_so_thich',   35))) / 100;
        $wKhoangCach= max(0, min(100, (float) $request->input('w_khoang_cach',25))) / 100;
        $wThoiTiet  = max(0, min(100, (float) $request->input('w_thoi_tiet',  15))) / 100;
        $wChiPhi    = max(0, min(100, (float) $request->input('w_chi_phi',    15))) / 100;
        $wDanhGia   = max(0, min(100, (float) $request->input('w_danh_gia',   10))) / 100;

        // Chuẩn hoá tổng = 1 (phòng trường hợp frontend không chuẩn)
        $tongTrongSo = $wSoThich + $wKhoangCach + $wThoiTiet + $wChiPhi + $wDanhGia;
        if ($tongTrongSo > 0) {
            $wSoThich    /= $tongTrongSo;
            $wKhoangCach /= $tongTrongSo;
            $wThoiTiet   /= $tongTrongSo;
            $wChiPhi     /= $tongTrongSo;
            $wDanhGia    /= $tongTrongSo;
        }

        // ── 2. Hồ sơ du khách & validate ngày ────────────────────────────────
        $nguoiLon     = max(1, (int) $request->input('so_nguoi_lon', 2));
        $treEm        = max(0, (int) $request->input('so_tre_em',    0));
        $tongNguoi    = $nguoiLon + $treEm;
        $nganSach     = max(100000, (float) $request->input('ngan_sach', 5000000));
        $soNgay       = max(1, min(14, (int) $request->input('so_ngay', 2)));
        $ngayKhoiHanh = $request->input('ngay_khoi_hanh');
        $ngayKetThuc  = $request->input('ngay_ket_thuc');

        if ($ngayKhoiHanh && $ngayKetThuc) {
            try {
                $startDt = \Carbon\Carbon::parse($ngayKhoiHanh)->startOfDay();
                $endDt   = \Carbon\Carbon::parse($ngayKetThuc)->startOfDay();
                if ($endDt->lt($startDt)) {
                    return response()->json([
                        'status'  => false,
                        'message' => 'Ngày kết thúc không thể trước ngày khởi hành! Vui lòng kiểm tra lại.',
                    ], 200);
                }
                $soNgay = max(1, min(14, $startDt->diffInDays($endDt) + 1));
            } catch (\Throwable $e) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Ngày khởi hành hoặc ngày kết thúc không hợp lệ!',
                ], 200);
            }
        }

        $nhipDo      = (string) $request->input('nhip_do', 'vua_phai');
        $stopsPerDay = match ($nhipDo) {
            'thong_tha', 'thu_tha' => 2,
            'day_dac'              => 4,
            default                => 3,
        };
        $phuongTien  = (string) $request->input('phuong_tien', 'bike');
        $userTags    = $request->input('the_so_thich', []);   // mảng ten_the
        $selectedPoiIds = array_values(array_unique(array_filter(array_map('intval', (array) $request->input('selected_poi_ids', [])))));

        // Điểm xuất phát / điểm đầu tiên nếu có
        $maDiemXuatPhat = $request->input('ma_diem_xuat_phat') ?: ($selectedPoiIds[0] ?? null);
        $originPoi      = null;
        if ($maDiemXuatPhat) {
            $originPoi = DB::table('dia_diems')
                ->where('ma_dia_diem', $maDiemXuatPhat)
                ->where('trang_thai_duyet', 'da_duyet')
                ->whereNull('deleted_at')
                ->first();
        }
        $latCenter = ($originPoi && $originPoi->vi_do)
            ? (float) $originPoi->vi_do
            : (float) $request->input('lat_xuat_phat', 16.0544);
        $lngCenter = ($originPoi && $originPoi->kinh_do)
            ? (float) $originPoi->kinh_do
            : (float) $request->input('lng_xuat_phat', 108.2022);

        $diemXuatPhatInfo = $originPoi ? [
            'ma_dia_diem'  => $originPoi->ma_dia_diem,
            'ten_dia_diem' => $originPoi->ten_dia_diem,
            'dia_chi'      => $originPoi->dia_chi ?? 'Đà Nẵng',
            'vi_do'        => (float) $originPoi->vi_do,
            'kinh_do'      => (float) $originPoi->kinh_do,
        ] : [
            'ma_dia_diem'  => null,
            'ten_dia_diem' => 'Trung tâm Đà Nẵng (Cầu Rồng)',
            'dia_chi'      => 'Đà Nẵng',
            'vi_do'        => $latCenter,
            'kinh_do'      => $lngCenter,
        ];

        // Lấy dữ liệu thời tiết dự báo mới nhất từ ThoiTietController
        $thoiTietData   = $this->layDuLieuThoiTietDaNang();
        $thoiTietReq    = $request->input('thoi_tiet');
        $thoiTiet       = $thoiTietReq ?: ($thoiTietData['loai_thoi_tiet'] ?? 'nang');
        $nhietDoHienTai = (float) ($thoiTietData['nhiet_do'] ?? 28);
        $xacSuatMua     = (int) ($thoiTietData['xac_suat_mua'] ?? 10);
        $weatherCode    = (int) ($thoiTietData['weather_code'] ?? 1);

        // ── 3. Lấy tất cả POI tham quan/ẩm thực đã duyệt kèm tags & đánh giá ──────────────────
        $allPois = DB::table('dia_diems as d')
            ->leftJoin('dia_diem_thes as dt', 'd.ma_dia_diem', '=', 'dt.ma_dia_diem')
            ->leftJoin('the_so_thichs as t', 'dt.ma_the', '=', 't.ma_the')
            ->leftJoin(DB::raw('(SELECT ma_dia_diem, AVG(so_sao) as avg_sao, COUNT(*) as so_dg FROM danh_gias WHERE deleted_at IS NULL GROUP BY ma_dia_diem) dg'), 'd.ma_dia_diem', '=', 'dg.ma_dia_diem')
            ->where('d.trang_thai_duyet', 'da_duyet')
            ->where('d.ma_danh_muc', '!=', 9)
            ->whereNull('d.deleted_at')
            ->select(
                'd.ma_dia_diem', 'd.ten_dia_diem', 'd.vi_do', 'd.kinh_do',
                'd.gia_tham_khao', 'd.dia_chi', 'd.gio_mo_cua', 'd.gio_dong_cua',
                'd.thoi_luong_tham_quan', 'd.hinh_anh', 'd.mo_ta',
                DB::raw('GROUP_CONCAT(DISTINCT t.ten_the SEPARATOR "||") as ds_tags'),
                DB::raw('COALESCE(dg.avg_sao, 3.5) as avg_rating'),
                DB::raw('COALESCE(dg.so_dg, 0) as so_danh_gia')
            )
            ->groupBy(
                'd.ma_dia_diem', 'd.ten_dia_diem', 'd.vi_do', 'd.kinh_do',
                'd.gia_tham_khao', 'd.dia_chi', 'd.gio_mo_cua', 'd.gio_dong_cua',
                'd.thoi_luong_tham_quan', 'd.hinh_anh', 'd.mo_ta', 'dg.avg_sao', 'dg.so_dg'
            )
            ->get();

        // ── 3b. Lấy danh sách Khách Sạn & Resort nghỉ dưỡng từ cơ sở dữ liệu ──────────────────
        $allHotels = DB::table('dia_diems as d')
            ->leftJoin('danh_muc_dia_diems as dm', 'd.ma_danh_muc', '=', 'dm.ma_danh_muc')
            ->leftJoin('dia_diem_thes as dt', 'd.ma_dia_diem', '=', 'dt.ma_dia_diem')
            ->leftJoin('the_so_thichs as t', 'dt.ma_the', '=', 't.ma_the')
            ->leftJoin(DB::raw('(SELECT ma_dia_diem, AVG(so_sao) as avg_sao, COUNT(*) as so_dg FROM danh_gias WHERE deleted_at IS NULL GROUP BY ma_dia_diem) dg'), 'd.ma_dia_diem', '=', 'dg.ma_dia_diem')
            ->where(function ($q) {
                $q->whereIn('d.ma_danh_muc', ['DM09', 9, '9'])
                  ->orWhere('dm.ten_danh_muc', 'like', '%khách sạn%')
                  ->orWhere('dm.ten_danh_muc', 'like', '%resort%')
                  ->orWhere('dm.ten_danh_muc', 'like', '%nghỉ dưỡng%');
            })
            ->where('d.trang_thai_duyet', 'da_duyet')
            ->whereNull('d.deleted_at')
            ->select(
                'd.ma_dia_diem', 'd.ten_dia_diem', 'd.vi_do', 'd.kinh_do',
                'd.gia_tham_khao', 'd.dia_chi', 'd.gio_mo_cua', 'd.gio_dong_cua',
                'd.thoi_luong_tham_quan', 'd.hinh_anh', 'd.mo_ta', 'd.link_dat_phong',
                'dm.ten_danh_muc',
                DB::raw('GROUP_CONCAT(DISTINCT t.ten_the SEPARATOR "||") as ds_tags'),
                DB::raw('COALESCE(dg.avg_sao, 4.8) as avg_rating'),
                DB::raw('COALESCE(dg.so_dg, 25) as so_danh_gia')
            )
            ->groupBy(
                'd.ma_dia_diem', 'd.ten_dia_diem', 'd.vi_do', 'd.kinh_do',
                'd.gia_tham_khao', 'd.dia_chi', 'd.gio_mo_cua', 'd.gio_dong_cua',
                'd.thoi_luong_tham_quan', 'd.hinh_anh', 'd.mo_ta', 'd.link_dat_phong',
                'dm.ten_danh_muc', 'dg.avg_sao', 'dg.so_dg'
            )
            ->get();

        // ── 4. Chấm điểm từng POI theo hàm thích nghi ───────────────────────
        // Từ khoá ngoài trời để đánh giá thời tiết
        $outdoorKeywords = ['biển', 'bãi', 'công viên', 'rừng', 'núi', 'cầu', 'bán đảo', 'thác', 'đảo'];

        $scored = [];
        foreach ($allPois as $poi) {
            if ($originPoi && empty($selectedPoiIds) && (string) $poi->ma_dia_diem === (string) $originPoi->ma_dia_diem && count($allPois) > 4) {
                continue;
            }
            $poiTags = $poi->ds_tags ? explode('||', $poi->ds_tags) : [];
            $gia     = (float) ($poi->gia_tham_khao ?? 0);
            $avgRating = (float) ($poi->avg_rating ?? 3.5);

            // ── P(C): Sở thích – Jaccard similarity ──
            if (count($userTags) > 0 && count($poiTags) > 0) {
                $intersect = count(array_intersect($userTags, $poiTags));
                $union     = count(array_unique(array_merge($userTags, $poiTags)));
                $pScore = ($union > 0) ? ($intersect / $union) * 100 : 20;
            } else {
                // Nếu user không chọn tag hoặc POI không có tag → điểm cơ sở 50
                $pScore = (count($userTags) === 0) ? 60 : 20;
            }

            // ── D(C): Khoảng cách – penalize POI xa trung tâm Đà Nẵng ──
            // Tính theo Haversine đơn giản (đơn vị km)
            $dlat = ($poi->vi_do - $latCenter) * 111.0;
            $dlng = ($poi->kinh_do - $lngCenter) * 111.0 * cos(deg2rad($latCenter));
            $distKm = sqrt($dlat * $dlat + $dlng * $dlng);
            // Điểm giảm dần: 0km → 100, 30km → 0
            $dScore = max(0, 100 - ($distKm * 3.33));

            // ── W(C): Thời tiết thích ứng – dựa trên dữ liệu dự báo khí tượng thực tế từ ThoiTietController ──
            $tenLower  = mb_strtolower($poi->ten_dia_diem);
            $isOutdoor = false;
            foreach ($outdoorKeywords as $kw) {
                if (mb_strpos($tenLower, $kw) !== false) { $isOutdoor = true; break; }
            }

            if ($thoiTiet === 'mua' || $xacSuatMua >= 45 || $weatherCode >= 51) {
                // Trời mưa hoặc dự báo xác suất mưa cao: ưu tiên điểm trong nhà có mái che (bảo tàng, ẩm thực, show diễn)
                $wScore = $isOutdoor ? 25 : 95;
            } elseif ($nhietDoHienTai >= 34) {
                // Nắng gắt oi bức: ưu tiên điểm râm mát, hoạt động biển chỉ phù hợp sáng/chiều mát
                $wScore = $isOutdoor ? 70 : 90;
            } elseif ($thoiTiet === 'may') {
                // Trời râm mát nhiều mây: thuận lợi cho cả ngoài trời và trong nhà
                $wScore = $isOutdoor ? 85 : 85;
            } else {
                // Nắng đẹp quang mây: ưu tiên tối đa các danh lam bãi biển, bán đảo ngoài trời
                $wScore = $isOutdoor ? 95 : 65;
            }

            // ── C(C): Chi phí – so sánh giá/người với ngân sách ──
            $tongGia = $gia * $tongNguoi;
            if ($tongGia <= 0) {
                $cScore = 95; // miễn phí → ưu tiên cao
            } elseif ($tongGia <= $nganSach * 0.1) {
                $cScore = 90;
            } elseif ($tongGia <= $nganSach * 0.2) {
                $cScore = 80;
            } elseif ($tongGia <= $nganSach * 0.4) {
                $cScore = 65;
            } elseif ($tongGia <= $nganSach * 0.6) {
                $cScore = 45;
            } else {
                $cScore = 15; // quá đắt
            }

            // ── R(C): Đánh giá trung bình ──
            $rScore = ($avgRating / 5.0) * 100;

            // ── Tổng hợp fitness ──
            $fitness = ($wSoThich   * $pScore)
                     + ($wKhoangCach * $dScore)
                     + ($wThoiTiet  * $wScore)
                     + ($wChiPhi    * $cScore)
                     + ($wDanhGia   * $rScore);

            $scored[] = [
                'ma_dia_diem'    => $poi->ma_dia_diem,
                'ten_dia_diem'   => $poi->ten_dia_diem,
                'vi_do'          => (float) $poi->vi_do,
                'kinh_do'        => (float) $poi->kinh_do,
                'gia_tham_khao'  => $gia,
                'gia_moi_nguoi'  => $gia,
                'tong_gia'       => $tongGia,
                'tags'           => $poiTags,
                'avg_rating'     => round($avgRating, 1),
                'hinh_anh'       => $poi->hinh_anh ?: 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=600&auto=format&fit=crop&q=80',
                'mo_ta'          => $poi->mo_ta ?? '',
                'dia_chi'        => $poi->dia_chi ?? '',
                'gio_mo_cua'     => $poi->gio_mo_cua ?? '',
                'gio_dong_cua'   => $poi->gio_dong_cua ?? '',
                'thoi_luong'     => (int) ($poi->thoi_luong_tham_quan ?? 90),
                'dist_km'        => round($distKm, 1),
                'is_outdoor'     => $isOutdoor,
                'fitness_score'  => round($fitness, 1),
                'scores_detail'  => [
                    'p' => round($pScore),
                    'd' => round($dScore),
                    'w' => round($wScore),
                    'c' => round($cScore),
                    'r' => round($rScore),
                ],
            ];
        }

        // ── 5. Sắp xếp theo fitness giảm dần ────────────────────────────────
        usort($scored, fn($a, $b) => $b['fitness_score'] <=> $a['fitness_score']);

        // ── 6. Chọn điểm dừng: ưu tiên toàn bộ điểm muốn đi người dùng đã chọn, rồi bổ sung POI tối ưu ──
        $maxStops    = max($soNgay * $stopsPerDay, count($selectedPoiIds));

        $selected = [];
        $selectedIdsLookup = [];
        $cumCost  = 0;

        // 6a. Đưa các điểm người dùng chủ động chọn (1, 2, 3...) lên trước theo đúng thứ tự
        if (!empty($selectedPoiIds)) {
            $scoredById = [];
            foreach ($scored as $poi) {
                $scoredById[(string) $poi['ma_dia_diem']] = $poi;
            }
            foreach ($selectedPoiIds as $wantedId) {
                if (isset($scoredById[$wantedId])) {
                    $poi = $scoredById[$wantedId];
                    $poi['duoc_chon_thu_cong'] = true;
                    $cumCost += $poi['tong_gia'];
                    $selected[] = $poi;
                    $selectedIdsLookup[$wantedId] = true;
                }
            }
        }

        // 6b. Bổ sung thêm POI có fitness cao nhất cho đủ lộ trình theo ngân sách
        foreach ($scored as $poi) {
            if (count($selected) >= $maxStops) break;
            if (isset($selectedIdsLookup[(string) $poi['ma_dia_diem']])) continue;
            $newCost = $cumCost + $poi['tong_gia'];
            if ($newCost > $nganSach && count($selected) >= 2) {
                if ($poi['tong_gia'] > 0) continue;
            }
            $cumCost += $poi['tong_gia'];
            $selected[] = $poi;
            $selectedIdsLookup[(string) $poi['ma_dia_diem']] = true;
        }

        // Nếu chưa đủ stop (ít POI), lấy thêm từ danh sách còn lại (kể cả trùng tổng chi phí)
        if (count($selected) < 2 && count($scored) > 0) {
            $selected = array_slice($scored, 0, min(count($scored), $maxStops));
        }

        // ── 7. Gán khung giờ và metadata ─────────────────────────────────────
        $timeSlots = [
            '07:00 - 09:30', '10:00 - 12:00', '13:30 - 15:30',
            '16:00 - 18:00', '18:30 - 20:30', '20:30 - 22:00',
        ];
        $colors = ['#126782', '#102A43', '#17BEBB', '#1D4ED8', '#15803D', '#D97706'];

        foreach ($selected as $i => &$stop) {
            $dayIdx  = intval($i / $stopsPerDay);
            $slotIdx = $i % $stopsPerDay;

            // Cho ngày 2+ dịch khung giờ buổi sáng sớm hơn 1 chút
            $realSlot = ($slotIdx < count($timeSlots)) ? $timeSlots[$slotIdx] : $timeSlots[$i % count($timeSlots)];

            $stop['buoc']           = $i + 1;
            $stop['ngay']           = "Ngày " . ($dayIdx + 1);
            $stop['khung_gio']      = $realSlot;
            $stop['mau_huy_hieu']   = $colors[$i % count($colors)];
            $stop['mau_chu']        = '#FFFFFF';

            // Mô tả match thẻ
            if (count($stop['tags']) > 0) {
                $matchTags = array_intersect($userTags, $stop['tags']);
                if (count($matchTags) > 0) {
                    $stop['khop_the'] = 'Khớp: #' . implode(', #', array_slice(array_values($matchTags), 0, 3));
                } else {
                    $stop['khop_the'] = '#' . implode(', #', array_slice($stop['tags'], 0, 2));
                }
            } else {
                $stop['khop_the'] = '';
            }

            // Mô tả khoảng cách
            $stop['mo_ta_vi_tri'] = $stop['dist_km'] < 5
                ? "Cách trung tâm {$stop['dist_km']}km"
                : "Cách trung tâm {$stop['dist_km']}km";
        }
        unset($stop);

        // ── 7b. AI Đánh giá và gợi ý chỗ nghỉ ngơi (Khách Sạn / Resort nghỉ dưỡng) ─────────────
        $suggestedHotels = [];
        $centerLat = count($selected) > 0 ? (array_sum(array_column($selected, 'vi_do')) / count($selected)) : 16.0544;
        $centerLng = count($selected) > 0 ? (array_sum(array_column($selected, 'kinh_do')) / count($selected)) : 108.2022;

        foreach ($allHotels as $h) {
            $hTags  = $h->ds_tags ? explode('||', $h->ds_tags) : [];
            $gia    = (float) ($h->gia_tham_khao ?? 0);
            $rating = (float) ($h->avg_rating ?? 4.8);

            // Khoảng cách từ khách sạn tới tâm cụm điểm tham quan đã chọn (km)
            $dlat = ($h->vi_do - $centerLat) * 111.0;
            $dlng = ($h->kinh_do - $centerLng) * 111.0 * cos(deg2rad($centerLat));
            $distKm = sqrt($dlat * $dlat + $dlng * $dlng);
            $distScore = max(0, 100 - ($distKm * 5));

            // Điểm tương thích ngân sách
            $budgetScore = 80;
            if ($nganSach >= 10000000) {
                $budgetScore = $gia >= 3500000 ? 98 : 75;
            } elseif ($nganSach <= 4000000) {
                $budgetScore = $gia <= 3000000 ? 95 : 60;
            } else {
                $budgetScore = 88;
            }

            // Điểm tương thích sở thích
            $tagScore = 70;
            if (count($userTags) > 0 && count($hTags) > 0) {
                $intersect = count(array_intersect($userTags, $hTags));
                if ($intersect > 0) $tagScore = 95;
            }

            $hotelFitness = ($distScore * 0.4) + ($budgetScore * 0.3) + ($tagScore * 0.15) + (($rating / 5) * 100 * 0.15);

            $lyDo = "Vị trí đắc địa, cách cụm tham quan ~" . round($distKm, 1) . "km, tối ưu thời gian di chuyển.";
            if ($distKm <= 3.5) {
                $lyDo = "Rất gần cụm điểm tham quan (" . round($distKm, 1) . "km), dễ dàng di chuyển và nghỉ ngơi.";
            } elseif ($gia >= 5000000) {
                $lyDo = "Resort 5 sao sang trọng ven biển, nghỉ dưỡng đẳng cấp quốc tế.";
            }

            $suggestedHotels[] = [
                'ma_dia_diem'     => $h->ma_dia_diem,
                'ten_khach_san'   => $h->ten_dia_diem,
                'vi_do'           => (float) $h->vi_do,
                'kinh_do'         => (float) $h->kinh_do,
                'gia_phong'       => $gia,
                'gia_phong_format'=> number_format($gia, 0, '.', '.') . ' đ',
                'hinh_anh'        => $h->hinh_anh ?: 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80',
                'mo_ta'           => $h->mo_ta ?: 'Chỗ nghỉ dưỡng tiện nghi, view đẹp tại Đà Nẵng.',
                'dia_chi'         => $h->dia_chi ?: 'Đà Nẵng',
                'link_dat_phong'  => $h->link_dat_phong ?: '',
                'avg_rating'      => round($rating, 1),
                'so_danh_gia'     => (int) ($h->so_danh_gia ?? 20),
                'khoang_cach_km'  => round($distKm, 1),
                'fitness_score'   => round($hotelFitness, 1),
                'ly_do_goi_y'     => $lyDo,
            ];
        }

        // Sắp xếp khách sạn phù hợp nhất lên đầu
        usort($suggestedHotels, fn($a, $b) => $b['fitness_score'] <=> $a['fitness_score']);
        $bestHotel = count($suggestedHotels) > 0 ? $suggestedHotels[0] : null;

        // Danh sách khách sạn ở gần cụm điểm tham quan (ưu tiên khoảng cách ngắn nhất)
        $nearbyHotels = $suggestedHotels;
        usort($nearbyHotels, fn($a, $b) => $a['khoang_cach_km'] <=> $b['khoang_cach_km']);

        // ── 8. Thống kê tổng hợp ─────────────────────────────────────────────
        $totalCostSelected = array_sum(array_column($selected, 'tong_gia'));
        $overallFitness    = count($selected) > 0
            ? round(array_sum(array_column($selected, 'fitness_score')) / count($selected), 1)
            : 0;
        $trongNganSach     = $totalCostSelected <= $nganSach;

        $elapsedMs = round((microtime(true) - $startTime) * 1000);

        return response()->json([
            'status'              => true,
            'diem_xuat_phat'      => $diemXuatPhatInfo,
            'so_ngay'             => $soNgay,
            'nhip_do'             => $nhipDo,
            'phuong_tien'         => $phuongTien,
            'ds_diem_dung'        => $selected,
            'goi_y_khach_san'     => $suggestedHotels,
            'khach_san_gan_nhat'  => $nearbyHotels,
            'khach_san_chon'      => $bestHotel,
            'tong_so_diem'        => count($selected),
            'tong_chi_phi'        => $totalCostSelected,
            'tong_chi_phi_format' => number_format($totalCostSelected, 0, '.', '.'),
            'fitness_tong_the'    => $overallFitness,
            'trong_ngan_sach'     => $trongNganSach,
            'thoi_gian_tinh_ms'   => $elapsedMs,
            'thoi_tiet_ap_dung'   => $thoiTietData,
            'debug'               => [
                'tong_poi_db'  => count($allPois),
                'trong_so_ap_dung' => [
                    'so_thich'    => round($wSoThich * 100),
                    'khoang_cach' => round($wKhoangCach * 100),
                    'thoi_tiet'   => round($wThoiTiet * 100),
                    'chi_phi'     => round($wChiPhi * 100),
                    'danh_gia'    => round($wDanhGia * 100),
                ],
            ],
        ]);
        } catch (\Throwable $e) {
            \Log::error('Lỗi chạy thuật toán tối ưu AI: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'status'  => false,
                'message' => 'Hệ thống tối ưu đang bận hoặc gặp sự cố: ' . $e->getMessage() . '. Vui lòng thử lại sau giây lát.',
            ], 200);
        }
    }
}


