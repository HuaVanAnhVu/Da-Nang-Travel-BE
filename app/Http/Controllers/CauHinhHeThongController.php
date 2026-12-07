<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateCauHinhHeThongRequest;
use App\Models\CauHinhHeThong;
use App\Models\TheSoThich;
use App\Services\LoTrinhAiOptimizerService;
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

            // Định dạng dự báo 7 ngày đầu từ Open-Meteo
            $duBaoTuan = [];
            if (!empty($daily['time'])) {
                foreach (array_slice($daily['time'], 0, 7) as $i => $d) {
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
                'd.ma_danh_muc',
                'd.ten_dia_diem',
                'd.dia_chi',
                'd.vi_do',
                'd.kinh_do',
                'd.gia_tham_khao',
                'd.gio_mo_cua',
                'd.gio_dong_cua',
                'd.thoi_luong_tham_quan',
                'd.hinh_anh',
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

    private function buildOptimizerParams(Request $request, array $base): array
    {
        $w  = $base['trong_so'];
        $ga = $base['tham_so_ga'];

        return array_merge($request->all(), [
            'w_so_thich'        => $request->input('w_so_thich', $w['so_thich']),
            'w_khoang_cach'     => $request->input('w_khoang_cach', $w['khoang_cach']),
            'w_thoi_tiet'       => $request->input('w_thoi_tiet', $w['thoi_tiet']),
            'w_chi_phi'         => $request->input('w_chi_phi', $w['chi_phi']),
            'w_danh_gia'        => $request->input('w_danh_gia', $w['danh_gia']),
            'quan_the'          => $request->input('quan_the', $ga['quan_the']),
            'the_he'            => $request->input('the_he', $ga['the_he']),
            'tiLeLaiGhep'       => $request->input('tiLeLaiGhep', $ga['tiLeLaiGhep']),
            'tiLeDotBien'       => $request->input('tiLeDotBien', $ga['tiLeDotBien']),
            'chienLuocChonLoc'  => $request->input('chienLuocChonLoc', $ga['chienLuocChonLoc']),
            'bao_toan_tot_nhat' => $request->has('bao_toan_tot_nhat')
                ? filter_var($request->input('bao_toan_tot_nhat'), FILTER_VALIDATE_BOOLEAN)
                : $ga['bao_toan_tot_nhat'],
        ]);
    }

    /**
     * Public API cho Khách hàng chạy thật thuật toán tối ưu (OpenFreeMap + GA):
     * Dùng cùng logic đồng bộ trọng số & siêu tham số GA với Admin simulate().
     */
    public function chayThuatToanKhachHang(Request $request)
    {
        try {
            $base   = $this->getPlannerBaseData();
            $params = $this->buildOptimizerParams($request, $base);

            $optimizer = app(LoTrinhAiOptimizerService::class);
            $result    = $optimizer->optimize($params);

            return response()->json($result, 200);
        } catch (\Throwable $e) {
            \Log::error('Lỗi chạy thuật toán tối ưu Khách hàng: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Hệ thống tối ưu đang bận hoặc gặp sự cố: ' . $e->getMessage(),
            ], 200);
        }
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
     * API: Chạy mô phỏng GA (Admin) – nhận override trọng số/GA từ request hoặc mặc định từ DB
     */
    public function simulate(Request $request)
    {
        try {
            $base   = $this->getPlannerBaseData();
            $params = $this->buildOptimizerParams($request, $base);

            $optimizer = app(LoTrinhAiOptimizerService::class);
            $result    = $optimizer->optimize($params);

            return response()->json($result, 200);
        } catch (\Throwable $e) {
            \Log::error('Lỗi chạy thuật toán tối ưu AI: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status'  => false,
                'message' => 'Hệ thống tối ưu đang bận hoặc gặp sự cố: ' . $e->getMessage() . '. Vui lòng thử lại sau giây lát.',
            ], 200);
        }
    }
}


