<?php

namespace App\Services;

use App\Http\Controllers\ThoiTietController;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class LoTrinhAiOptimizerService
{
    private const CENTER_LAT = 16.0544;
    private const CENTER_LNG = 108.2022;
    private const DRAGON_BRIDGE_ID = 'POI04';
    private const MAX_CONTINGENCY_VND = 1000000;

    private const PACE_CONFIG = [
        'thong_tha' => [
            'dwell_multiplier' => 1.30,
            'buffer_min'       => 25,
            'midday_start'     => 690,  // 11:30
            'midday_end'       => 840,  // 14:00
            'day_start'        => 450,  // 07:30
            'day_end'          => 1290, // 21:30
        ],
        'vua_phai' => [
            'dwell_multiplier' => 1.00,
            'buffer_min'       => 15,
            'midday_start'     => 690,  // 11:30
            'midday_end'       => 810,  // 13:30
            'day_start'        => 450,  // 07:30
            'day_end'          => 1320, // 22:00
        ],
        'day_dac' => [
            'dwell_multiplier' => 0.80,
            'buffer_min'       => 8,
            'midday_start'     => 705,  // 11:45
            'midday_end'       => 795,  // 13:15
            'day_start'        => 420,  // 07:00
            'day_end'          => 1320, // 22:00
        ],
    ];

    private const FULL_DAY_MOUNTAIN_IDS = ['POI01', 'POI08', 'POI50', 'POI51'];

    private const SEASON_METADATA = [
        'mua_xuan' => [
            'ma_mua'          => 'mua_xuan',
            'ten_mua'         => 'Mùa Xuân – Du Xuân Lễ Hội & Tiết Trời Dịu Mát',
            'emoji'           => '🌸',
            'thang_ap_dung'   => [1, 2, 3],
            'dai_nhiet_do_tb' => '20 - 26°C',
            'dac_trung_mua'   => 'Tiết trời mát mẻ, ít mưa, hoa nở rực rỡ trên Bà Nà & Sơn Trà, không khí lễ hội đầu năm tại chùa chiền và phố cổ.',
            'di_dau_hop_nhat' => ['Chùa Linh Ứng & điểm tâm linh', 'Phố cổ Hội An & Thánh địa Mỹ Sơn', 'Bà Nà Hills & Đỉnh Bàn Cờ săn mây', 'Khoáng nóng Onsen (Núi Thần Tài / Mikazuki)'],
            'nen_han_che'     => ['Tắm biển sáng sớm nước còn lạnh', 'Hoạt động lặn biển kéo dài khi gió mùa nhẹ'],
            'loi_khuyen_mua'  => 'Ưu tiên các hành trình du xuân tâm linh, di sản văn hóa, săn mây trên núi và tắm khoáng nóng thư giãn.',
        ],
        'mua_he' => [
            'ma_mua'          => 'mua_he',
            'ten_mua'         => 'Mùa Hè – Rực Nắng Biển Đảo & Giải Nhiệt Sinh Thái',
            'emoji'           => '☀️',
            'thang_ap_dung'   => [4, 5, 6, 7, 8],
            'dai_nhiet_do_tb' => '28 - 35°C',
            'dac_trung_mua'   => 'Nắng vàng rực rỡ, biển êm xanh trong, thích hợp tắm biển sáng sớm/chiều muộn, lặn san hô Cù Lao Chàm, vui chơi suối thác và giải trí đêm.',
            'di_dau_hop_nhat' => ['Bãi biển Mỹ Khê, An Bàng, Non Nước', 'Đảo Cù Lao Chàm & thể thao biển', 'Suối thác sinh thái (Hòa Phú Thành, Rừng Dừa, Đông Giang, Bạch Mã)', 'Du thuyền sông Hàn, Cầu Rồng & chợ đêm'],
            'nen_han_che'     => ['Điểm ngoài trời không bóng râm khung 11:30–14:30', 'Trekking nắng gắt giữa trưa'],
            'loi_khuyen_mua'  => 'Tận dụng khung sáng sớm & sau 15:00 cho biển đảo và suối thác; khung giữa trưa ưu tiên nghỉ ngơi hoặc bảo tàng/ẩm thực có điều hòa.',
        ],
        'mua_thu' => [
            'ma_mua'          => 'mua_thu',
            'ten_mua'         => 'Mùa Thu – Giao Mùa Lãng Mạn, Phố Cổ & Bảo Tàng',
            'emoji'           => '🍂',
            'thang_ap_dung'   => [9, 10],
            'dai_nhiet_do_tb' => '24 - 29°C',
            'dac_trung_mua'   => 'Nắng dịu giao mùa, nhịp sống chậm rãi lãng mạn, lý tưởng dạo phố cổ Hội An, làng nghề truyền thống, bảo tàng và cafe ven sông Hàn.',
            'di_dau_hop_nhat' => ['Phố cổ Hội An & làng nghề Thanh Hà, Trà Quế', 'Bảo tàng Chăm, Mỹ thuật & ký ức điêu khắc', 'Cảnh quan cầu sông Hàn & cafe chill', 'Chùa chiền & điểm văn hóa tĩnh lặng'],
            'nen_han_che'     => ['Tàu cao tốc ra đảo xa khi biển động đầu thu', 'Tắm biển quá muộn khi chiều dịu gió'],
            'loi_khuyen_mua'  => 'Kết hợp tham quan di sản, bảo tàng nghệ thuật, thưởng thức ẩm thực địa phương và dạo phố ven sông vào buổi chiều tối.',
        ],
        'mua_dong' => [
            'ma_mua'          => 'mua_dong',
            'ten_mua'         => 'Mùa Đông – Mưa Lạnh Miền Trung, Khoáng Nóng & Trong Nhà',
            'emoji'           => '🌧️',
            'thang_ap_dung'   => [11, 12],
            'dai_nhiet_do_tb' => '19 - 24°C',
            'dac_trung_mua'   => 'Thời tiết se lạnh, có mưa rải rác đặc trưng miền Trung; rất hợp tắm khoáng nóng Onsen, bảo tàng, nhà cổ có mái che và ẩm thực nóng hổi.',
            'di_dau_hop_nhat' => ['Khoáng nóng Núi Thần Tài & Mikazuki Onsen 365 trong nhà', 'Bảo tàng Chăm, Tranh 3D & Bảo tàng Đà Nẵng', 'Nhà cổ, Hội quán, Chợ Hàn/Chợ Cồn & Nhà thờ', 'Ẩm thực nóng xứ Quảng (Mì Quảng, Bún chả cá, Cơm niêu, Lẩu)'],
            'nen_han_che'     => ['Tắm biển ngoài trời & Cù Lao Chàm sóng lớn', 'Trượt thác, suối lạnh & cắm trại ngoài trời'],
            'loi_khuyen_mua'  => 'Chủ động chuyển trọng tâm sang điểm trong nhà, bảo tàng, công viên nước ấm/Onsen và các quán ẩm thực ấm cúng.',
        ],
    ];

    private ThoiTietController $thoiTietController;

    public function __construct(?ThoiTietController $thoiTietController = null)
    {
        $this->thoiTietController = $thoiTietController ?? app(ThoiTietController::class);
    }

    /**
     * Tối ưu lịch trình du lịch Đà Nẵng bằng Time-Dependent Multi-Objective Orienteering GA
     * kết hợp Time-Window Scheduler, dự báo thời tiết 16 ngày và ràng buộc tổng ngân sách.
     */
    public function optimize(array $params): array
    {
        $startTimeMs = microtime(true);

        // 1. Validate & chuẩn hóa hồ sơ đầu vào
        $validated = $this->chuanHoaDauVao($params);
        if (!$validated['valid']) {
            return [
                'status'  => false,
                'message' => $validated['message'],
            ];
        }

        $soNgay          = $validated['so_ngay'];
        $soDem           = max(0, $soNgay - 1);
        $ngayKhoiHanhDt  = $validated['start_dt'];
        $ngayKetThucDt   = $validated['end_dt'];
        $nguoiLon        = $validated['so_nguoi_lon'];
        $treEm           = $validated['so_tre_em'];
        $tongNguoi       = $validated['tong_nguoi'];
        $soPhong         = (int) ceil($nguoiLon / 2);
        $nganSach        = $validated['ngan_sach'];
        $nhipDo          = $validated['nhip_do'];
        $paceCfg         = $validated['pace_cfg'];
        $phuongTienRaw   = $validated['phuong_tien_raw'];
        $transportMode   = $validated['transport_mode'];
        $userTags        = $validated['user_tags'];
        $userTagWeights  = $validated['user_tag_weights'];
        $selectedPoiIds      = $validated['selected_poi_ids'];
        $explicitHotelId     = $validated['ma_khach_san_chon'];
        $forceSelectedHotel  = $validated['force_selected_hotel'];
        $originPoiId         = $validated['ma_diem_xuat_phat'];

        // 2. Đọc cấu hình hệ thống (vận tốc, trọng số, siêu tham số GA)
        $dbConfigs = $this->docCauHinhDb();
        $speedKmh  = $this->xacDinhVanToc($transportMode, $dbConfigs);

        $configuredWeights = $this->chuanHoaTrongSo([
            'so_thich'    => $params['w_so_thich'] ?? ($dbConfigs['w_so_thich'] * 100),
            'khoang_cach' => $params['w_khoang_cach'] ?? ($dbConfigs['w_khoang_cach'] * 100),
            'thoi_tiet'   => $params['w_thoi_tiet'] ?? ($dbConfigs['w_thoi_tiet'] * 100),
            'chi_phi'     => $params['w_chi_phi'] ?? ($dbConfigs['w_chi_phi'] * 100),
            'danh_gia'    => $params['w_danh_gia'] ?? ($dbConfigs['w_danh_gia'] * 100),
        ]);

        $gaParams = [
            'quan_the'           => max(16, min(150, (int) ($params['quan_the'] ?? $dbConfigs['ga_quan_the']))),
            'the_he'             => max(20, min(300, (int) ($params['the_he'] ?? $dbConfigs['ga_the_he']))),
            'ti_le_lai_ghep'     => max(0.1, min(1.0, (float) ($params['tiLeLaiGhep'] ?? $params['ti_le_lai_ghep'] ?? $dbConfigs['ga_lai_ghep']))),
            'ti_le_dot_bien'     => max(0.01, min(0.6, (float) ($params['tiLeDotBien'] ?? $params['ti_le_dot_bien'] ?? $dbConfigs['ga_dot_bien']))),
            'chien_luoc'         => (string) ($params['chienLuocChonLoc'] ?? $params['chien_luoc_chon_loc'] ?? $dbConfigs['ga_chien_luoc']),
            'bao_toan_tot_nhat'  => array_key_exists('bao_toan_tot_nhat', $params)
                ? (bool) $params['bao_toan_tot_nhat']
                : (bool) $dbConfigs['ga_elitism'],
        ];

        // 3. Dự báo thời tiết động theo từng ngày [ngay_khoi_hanh..ngay_ket_thuc] & tái phân bổ trọng số
        $weatherAnalysis = $this->phanTichThoiTietVaTrongSo(
            $ngayKhoiHanhDt,
            $ngayKetThucDt,
            $soNgay,
            $configuredWeights
        );
        $effectiveWeights = $weatherAnalysis['trong_so_hieu_dung_ty_le'];
        $dayDates         = $weatherAnalysis['danh_sach_ngay'];

        // 3b. Phân tích 4 mùa du lịch miền Trung & bộ trọng số 6 tiêu chí (tích hợp mùa du lịch)
        $wMuaCfgInput   = max(0.0, (float) ($params['w_mua'] ?? $params['w_mua_du_lich'] ?? 15.0));
        $seasonAnalysis = $this->phanTichMuaDuLich(
            $ngayKhoiHanhDt,
            $ngayKetThucDt,
            $soNgay,
            $configuredWeights,
            $weatherAnalysis,
            $wMuaCfgInput
        );
        $effectiveWeights6 = $seasonAnalysis['trong_so_6_tieu_chi_ty_le'];

        // 4. Tải dữ liệu POI tham quan & Khách sạn/Resort từ DB (khóa chính chuỗi)
        [$activityPois, $allHotels, $tagLookup] = $this->taiDuLieuDiaDiem($userTags);

        // 4b. Nạp thêm các điểm tùy chỉnh người dùng ghim từ bản đồ ngoài DB (custom_pois)
        $this->napCustomPois($params['custom_pois'] ?? [], $activityPois, $allHotels);

        if (empty($activityPois)) {
            return [
                'status'  => false,
                'message' => 'Hệ thống chưa có đủ địa điểm đã duyệt để tối ưu lộ trình.',
            ];
        }

        // Xác định điểm xuất phát và lọc danh sách POI bắt buộc từ selected_poi_ids (chuỗi)
        $mandatoryIds        = [];
        $pinnedHotelRequested = $explicitHotelId;
        foreach ($selectedPoiIds as $sid) {
            if (isset($activityPois[$sid])) {
                $mandatoryIds[] = $sid;
            } elseif (isset($allHotels[$sid])) {
                if (!$pinnedHotelRequested) {
                    $pinnedHotelRequested = $sid;
                }
                if (!$explicitHotelId) {
                    $explicitHotelId = $sid;
                }
            }
        }
        $mandatoryIds = array_values(array_unique($mandatoryIds));

        $originPoi = null;
        if ($originPoiId && isset($activityPois[$originPoiId])) {
            $originPoi = $activityPois[$originPoiId];
        } elseif ($originPoiId && isset($allHotels[$originPoiId])) {
            $originPoi = $allHotels[$originPoiId];
            if (!$pinnedHotelRequested) {
                $pinnedHotelRequested = $originPoiId;
            }
            if (!$explicitHotelId) {
                $explicitHotelId = $originPoiId;
            }
        } elseif (!empty($mandatoryIds)) {
            $originPoi = $activityPois[$mandatoryIds[0]];
        }

        $latCenter = $originPoi ? $originPoi['vi_do'] : self::CENTER_LAT;
        $lngCenter = $originPoi ? $originPoi['kinh_do'] : self::CENTER_LNG;
        if (!empty($mandatoryIds)) {
            $latCenter = array_sum(array_map(fn($id) => $activityPois[$id]['vi_do'], $mandatoryIds)) / count($mandatoryIds);
            $lngCenter = array_sum(array_map(fn($id) => $activityPois[$id]['kinh_do'], $mandatoryIds)) / count($mandatoryIds);
        } elseif ($originPoi && $this->haversineKm(self::CENTER_LAT, self::CENTER_LNG, $originPoi['vi_do'], $originPoi['kinh_do']) > 25.0) {
            // Nếu chỉ ghim khách sạn rất xa trung tâm mà chưa ghim điểm tham quan, kiểm tra khả năng chi trả của khách sạn đó trước khi neo tâm xa
            $originHotelPrice = (float) ($originPoi['gia_tham_khao'] ?? 0.0) * $soDem * $soPhong;
            if (!$forceSelectedHotel && $soDem > 0 && $originHotelPrice > ($nganSach * 0.65)) {
                $latCenter = self::CENTER_LAT;
                $lngCenter = self::CENTER_LNG;
            }
        }

        // 5. Quy tắc Cầu Rồng cuối tuần (Thứ 6 / Thứ 7 / Chủ Nhật -> neo POI04 khung 21:00)
        $dragonInfo = $this->xacDinhNgayCauRong($dayDates, $activityPois, $mandatoryIds);

        // 6. Ma trận khoảng cách & thời gian di chuyển (ma_tran_khoang_cachs + Haversine qua cầu sông Hàn)
        $allNodesForMatrix = $activityPois + $allHotels;
        $distMatrix        = $this->xayDungMaTranKhoangCach($allNodesForMatrix, $transportMode, $speedKmh);

        // 7. Tuyển chọn Shortlist 3-5 khách sạn & chọn khách sạn neo theo ngân sách tổng
        $mandatoryTicketCost = 0.0;
        foreach ($mandatoryIds as $mid) {
            if (!$activityPois[$mid]['is_dining']) {
                $mandatoryTicketCost += $activityPois[$mid]['gia_tham_khao'] * $tongNguoi;
            }
        }

        $hotelResult = $this->chonVaGoiYKhachSan(
            $allHotels,
            $latCenter,
            $lngCenter,
            $nganSach,
            $soNgay,
            $soDem,
            $soPhong,
            $tongNguoi,
            $mandatoryTicketCost,
            $userTags,
            $explicitHotelId,
            $seasonAnalysis['ma_mua_chinh'],
            $forceSelectedHotel
        );

        $khachSanChon    = $hotelResult['khach_san_chon'];
        $goiYKhachSan    = $hotelResult['goi_y_khach_san'];
        $khachSanGanNhat = $hotelResult['khach_san_gan_nhat'];
        $allScoredHotels = $hotelResult['all_scored_hotels'];

        // 8. Chuẩn bị điểm tĩnh P(C), R(C), ma trận thời tiết W(day, slot, poi) & ma trận mùa S(day, slot, poi)
        $staticScores      = $this->tinhDiemTinhPoi($activityPois, $userTags, $tagLookup, $userTagWeights);
        $weatherScoreTable = $this->xayDungBangDiemThoiTiet($activityPois, $weatherAnalysis['chi_tiet_tung_ngay']);
        $seasonScoreTable  = $this->xayDungBangDiemMua($activityPois, $seasonAnalysis['chi_tiet_tung_ngay_map']);

        // Tạo pool ứng viên cho GA (ưu tiên điểm tham quan ban ngày đa dạng + không bị ngập nhà hàng/bar đêm)
        $budgetPerPersonDay = $nganSach / max(1, $soNgay * $tongNguoi);
        $candidatePool = $this->taoTapUngVienGa(
            $activityPois,
            $staticScores,
            $seasonScoreTable,
            $seasonAnalysis['ma_mua_chinh'],
            $mandatoryIds,
            $dragonInfo,
            $soNgay,
            $budgetPerPersonDay,
            $latCenter,
            $lngCenter,
            $transportMode
        );

        // 9. Chạy Giải thuật Di truyền (GA) thực thụ
        $context = [
            'so_ngay'             => $soNgay,
            'so_dem'              => $soDem,
            'so_phong'            => $soPhong,
            'nguoi_lon'           => $nguoiLon,
            'tre_em'              => $treEm,
            'tong_nguoi'          => $tongNguoi,
            'ngan_sach'           => $nganSach,
            'nhip_do'             => $nhipDo,
            'pace_cfg'            => $paceCfg,
            'transport_mode'      => $transportMode,
            'speed_kmh'           => $speedKmh,
            'day_dates'           => $dayDates,
            'weather_days'        => $weatherAnalysis['chi_tiet_tung_ngay'],
            'weather_table'       => $weatherScoreTable,
            'season_analysis'     => $seasonAnalysis,
            'season_days'         => $seasonAnalysis['chi_tiet_tung_ngay_map'],
            'season_table'        => $seasonScoreTable,
            'main_season'         => $seasonAnalysis['ma_mua_chinh'],
            'effective_weights'   => $effectiveWeights,
            'effective_weights_6' => $effectiveWeights6,
            'pois'                => $activityPois,
            'static_scores'       => $staticScores,
            'dist_matrix'         => $distMatrix,
            'mandatory_ids'       => $mandatoryIds,
            'dragon_info'         => $dragonInfo,
            'anchor_hotel'        => $khachSanChon,
            'origin_poi'          => $originPoi,
            'lat_center'          => $latCenter,
            'lng_center'          => $lngCenter,
            'user_tags'              => $userTags,
            'user_tag_weights'       => $userTagWeights,
            'explicit_hotel_id'      => $explicitHotelId,
            'force_selected_hotel'   => $forceSelectedHotel,
            'pinned_hotel_requested' => $pinnedHotelRequested,
            'all_hotels'             => $allHotels,
        ];

        $gaResult = $this->chayGiaiThuatDiTruyen($candidatePool, $gaParams, $context);
        $bestSolution = $gaResult['best_solution'];

        // 10. Sửa lỗi ngân sách nghiêm ngặt (Strict Budget Repair: tong_chi_phi <= ngan_sach)
        $repaired = $this->suaLoiNganSach(
            $bestSolution,
            $gaResult['best_chromosome'],
            $candidatePool,
            $allScoredHotels,
            $forceSelectedHotel ? $explicitHotelId : null,
            $context
        );

        // 10b. Nâng cấp trải nghiệm đối xứng khi chi tiêu còn dưới ngưỡng mục tiêu 82% ngân sách
        $upgraded = $this->nangCapTraiNghiemTheoNganSach(
            $repaired['solution'],
            $repaired['chromosome'],
            $candidatePool,
            $allScoredHotels,
            $forceSelectedHotel ? $explicitHotelId : null,
            $repaired['context']
        );

        $finalSchedule = $upgraded['solution'];
        $finalHotel    = $upgraded['hotel'];
        $context       = $upgraded['context'];
        if ($finalHotel && (!$khachSanChon || $finalHotel['ma_dia_diem'] !== $khachSanChon['ma_dia_diem'])) {
            $khachSanChon = $finalHotel;
            $hotelResult  = $this->capNhatShortlistTheoKhachSanChon($allScoredHotels, $khachSanChon);
            $goiYKhachSan    = $hotelResult['goi_y_khach_san'];
            $khachSanGanNhat = $hotelResult['khach_san_gan_nhat'];
        }

        // 11. Định dạng output tương thích ngược + cấu trúc chi tiết mới
        $elapsedMs = round((microtime(true) - $startTimeMs) * 1000, 1);

        return $this->dongGoiKetQua(
            $finalSchedule,
            $khachSanChon,
            $goiYKhachSan,
            $khachSanGanNhat,
            $originPoi,
            $weatherAnalysis,
            $gaResult,
            $gaParams,
            $configuredWeights,
            $context,
            $phuongTienRaw,
            $elapsedMs
        );
    }

    /**
     * Validate & chuẩn hóa toàn bộ tham số đầu vào.
     */
    private function chuanHoaDauVao(array $params): array
    {
        $nguoiLon = max(1, (int) ($params['so_nguoi_lon'] ?? $params['so_nguoi'] ?? 2));
        $treEm    = max(0, (int) ($params['so_tre_em'] ?? 0));
        $tongNguoi = $nguoiLon + $treEm;
        $nganSach = max(100000.0, (float) ($params['ngan_sach'] ?? 5000000));

        $ngayKhoiHanh = $params['ngay_khoi_hanh'] ?? $params['ngay_bat_dau'] ?? null;
        $ngayKetThuc  = $params['ngay_ket_thuc'] ?? null;

        if ($ngayKhoiHanh && $ngayKetThuc) {
            try {
                $startDt = Carbon::parse((string) $ngayKhoiHanh, 'Asia/Ho_Chi_Minh')->startOfDay();
                $endDt   = Carbon::parse((string) $ngayKetThuc, 'Asia/Ho_Chi_Minh')->startOfDay();
            } catch (Throwable $e) {
                return ['valid' => false, 'message' => 'Ngày khởi hành hoặc ngày kết thúc không hợp lệ!'];
            }

            if ($endDt->lt($startDt)) {
                return ['valid' => false, 'message' => 'Ngày kết thúc không thể trước ngày khởi hành! Vui lòng kiểm tra lại.'];
            }

            $diffDays = (int) round($startDt->diffInDays($endDt)) + 1;
            if ($diffDays < 1 || $diffDays > 14) {
                return ['valid' => false, 'message' => 'Chuyến đi phải kéo dài từ 1 đến tối đa 14 ngày!'];
            }
            $soNgay = $diffDays;
        } else {
            $soNgay  = max(1, min(14, (int) ($params['so_ngay'] ?? 2)));
            $startDt = $ngayKhoiHanh
                ? Carbon::parse((string) $ngayKhoiHanh, 'Asia/Ho_Chi_Minh')->startOfDay()
                : Carbon::now('Asia/Ho_Chi_Minh')->addDay()->startOfDay();
            $endDt   = $startDt->copy()->addDays($soNgay - 1);
        }

        $nhipDoRaw = (string) ($params['nhip_do'] ?? 'vua_phai');
        $nhipDo    = match ($nhipDoRaw) {
            'thong_tha', 'thu_tha' => 'thong_tha',
            'day_dac'              => 'day_dac',
            default                => 'vua_phai',
        };
        $paceCfg = self::PACE_CONFIG[$nhipDo];

        $phuongTienRaw = (string) ($params['phuong_tien'] ?? 'bike');
        $transportMode = match ($phuongTienRaw) {
            'walk', 'di_bo' => 'di_bo',
            'car', 'o_to'   => 'o_to',
            default         => 'xe_may',
        };

        $rawSelectedIds = (array) ($params['selected_poi_ids'] ?? []);
        $selectedPoiIds = [];
        foreach ($rawSelectedIds as $id) {
            $strId = trim((string) $id);
            if ($strId !== '' && $strId !== '0') {
                $selectedPoiIds[] = $strId;
            }
        }
        $selectedPoiIds = array_values(array_unique($selectedPoiIds));

        $rawTags  = $params['the_so_thich'] ?? [];
        $userTags = [];
        if (is_string($rawTags)) {
            $rawTags = explode(',', $rawTags);
        }
        if (is_array($rawTags)) {
            foreach ($rawTags as $tag) {
                if (is_array($tag)) {
                    $t = trim((string) ($tag['ten_the'] ?? $tag['ma_the'] ?? ''));
                } else {
                    $t = trim((string) $tag);
                }
                if ($t !== '') {
                    $userTags[] = $t;
                }
            }
        }
        $userTags = array_values(array_unique($userTags));

        $rawTagWeightsInput = $params['trong_so_the_so_thich'] ?? [];
        if (is_string($rawTagWeightsInput)) {
            $decoded = json_decode($rawTagWeightsInput, true);
            $rawTagWeightsInput = is_array($decoded) ? $decoded : [];
        }
        $parsedTagWeights = [];
        if (is_array($rawTagWeightsInput)) {
            foreach ($rawTagWeightsInput as $k => $v) {
                if (is_array($v)) {
                    $tKey = trim((string) ($v['ten_the'] ?? $v['ma_the'] ?? $k));
                    $tVal = max(0.0, (float) ($v['trong_so'] ?? $v['weight'] ?? $v['value'] ?? 0));
                } else {
                    $tKey = trim((string) $k);
                    $tVal = max(0.0, (float) $v);
                }
                if ($tKey !== '' && $tVal > 0.0) {
                    $parsedTagWeights[mb_strtolower($tKey)] = $tVal;
                }
            }
        }
        if (empty($userTags) && !empty($parsedTagWeights)) {
            $userTags = array_values(array_unique(array_keys($rawTagWeightsInput)));
        }
        $userTagWeights = [];
        if (!empty($userTags)) {
            $sumW = 0.0;
            foreach ($userTags as $t) {
                $wVal = $parsedTagWeights[mb_strtolower($t)] ?? 0.0;
                $userTagWeights[$t] = $wVal;
                $sumW += $wVal;
            }
            if ($sumW <= 0.0) {
                $eq = round(100.0 / count($userTags), 2);
                foreach ($userTags as $idx => $t) {
                    $userTagWeights[$t] = ($idx === count($userTags) - 1)
                        ? round(100.0 - ($eq * (count($userTags) - 1)), 2)
                        : $eq;
                }
            } else {
                $running = 0.0;
                $lastIdx = count($userTags) - 1;
                foreach ($userTags as $idx => $t) {
                    if ($idx === $lastIdx) {
                        $userTagWeights[$t] = round(max(0.0, 100.0 - $running), 2);
                    } else {
                        $norm = round(($userTagWeights[$t] / $sumW) * 100.0, 2);
                        $userTagWeights[$t] = $norm;
                        $running += $norm;
                    }
                }
            }
        }

        $maKhachSanChon = isset($params['ma_khach_san_chon']) ? trim((string) $params['ma_khach_san_chon']) : null;
        if ($maKhachSanChon === '' || $maKhachSanChon === '0') {
            $maKhachSanChon = null;
        }

        $maDiemXuatPhat = isset($params['ma_diem_xuat_phat']) ? trim((string) $params['ma_diem_xuat_phat']) : null;
        if ($maDiemXuatPhat === '' || $maDiemXuatPhat === '0') {
            $maDiemXuatPhat = null;
        }

        return [
            'valid'                => true,
            'so_ngay'              => $soNgay,
            'start_dt'             => $startDt,
            'end_dt'               => $endDt,
            'so_nguoi_lon'         => $nguoiLon,
            'so_tre_em'            => $treEm,
            'tong_nguoi'           => $tongNguoi,
            'ngan_sach'            => $nganSach,
            'nhip_do'              => $nhipDo,
            'pace_cfg'             => $paceCfg,
            'phuong_tien_raw'      => $phuongTienRaw,
            'transport_mode'       => $transportMode,
            'selected_poi_ids'     => $selectedPoiIds,
            'user_tags'            => $userTags,
            'user_tag_weights'     => $userTagWeights,
            'ma_khach_san_chon'    => $maKhachSanChon,
            'force_selected_hotel' => !empty($params['force_selected_hotel']),
            'ma_diem_xuat_phat'    => $maDiemXuatPhat,
        ];
    }

    private function docCauHinhDb(): array
    {
        $rows = DB::table('cau_hinh_he_thongs')->pluck('gia_tri', 'khoa_cau_hinh');

        return [
            'w_so_thich'    => (float) ($rows['TRONG_SO_SO_THICH'] ?? 0.35),
            'w_khoang_cach' => (float) ($rows['TRONG_SO_KHOANG_CACH'] ?? 0.25),
            'w_thoi_tiet'   => (float) ($rows['TRONG_SO_THOI_TIET'] ?? 0.15),
            'w_chi_phi'     => (float) ($rows['TRONG_SO_CHI_PHI'] ?? 0.15),
            'w_danh_gia'    => (float) ($rows['TRONG_SO_DANH_GIA'] ?? 0.10),
            'ga_quan_the'   => (int) ($rows['GA_QUAN_THE'] ?? 100),
            'ga_the_he'     => (int) ($rows['GA_SO_THE_HE'] ?? 250),
            'ga_lai_ghep'   => (float) ($rows['GA_TI_LE_LAI_GHEP'] ?? 0.85),
            'ga_dot_bien'   => (float) ($rows['GA_TI_LE_DOT_BIEN'] ?? 0.08),
            'ga_chien_luoc' => (string) ($rows['GA_CHIEN_LUOC'] ?? 'Tournament Selection'),
            'ga_elitism'    => (string) ($rows['GA_ELITISM'] ?? '1') === '1',
            'toc_do_xe_may' => (float) ($rows['TOC_DO_XE_MAY'] ?? 35),
            'toc_do_o_to'   => (float) ($rows['TOC_DO_O_TO'] ?? 45),
            'toc_do_di_bo'  => (float) ($rows['TOC_DO_DI_BO'] ?? 6),
        ];
    }

    private function xacDinhVanToc(string $transportMode, array $dbConfigs): float
    {
        return match ($transportMode) {
            'di_bo' => max(3.0, (float) ($dbConfigs['toc_do_di_bo'] ?? 6)),
            'o_to'  => max(15.0, (float) ($dbConfigs['toc_do_o_to'] ?? 45)),
            default => max(12.0, (float) ($dbConfigs['toc_do_xe_may'] ?? 35)),
        };
    }

    /**
     * Chuẩn hóa 5 trọng số về tổng = 100%.
     */
    private function chuanHoaTrongSo(array $weights): array
    {
        $clean = [];
        foreach (['so_thich', 'khoang_cach', 'thoi_tiet', 'chi_phi', 'danh_gia'] as $k) {
            $clean[$k] = max(0.0, (float) ($weights[$k] ?? 0));
        }

        $sum = array_sum($clean);
        if ($sum <= 0.0) {
            return [
                'so_thich'    => 35.0,
                'khoang_cach' => 25.0,
                'thoi_tiet'   => 15.0,
                'chi_phi'     => 15.0,
                'danh_gia'    => 10.0,
            ];
        }

        foreach ($clean as $k => $v) {
            $clean[$k] = ($v / $sum) * 100.0;
        }

        return $clean;
    }

    /**
     * Kiểm tra dự báo thời tiết từng ngày trong khoảng chuyến đi và tái phân bổ trọng số w_w động.
     * Nếu một phần hoặc toàn bộ ngày nằm ngoài tầm dự báo 16 ngày (hoặc API lỗi),
     * trừ phần không có dự báo khỏi w_w và cộng tỷ lệ thuận vào (w_p, w_d, w_c, w_r).
     */
    private function phanTichThoiTietVaTrongSo(
        Carbon $startDt,
        Carbon $endDt,
        int $soNgay,
        array $configuredWeightsPct
    ): array {
        $startStr    = $startDt->format('Y-m-d');
        $endStr      = $endDt->format('Y-m-d');
        $forecastMap = $this->thoiTietController->layDuBaoTheoKhoangNgay($startStr, $endStr);

        $dayDates       = [];
        $perDayDetails  = [];
        $soNgayCoDuBao  = 0;

        $cursor = $startDt->copy();
        while ($cursor->lte($endDt)) {
            $dStr = $cursor->format('Y-m-d');
            $dayDates[] = $dStr;
            $info = $forecastMap[$dStr] ?? [
                'ngay'           => $dStr,
                'co_du_bao'      => false,
                'loai_thoi_tiet' => 'khong_co_du_bao',
                'trang_thai'     => 'Chưa có dữ liệu dự báo thời tiết',
                'emoji'          => '📅',
            ];
            if (!empty($info['co_du_bao'])) {
                $soNgayCoDuBao++;
            }
            $perDayDetails[$dStr] = $info;
            $cursor->addDay();
        }

        $coverageRatio = $soNgay > 0 ? ($soNgayCoDuBao / $soNgay) : 0.0;
        $wWeatherCfg   = $configuredWeightsPct['thoi_tiet'];
        $wWeatherEff   = $wWeatherCfg * $coverageRatio;
        $subtracted    = $wWeatherCfg - $wWeatherEff;

        $otherKeys = ['so_thich', 'khoang_cach', 'chi_phi', 'danh_gia'];
        $otherSum  = 0.0;
        foreach ($otherKeys as $k) {
            $otherSum += $configuredWeightsPct[$k];
        }

        $effectivePct = ['thoi_tiet' => $wWeatherEff];
        foreach ($otherKeys as $k) {
            if ($subtracted > 0.0) {
                $share = $otherSum > 0.0
                    ? ($configuredWeightsPct[$k] / $otherSum)
                    : 0.25;
                $effectivePct[$k] = $configuredWeightsPct[$k] + ($subtracted * $share);
            } else {
                $effectivePct[$k] = $configuredWeightsPct[$k];
            }
        }

        $effectiveRatios = [];
        $effectiveDisplay = [];
        foreach (['so_thich', 'khoang_cach', 'thoi_tiet', 'chi_phi', 'danh_gia'] as $k) {
            $effectiveRatios[$k]  = $effectivePct[$k] / 100.0;
            $effectiveDisplay[$k] = round($effectivePct[$k], 2);
        }

        // Bảo đảm tổng bản hiển thị đúng 100.00
        $diffDisplay = round(100.0 - array_sum($effectiveDisplay), 2);
        if (abs($diffDisplay) > 0.001) {
            $maxKey = 'so_thich';
            foreach ($otherKeys as $k) {
                if ($effectiveDisplay[$k] > $effectiveDisplay[$maxKey]) {
                    $maxKey = $k;
                }
            }
            $effectiveDisplay[$maxKey] = round($effectiveDisplay[$maxKey] + $diffDisplay, 2);
        }

        $configuredDisplay = [];
        foreach ($configuredWeightsPct as $k => $v) {
            $configuredDisplay[$k] = round($v, 2);
        }

        if ($soNgayCoDuBao === 0) {
            $summary = "Ngày đi ({$startStr} → {$endStr}) nằm ngoài tầm dự báo thực tế 16 ngày (hoặc API tạm gián đoạn). Đã tự động chuyển {$configuredDisplay['thoi_tiet']}% trọng số Thời tiết sang 4 tiêu chí còn lại.";
        } elseif ($soNgayCoDuBao < $soNgay) {
            $summary = "Có dự báo thực tế {$soNgayCoDuBao}/{$soNgay} ngày. Trọng số Thời tiết hiệu dụng còn {$effectiveDisplay['thoi_tiet']}% và đã phân bổ phần dư sang các tiêu chí còn lại.";
        } else {
            $summary = "Có dự báo Open-Meteo đầy đủ cho cả {$soNgay}/{$soNgay} ngày. Áp dụng thích ứng thời tiết theo từng ngày & từng buổi.";
        }

        return [
            'trong_so_cau_hinh'          => $configuredDisplay,
            'trong_so_hieu_dung'         => $effectiveDisplay,
            'trong_so_hieu_dung_ty_le'   => $effectiveRatios,
            'so_ngay_tong'               => $soNgay,
            'so_ngay_co_du_bao'          => $soNgayCoDuBao,
            'ty_le_phu_du_bao'           => round($coverageRatio * 100, 1),
            'co_su_dung_thoi_tiet'       => $soNgayCoDuBao > 0,
            'danh_sach_ngay'             => $dayDates,
            'chi_tiet_tung_ngay'         => $perDayDetails,
            'tom_tat'                    => $summary,
        ];
    }

    /**
     * Tải toàn bộ POI tham quan/ẩm thực và Khách sạn/Resort đã duyệt từ CSDL.
     */
    private function taiDuLieuDiaDiem(array $userTags): array
    {
        $tagLookup = DB::table('the_so_thichs')
            ->get(['ma_the', 'ten_the'])
            ->mapWithKeys(fn($r) => [mb_strtolower((string) $r->ma_the) => (string) $r->ten_the])
            ->all();

        $rows = DB::table('dia_diems as d')
            ->leftJoin('danh_muc_dia_diems as dm', 'd.ma_danh_muc', '=', 'dm.ma_danh_muc')
            ->leftJoin('dia_diem_thes as dt', 'd.ma_dia_diem', '=', 'dt.ma_dia_diem')
            ->leftJoin('the_so_thichs as t', 'dt.ma_the', '=', 't.ma_the')
            ->leftJoin(
                DB::raw("(SELECT ma_dia_diem, AVG(so_sao) as avg_sao, COUNT(*) as so_dg FROM danh_gias WHERE deleted_at IS NULL AND (trang_thai = 'hien_thi' OR trang_thai = '1') GROUP BY ma_dia_diem) dg"),
                'd.ma_dia_diem',
                '=',
                'dg.ma_dia_diem'
            )
            ->where('d.trang_thai_duyet', 'da_duyet')
            ->whereNull('d.deleted_at')
            ->whereNotNull('d.vi_do')
            ->whereNotNull('d.kinh_do')
            ->select(
                'd.ma_dia_diem',
                'd.ma_danh_muc',
                'd.ten_dia_diem',
                'd.vi_do',
                'd.kinh_do',
                'd.gia_tham_khao',
                'd.dia_chi',
                'd.gio_mo_cua',
                'd.gio_dong_cua',
                'd.thoi_luong_tham_quan',
                'd.hinh_anh',
                'd.mo_ta',
                'd.tags as raw_tags',
                'd.link_dat_phong',
                'dm.ten_danh_muc',
                DB::raw('GROUP_CONCAT(DISTINCT t.ten_the SEPARATOR "||") as ds_tags'),
                DB::raw('GROUP_CONCAT(DISTINCT t.ma_the SEPARATOR "||") as ds_ma_the'),
                DB::raw('COALESCE(dg.avg_sao, 4.4) as avg_rating'),
                DB::raw('COALESCE(dg.so_dg, 0) as so_danh_gia')
            )
            ->groupBy(
                'd.ma_dia_diem',
                'd.ma_danh_muc',
                'd.ten_dia_diem',
                'd.vi_do',
                'd.kinh_do',
                'd.gia_tham_khao',
                'd.dia_chi',
                'd.gio_mo_cua',
                'd.gio_dong_cua',
                'd.thoi_luong_tham_quan',
                'd.hinh_anh',
                'd.mo_ta',
                'd.tags',
                'd.link_dat_phong',
                'dm.ten_danh_muc',
                'dg.avg_sao',
                'dg.so_dg'
            )
            ->get();

        $activityPois = [];
        $allHotels    = [];

        foreach ($rows as $row) {
            $maDiaDiem  = (string) $row->ma_dia_diem;
            $maDanhMuc  = (string) ($row->ma_danh_muc ?? '');
            $tenDanhMuc = (string) ($row->ten_danh_muc ?? 'Khám phá');
            $catLower   = mb_strtolower($tenDanhMuc);

            $isHotel = in_array($maDanhMuc, ['DM09', '9'], true)
                || str_contains($catLower, 'khách sạn')
                || str_contains($catLower, 'resort')
                || str_contains($catLower, 'nghỉ dưỡng');

            $tags   = $row->ds_tags ? array_values(array_filter(explode('||', $row->ds_tags))) : [];
            $tagIds = $row->ds_ma_the ? array_values(array_filter(explode('||', $row->ds_ma_the))) : [];

            $openMin  = $this->parseTimeToMinutes($row->gio_mo_cua, 360);   // 06:00
            $closeMin = $this->parseTimeToMinutes($row->gio_dong_cua, 1350); // 22:30
            if ($closeMin <= $openMin) {
                $closeMin += 1440;
            }

            $baseDuration = max(30, min(420, (int) ($row->thoi_luong_tham_quan ?? 90)));
            $classification = $this->phanLoaiPoi(
                $maDiaDiem,
                $maDanhMuc,
                (string) $row->ten_dia_diem,
                (string) ($row->raw_tags ?? ''),
                $openMin,
                $closeMin,
                $baseDuration,
                (float) $row->vi_do,
                (float) $row->kinh_do
            );

            $item = [
                'ma_dia_diem'       => $maDiaDiem,
                'ma_danh_muc'       => $maDanhMuc,
                'ten_danh_muc'      => $tenDanhMuc,
                'ten_dia_diem'      => (string) $row->ten_dia_diem,
                'vi_do'             => (float) $row->vi_do,
                'kinh_do'           => (float) $row->kinh_do,
                'gia_tham_khao'     => max(0.0, (float) ($row->gia_tham_khao ?? 0)),
                'dia_chi'           => (string) ($row->dia_chi ?? 'Đà Nẵng'),
                'gio_mo_cua'        => (string) ($row->gio_mo_cua ?? '07:00:00'),
                'gio_dong_cua'      => (string) ($row->gio_dong_cua ?? '22:00:00'),
                'open_min'          => $openMin,
                'close_min'         => $closeMin,
                'thoi_luong'        => $baseDuration,
                'hinh_anh'          => $row->hinh_anh ?: ($isHotel
                    ? 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=800&q=80'
                    : 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=600&auto=format&fit=crop&q=80'),
                'mo_ta'             => (string) ($row->mo_ta ?? ''),
                'raw_tags'          => (string) ($row->raw_tags ?? ''),
                'link_dat_phong'    => (string) ($row->link_dat_phong ?? ''),
                'tags'              => $tags,
                'tag_ids'           => $tagIds,
                'avg_rating'        => round((float) ($row->avg_rating ?? 4.4), 1),
                'so_danh_gia'       => (int) ($row->so_danh_gia ?? 0),
                'is_hotel'          => $isHotel,
                'is_indoor'         => $classification['is_indoor'],
                'is_outdoor'        => $classification['is_outdoor'],
                'is_beach_or_trek'  => $classification['is_beach_or_trek'],
                'is_dining'         => $classification['is_dining'],
                'is_cafe_snack'     => $classification['is_cafe_snack'],
                'can_breakfast'     => $classification['can_breakfast'],
                'can_lunch'         => $classification['can_lunch'],
                'can_dinner'        => $classification['can_dinner'],
                'is_nightlife'      => $classification['is_nightlife'],
                'is_full_day_mount' => $classification['is_full_day_mount'],
                'meal_slot_type'    => $classification['meal_slot_type'],
            ];

            if ($isHotel) {
                $allHotels[$maDiaDiem] = $item;
            } else {
                $activityPois[$maDiaDiem] = $item;
            }
        }

        return [$activityPois, $allHotels, $tagLookup];
    }

    private function phanLoaiPoi(
        string $maDiaDiem,
        string $maDanhMuc,
        string $ten,
        string $rawTags,
        int $openMin,
        int $closeMin,
        int $duration,
        float $lat,
        float $lng
    ): array {
        $text = mb_strtolower($ten . ' ' . $rawTags);

        $isCafeOrSnack = str_contains($text, 'cà phê')
            || str_contains($text, 'cafe')
            || str_contains($text, 'chè ')
            || str_contains($text, 'kem bơ')
            || str_contains($text, 'trà sữa')
            || str_contains($text, 'bánh ngọt')
            || (str_contains($text, 'ăn vặt') && !str_contains($text, 'ăn sáng') && !str_contains($text, 'ăn trưa') && !str_contains($text, 'ăn tối'));

        $isMarket = str_contains($text, 'chợ hàn')
            || str_contains($text, 'chợ cồn')
            || str_contains($text, 'chợ đêm');

        $isDining = ($maDanhMuc === 'DM04')
            || ($maDanhMuc !== 'DM08' && (
                str_contains($text, 'quán ')
                || str_contains($text, 'nhà hàng')
                || str_contains($text, 'mì quảng')
                || str_contains($text, 'bánh xèo')
                || str_contains($text, 'bún chả cá')
                || str_contains($text, 'bún bò')
                || str_contains($text, 'cơm niêu')
                || str_contains($text, 'bánh mì')
                || str_contains($text, 'chè ')
                || str_contains($text, 'kem bơ')
                || str_contains($text, 'cà phê')
                || str_contains($text, 'cafe')
                || str_contains($text, 'hải sản')
            ));

        $tenLower       = mb_strtolower($ten);
        $hasBreakfastKw = str_contains($text, 'ăn sáng') || str_contains($text, 'bữa sáng') || str_contains($text, 'điểm tâm');
        $hasLunchKw     = str_contains($text, 'ăn trưa') || str_contains($text, 'bữa trưa') || str_contains($text, 'cơm trưa');
        $hasDinnerKw    = str_contains($text, 'ăn tối') || str_contains($text, 'bữa tối') || str_contains($text, 'ăn đêm') || str_contains($text, 'quán nhậu');

        $isBreakfast = $isDining && !$isCafeOrSnack && !$isMarket && $openMin <= 480 && (
            $hasBreakfastKw
            || str_contains($text, 'bún ')
            || str_contains($text, 'mì quảng')
            || str_contains($text, 'phở ')
            || str_contains($text, 'bánh mì')
            || str_contains($text, 'bánh cuốn')
            || str_contains($text, 'bánh canh')
        );

        $canLunch = $isDining && !$isCafeOrSnack && !$isMarket && $openMin <= 700 && $closeMin >= 800 && (
            $hasLunchKw
            || str_contains($text, 'cơm ')
            || str_contains($text, 'bánh tráng')
            || str_contains($text, 'bếp ')
            || str_contains($text, 'nhà hàng')
            || str_contains($text, 'hải sản')
            || str_contains($text, 'mì quảng')
            || str_contains($text, 'bún ')
            || str_contains($text, 'bánh xèo')
            || str_contains($text, 'bánh canh')
        );

        $canDinner = $isDining && !$isCafeOrSnack && !$isMarket && $closeMin >= 1200 && (
            $hasDinnerKw
            || str_contains($text, 'hải sản')
            || str_contains($text, 'cơm ')
            || str_contains($text, 'nhà hàng')
            || str_contains($text, 'nướng')
            || str_contains($text, 'lẩu')
            || str_contains($text, 'bánh tráng')
            || str_contains($text, 'bánh xèo')
            || str_contains($text, 'mì quảng')
            || str_contains($text, 'bún ')
            || str_contains($text, 'bánh canh')
        );

        // Loại trừ chéo nghiêm ngặt giữa bữa Sáng / Trưa / Tối
        if (str_contains($tenLower, 'ăn tối') || ($hasDinnerKw && !$hasLunchKw)) {
            $canLunch    = false;
            $isBreakfast = false;
        }
        if (str_contains($tenLower, 'ăn sáng') || ($hasBreakfastKw && !$hasLunchKw)) {
            $canLunch = false;
        }
        if (str_contains($tenLower, 'ăn sáng') || ($hasBreakfastKw && !$hasDinnerKw)) {
            $canDinner = false;
        }
        if (str_contains($text, 'ăn trưa') && !$hasBreakfastKw) {
            $isBreakfast = false;
        }

        $isIndoor = in_array($maDanhMuc, ['DM04', 'DM10'], true)
            || str_contains($text, 'bảo tàng')
            || str_contains($text, 'trong nhà')
            || str_contains($text, 'chợ hàn')
            || str_contains($text, 'chợ cồn')
            || str_contains($text, 'helio center')
            || str_contains($text, 'mikazuki')
            || str_contains($text, 'nhà thờ')
            || str_contains($text, 'lounge')
            || str_contains($text, 'pub')
            || str_contains($text, 'bar')
            || $isDining;

        $isBeachOrTrek = ($maDanhMuc === 'DM06')
            || str_contains($text, 'bãi biển')
            || str_contains($text, 'bãi tắm')
            || str_contains($text, 'biển ')
            || str_contains($text, 'đỉnh bàn cờ')
            || str_contains($text, 'đèo hải vân')
            || str_contains($text, 'trượt thác')
            || str_contains($text, 'cắm trại')
            || str_contains($text, 'suối lương')
            || str_contains($text, 'rừng dừa')
            || str_contains($text, 'bán đảo sơn trà')
            || str_contains($text, 'ngũ hành sơn')
            || str_contains($text, 'hồ xanh');

        $isOutdoor = !$isIndoor && ($isBeachOrTrek
            || in_array($maDanhMuc, ['DM01', 'DM05', 'DM06'], true)
            || str_contains($text, 'cầu ')
            || str_contains($text, 'công viên')
            || str_contains($text, 'núi'));

        $isDaytimeBridge = str_contains($text, 'cầu vàng') || str_contains($text, 'chùa cầu');
        $isNightBridgeOrSpot = !$isDaytimeBridge && (
            str_contains($text, 'cầu rồng')
            || str_contains($text, 'cầu sông hàn')
            || str_contains($text, 'cầu tình yêu')
            || str_contains($text, 'cầu trần thị lý')
            || str_contains($text, 'cầu thuận phước')
            || str_contains($text, 'cầu nguyễn văn trỗi')
            || str_contains($text, 'cá chép hóa rồng')
            || str_contains($text, 'phố đi bộ')
            || str_contains($text, 'chợ đêm')
            || str_contains($text, 'du thuyền')
            || str_contains($text, 'cuộc sống về đêm')
            || str_contains($text, 'pub')
            || str_contains($text, 'bar')
            || str_contains($text, 'lounge')
            || str_contains($text, 'asia park')
            || str_contains($text, 'nhậu')
            || str_contains($text, 'phố tây')
        );

        $isNightlife = ($maDanhMuc === 'DM08')
            || $openMin >= 900
            || $isNightBridgeOrSpot;

        $distFromCenter = $this->haversineKm(self::CENTER_LAT, self::CENTER_LNG, $lat, $lng);
        $isFullDayMount = in_array($maDiaDiem, self::FULL_DAY_MOUNTAIN_IDS, true)
            || ($distFromCenter >= 18.0 && $duration >= 210);

        $mealSlotType = 'none';
        if ($isDining) {
            $mealSlotType = $isCafeOrSnack ? 'cafe' : ($isBreakfast ? 'breakfast_or_main' : 'main_meal');
        }

        return [
            'is_indoor'         => $isIndoor,
            'is_outdoor'        => $isOutdoor,
            'is_beach_or_trek'  => $isBeachOrTrek,
            'is_dining'         => $isDining,
            'is_cafe_snack'     => $isCafeOrSnack,
            'can_breakfast'     => $isBreakfast,
            'can_lunch'         => $canLunch,
            'can_dinner'        => $canDinner,
            'is_nightlife'      => $isNightlife,
            'is_full_day_mount' => $isFullDayMount,
            'meal_slot_type'    => $mealSlotType,
        ];
    }

    /**
     * Kiểm tra quy tắc Cầu Rồng cuối tuần (Thứ 6=5, Thứ 7=6, Chủ Nhật=7).
     */
    private function xacDinhNgayCauRong(array $dayDates, array $activityPois, array $mandatoryIds): array
    {
        if (!isset($activityPois[self::DRAGON_BRIDGE_ID])) {
            return [
                'has_weekend'    => false,
                'dragon_day_idx' => null,
                'dragon_date'    => null,
            ];
        }

        $weekendCandidates = [];
        foreach ($dayDates as $idx => $dStr) {
            $dow = Carbon::parse($dStr, 'Asia/Ho_Chi_Minh')->dayOfWeekIso; // 5=Fri, 6=Sat, 7=Sun
            if (in_array($dow, [5, 6, 7], true)) {
                // Ưu tiên Thứ 7 > Chủ Nhật > Thứ 6
                $priority = match ($dow) {
                    6 => 3,
                    7 => 2,
                    5 => 1,
                };
                $weekendCandidates[] = ['idx' => $idx, 'date' => $dStr, 'dow' => $dow, 'prio' => $priority];
            }
        }

        if (empty($weekendCandidates)) {
            return [
                'has_weekend'    => false,
                'dragon_day_idx' => null,
                'dragon_date'    => null,
            ];
        }

        usort($weekendCandidates, function ($a, $b) {
            if ($b['prio'] !== $a['prio']) {
                return $b['prio'] <=> $a['prio'];
            }
            return $a['idx'] <=> $b['idx'];
        });

        $chosen = $weekendCandidates[0];

        return [
            'has_weekend'    => true,
            'dragon_day_idx' => $chosen['idx'],
            'dragon_date'    => $chosen['date'],
            'dragon_dow'     => $chosen['dow'],
        ];
    }

    /**
     * Xây dựng ma trận khoảng cách & thời gian di chuyển giữa toàn bộ node (POI + Khách sạn).
     * Ưu tiên dữ liệu đo thực tế từ `ma_tran_khoang_cachs`, phần còn lại dùng Haversine
     * có hệ số đường bộ và phạt đi vòng qua hệ thống cầu sông Hàn.
     */
    private function xayDungMaTranKhoangCach(array $nodes, string $transportMode, float $speedKmh): array
    {
        $dbEdges = [];
        $rows = DB::table('ma_tran_khoang_cachs')->get([
            'dia_diem_xuat_phat_id',
            'dia_diem_dich_den_id',
            'khoang_cach_met',
            'thoi_gian_giay',
            'loai_phuong_tien',
        ]);

        foreach ($rows as $r) {
            $from = (string) $r->dia_diem_xuat_phat_id;
            $to   = (string) $r->dia_diem_dich_den_id;
            $mode = (string) ($r->loai_phuong_tien ?? 'xe_may');
            $km   = round(((float) $r->khoang_cach_met) / 1000.0, 2);
            $min  = max(3, (int) round(((float) $r->thoi_gian_giay) / 60.0));

            $dbEdges[$from][$to][$mode] = ['km' => $km, 'min' => $min, 'source' => 'db'];
            if (!isset($dbEdges[$to][$from][$mode])) {
                $dbEdges[$to][$from][$mode] = ['km' => $km, 'min' => $min, 'source' => 'db'];
            }
            if (!isset($dbEdges[$from][$to]['_any'])) {
                $dbEdges[$from][$to]['_any'] = ['km' => $km, 'min' => $min, 'mode' => $mode];
            }
            if (!isset($dbEdges[$to][$from]['_any'])) {
                $dbEdges[$to][$from]['_any'] = ['km' => $km, 'min' => $min, 'mode' => $mode];
            }
        }

        $matrix = [];
        $ids    = array_keys($nodes);
        $count  = count($ids);

        for ($i = 0; $i < $count; $i++) {
            $idA = $ids[$i];
            $matrix[$idA][$idA] = ['km' => 0.0, 'min' => 0];

            for ($j = $i + 1; $j < $count; $j++) {
                $idB = $ids[$j];

                if (isset($dbEdges[$idA][$idB][$transportMode])) {
                    $edge = $dbEdges[$idA][$idB][$transportMode];
                    $km   = $edge['km'];
                    $min  = $edge['min'];
                } elseif (isset($dbEdges[$idA][$idB]['_any'])) {
                    $edge = $dbEdges[$idA][$idB]['_any'];
                    $km   = $edge['km'];
                    $min  = max(3, (int) round(($km / $speedKmh) * 60.0));
                } else {
                    [$km, $bridgePenaltyMin] = $this->tinhKhoangCachThucTeQuaCau(
                        $nodes[$idA]['vi_do'],
                        $nodes[$idA]['kinh_do'],
                        $nodes[$idB]['vi_do'],
                        $nodes[$idB]['kinh_do']
                    );
                    $min = $km <= 0.05 ? 0 : max(4, (int) round(($km / $speedKmh) * 60.0) + $bridgePenaltyMin);
                }

                $matrix[$idA][$idB] = ['km' => $km, 'min' => $min];
                $matrix[$idB][$idA] = ['km' => $km, 'min' => $min];
            }
        }

        return $matrix;
    }

    /**
     * Tính khoảng cách đường bộ ước lượng kèm phạt bắc qua cầu sông Hàn (Cầu Rồng / Sông Hàn / Trần Thị Lý).
     */
    private function tinhKhoangCachThucTeQuaCau(float $lat1, float $lng1, float $lat2, float $lng2): array
    {
        $straight = $this->haversineKm($lat1, $lng1, $lat2, $lng2);
        if ($straight <= 0.05) {
            return [0.0, 0];
        }

        // Bờ Tây (< 108.226) vs Bờ Đông (> 108.230) trong nội đô sông Hàn (lat 15.98..16.10)
        $inUrbanRiver1 = ($lat1 >= 15.98 && $lat1 <= 16.10);
        $inUrbanRiver2 = ($lat2 >= 15.98 && $lat2 <= 16.10);
        $isWest1       = ($lng1 < 108.226);
        $isEast1       = ($lng1 > 108.230);
        $isWest2       = ($lng2 < 108.226);
        $isEast2       = ($lng2 > 108.230);

        $crossesHanRiver = $inUrbanRiver1 && $inUrbanRiver2 && (($isWest1 && $isEast2) || ($isEast1 && $isWest2));

        if ($crossesHanRiver) {
            $bridges = [
                [16.0725, 108.2260], // Cầu Sông Hàn
                [16.0611, 108.2280], // Cầu Rồng
                [16.0505, 108.2285], // Cầu Trần Thị Lý
            ];
            $bestViaBridge = PHP_FLOAT_MAX;
            foreach ($bridges as [$bLat, $bLng]) {
                $via = $this->haversineKm($lat1, $lng1, $bLat, $bLng) + $this->haversineKm($bLat, $bLng, $lat2, $lng2);
                if ($via < $bestViaBridge) {
                    $bestViaBridge = $via;
                }
            }
            $roadKm = round(($bestViaBridge * 1.24) + 0.6, 2);

            return [$roadKm, 3];
        }

        $detourFactor = $straight >= 12.0 ? 1.34 : 1.26;

        return [round($straight * $detourFactor, 2), 0];
    }

    private function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2))
            * sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(max(0.0, 1.0 - $a)));

        return $earthRadius * $c;
    }

    /**
     * Tuyển chọn danh sách 3–5 khách sạn gần tâm lộ trình & vừa ngân sách tổng chuyến đi.
     */
    private function chonVaGoiYKhachSan(
        array $allHotels,
        float $centerLat,
        float $centerLng,
        float $nganSach,
        int $soNgay,
        int $soDem,
        int $soPhong,
        int $tongNguoi,
        float $mandatoryTicketCost,
        array $userTags,
        ?string $explicitHotelId,
        ?string $mainSeason = null,
        bool $forceSelectedHotel = false
    ): array {
        if (empty($allHotels)) {
            return [
                'khach_san_chon'     => null,
                'goi_y_khach_san'    => [],
                'khach_san_gan_nhat' => [],
                'all_scored_hotels'  => [],
            ];
        }

        $minReserveForFoodAndMove = $soDem > 0
            ? min($nganSach * 0.45, ($soNgay * $tongNguoi * 130000) + ($soNgay * 20000))
            : 0.0;
        $maxAffordableHotelTotal  = max(0.0, $nganSach - $mandatoryTicketCost - $minReserveForFoodAndMove);
        $targetHotelTotal         = $soDem > 0
            ? min($maxAffordableHotelTotal, max(0.0, $nganSach - $mandatoryTicketCost) * 0.42)
            : 0.0;
        $hasMidTierCandidate      = false;
        if ($soDem > 0 && $targetHotelTotal > 0) {
            foreach ($allHotels as $hc) {
                $hCost = (float) $hc['gia_tham_khao'] * $soDem * $soPhong;
                if ($hCost >= 0.55 * $targetHotelTotal && $hCost <= $maxAffordableHotelTotal) {
                    $hasMidTierCandidate = true;
                    break;
                }
            }
        }
        $userTagLowers            = array_map(fn($t) => mb_strtolower($t), $userTags);

        $scoredHotels = [];
        foreach ($allHotels as $h) {
            [$distKm] = $this->tinhKhoangCachThucTeQuaCau($h['vi_do'], $h['kinh_do'], $centerLat, $centerLng);
            $giaPhong = (float) $h['gia_tham_khao'];
            $totalHotelCost = $giaPhong * $soDem * $soPhong;

            $distScore = max(0.0, 100.0 - ($distKm * 5.0));

            if ($soDem === 0) {
                $budgetScore = ($giaPhong <= 2500000) ? 92.0 : 78.0;
            } elseif ($totalHotelCost > $nganSach) {
                $budgetScore = max(5.0, 40.0 - (($totalHotelCost - $nganSach) / max(1.0, $nganSach)) * 40.0);
            } elseif ($totalHotelCost > $maxAffordableHotelTotal) {
                $budgetScore = 55.0;
            } elseif ($targetHotelTotal > 0.0 && $totalHotelCost < 0.55 * $targetHotelTotal) {
                $ratio = $totalHotelCost / max(1.0, $targetHotelTotal);
                $budgetScore = $hasMidTierCandidate
                    ? max(42.0, 58.0 + ($ratio * 38.0))
                    : 86.0;
            } elseif ($targetHotelTotal > 0.0 && $totalHotelCost <= $targetHotelTotal * 1.15) {
                $diffRatio = abs($totalHotelCost - $targetHotelTotal) / max(1.0, $targetHotelTotal);
                $budgetScore = max(86.0, 100.0 - ($diffRatio * 22.0));
            } else {
                $budgetScore = 84.0;
            }

            $tagScore = 70.0;
            if (!empty($userTagLowers) && !empty($h['tags'])) {
                $hTagLowers = array_map(fn($t) => mb_strtolower($t), $h['tags']);
                if (count(array_intersect($userTagLowers, $hTagLowers)) > 0) {
                    $tagScore = 95.0;
                }
            }

            $ratingScore  = ($h['avg_rating'] / 5.0) * 100.0;
            $seasonBonus  = 0.0;
            $hText        = mb_strtolower($h['ten_dia_diem'] . ' ' . $h['raw_tags'] . ' ' . implode(' ', $h['tags'] ?? []));
            if ($mainSeason === 'mua_he' && (str_contains($hText, 'biển') || str_contains($hText, 'mỹ khê') || str_contains($hText, 'beach') || str_contains($hText, 'resort') || str_contains($hText, 'an bàng') || str_contains($hText, 'non nước'))) {
                $seasonBonus = 8.0;
            } elseif ($mainSeason === 'mua_dong' && (str_contains($hText, 'trung tâm') || str_contains($hText, 'hải châu') || str_contains($hText, 'sông hàn') || str_contains($hText, 'spa') || str_contains($hText, 'hồ bơi') || str_contains($hText, 'trong nhà') || str_contains($hText, 'onsen') || str_contains($hText, 'boutique'))) {
                $seasonBonus = 8.0;
            }
            $hotelFitness = ($distScore * 0.35) + ($budgetScore * 0.40) + ($tagScore * 0.10) + ($ratingScore * 0.15) + $seasonBonus;

            $vuaNganSach = ($soDem === 0) || ($totalHotelCost <= $maxAffordableHotelTotal) || ($totalHotelCost <= $nganSach);
            $lyDo = $soDem === 0
                ? "Cách cụm tham quan ~" . round($distKm, 1) . "km, phù hợp nghỉ trưa & xuất phát trong ngày."
                : ("Cách cụm tham quan ~" . round($distKm, 1) . "km, dự toán {$soDem} đêm × {$soPhong} phòng = " . number_format($totalHotelCost, 0, '.', '.') . " đ"
                    . ($totalHotelCost <= $nganSach ? " (nằm trong ngân sách)." : " (cao hơn ngân sách tổng)."));

            $scoredHotels[] = [
                'ma_dia_diem'                   => $h['ma_dia_diem'],
                'ten_khach_san'                 => $h['ten_dia_diem'],
                'vi_do'                         => $h['vi_do'],
                'kinh_do'                       => $h['kinh_do'],
                'gia_phong'                     => $giaPhong,
                'gia_phong_format'              => number_format($giaPhong, 0, '.', '.') . ' đ',
                'so_dem'                        => $soDem,
                'so_phong'                      => $soPhong,
                'tong_chi_phi_luu_tru'          => $totalHotelCost,
                'tong_chi_phi_luu_tru_format'   => number_format($totalHotelCost, 0, '.', '.') . ' đ',
                'vua_ngan_sach'                 => $vuaNganSach,
                'hinh_anh'                      => $h['hinh_anh'],
                'mo_ta'                         => $h['mo_ta'] ?: 'Chỗ nghỉ dưỡng tiện nghi tại Đà Nẵng.',
                'dia_chi'                       => $h['dia_chi'] ?: 'Đà Nẵng',
                'link_dat_phong'                => $h['link_dat_phong'],
                'avg_rating'                    => $h['avg_rating'],
                'so_danh_gia'                   => $h['so_danh_gia'] ?: 20,
                'khoang_cach_km'                => round($distKm, 1),
                'fitness_score'                 => round($hotelFitness, 1),
                'ly_do_goi_y'                   => $lyDo,
            ];
        }

        usort($scoredHotels, fn($a, $b) => $b['fitness_score'] <=> $a['fitness_score']);

        $chosen = null;
        if ($explicitHotelId) {
            foreach ($scoredHotels as $sh) {
                if ($sh['ma_dia_diem'] === $explicitHotelId) {
                    $hotelFitsBudget = ($soDem === 0) || ($sh['tong_chi_phi_luu_tru'] <= max(0.0, $nganSach - $mandatoryTicketCost - $minReserveForFoodAndMove));
                    if ($forceSelectedHotel || $hotelFitsBudget) {
                        $chosen = $sh;
                    }
                    break;
                }
            }
        }

        if (!$chosen) {
            // Ưu tiên khách sạn vừa ngân sách tổng (có dư cho ăn uống & di chuyển)
            $affordable = array_values(array_filter(
                $scoredHotels,
                fn($h) => $soDem === 0 || ($h['tong_chi_phi_luu_tru'] <= $maxAffordableHotelTotal)
            ));
            if (empty($affordable) && $soDem > 0) {
                $affordable = array_values(array_filter(
                    $scoredHotels,
                    fn($h) => $h['tong_chi_phi_luu_tru'] <= ($nganSach - $mandatoryTicketCost)
                ));
            }
            if (!empty($affordable)) {
                usort($affordable, fn($a, $b) => $b['fitness_score'] <=> $a['fitness_score']);
                $chosen = $affordable[0];
            } else {
                // Nếu ngân sách quá thấp hơn cả phòng rẻ nhất trong DB -> chọn phòng rẻ nhất
                $byPrice = $scoredHotels;
                usort($byPrice, fn($a, $b) => $a['tong_chi_phi_luu_tru'] <=> $b['tong_chi_phi_luu_tru']);
                $chosen = $byPrice[0];
            }
        }

        $shortlist = $this->capNhatShortlistTheoKhachSanChon($scoredHotels, $chosen);

        return [
            'khach_san_chon'     => $chosen,
            'goi_y_khach_san'    => $shortlist['goi_y_khach_san'],
            'khach_san_gan_nhat' => $shortlist['khach_san_gan_nhat'],
            'all_scored_hotels'  => $scoredHotels,
        ];
    }

    /**
     * Tuyển chọn đúng 3–5 khách sạn tiêu biểu nhất (gần + vừa ngân sách + có khách sạn đang chọn).
     */
    private function capNhatShortlistTheoKhachSanChon(array $allScoredHotels, ?array $chosen): array
    {
        $limit = min(5, count($allScoredHotels));

        // Ưu tiên khách sạn vừa ngân sách hoặc gần nhất
        $byFit = $allScoredHotels;
        usort($byFit, function ($a, $b) {
            if ($a['vua_ngan_sach'] !== $b['vua_ngan_sach']) {
                return $b['vua_ngan_sach'] <=> $a['vua_ngan_sach'];
            }
            return $b['fitness_score'] <=> $a['fitness_score'];
        });

        $suggested = array_slice($byFit, 0, $limit);
        if ($chosen && !in_array($chosen['ma_dia_diem'], array_column($suggested, 'ma_dia_diem'), true)) {
            array_pop($suggested);
            array_unshift($suggested, $chosen);
        }

        $byDist = $allScoredHotels;
        usort($byDist, function ($a, $b) {
            if ($a['vua_ngan_sach'] !== $b['vua_ngan_sach']) {
                return $b['vua_ngan_sach'] <=> $a['vua_ngan_sach'];
            }
            return $a['khoang_cach_km'] <=> $b['khoang_cach_km'];
        });
        $nearby = array_slice($byDist, 0, $limit);
        if ($chosen && !in_array($chosen['ma_dia_diem'], array_column($nearby, 'ma_dia_diem'), true)) {
            array_pop($nearby);
            array_unshift($nearby, $chosen);
        }

        return [
            'goi_y_khach_san'    => array_values($suggested),
            'khach_san_gan_nhat' => array_values($nearby),
        ];
    }

    /**
     * Chấm điểm tĩnh P(C) (theo trọng số từng thẻ sở thích) và R(C) cho từng POI.
     */
    private function tinhDiemTinhPoi(array $pois, array $userTags, array $tagLookup, array $userTagWeights = []): array
    {
        $normalizedUserTags = [];
        $normalizedWeights  = [];
        foreach ($userTags as $ut) {
            $low    = mb_strtolower(trim($ut));
            $canon  = $tagLookup[$low] ?? $ut;
            $wPct   = (float) ($userTagWeights[$ut] ?? $userTagWeights[$canon] ?? 0.0);
            if (!isset($normalizedWeights[$canon])) {
                $normalizedUserTags[]     = $canon;
                $normalizedWeights[$canon] = 0.0;
            }
            $normalizedWeights[$canon] += $wPct;
        }
        $normalizedUserTags = array_values(array_unique(array_filter($normalizedUserTags)));
        $tagCount = count($normalizedUserTags);
        if ($tagCount > 0 && array_sum($normalizedWeights) <= 0.0) {
            $eq = 100.0 / $tagCount;
            foreach ($normalizedUserTags as $ut) {
                $normalizedWeights[$ut] = $eq;
            }
        }
        $totalTagWeightSum = max(1.0, array_sum($normalizedWeights));

        $scores = [];
        foreach ($pois as $id => $poi) {
            $poiTagLowers = array_map(fn($t) => mb_strtolower($t), $poi['tags']);
            $poiRawLower  = mb_strtolower(implode(' ', $poi['tags']) . ' ' . $poi['raw_tags'] . ' ' . $poi['ten_dia_diem'] . ' ' . $poi['ten_danh_muc']);
            $poiRawAscii  = Str::ascii($poiRawLower);

            $matchedTags        = [];
            $matchedWeightRatio = 0.0;

            if ($tagCount > 0) {
                foreach ($normalizedUserTags as $ut) {
                    $utLower = mb_strtolower($ut);
                    $hit     = in_array($utLower, $poiTagLowers, true);
                    if (!$hit) {
                        foreach (preg_split('/[&,]+/u', $utLower) as $part) {
                            $part = trim($part);
                            if (mb_strlen($part) >= 3 && (str_contains($poiRawLower, $part) || str_contains($poiRawAscii, Str::ascii($part)))) {
                                $hit = true;
                                break;
                            }
                        }
                    }
                    if ($hit) {
                        $matchedTags[]       = $ut;
                        $matchedWeightRatio += ($normalizedWeights[$ut] / $totalTagWeightSum);
                    }
                }

                if ($matchedWeightRatio > 0.0) {
                    $tagCoverageBonus = min(15.0, (count($matchedTags) / $tagCount) * 15.0);
                    $pScore = min(100.0, 28.0 + ($matchedWeightRatio * 62.0) + $tagCoverageBonus);
                } else {
                    $pScore = 15.0;
                }
            } else {
                $pScore = 60.0;
            }

            $ratingConfidence = min(1.0, ($poi['so_danh_gia'] + 5) / 15.0);
            $rScore = (($poi['avg_rating'] / 5.0) * 100.0) * (0.88 + 0.12 * $ratingConfidence);

            $scores[$id] = [
                'p'                    => round($pScore, 2),
                'r'                    => round(min(100.0, $rScore), 2),
                'matched_tags'         => $matchedTags,
                'matched_weight_ratio' => round($matchedWeightRatio, 4),
            ];
        }

        return $scores;
    }

    /**
     * Xây dựng bảng điểm thời tiết W(day, time_bucket, poi) theo từng ngày & khung giờ.
     * time_bucket: 'morning' (<11:30), 'midday' (11:30-15:00), 'afternoon' (15:00-18:00), 'evening' (>=18:00)
     */
    private function xayDungBangDiemThoiTiet(array $pois, array $weatherByDate): array
    {
        $table = [];
        foreach ($weatherByDate as $dateStr => $wInfo) {
            $hasForecast = !empty($wInfo['co_du_bao']);
            $code        = (int) ($wInfo['weather_code'] ?? 1);
            $rainProb    = (int) ($wInfo['precipitation_probability_max'] ?? 0);
            $precipSum   = (float) ($wInfo['precipitation_sum'] ?? 0.0);
            $tempMax     = (float) ($wInfo['temperature_2m_max'] ?? 29.0);
            $loai        = (string) ($wInfo['loai_thoi_tiet'] ?? 'khong_co_du_bao');

            $isRainy = $hasForecast && ($loai === 'mua' || $rainProb >= 45 || $code >= 51 || $precipSum >= 2.0);
            $isHot   = $hasForecast && !$isRainy && ($tempMax >= 34.0 || $loai === 'nang_gat');
            $isCloud = $hasForecast && !$isRainy && !$isHot && ($loai === 'may');

            foreach ($pois as $id => $poi) {
                if (!$hasForecast) {
                    $table[$dateStr][$id] = [
                        'morning'   => 50.0,
                        'midday'    => 50.0,
                        'afternoon' => 50.0,
                        'evening'   => 50.0,
                    ];
                    continue;
                }

                if ($isRainy) {
                    $score = $poi['is_indoor'] ? 96.0 : ($poi['is_beach_or_trek'] ? 15.0 : 45.0);
                    $table[$dateStr][$id] = [
                        'morning'   => $score,
                        'midday'    => $score,
                        'afternoon' => $score,
                        'evening'   => $poi['is_indoor'] ? 96.0 : ($poi['is_nightlife'] ? 55.0 : $score),
                    ];
                } elseif ($isHot) {
                    $table[$dateStr][$id] = [
                        'morning'   => $poi['is_beach_or_trek'] ? 92.0 : ($poi['is_indoor'] ? 75.0 : 86.0),
                        'midday'    => $poi['is_indoor'] ? 95.0 : ($poi['is_beach_or_trek'] ? 18.0 : 40.0),
                        'afternoon' => $poi['is_beach_or_trek'] ? 90.0 : ($poi['is_indoor'] ? 78.0 : 85.0),
                        'evening'   => $poi['is_indoor'] ? 82.0 : 92.0,
                    ];
                } elseif ($isCloud) {
                    $table[$dateStr][$id] = [
                        'morning'   => 86.0,
                        'midday'    => 85.0,
                        'afternoon' => 86.0,
                        'evening'   => 85.0,
                    ];
                } else {
                    // Nắng đẹp dễ chịu
                    $outdoorScore = ($poi['is_beach_or_trek'] || $poi['is_outdoor']) ? 96.0 : 72.0;
                    $table[$dateStr][$id] = [
                        'morning'   => $outdoorScore,
                        'midday'    => $poi['is_indoor'] ? 82.0 : 88.0,
                        'afternoon' => $outdoorScore,
                        'evening'   => $poi['is_nightlife'] ? 94.0 : 84.0,
                    ];
                }
            }
        }

        return $table;
    }

    /**
     * Phân tích 4 mùa du lịch miền Trung theo từng ngày chuyến đi & tính bộ trọng số 6 tiêu chí
     * (chuyển 55% phần trọng số Thời tiết khi thiếu dự báo 16 ngày sang Mùa du lịch và 45% sang 4 tiêu chí còn lại).
     */
    private function phanTichMuaDuLich(
        Carbon $startDt,
        Carbon $endDt,
        int $soNgay,
        array $configuredWeightsPct,
        array $weatherAnalysis,
        float $wMuaCfgInput = 15.0
    ): array {
        $dayDetailsMap = [];
        $seasonCounts  = ['mua_xuan' => 0, 'mua_he' => 0, 'mua_thu' => 0, 'mua_dong' => 0];
        $firstSeason   = 'mua_he';

        $cursor = $startDt->copy();
        $dayIdx = 0;
        while ($cursor->lte($endDt)) {
            $dStr  = $cursor->format('Y-m-d');
            $month = (int) $cursor->month;
            $sCode = match (true) {
                $month >= 1 && $month <= 3   => 'mua_xuan',
                $month >= 4 && $month <= 8   => 'mua_he',
                $month >= 9 && $month <= 10  => 'mua_thu',
                default                      => 'mua_dong',
            };
            if ($dayIdx === 0) {
                $firstSeason = $sCode;
            }
            $seasonCounts[$sCode]++;
            $meta = self::SEASON_METADATA[$sCode];

            $dayDetailsMap[$dStr] = [
                'ngay'            => $dStr,
                'thang'           => $month,
                'ma_mua'          => $sCode,
                'ten_mua'         => $meta['ten_mua'],
                'emoji'           => $meta['emoji'],
                'dai_nhiet_do_tb' => $meta['dai_nhiet_do_tb'],
            ];
            $cursor->addDay();
            $dayIdx++;
        }

        $mainSeason = $firstSeason;
        $maxCount   = -1;
        foreach ($seasonCounts as $code => $cnt) {
            if ($cnt > $maxCount) {
                $maxCount   = $cnt;
                $mainSeason = $code;
            }
        }
        $mainMeta = self::SEASON_METADATA[$mainSeason];

        // Chuẩn hóa bộ trọng số 6 tiêu chí về tổng = 100%
        $raw6 = [
            'so_thich'    => max(0.0, (float) ($configuredWeightsPct['so_thich'] ?? 35.0)),
            'khoang_cach' => max(0.0, (float) ($configuredWeightsPct['khoang_cach'] ?? 25.0)),
            'thoi_tiet'   => max(0.0, (float) ($configuredWeightsPct['thoi_tiet'] ?? 15.0)),
            'mua_du_lich' => max(0.0, $wMuaCfgInput),
            'chi_phi'     => max(0.0, (float) ($configuredWeightsPct['chi_phi'] ?? 15.0)),
            'danh_gia'    => max(0.0, (float) ($configuredWeightsPct['danh_gia'] ?? 10.0)),
        ];
        $sum6 = array_sum($raw6);
        if ($sum6 <= 0.0) {
            $raw6 = ['so_thich' => 30.0, 'khoang_cach' => 22.0, 'thoi_tiet' => 13.0, 'mua_du_lich' => 13.0, 'chi_phi' => 13.0, 'danh_gia' => 9.0];
            $sum6 = 100.0;
        }
        $cfg6 = [];
        foreach ($raw6 as $k => $v) {
            $cfg6[$k] = ($v / $sum6) * 100.0;
        }

        $coverageRatio = $soNgay > 0
            ? min(1.0, max(0.0, ((int) ($weatherAnalysis['so_ngay_co_du_bao'] ?? 0)) / $soNgay))
            : 0.0;
        $wWeatherCfg6  = $cfg6['thoi_tiet'];
        $wWeatherEff6  = $wWeatherCfg6 * $coverageRatio;
        $subtracted    = $wWeatherCfg6 - $wWeatherEff6;

        $other4Keys = ['so_thich', 'khoang_cach', 'chi_phi', 'danh_gia'];
        $other4Sum  = array_sum(array_map(fn($k) => $cfg6[$k], $other4Keys));

        $eff6 = [
            'thoi_tiet'   => $wWeatherEff6,
            'mua_du_lich' => $cfg6['mua_du_lich'] + ($subtracted * 0.55),
        ];
        foreach ($other4Keys as $k) {
            $share     = $other4Sum > 0.0 ? ($cfg6[$k] / $other4Sum) : 0.25;
            $eff6[$k]  = $cfg6[$k] + ($subtracted * 0.45 * $share);
        }

        $eff6Ratios = [];
        $eff6Disp   = [];
        foreach (['so_thich', 'khoang_cach', 'thoi_tiet', 'mua_du_lich', 'chi_phi', 'danh_gia'] as $k) {
            $eff6Ratios[$k] = $eff6[$k] / 100.0;
            $eff6Disp[$k]   = round($eff6[$k], 2);
        }
        $diff6 = round(100.0 - array_sum($eff6Disp), 2);
        if (abs($diff6) > 0.001) {
            $eff6Disp['so_thich'] = round($eff6Disp['so_thich'] + $diff6, 2);
        }

        return [
            'ma_mua_chinh'               => $mainSeason,
            'ten_mua_chinh'              => $mainMeta['ten_mua'],
            'emoji_mua'                  => $mainMeta['emoji'],
            'thang_ap_dung'              => $mainMeta['thang_ap_dung'],
            'dai_nhiet_do_tb'            => $mainMeta['dai_nhiet_do_tb'],
            'dac_trung_mua'              => $mainMeta['dac_trung_mua'],
            'di_dau_hop_nhat'            => $mainMeta['di_dau_hop_nhat'],
            'nen_han_che'                => $mainMeta['nen_han_che'],
            'loi_khuyen_mua'             => $mainMeta['loi_khuyen_mua'],
            'trong_so_mua_cau_hinh_pct'  => round($cfg6['mua_du_lich'], 2),
            'trong_so_mua_hieu_dung_pct' => $eff6Disp['mua_du_lich'],
            'trong_so_6_tieu_chi'        => $eff6Disp,
            'trong_so_6_tieu_chi_ty_le'  => $eff6Ratios,
            'chi_tiet_tung_ngay_map'     => $dayDetailsMap,
            'chi_tiet_tung_ngay'         => array_values($dayDetailsMap),
        ];
    }

    /**
     * Xây dựng bảng điểm thích ứng theo mùa S(day, slot_bucket, poi).
     */
    private function xayDungBangDiemMua(array $pois, array $seasonByDate): array
    {
        $table = [];
        foreach ($seasonByDate as $dateStr => $sInfo) {
            $season = $sInfo['ma_mua'];
            $month  = (int) ($sInfo['thang'] ?? 6);

            foreach ($pois as $id => $poi) {
                $cat      = $poi['ma_danh_muc'];
                $text     = mb_strtolower($poi['ten_dia_diem'] . ' ' . $poi['raw_tags'] . ' ' . implode(' ', $poi['tags'] ?? []));
                $isOnsen  = in_array($id, ['POI08', 'POI27'], true) || str_contains($text, 'onsen') || str_contains($text, 'khoáng nóng');
                $isBaNa   = ($id === 'POI01') || str_contains($text, 'bà nà');
                $isBeach  = ($cat === 'DM06') || str_contains($text, 'bãi biển') || str_contains($text, 'bãi tắm') || str_contains($text, 'cù lao chàm');
                $isEcoWat = ($cat === 'DM05') || str_contains($text, 'suối') || str_contains($text, 'thác') || str_contains($text, 'rừng dừa') || str_contains($text, 'đông giang') || str_contains($text, 'bạch mã');
                $isMuseum = ($cat === 'DM10') || in_array($id, ['POI41', 'POI28'], true) || str_contains($text, 'bảo tàng');
                $isNight  = ($cat === 'DM08') || in_array($id, ['POI78', 'POI04'], true);

                if ($season === 'mua_xuan') {
                    if ($cat === 'DM07' || $cat === 'DM02' || $isBaNa || $isOnsen || $id === 'POI13' || $cat === 'DM01') {
                        $sc = ($isOnsen || $cat === 'DM07' || $cat === 'DM02') ? 95.0 : 92.0;
                        $table[$dateStr][$id] = ['morning' => $sc, 'midday' => $sc - 2.0, 'afternoon' => $sc, 'evening' => $cat === 'DM01' || $cat === 'DM02' ? 92.0 : 84.0];
                    } elseif ($isBeach) {
                        $table[$dateStr][$id] = ['morning' => 46.0, 'midday' => 56.0, 'afternoon' => 54.0, 'evening' => 48.0];
                    } else {
                        $sc = ($poi['is_indoor'] || $cat === 'DM04') ? 86.0 : 80.0;
                        $table[$dateStr][$id] = ['morning' => $sc, 'midday' => $sc, 'afternoon' => $sc, 'evening' => $isNight ? 90.0 : $sc];
                    }
                } elseif ($season === 'mua_he') {
                    if ($isBeach) {
                        $table[$dateStr][$id] = ['morning' => 98.0, 'midday' => 44.0, 'afternoon' => 99.0, 'evening' => 82.0];
                    } elseif ($isEcoWat && !$isOnsen) {
                        $table[$dateStr][$id] = ['morning' => 95.0, 'midday' => 84.0, 'afternoon' => 95.0, 'evening' => 76.0];
                    } elseif ($isBaNa) {
                        $table[$dateStr][$id] = ['morning' => 94.0, 'midday' => 90.0, 'afternoon' => 94.0, 'evening' => 85.0];
                    } elseif ($isNight) {
                        $table[$dateStr][$id] = ['morning' => 70.0, 'midday' => 68.0, 'afternoon' => 78.0, 'evening' => 96.0];
                    } elseif ($poi['is_outdoor'] && !$poi['is_indoor']) {
                        $table[$dateStr][$id] = ['morning' => 86.0, 'midday' => 48.0, 'afternoon' => 88.0, 'evening' => 86.0];
                    } else {
                        $table[$dateStr][$id] = ['morning' => 80.0, 'midday' => 90.0, 'afternoon' => 80.0, 'evening' => 86.0];
                    }
                } elseif ($season === 'mua_thu') {
                    if ($cat === 'DM02' || $isMuseum) {
                        $table[$dateStr][$id] = ['morning' => 95.0, 'midday' => 94.0, 'afternoon' => 95.0, 'evening' => $cat === 'DM02' ? 94.0 : 82.0];
                    } elseif ($cat === 'DM01' || $cat === 'DM03' || $cat === 'DM07' || !empty($poi['is_cafe_snack'])) {
                        $table[$dateStr][$id] = ['morning' => 91.0, 'midday' => 90.0, 'afternoon' => 92.0, 'evening' => 90.0];
                    } elseif ($id === 'POI152' || $cat === 'DM06') {
                        $sc = ($month === 10) ? 48.0 : 58.0;
                        $table[$dateStr][$id] = ['morning' => $sc + 4.0, 'midday' => $sc, 'afternoon' => $sc, 'evening' => 46.0];
                    } else {
                        $sc = $poi['is_dining'] ? 88.0 : 82.0;
                        $table[$dateStr][$id] = ['morning' => $sc, 'midday' => $sc, 'afternoon' => $sc, 'evening' => $isNight ? 90.0 : $sc];
                    }
                } else {
                    // Mùa Đông (Tháng 11-12): ưu tiên mạnh Onsen/nước ấm, bảo tàng, nhà cổ/chợ/nhà thờ trong nhà; phạt nặng biển & suối thác lạnh
                    if ($isOnsen) {
                        $table[$dateStr][$id] = ['morning' => 98.0, 'midday' => 98.0, 'afternoon' => 98.0, 'evening' => 90.0];
                    } elseif ($isMuseum) {
                        $table[$dateStr][$id] = ['morning' => 96.0, 'midday' => 96.0, 'afternoon' => 96.0, 'evening' => 84.0];
                    } elseif ($poi['is_dining']) {
                        $table[$dateStr][$id] = ['morning' => 94.0, 'midday' => 94.0, 'afternoon' => 92.0, 'evening' => 95.0];
                    } elseif ($poi['is_indoor']) {
                        $table[$dateStr][$id] = ['morning' => 92.0, 'midday' => 92.0, 'afternoon' => 92.0, 'evening' => 90.0];
                    } elseif ($isBeach) {
                        $table[$dateStr][$id] = ['morning' => 20.0, 'midday' => 22.0, 'afternoon' => 18.0, 'evening' => 18.0];
                    } elseif ($poi['is_beach_or_trek'] || $isEcoWat) {
                        $table[$dateStr][$id] = ['morning' => 26.0, 'midday' => 28.0, 'afternoon' => 24.0, 'evening' => 22.0];
                    } elseif ($cat === 'DM02' || $cat === 'DM07') {
                        // Di sản kiến trúc / chùa gần trung tâm còn chấp nhận được nếu trời tạnh ráo
                        $table[$dateStr][$id] = ['morning' => 76.0, 'midday' => 74.0, 'afternoon' => 74.0, 'evening' => 78.0];
                    } else {
                        $table[$dateStr][$id] = ['morning' => 54.0, 'midday' => 56.0, 'afternoon' => 52.0, 'evening' => $isNight ? 70.0 : 48.0];
                    }
                }
            }
        }

        return $table;
    }

    /**
     * Lọc pool ứng viên chất lượng cao (ưu tiên điểm tham quan ban ngày đa dạng, không bị ngập nhà hàng/bar đêm).
     */
    private function taoTapUngVienGa(
        array $pois,
        array $staticScores,
        array $seasonScoreTable,
        string $mainSeason,
        array $mandatoryIds,
        array $dragonInfo,
        int $soNgay,
        float $budgetPerPersonDay = 1000000.0,
        float $latCenter = self::CENTER_LAT,
        float $lngCenter = self::CENTER_LNG,
        string $transportMode = 'xe_may'
    ): array {
        $poolIds = $mandatoryIds;
        if ($dragonInfo['has_weekend'] && isset($pois[self::DRAGON_BRIDGE_ID])) {
            $poolIds[] = self::DRAGON_BRIDGE_ID;
        }
        $poolSet = array_flip($poolIds);

        $freeBonus = ($budgetPerPersonDay < 700000.0) ? 7.0 : 0.0;
        $maxOptionalRadiusKm = ($transportMode === 'o_to' && $budgetPerPersonDay < 1500000.0)
            ? 42.0
            : ($transportMode === 'di_bo' ? 12.0 : 60.0);

        $firstDaySeasons = !empty($seasonScoreTable) ? reset($seasonScoreTable) : [];

        $scoredList = [];
        foreach ($pois as $id => $poi) {
            if (isset($poolSet[$id])) {
                continue;
            }
            // Không nhét quán ăn chính vào candidatePool vì chonQuanAnTheoBua() đã quét toàn bộ $pois
            if ($poi['is_dining'] && empty($poi['is_cafe_snack'])) {
                continue;
            }
            $distFromCenter = $this->haversineKm($latCenter, $lngCenter, $poi['vi_do'], $poi['kinh_do']);
            if ($distFromCenter > $maxOptionalRadiusKm) {
                continue;
            }
            $distPenalty = 0.0;
            if ($distFromCenter > 35.0) {
                $distPenalty = 10.0 + (($distFromCenter - 35.0) * 1.15);
            } elseif ($distFromCenter > 15.0) {
                $distPenalty = ($distFromCenter - 15.0) * 0.50;
            }
            if ($transportMode === 'o_to' && $distFromCenter > 20.0) {
                $distPenalty += ($distFromCenter - 20.0) * 0.45;
            }

            $sSlot = $firstDaySeasons[$id] ?? ['morning' => 75.0, 'afternoon' => 75.0, 'evening' => 75.0];
            $sAvg  = ($sSlot['morning'] + $sSlot['afternoon'] + $sSlot['evening']) / 3.0;

            $seasonPenalty = 0.0;
            if ($mainSeason === 'mua_dong' && ($poi['ma_danh_muc'] === 'DM06' || $poi['is_beach_or_trek']) && !$poi['is_indoor']) {
                $seasonPenalty = 24.0;
            }

            $base = ($staticScores[$id]['p'] * 0.56)
                + ($sAvg * 0.24)
                + ($staticScores[$id]['r'] * 0.20)
                + ($poi['gia_tham_khao'] <= 0 ? $freeBonus : 0.0)
                - $distPenalty
                - $seasonPenalty;
            $scoredList[] = ['id' => $id, 'score' => $base, 'poi' => $poi];
        }
        usort($scoredList, fn($a, $b) => $b['score'] <=> $a['score']);

        $targetSize         = min(count($pois), max(30, $soNgay * 11));
        $minDaytimeNeed     = max(14, $soNgay * 5);
        $minDaytimeFreeNeed = max(6, $soNgay * 2);
        $maxNightOnlyCap    = max(5, $soNgay * 2);

        $daytimeCount     = 0;
        $daytimeFreeCount = 0;
        $nightOnlyCount   = 0;

        $isDaytimeSightseeing = static fn(array $p): bool => empty($p['is_dining']) && ((int) $p['open_min'] <= 540);
        $isNightOnly          = static fn(array $p): bool => ((int) $p['open_min'] >= 900);

        foreach ($poolIds as $pid) {
            if (isset($pois[$pid])) {
                if ($isDaytimeSightseeing($pois[$pid])) {
                    $daytimeCount++;
                    if ($pois[$pid]['gia_tham_khao'] <= 50000) {
                        $daytimeFreeCount++;
                    }
                }
                if ($isNightOnly($pois[$pid])) {
                    $nightOnlyCount++;
                }
            }
        }

        // Lượt 1: Bảo đảm tối thiểu điểm tham quan ban ngày giá rẻ/miễn phí & đa dạng ban ngày
        foreach ($scoredList as $entry) {
            if ($daytimeFreeCount >= $minDaytimeFreeNeed && $daytimeCount >= $minDaytimeNeed) {
                break;
            }
            $id  = $entry['id'];
            $poi = $entry['poi'];
            if (isset($poolSet[$id]) || !$isDaytimeSightseeing($poi)) {
                continue;
            }
            if ($daytimeFreeCount < $minDaytimeFreeNeed && $poi['gia_tham_khao'] > 50000) {
                continue;
            }
            $poolIds[]    = $id;
            $poolSet[$id] = true;
            $daytimeCount++;
            if ($poi['gia_tham_khao'] <= 50000) {
                $daytimeFreeCount++;
            }
        }
        foreach ($scoredList as $entry) {
            if ($daytimeCount >= $minDaytimeNeed) {
                break;
            }
            $id  = $entry['id'];
            $poi = $entry['poi'];
            if (isset($poolSet[$id]) || !$isDaytimeSightseeing($poi)) {
                continue;
            }
            $poolIds[]    = $id;
            $poolSet[$id] = true;
            $daytimeCount++;
            if ($poi['gia_tham_khao'] <= 50000) {
                $daytimeFreeCount++;
            }
        }

        // Lượt 2: Bổ sung top ứng viên còn lại tới $targetSize (khống chế số điểm mở >= 15:00)
        foreach ($scoredList as $entry) {
            if (count($poolIds) >= $targetSize) {
                break;
            }
            $id  = $entry['id'];
            $poi = $entry['poi'];
            if (isset($poolSet[$id])) {
                continue;
            }
            if ($isNightOnly($poi) && $nightOnlyCount >= $maxNightOnlyCap) {
                continue;
            }
            $poolIds[]    = $id;
            $poolSet[$id] = true;
            if ($isNightOnly($poi)) {
                $nightOnlyCount++;
            }
        }

        return array_values($poolIds);
    }

    /**
     * Vòng lặp Giải thuật Di truyền thực thụ:
     * Khởi tạo quần thể -> Đánh giá Fitness -> Chọn lọc (Tournament/Roulette/Rank) -> Lai ghép OX1 -> Đột biến Swap/Insert/2-Opt -> Elitism.
     */
    private function chayGiaiThuatDiTruyen(array $candidatePool, array $gaParams, array $context): array
    {
        $popSize       = $gaParams['quan_the'];
        $maxGens       = $gaParams['the_he'];
        $crossoverRate = $gaParams['ti_le_lai_ghep'];
        $mutationRate  = $gaParams['ti_le_dot_bien'];
        $strategy      = $gaParams['chien_luoc'];
        $elitism       = $gaParams['bao_toan_tot_nhat'];

        $mandatoryIds  = $context['mandatory_ids'];
        $mandatorySet  = array_flip($mandatoryIds);
        $optionalPool  = array_values(array_filter($candidatePool, fn($id) => !isset($mandatorySet[$id])));
        $poolLen       = count($candidatePool);

        if ($poolLen === 0) {
            $emptySol = $this->decodeChromosome([], $context, false);
            return [
                'best_solution'       => $emptySol,
                'best_chromosome'     => [],
                'initial_fitness'     => $emptySol['fitness'],
                'best_fitness'        => $emptySol['fitness'],
                'initial_distance_km' => $emptySol['tong_quang_duong_km'],
                'generations_run'     => 1,
                'convergence_history' => [$emptySol['fitness']],
            ];
        }

        // Seed tái lập chuẩn hóa kiểu dữ liệu để Admin & Client cho ra kết quả giống nhau 100%
        $seedVal = crc32(json_encode([
            array_values($context['day_dates']),
            (int) round((float) $context['ngan_sach']),
            (int) $context['nguoi_lon'],
            (int) $context['tre_em'],
            (string) $context['nhip_do'],
            (string) $context['transport_mode'],
            array_values($mandatoryIds),
            array_values($context['user_tags'] ?? []),
            (string) ($context['explicit_hotel_id'] ?? ''),
            array_map(fn($v) => round((float) $v, 4), $context['effective_weights']),
            (int) $gaParams['quan_the'],
            (int) $gaParams['the_he'],
        ]));
        mt_srand($seedVal);

        // 1. Khởi tạo quần thể (Heuristic seeds + hoán vị ngẫu nhiên)
        $population = [];
        $heuristics = $this->taoCaTheKhoiTaoThongMinh($candidatePool, $optionalPool, $mandatoryIds, $context);
        foreach ($heuristics as $hChrom) {
            if (count($population) < $popSize) {
                $population[] = $hChrom;
            }
        }
        while (count($population) < $popSize) {
            $optShuffled = $optionalPool;
            $this->shuffleArray($optShuffled);
            $population[] = array_merge($mandatoryIds, $optShuffled);
        }

        $evalCache = [];
        $evaluate = function (array $chrom) use (&$evalCache, $context): array {
            $key = implode(',', $chrom);
            if (!isset($evalCache[$key])) {
                if (count($evalCache) > 800) {
                    $evalCache = array_slice($evalCache, -300, null, true);
                }
                $sol = $this->decodeChromosome($chrom, $context, true);
                $evalCache[$key] = [
                    'fitness' => $sol['fitness'],
                    'km'      => $sol['tong_quang_duong_km'],
                ];
            }
            return $evalCache[$key];
        };

        $evaluatedPop = [];
        foreach ($population as $chrom) {
            $ev = $evaluate($chrom);
            $evaluatedPop[] = ['chrom' => $chrom, 'fitness' => $ev['fitness'], 'km' => $ev['km']];
        }
        usort($evaluatedPop, fn($a, $b) => $b['fitness'] <=> $a['fitness']);

        $initialFitness    = $evaluatedPop[0]['fitness'];
        $initialDistanceKm = $evaluatedPop[0]['km'];
        $bestIndividual    = $evaluatedPop[0];
        $history           = [$bestIndividual['fitness']];

        $stagnantCount = 0;
        $gensRun       = 0;
        $loopStart     = microtime(true);

        // 2. Tiến hóa qua các thế hệ
        for ($gen = 1; $gen <= $maxGens; $gen++) {
            $gensRun = $gen;
            $nextPop = [];

            // Bảo toàn cá thể ưu tú (Elitism: giữ top 2)
            if ($elitism) {
                $nextPop[] = $evaluatedPop[0]['chrom'];
                if (isset($evaluatedPop[1])) {
                    $nextPop[] = $evaluatedPop[1]['chrom'];
                }
            }

            while (count($nextPop) < $popSize) {
                $parentA = $this->chonLocCaThe($evaluatedPop, $strategy);
                $parentB = $this->chonLocCaThe($evaluatedPop, $strategy);

                if ((mt_rand(0, 1000) / 1000.0) <= $crossoverRate && $poolLen >= 4) {
                    $child = $this->laiGhepOX1($parentA, $parentB, $mandatoryIds);
                } else {
                    $child = $parentA;
                }

                if ((mt_rand(0, 1000) / 1000.0) <= $mutationRate && count($child) >= 3) {
                    $child = $this->dotBienCaThe($child, count($mandatoryIds));
                }

                $nextPop[] = $child;
            }

            $evaluatedPop = [];
            foreach ($nextPop as $chrom) {
                $ev = $evaluate($chrom);
                $evaluatedPop[] = ['chrom' => $chrom, 'fitness' => $ev['fitness'], 'km' => $ev['km']];
            }
            usort($evaluatedPop, fn($a, $b) => $b['fitness'] <=> $a['fitness']);

            if ($evaluatedPop[0]['fitness'] > $bestIndividual['fitness'] + 0.001) {
                $bestIndividual = $evaluatedPop[0];
                $stagnantCount  = 0;
            } else {
                $stagnantCount++;
            }

            if ($gen === 1 || $gen % 10 === 0 || $gen === $maxGens) {
                $history[] = $bestIndividual['fitness'];
            }

            // Dừng sớm khi đã hội tụ hoặc chạm ngưỡng thời gian thực thi (đảm bảo API luôn < 1s)
            if ($gen >= 35 && $stagnantCount >= 22) {
                break;
            }
            if ((microtime(true) - $loopStart) > 0.65 && $gen >= 20) {
                break;
            }
        }

        mt_srand();

        $bestSolution = $this->decodeChromosome($bestIndividual['chrom'], $context, false);

        return [
            'best_solution'       => $bestSolution,
            'best_chromosome'     => $bestIndividual['chrom'],
            'initial_fitness'     => round($initialFitness, 1),
            'best_fitness'        => round($bestSolution['fitness'], 1),
            'initial_distance_km' => round($initialDistanceKm, 1),
            'generations_run'     => $gensRun,
            'convergence_history' => $history,
        ];
    }

    private function taoCaTheKhoiTaoThongMinh(
        array $candidatePool,
        array $optionalPool,
        array $mandatoryIds,
        array $context
    ): array {
        $pois         = $context['pois'];
        $staticScores = $context['static_scores'];
        $distMatrix   = $context['dist_matrix'];
        $anchorId     = $context['anchor_hotel']['ma_dia_diem'] ?? null;

        // Heuristic 1: Sắp theo điểm P + R giảm dần
        $byFit = $optionalPool;
        usort($byFit, fn($a, $b) => ($staticScores[$b]['p'] + $staticScores[$b]['r']) <=> ($staticScores[$a]['p'] + $staticScores[$a]['r']));

        // Heuristic 2: Nearest-neighbor cluster quanh khách sạn neo
        $byDist = $optionalPool;
        usort($byDist, function ($a, $b) use ($anchorId, $distMatrix, $pois) {
            $dA = $anchorId && isset($distMatrix[$anchorId][$a])
                ? $distMatrix[$anchorId][$a]['km']
                : $this->haversineKm($pois[$a]['vi_do'], $pois[$a]['kinh_do'], self::CENTER_LAT, self::CENTER_LNG);
            $dB = $anchorId && isset($distMatrix[$anchorId][$b])
                ? $distMatrix[$anchorId][$b]['km']
                : $this->haversineKm($pois[$b]['vi_do'], $pois[$b]['kinh_do'], self::CENTER_LAT, self::CENTER_LNG);
            return $dA <=> $dB;
        });

        // Heuristic 3: Tiết kiệm ngân sách (giá rẻ + rating cao)
        $byCheap = $optionalPool;
        usort($byCheap, function ($a, $b) use ($pois, $staticScores) {
            if ($pois[$a]['gia_tham_khao'] !== $pois[$b]['gia_tham_khao']) {
                return $pois[$a]['gia_tham_khao'] <=> $pois[$b]['gia_tham_khao'];
            }
            return $staticScores[$b]['r'] <=> $staticScores[$a]['r'];
        });

        return [
            array_merge($mandatoryIds, $byFit),
            array_merge($mandatoryIds, $byDist),
            array_merge($mandatoryIds, $byCheap),
        ];
    }

    /**
     * Chọn lọc cá thể theo 3 chiến lược: Tournament, Roulette Wheel, Rank-based.
     */
    private function chonLocCaThe(array $evaluatedPop, string $strategy): array
    {
        $n = count($evaluatedPop);
        if ($n === 1) {
            return $evaluatedPop[0]['chrom'];
        }

        $strategyLower = mb_strtolower($strategy);

        if (str_contains($strategyLower, 'roulette')) {
            $minFit = $evaluatedPop[$n - 1]['fitness'];
            $shift  = $minFit < 0 ? abs($minFit) + 1.0 : 1.0;
            $total  = 0.0;
            foreach ($evaluatedPop as $ind) {
                $total += ($ind['fitness'] + $shift);
            }
            $pick = (mt_rand(0, 1000000) / 1000000.0) * $total;
            $acc  = 0.0;
            foreach ($evaluatedPop as $ind) {
                $acc += ($ind['fitness'] + $shift);
                if ($acc >= $pick) {
                    return $ind['chrom'];
                }
            }
            return $evaluatedPop[0]['chrom'];
        }

        if (str_contains($strategyLower, 'rank')) {
            // evaluatedPop đã sort giảm dần -> hạng 0 có trọng số n, hạng n-1 có trọng số 1
            $totalRank = ($n * ($n + 1)) / 2;
            $pick      = mt_rand(1, (int) $totalRank);
            $acc       = 0;
            for ($i = 0; $i < $n; $i++) {
                $acc += ($n - $i);
                if ($acc >= $pick) {
                    return $evaluatedPop[$i]['chrom'];
                }
            }
            return $evaluatedPop[0]['chrom'];
        }

        // Default: Tournament Selection (k = 3)
        $k    = min(3, $n);
        $best = null;
        for ($i = 0; $i < $k; $i++) {
            $cand = $evaluatedPop[mt_rand(0, $n - 1)];
            if ($best === null || $cand['fitness'] > $best['fitness']) {
                $best = $cand;
            }
        }
        return $best['chrom'];
    }

    /**
     * Order Crossover (OX1) giữ nguyên thứ tự ưu tiên các POI bắt buộc ở đầu hoặc toàn bộ hoán vị hợp lệ.
     */
    private function laiGhepOX1(array $parentA, array $parentB, array $mandatoryIds): array
    {
        $len = count($parentA);
        if ($len < 4) {
            return $parentA;
        }

        $c1 = mt_rand(0, $len - 2);
        $c2 = mt_rand($c1 + 1, $len - 1);

        $child     = array_fill(0, $len, null);
        $usedGenes = [];

        for ($i = $c1; $i <= $c2; $i++) {
            $gene         = $parentA[$i];
            $child[$i]    = $gene;
            $usedGenes[$gene] = true;
        }

        $bPos = 0;
        for ($i = 0; $i < $len; $i++) {
            if ($child[$i] !== null) {
                continue;
            }
            while ($bPos < $len && isset($usedGenes[$parentB[$bPos]])) {
                $bPos++;
            }
            if ($bPos < $len) {
                $child[$i]             = $parentB[$bPos];
                $usedGenes[$parentB[$bPos]] = true;
                $bPos++;
            }
        }

        // Bảo toàn mandatory IDs lên vùng ưu tiên nếu bị đẩy xuống quá sâu để mọi điểm người dùng chọn luôn xếp trước
        if (!empty($mandatoryIds)) {
            $mSet     = array_flip($mandatoryIds);
            $front    = [];
            $tail     = [];
            foreach ($child as $g) {
                if (isset($mSet[$g])) {
                    $front[] = $g;
                } else {
                    $tail[] = $g;
                }
            }
            return array_merge($front, $tail);
        }

        return $child;
    }

    /**
     * Đột biến Swap / Insert / 2-Opt Segment Reversal.
     */
    private function dotBienCaThe(array $chrom, int $mandatoryCount): array
    {
        $len   = count($chrom);
        $start = ($mandatoryCount > 0 && $len - $mandatoryCount >= 3) ? $mandatoryCount : 0;
        if ($len - $start < 2) {
            return $chrom;
        }

        $op = mt_rand(1, 3);
        $i  = mt_rand($start, $len - 1);
        $j  = mt_rand($start, $len - 1);
        if ($i === $j) {
            $j = ($i + 1 < $len) ? ($i + 1) : ($i - 1);
        }

        if ($op === 1) {
            // Swap
            [$chrom[$i], $chrom[$j]] = [$chrom[$j], $chrom[$i]];
        } elseif ($op === 2) {
            // Insert
            $gene = $chrom[$i];
            array_splice($chrom, $i, 1);
            array_splice($chrom, $j, 0, [$gene]);
        } else {
            // 2-Opt reversal
            $lo = min($i, $j);
            $hi = max($i, $j);
            $seg = array_reverse(array_slice($chrom, $lo, $hi - $lo + 1));
            array_splice($chrom, $lo, $hi - $lo + 1, $seg);
        }

        return $chrom;
    }

    private function shuffleArray(array &$arr): void
    {
        $n = count($arr);
        for ($i = $n - 1; $i > 0; $i--) {
            $j = mt_rand(0, $i);
            [$arr[$i], $arr[$j]] = [$arr[$j], $arr[$i]];
        }
    }

    /**
     * Giải mã một nhiễm sắc thể (thứ tự POI) thành lịch trình đầy đủ từng ngày theo Time-Window,
     * neo khách sạn (sáng/trưa/tối), quy tắc Cầu Rồng cuối tuần, thời tiết theo buổi và tính Fitness.
     */
    private function decodeChromosome(array $chrom, array $context, bool $lightweight = false): array
    {
        $soNgay       = $context['so_ngay'];
        $soDem        = $context['so_dem'];
        $soPhong      = $context['so_phong'];
        $tongNguoi    = $context['tong_nguoi'];
        $nganSach     = $context['ngan_sach'];
        $nhipDo       = $context['nhip_do'];
        $paceCfg      = $context['pace_cfg'];
        $dayDates     = $context['day_dates'];
        $pois         = $context['pois'];
        $distMatrix   = $context['dist_matrix'];
        $staticScores = $context['static_scores'];
        $weatherTable = $context['weather_table'];
        $dragonInfo   = $context['dragon_info'];
        $anchorHotel  = $context['anchor_hotel'];
        $originPoi    = $context['origin_poi'];
        $mandatorySet = array_flip($context['mandatory_ids']);
        $weights      = $context['effective_weights'];
        $weights6     = $context['effective_weights_6'] ?? [
            'so_thich'    => $weights['so_thich'] * 0.85,
            'khoang_cach' => $weights['khoang_cach'] * 0.85,
            'thoi_tiet'   => $weights['thoi_tiet'] * 0.85,
            'mua_du_lich' => 0.15,
            'chi_phi'     => $weights['chi_phi'] * 0.85,
            'danh_gia'    => $weights['danh_gia'] * 0.85,
        ];
        $seasonTable  = $context['season_table'] ?? [];
        $seasonDays   = $context['season_days'] ?? [];
        $mainSeason          = $context['main_season'] ?? 'mua_he';
        $mealOverride        = $context['meal_tier_override'] ?? null;
        $boostMode           = !empty($context['budget_boost_mode']);
        $skipMiddayHotel     = !empty($context['skip_midday_hotel_return']);
        $strictBudgetTrim    = !empty($context['strict_budget_trim']);
        $strictFoodCap       = !empty($context['strict_food_cap']);
        $maxPoiDistKm        = (float) ($context['max_poi_dist_km'] ?? INF);

        $morningAttempts   = $strictBudgetTrim ? 1 : (($nhipDo === 'thong_tha') ? 2 : 3);
        $afternoonAttempts = $strictBudgetTrim ? 1 : (($nhipDo === 'thong_tha') ? 2 : 4);
        $eveningAttempts   = $strictBudgetTrim ? 1 : (($nhipDo === 'thong_tha') ? 1 : 2);

        $anchorId     = $anchorHotel['ma_dia_diem'] ?? ($originPoi['ma_dia_diem'] ?? null);
        $dragonDayIdx = $dragonInfo['has_weekend'] ? $dragonInfo['dragon_day_idx'] : null;

        $remainingIds = $chrom;
        $chromOrderMap = array_flip($chrom);
        $usedGlobal   = [];
        $scheduledMandatoryCount = 0;
        $dragonPinnedId = ($dragonDayIdx !== null) ? self::DRAGON_BRIDGE_ID : null;

        $hotelTotalEst = $anchorHotel ? ((float) $anchorHotel['gia_phong'] * $soDem * $soPhong) : 0.0;
        $mealTargets   = $this->tinhTargetGiaBuaAn($nganSach, $soNgay, $tongNguoi, $hotelTotalEst, $mealOverride, $boostMode);
        $estPerDayFood = ($mealTargets['an_sang'] + $mealTargets['an_trua'] + $mealTargets['an_toi']) * $tongNguoi;
        $estTransport  = ($context['transport_mode'] === 'o_to') ? (180000.0 * $soNgay) : (35000.0 * $soNgay);
        $targetPerStopSpend = max(0.0, ($nganSach * 0.90) - $hotelTotalEst - ($estPerDayFood * $soNgay) - $estTransport) / max(3, $soNgay * 4);

        $daysOutput          = [];
        $allFlatStops        = [];
        $totalDistanceKm     = 0.0;
        $totalTicketCost     = 0.0;
        $totalDiningCost     = 0.0;
        $scheduledDiningDays = [];
        $activityStopScores  = [];
        $legDistances        = [];
        $dragonAnchoredOk    = false;

        $dayStart  = $paceCfg['day_start'];
        $dayEnd    = $paceCfg['day_end'];
        $midStart  = $paceCfg['midday_start'];
        $midEnd    = $paceCfg['midday_end'];
        $dwellMult = $paceCfg['dwell_multiplier'];
        $bufferMin = $paceCfg['buffer_min'];

        for ($d = 0; $d < $soNgay; $d++) {
            $dateStr     = $dayDates[$d];
            $isDragonDay = ($dragonDayIdx !== null && $d === $dragonDayIdx);

            // Khung Cầu Rồng cuối tuần (bao trùm 21:00 -> 20:30-21:30 hoặc 20:15-21:15 nếu dayEnd=21:30)
            $dragonStart = ($dayEnd >= 1320) ? 1230 : 1215; // 20:30 hoặc 20:15
            $dragonEnd   = $dragonStart + 60;               // 21:30 hoặc 21:15

            $state = [
                'curTime'                 => $dayStart,
                'curNodeId'               => $anchorId,
                'dayKm'                   => 0.0,
                'dayTravelMin'            => 0,
                'dayDiningCnt'            => 0,
                'dayCafeCnt'              => 0,
                'dayMealsScheduled'       => 0,
                'usedCatsToday'           => [],
                'usedMealIdsToday'        => [],
                'usedGlobal'              => $usedGlobal,
                'scheduledMandatoryCount' => $scheduledMandatoryCount,
                'totalTicketCost'         => $totalTicketCost,
                'totalDiningCost'         => $totalDiningCost,
                'dayTimeline'             => [],
                'activityStopScores'      => $activityStopScores,
                'legDistances'            => $legDistances,
            ];

            $futureDaysMealsEst = max(0, $soNgay - $d - 1) * $estPerDayFood;
            $calcMaxPerPerson = function (float $todayRemainingMealsEst) use ($nganSach, $hotelTotalEst, $estTransport, $futureDaysMealsEst, $tongNguoi, &$state, $strictFoodCap, $context, $totalDistanceKm): float {
                $curTransport = $this->tinhChiPhiDiChuyen($totalDistanceKm + $state['dayKm'], $context['transport_mode'], $tongNguoi);
                $transReserve = $strictFoodCap ? $curTransport : max($estTransport, $curTransport);
                $spent = $hotelTotalEst + $state['totalTicketCost'] + $state['totalDiningCost'] + $transReserve;
                $avail = max(0.0, $nganSach - $spent - $todayRemainingMealsEst - $futureDaysMealsEst);
                return $avail / max(1, $tongNguoi);
            };

            // A. Khởi hành từ Khách sạn buổi sáng (07:00 hoặc 07:30; khởi hành sớm hơn 06:00 nếu có điểm ăn sáng bắt buộc ở xa >= 45km)
            $mandatoryMorningId = null;
            foreach ($context['mandatory_ids'] as $mIdCheck) {
                if (isset($state['usedGlobal'][$mIdCheck]) || !isset($pois[$mIdCheck])) {
                    continue;
                }
                $mP = $pois[$mIdCheck];
                if (!empty($mP['is_dining']) && (!empty($mP['can_breakfast']) || $mP['close_min'] <= 720)) {
                    $mandatoryMorningId = $mIdCheck;
                    break;
                }
            }
            $dayStartToday = $dayStart;
            $breakfastMaxEnd = ($dayStart <= 420) ? 500 : 530; // 08:20 / 08:50
            if ($mandatoryMorningId !== null) {
                [$kmMandBf, $minMandBf] = $this->layChieuDaiDiChuyen($distMatrix, $anchorId, $mandatoryMorningId);
                $mandClose = (int) ($pois[$mandatoryMorningId]['close_min'] ?? 660);
                if ($kmMandBf >= 25.0) {
                    $breakfastMaxEnd = max($breakfastMaxEnd, min(700, $mandClose));
                    if (($dayStartToday + 15 + $minMandBf + 30) > $mandClose) {
                        $dayStartToday = max(330, $mandClose - $minMandBf - 55); // xuất phát sớm (VD 05:30-06:30) để kịp giờ mở cửa điểm xa
                        $state['curTime'] = $dayStartToday;
                    }
                }
            }

            if ($anchorHotel) {
                $state['dayTimeline'][] = $this->taoBlockKhachSan(
                    $anchorHotel,
                    'khach_san_xuat_phat',
                    $state['curTime'],
                    $state['curTime'] + 15,
                    "Khởi hành ngày " . ($d + 1) . " từ {$anchorHotel['ten_khach_san']}" . ($dayStartToday < $dayStart ? ' (xuất phát sớm để kịp điểm bạn chọn ở xa)' : ''),
                    0.0,
                    0,
                    $soPhong,
                    $tongNguoi,
                    false
                );
                $state['curTime'] += 15;
            }

            // B1. Bữa sáng bắt buộc mỗi ngày (07:20-08:10 hoặc 07:50-08:40; nới khung nếu người dùng chọn quán ăn sáng ở xa)
            $daySeasonCode   = $seasonDays[$dateStr]['ma_mua'] ?? $mainSeason;
            $this->chonVaTaoBlockBuaAn(
                'an_sang',
                $state['curTime'],
                $breakfastMaxEnd,
                null,
                $mealTargets['an_sang'],
                $calcMaxPerPerson(($mealTargets['an_trua'] + $mealTargets['an_toi']) * $tongNguoi),
                ($nhipDo === 'day_dac') ? 40 : 45,
                'morning',
                $state,
                [
                    'pois'                => $pois,
                    'dist_matrix'         => $distMatrix,
                    'day_weather'         => $weatherTable[$dateStr] ?? [],
                    'day_season'          => $seasonTable[$dateStr] ?? [],
                    'season_code'         => $daySeasonCode,
                    'static_scores'       => $staticScores,
                    'weights6'            => $weights6,
                    'mandatory_set'       => $mandatorySet,
                    'chrom_order_map'     => $chromOrderMap,
                    'ngan_sach'           => $nganSach,
                    'tong_nguoi'          => $tongNguoi,
                    'buffer_min'          => $bufferMin,
                    'target_per_stop'     => $targetPerStopSpend,
                    'boost_mode'          => $boostMode,
                    'meal_tier_override'  => $mealOverride,
                    'strict_food_cap'     => $strictFoodCap,
                    'hotel_total_est'     => $hotelTotalEst,
                    'transport_mode'      => $context['transport_mode'],
                    'days_remaining'      => max(0, $soNgay - $d - 1),
                    'total_km_before_day' => $totalDistanceKm,
                ]
            );

            // Kiểm tra xem có POI núi xa cả ngày (Bà Nà / Núi Thần Tài / Hòa Phú Thành / Yên Retreat)
            // Nếu sáng vừa đi ăn/chơi ở tỉnh xa (> 45km khỏi tâm, VD Huế) thì dời POI núi sang ngày khác để không chồng chéo quãng đường
            $justVisitedVeryFar = false;
            if ($state['curNodeId'] && isset($pois[$state['curNodeId']]) && $anchorHotel) {
                [$kmFromHotelNow] = $this->layChieuDaiDiChuyen($distMatrix, $anchorId, $state['curNodeId']);
                $justVisitedVeryFar = ($kmFromHotelNow >= 45.0);
            }
            $fullDayPoiId = $justVisitedVeryFar
                ? null
                : $this->timPoiNuiCaNgayPhuHop($remainingIds, $state['usedGlobal'], $pois, $mandatorySet, $nganSach, $tongNguoi, $state['totalTicketCost']);

            if ($fullDayPoiId !== null) {
                $mPoi = $pois[$fullDayPoiId];
                $state['usedGlobal'][$fullDayPoiId] = true;
                if (isset($mandatorySet[$fullDayPoiId])) {
                    $state['scheduledMandatoryCount']++;
                }

                [$kmToMount, $minToMount] = $this->layChieuDaiDiChuyen($distMatrix, $state['curNodeId'], $fullDayPoiId);
                $mountLunchStart = max($midStart, 705); // ~11:45
                $mountLunchEnd   = max($midEnd, 810);   // ~13:30
                $arrMount   = max($state['curTime'] + $minToMount, $mPoi['open_min']);
                $morningEnd = min($mountLunchStart, $arrMount + (int) round($mPoi['thoi_luong'] * $dwellMult * 0.50));
                if ($morningEnd <= $arrMount + 30) {
                    $morningEnd = min($mountLunchStart, $arrMount + 85);
                }

                $state['dayKm']        += $kmToMount;
                $state['dayTravelMin'] += $minToMount;
                $state['legDistances'][] = $kmToMount;

                $wMorning = $weatherTable[$dateStr][$fullDayPoiId]['morning'] ?? 50.0;
                $sMorning = $seasonTable[$dateStr][$fullDayPoiId]['morning'] ?? 75.0;
                $stopItemMorning = $this->taoBlockHoatDong(
                    $mPoi,
                    $arrMount,
                    $morningEnd,
                    $kmToMount,
                    $minToMount,
                    $tongNguoi,
                    $staticScores[$fullDayPoiId],
                    $wMorning,
                    $weights6,
                    $nganSach,
                    isset($mandatorySet[$fullDayPoiId]),
                    false,
                    null,
                    null,
                    null,
                    null,
                    $targetPerStopSpend,
                    $sMorning,
                    $daySeasonCode
                );
                $state['dayTimeline'][]        = $stopItemMorning;
                $state['activityStopScores'][] = $stopItemMorning;
                $state['totalTicketCost']     += $stopItemMorning['tong_gia'];

                // Bữa trưa & nghỉ trưa tại khu du lịch núi (11:45 - 13:30) với đơn giá thực tế 150k-300k/người
                $availPerPersonForMountLunch = $calcMaxPerPerson($mealTargets['an_toi'] * $tongNguoi);
                $mountLunchPerPerson = $mealOverride !== null
                    ? max(45000.0, min(150000.0, $mealOverride))
                    : max(150000.0, min(300000.0, round(max($mealTargets['an_trua'] * 1.25, 160000.0), -4)));
                if ($availPerPersonForMountLunch > 0 && $mountLunchPerPerson > $availPerPersonForMountLunch && $mealOverride === null) {
                    $clamped = floor($availPerPersonForMountLunch / 10000) * 10000;
                    $mountLunchPerPerson = $clamped >= 150000.0 ? min(300000.0, $clamped) : max(60000.0, $clamped);
                }
                $mountLunchBlock = $this->taoBlockNghiTruaTaiCho($mPoi, $mountLunchStart, $mountLunchEnd, $tongNguoi, $mountLunchPerPerson);
                $state['dayTimeline'][]     = $mountLunchBlock;
                $state['totalDiningCost']  += $mountLunchBlock['tong_gia'];
                $state['dayMealsScheduled']++;

                // Tiếp tục buổi chiều tại khu du lịch núi (0đ không tính lặp vé!)
                $aftEnd = min($mPoi['close_min'], $mountLunchEnd + max(90, (int) round($mPoi['thoi_luong'] * $dwellMult * 0.45)));
                $aftEnd = min($aftEnd, 990); // 16:30 muộn nhất để kịp về phố
                if ($aftEnd > $mountLunchEnd + 30) {
                    $wAft = $weatherTable[$dateStr][$fullDayPoiId]['afternoon'] ?? 50.0;
                    $sAft = $seasonTable[$dateStr][$fullDayPoiId]['afternoon'] ?? 75.0;
                    $contBlock = $this->taoBlockHoatDong(
                        $mPoi,
                        $mountLunchEnd,
                        $aftEnd,
                        0.0,
                        0,
                        0,
                        $staticScores[$fullDayPoiId],
                        $wAft,
                        $weights6,
                        $nganSach,
                        isset($mandatorySet[$fullDayPoiId]),
                        false,
                        'tham_quan',
                        "Tiếp tục khám phá chiều tại {$mPoi['ten_dia_diem']}",
                        null,
                        null,
                        $targetPerStopSpend,
                        $sAft,
                        $daySeasonCode
                    );
                    $state['dayTimeline'][] = $contBlock;
                }

                $state['curTime']   = max($mountLunchEnd + 60, $aftEnd) + $bufferMin;
                $state['curNodeId'] = $fullDayPoiId;
            } else {
                // B2'. Buổi Sáng tham quan thành phố/biển/di sản (KHÔNG chọn thêm quán ăn sáng thứ 2, trừ mandatory user POI)
                $morningStopLimit = 685; // 11:25 (dự phòng thời gian về khu trung tâm ăn trưa C1)
                $loopParams = [
                    'remaining_ids'   => $remainingIds,
                    'pois'            => $pois,
                    'dist_matrix'     => $distMatrix,
                    'dwell_mult'      => $dwellMult,
                    'buffer_min'      => $bufferMin,
                    'day_weather'     => $weatherTable[$dateStr] ?? [],
                    'day_season'      => $seasonTable[$dateStr] ?? [],
                    'season_code'     => $daySeasonCode,
                    'static_scores'   => $staticScores,
                    'weights6'        => $weights6,
                    'mandatory_set'   => $mandatorySet,
                    'dragon_pinned'   => $dragonPinnedId,
                    'ngan_sach'       => $nganSach,
                    'tong_nguoi'      => $tongNguoi,
                    'target_per_stop'    => $targetPerStopSpend,
                    'boost_mode'         => $boostMode,
                    'strict_budget_trim' => $strictBudgetTrim,
                    'max_dist_km'        => $maxPoiDistKm,
                    'transport_mode'     => $context['transport_mode'],
                ];

                $this->lapLichKhungGioThamQuan(
                    'morning',
                    $morningAttempts,
                    $morningStopLimit,
                    $anchorId,
                    false,
                    false,
                    $calcMaxPerPerson(($mealTargets['an_trua'] + $mealTargets['an_toi']) * $tongNguoi),
                    $state,
                    $loopParams
                );

                // C1. Bữa trưa bắt buộc (~11:25 - 12:25, nới tối đa tới 13:00 nếu từ điểm xa về)
                $state['curTime'] = max($state['curTime'], 675);
                $lunchParams = [
                    'pois'            => $pois,
                    'dist_matrix'     => $distMatrix,
                    'day_weather'     => $weatherTable[$dateStr] ?? [],
                    'day_season'      => $seasonTable[$dateStr] ?? [],
                    'season_code'     => $daySeasonCode,
                    'static_scores'   => $staticScores,
                    'weights6'        => $weights6,
                    'mandatory_set'   => $mandatorySet,
                    'chrom_order_map' => $chromOrderMap,
                    'ngan_sach'          => $nganSach,
                    'tong_nguoi'         => $tongNguoi,
                    'buffer_min'         => $bufferMin,
                    'target_per_stop'    => $targetPerStopSpend,
                    'boost_mode'         => $boostMode,
                    'meal_tier_override' => $mealOverride,
                    'strict_food_cap'    => $strictFoodCap,
                    'hotel_total_est'    => $hotelTotalEst,
                    'transport_mode'     => $context['transport_mode'],
                    'days_remaining'     => max(0, $soNgay - $d - 1),
                    'total_km_before_day' => $totalDistanceKm,
                ];
                $lunchScheduled = $this->chonVaTaoBlockBuaAn(
                    'an_trua',
                    $state['curTime'],
                    775, // 12:55
                    $anchorId,
                    $mealTargets['an_trua'],
                    $calcMaxPerPerson($mealTargets['an_toi'] * $tongNguoi),
                    45,
                    'midday',
                    $state,
                    $lunchParams
                );
                if (!$lunchScheduled) {
                    $this->chonVaTaoBlockBuaAn(
                        'an_trua',
                        $state['curTime'],
                        810, // 13:30 fallback
                        null,
                        $mealTargets['an_trua'],
                        $calcMaxPerPerson($mealTargets['an_toi'] * $tongNguoi),
                        40,
                        'midday',
                        $state,
                        $lunchParams
                    );
                }

                // C2. Nghỉ trưa tại Khách sạn nếu ở gần (<= 8 km), ngược lại nghỉ tại khu vực tham quan để tiết kiệm quãng đường & chi phí
                if ($anchorHotel) {
                    [$kmToHotel, $minToHotel] = $this->layChieuDaiDiChuyen($distMatrix, $state['curNodeId'], $anchorId);
                    $canReturnHotelMidday = !$skipMiddayHotel && ($kmToHotel <= 8.0);
                    if ($canReturnHotelMidday) {
                        $state['dayKm']        += $kmToHotel;
                        $state['dayTravelMin'] += $minToHotel;
                        $state['legDistances'][] = $kmToHotel;

                        $restStart = max($state['curTime'] + $minToHotel, 755); // >= 12:35
                        $restEnd   = max($midEnd, $restStart + 45);
                        if ($nhipDo === 'thong_tha') {
                            $restEnd = max($restEnd, 840); // 14:00
                        } elseif ($nhipDo === 'vua_phai') {
                            $restEnd = max($restEnd, 810); // 13:30
                        } else {
                            $restEnd = max($restEnd, 805); // 13:25
                        }

                        $state['dayTimeline'][] = $this->taoBlockKhachSan(
                            $anchorHotel,
                            'khach_san_nghi_trua',
                            $restStart,
                            $restEnd,
                            "Nghỉ trưa thư giãn tại phòng {$anchorHotel['ten_khach_san']}",
                            $kmToHotel,
                            $minToHotel,
                            $soPhong,
                            $tongNguoi,
                            false
                        );
                        $state['curNodeId'] = $anchorId;
                        $state['curTime']   = $restEnd;
                    } else {
                        $restStart = max($state['curTime'], 755);
                        $restEnd   = ($nhipDo === 'thong_tha') ? max($midEnd, $restStart + 60) : max($midEnd, $restStart + 35);
                        $curPoiRef = $pois[$state['curNodeId']] ?? ['ten_dia_diem' => 'khu vực tham quan', 'vi_do' => self::CENTER_LAT, 'kinh_do' => self::CENTER_LNG, 'ma_dia_diem' => $anchorId, 'ma_danh_muc' => 'DM04', 'tags' => [], 'avg_rating' => 4.5, 'hinh_anh' => '', 'dia_chi' => 'Đà Nẵng', 'gio_mo_cua' => '07:00', 'gio_dong_cua' => '22:00'];
                        $restBlock = $this->taoBlockNghiTruaTaiCho($curPoiRef, $restStart, $restEnd, $tongNguoi, 0.0);
                        $restBlock['ten_dia_diem'] = 'Nghỉ ngơi thư giãn gần điểm tham quan';
                        $restBlock['badge_bua_an'] = '☕ Nghỉ trưa tại khu vực';
                        $restBlock['loai_bua_an']  = null;
                        $restBlock['mo_ta']        = "Nghỉ trưa tại khu vực gần điểm tham quan (tiết kiệm ~" . round($kmToHotel * 2, 1) . " km quay về {$anchorHotel['ten_khach_san']}).";
                        $restBlock['chi_phi_hien_thi_label'] = 'Tiết kiệm chi phí di chuyển (0 đ)';
                        $state['dayTimeline'][] = $restBlock;
                        $state['curTime'] = $restEnd;
                    }
                } else {
                    $state['curTime'] = max($state['curTime'], $midEnd);
                }

                // D. Buổi Chiều tham quan (chỉ xếp điểm tham quan/văn hóa/biển, KHÔNG chen quán ăn/cafe sát bữa trưa hay sát bữa tối)
                $this->lapLichKhungGioThamQuan(
                    'afternoon',
                    $afternoonAttempts,
                    1075, // 17:55 trước bữa tối 18:00
                    $anchorId,
                    false,
                    false,
                    $calcMaxPerPerson($mealTargets['an_toi'] * $tongNguoi),
                    $state,
                    $loopParams
                );
            }

            // E1. Bữa tối bắt buộc (~17:30-19:10) trên MỌI ngày (không ăn tối quá sớm lúc 16:xx kể cả sau ngày đi núi)
            $state['curTime'] = ($fullDayPoiId === null)
                ? max($state['curTime'], 1075) // >= 17:55
                : max($state['curTime'], 1050); // >= 17:30
            $dinnerWindowEnd = $isDragonDay ? ($dragonStart - 45) : ($dayEnd - 65);
            $dinnerParams = [
                'pois'            => $pois,
                'dist_matrix'     => $distMatrix,
                'day_weather'     => $weatherTable[$dateStr] ?? [],
                'day_season'      => $seasonTable[$dateStr] ?? [],
                'season_code'     => $daySeasonCode,
                'static_scores'   => $staticScores,
                'weights6'        => $weights6,
                'mandatory_set'   => $mandatorySet,
                'chrom_order_map' => $chromOrderMap,
                'ngan_sach'          => $nganSach,
                'tong_nguoi'         => $tongNguoi,
                'buffer_min'         => $bufferMin,
                'target_per_stop'    => $targetPerStopSpend,
                'boost_mode'         => $boostMode,
                'meal_tier_override' => $mealOverride,
                'strict_food_cap'    => $strictFoodCap,
                'hotel_total_est'    => $hotelTotalEst,
                'transport_mode'     => $context['transport_mode'],
                'days_remaining'     => max(0, $soNgay - $d - 1),
                'total_km_before_day' => $totalDistanceKm,
            ];
            $dinnerScheduled = $this->chonVaTaoBlockBuaAn(
                'an_toi',
                $state['curTime'],
                max($state['curTime'] + 45, $dinnerWindowEnd),
                $isDragonDay ? self::DRAGON_BRIDGE_ID : $anchorId,
                $mealTargets['an_toi'],
                $calcMaxPerPerson(0.0),
                50,
                'evening',
                $state,
                $dinnerParams
            );
            if (!$dinnerScheduled) {
                $this->chonVaTaoBlockBuaAn(
                    'an_toi',
                    $state['curTime'],
                    $isDragonDay ? ($dragonStart - 10) : ($dayEnd - 25),
                    null,
                    $mealTargets['an_toi'],
                    $calcMaxPerPerson(0.0),
                    40,
                    'evening',
                    $state,
                    $dinnerParams
                );
            }

            // E2. Hoạt động tối (chợ đêm, phố đi bộ, du thuyền...) trước Cầu Rồng 21:00 hoặc giờ về khách sạn
            $eveningHardEnd = $isDragonDay ? ($dragonStart - 10) : ($dayEnd - 15);
            $this->lapLichKhungGioThamQuan(
                'evening',
                $eveningAttempts,
                $eveningHardEnd,
                $isDragonDay ? self::DRAGON_BRIDGE_ID : $anchorId,
                false,
                ($state['dayCafeCnt'] === 0),
                $calcMaxPerPerson(0.0),
                $state,
                [
                    'remaining_ids'      => $remainingIds,
                    'pois'               => $pois,
                    'dist_matrix'        => $distMatrix,
                    'dwell_mult'         => $dwellMult,
                    'buffer_min'         => $bufferMin,
                    'day_weather'        => $weatherTable[$dateStr] ?? [],
                    'day_season'         => $seasonTable[$dateStr] ?? [],
                    'season_code'        => $daySeasonCode,
                    'static_scores'      => $staticScores,
                    'weights6'           => $weights6,
                    'mandatory_set'      => $mandatorySet,
                    'dragon_pinned'      => $dragonPinnedId,
                    'ngan_sach'          => $nganSach,
                    'tong_nguoi'         => $tongNguoi,
                    'target_per_stop'    => $targetPerStopSpend,
                    'boost_mode'         => $boostMode,
                    'strict_budget_trim' => $strictBudgetTrim,
                    'max_dist_km'        => $maxPoiDistKm,
                    'transport_mode'     => $context['transport_mode'],
                ]
            );

            // Neo Cầu Rồng cuối tuần khung 21:00 (20:30 - 21:30 hoặc 20:15 - 21:15)
            $hasDragonToday = false;
            if ($isDragonDay && isset($pois[self::DRAGON_BRIDGE_ID])) {
                $dPoi = $pois[self::DRAGON_BRIDGE_ID];
                [$kmToDragon, $minToDragon] = $this->layChieuDaiDiChuyen($distMatrix, $state['curNodeId'], self::DRAGON_BRIDGE_ID);

                $state['usedGlobal'][self::DRAGON_BRIDGE_ID] = true;
                if (isset($mandatorySet[self::DRAGON_BRIDGE_ID]) && !$this->daCoTrongNgay($state['dayTimeline'], self::DRAGON_BRIDGE_ID)) {
                    $state['scheduledMandatoryCount']++;
                }

                $state['dayKm']        += $kmToDragon;
                $state['dayTravelMin'] += $minToDragon;
                $state['legDistances'][] = $kmToDragon;

                $wDragon = $weatherTable[$dateStr][self::DRAGON_BRIDGE_ID]['evening'] ?? 50.0;
                $sDragon = $seasonTable[$dateStr][self::DRAGON_BRIDGE_ID]['evening'] ?? 75.0;
                $dBlk    = $this->taoBlockHoatDong(
                    $dPoi,
                    $dragonStart,
                    $dragonEnd,
                    $kmToDragon,
                    $minToDragon,
                    $tongNguoi,
                    $staticScores[self::DRAGON_BRIDGE_ID],
                    $wDragon,
                    $weights6,
                    $nganSach,
                    isset($mandatorySet[self::DRAGON_BRIDGE_ID]),
                    true,
                    null,
                    null,
                    null,
                    null,
                    $targetPerStopSpend,
                    $sDragon,
                    $daySeasonCode
                );
                $state['dayTimeline'][]        = $dBlk;
                $state['activityStopScores'][] = $dBlk;
                $state['curTime']              = $dragonEnd;
                $state['curNodeId']            = self::DRAGON_BRIDGE_ID;
                $dragonAnchoredOk              = true;
                $hasDragonToday                = true;
            }

            // F. Về Khách sạn nghỉ đêm (hoặc trả phòng ngày cuối), kết thúc đúng 21:30 / 22:00
            if ($anchorHotel) {
                [$kmBackHome, $minBackHome] = $this->layChieuDaiDiChuyen($distMatrix, $state['curNodeId'], $anchorId);
                $state['dayKm']        += $kmBackHome;
                $state['dayTravelMin'] += $minBackHome;
                $state['legDistances'][] = $kmBackHome;

                $retStart = max($state['curTime'] + 5, $dayEnd - 20);
                if ($retStart >= $dayEnd) {
                    $retStart = $dayEnd - 15;
                }
                $isBilledNight = ($d < $soDem);
                $endDesc = $isBilledNight
                    ? "Trở về {$anchorHotel['ten_khach_san']} nghỉ đêm " . ($d + 1)
                    : "Trở về {$anchorHotel['ten_khach_san']} trả phòng & kết thúc lịch trình";

                $state['dayTimeline'][] = $this->taoBlockKhachSan(
                    $anchorHotel,
                    'khach_san_ve_dem',
                    $retStart,
                    $dayEnd,
                    $endDesc,
                    $kmBackHome,
                    $minBackHome,
                    $soPhong,
                    $tongNguoi,
                    $isBilledNight
                );
            }

            $usedGlobal              = $state['usedGlobal'];
            $scheduledMandatoryCount = $state['scheduledMandatoryCount'];
            $totalTicketCost         = $state['totalTicketCost'];
            $totalDiningCost         = $state['totalDiningCost'];
            $activityStopScores      = $state['activityStopScores'];
            $legDistances            = $state['legDistances'];
            $dayTimeline             = $state['dayTimeline'];

            if (!$lightweight) {
                $dayTimeline = $this->chuanHoaKhungGioTrongNgay($dayTimeline, $dayStart, $dayEnd);
            }

            $scheduledDiningDays[$d] = $state['dayMealsScheduled'];
            $totalDistanceKm        += $state['dayKm'];

            if (!$lightweight) {
                $dayTicket  = 0.0;
                $dayFood    = 0.0;
                $dayLodging = 0.0;
                foreach ($dayTimeline as $st) {
                    if (!empty($st['la_diem_nghi_khach_san'])) {
                        if (!empty($st['la_dem_tinh_tien'])) {
                            $dayLodging += (float) ($st['tong_gia'] ?? 0.0);
                        }
                        continue;
                    }
                    if (!empty($st['la_diem_nghi_tai_cho']) || $st['ma_danh_muc'] === 'DM04' || $st['loai_diem_dung'] === 'am_thuc') {
                        $dayFood += (float) ($st['tong_gia'] ?? 0.0);
                    } else {
                        $dayTicket += (float) ($st['tong_gia'] ?? 0.0);
                    }
                }

                $daysOutput[] = [
                    'ngay_thu_may'         => $d + 1,
                    'ngay'                 => 'Ngày ' . ($d + 1),
                    'ngay_thuc_te'         => $dateStr,
                    'thu_trong_tuan'       => $this->tenThuTiengViet(Carbon::parse($dateStr, 'Asia/Ho_Chi_Minh')->dayOfWeekIso),
                    'la_cuoi_tuan'         => in_array(Carbon::parse($dateStr, 'Asia/Ho_Chi_Minh')->dayOfWeekIso, [5, 6, 7], true),
                    'gio_bat_dau_ngay'     => $this->formatMinutes($dayStart),
                    'gio_ket_thuc_ngay'    => $this->formatMinutes($dayEnd),
                    'co_su_kien_cau_rong'  => $hasDragonToday,
                    'tong_km'              => round($state['dayKm'], 1),
                    'tong_phut_di_chuyen'  => $state['dayTravelMin'],
                    'chi_phi_ve_ngay'      => $dayTicket,
                    'chi_phi_an_uong_ngay' => $dayFood,
                    'chi_phi_luu_tru_ngay' => $dayLodging,
                    'stops'                => $dayTimeline,
                ];
            }
        }

        // Tính toàn bộ chi phí chuyến đi: ve + an_uong + luu_tru + di_chuyen (KHÔNG cộng trùng tiền phòng)
        $chiPhiLuuTru   = $anchorHotel ? ((float) $anchorHotel['gia_phong'] * $soDem * $soPhong) : 0.0;
        $chiPhiDiChuyen = $this->tinhChiPhiDiChuyen($totalDistanceKm, $context['transport_mode'], $tongNguoi);
        $chiPhiAnUong   = $this->tinhChiPhiAnUongTong(
            $totalDiningCost,
            $scheduledDiningDays,
            $soNgay,
            $tongNguoi,
            $nganSach,
            $totalTicketCost + $chiPhiLuuTru + $chiPhiDiChuyen,
            $mealOverride,
            $strictFoodCap
        );

        $tongChiPhi = $totalTicketCost + $chiPhiAnUong + $chiPhiLuuTru + $chiPhiDiChuyen;

        // Tổng hợp điểm Fitness đa mục tiêu 6 tiêu chí của toàn lộ trình
        $avgP = count($activityStopScores) > 0
            ? array_sum(array_map(fn($s) => $s['scores_detail']['p'], $activityStopScores)) / count($activityStopScores)
            : 40.0;
        $avgW = count($activityStopScores) > 0
            ? array_sum(array_map(fn($s) => $s['scores_detail']['w'], $activityStopScores)) / count($activityStopScores)
            : 50.0;
        $avgS = count($activityStopScores) > 0
            ? array_sum(array_map(fn($s) => $s['scores_detail']['s'] ?? 75.0, $activityStopScores)) / count($activityStopScores)
            : 75.0;
        $avgR = count($activityStopScores) > 0
            ? array_sum(array_map(fn($s) => $s['scores_detail']['r'], $activityStopScores)) / count($activityStopScores)
            : 75.0;

        $avgLegKm    = count($legDistances) > 0 ? (array_sum($legDistances) / count($legDistances)) : 6.0;
        $dRouteScore = max(10.0, min(100.0, 102.0 - ($avgLegKm * 3.8)));

        $usageRatio = $tongChiPhi / max(1.0, $nganSach);
        if ($usageRatio <= 1.0) {
            if ($usageRatio >= 0.85 && $usageRatio <= 0.98) {
                $cRouteScore = 100.0;
            } elseif ($usageRatio > 0.98) {
                $cRouteScore = 98.0;
            } else {
                $cRouteScore = max(25.0, 100.0 - ((0.85 - $usageRatio) * 95.0));
            }
        } else {
            $overRatio   = $usageRatio - 1.0;
            $cRouteScore = max(0.0, 30.0 - ($overRatio * 80.0));
        }

        $baseFitness = ($weights6['so_thich'] * $avgP)
            + ($weights6['khoang_cach'] * $dRouteScore)
            + ($weights6['thoi_tiet'] * $avgW)
            + ($weights6['mua_du_lich'] * $avgS)
            + ($weights6['chi_phi'] * $cRouteScore)
            + ($weights6['danh_gia'] * $avgR);

        // Phạt vi phạm ràng buộc
        $penalty = 0.0;
        $missingMandatory = max(0, count($context['mandatory_ids']) - $scheduledMandatoryCount);
        if ($missingMandatory > 0) {
            $penalty += $missingMandatory * 35.0;
        }
        if ($tongChiPhi > $nganSach) {
            $overRatio = ($tongChiPhi - $nganSach) / max(1.0, $nganSach);
            $penalty  += 30.0 + ($overRatio * 45.0);
        }
        if ($dragonDayIdx !== null && !$dragonAnchoredOk) {
            $penalty += 25.0;
        }
        if (count($activityStopScores) < $soNgay * 3) {
            $penalty += ($soNgay * 3 - count($activityStopScores)) * 6.0;
        }

        $finalFitness = max(5.0, min(99.8, $baseFitness - $penalty));

        if ($lightweight) {
            return [
                'fitness'             => round($finalFitness, 2),
                'tong_quang_duong_km' => round($totalDistanceKm, 1),
            ];
        }

        $extraFood       = max(0.0, $chiPhiAnUong - $totalDiningCost);
        $perDayExtraFood = $soNgay > 0 ? round($extraFood / $soNgay, -3) : 0.0;
        $transportPerKm  = $totalDistanceKm > 0 ? ($chiPhiDiChuyen / $totalDistanceKm) : 0.0;

        $assignedExtraFood = 0.0;
        $assignedTransport = 0.0;
        $lastDayIdx        = count($daysOutput) - 1;
        foreach ($daysOutput as $dIdx => &$dOut) {
            if ($dIdx === $lastDayIdx) {
                $dOut['chi_phi_an_uong_ngay']  += max(0.0, $extraFood - $assignedExtraFood);
                $dOut['chi_phi_di_chuyen_ngay'] = max(0.0, $chiPhiDiChuyen - $assignedTransport);
            } else {
                $dOut['chi_phi_an_uong_ngay']  += $perDayExtraFood;
                $assignedExtraFood             += $perDayExtraFood;
                $dayMove                        = round($dOut['tong_km'] * $transportPerKm, -3);
                $dOut['chi_phi_di_chuyen_ngay'] = $dayMove;
                $assignedTransport             += $dayMove;
            }
            $dOut['chi_phi_ngay'] = $dOut['chi_phi_ve_ngay']
                + $dOut['chi_phi_an_uong_ngay']
                + $dOut['chi_phi_luu_tru_ngay']
                + $dOut['chi_phi_di_chuyen_ngay'];
        }
        unset($dOut);

        // Đánh số bước phẳng toàn hành trình
        $stepCounter = 1;
        $colors      = ['#126782', '#102A43', '#17BEBB', '#1D4ED8', '#15803D', '#D97706'];
        foreach ($daysOutput as &$dayRow) {
            foreach ($dayRow['stops'] as $localIdx => &$st) {
                $st['buoc']              = $stepCounter;
                $st['thu_tu_trong_ngay'] = $localIdx + 1;
                $st['ngay']              = $dayRow['ngay'];
                $st['ngay_thu_may']      = $dayRow['ngay_thu_may'];
                $st['ngay_thuc_te']      = $dayRow['ngay_thuc_te'];
                $st['mau_huy_hieu']      = !empty($st['la_diem_nghi_khach_san'])
                    ? '#6D28D9'
                    : (!empty($st['la_su_kien_cau_rong']) ? '#D97706' : $colors[($stepCounter - 1) % count($colors)]);
                $st['mau_chu']           = '#FFFFFF';
                $allFlatStops[]          = $st;
                $stepCounter++;
            }
            unset($st);
        }
        unset($dayRow);

        return [
            'fitness'                 => round($finalFitness, 2),
            'days'                    => $daysOutput,
            'flat_stops'              => $allFlatStops,
            'tong_quang_duong_km'     => round($totalDistanceKm, 1),
            'chi_phi_ve'              => round($totalTicketCost),
            'chi_phi_an_uong'         => round($chiPhiAnUong),
            'chi_phi_luu_tru'         => round($chiPhiLuuTru),
            'chi_phi_di_chuyen'       => round($chiPhiDiChuyen),
            'tong_chi_phi'            => round($tongChiPhi),
            'trong_ngan_sach'         => $tongChiPhi <= $nganSach,
            'mandatory_scheduled_cnt' => $scheduledMandatoryCount,
            'dragon_anchored'         => $dragonAnchoredOk,
            'sub_scores'              => [
                'p' => round($avgP, 1),
                'd' => round($dRouteScore, 1),
                'w' => round($avgW, 1),
                's' => round($avgS, 1),
                'c' => round($cRouteScore, 1),
                'r' => round($avgR, 1),
            ],
        ];
    }

    private function lapLichKhungGioThamQuan(
        string $slotMode,
        int $maxAttempts,
        int $windowEnd,
        ?string $returnNodeId,
        bool $allowDining,
        bool $allowCafeSnack,
        float $maxPerPersonCost,
        array &$state,
        array $params
    ): void {
        $attempts      = 0;
        $placedInSlot  = 0;
        $skippedInSlot = [];

        $tryPlaceStop = function (string $nextId, string $slotBucket) use (
            $slotMode,
            $windowEnd,
            $returnNodeId,
            &$maxPerPersonCost,
            &$state,
            $params,
            &$skippedInSlot,
            &$placedInSlot
        ): bool {
            $p = $params['pois'][$nextId];
            [$km, $travelMin] = $this->layChieuDaiDiChuyen($params['dist_matrix'], $state['curNodeId'], $nextId);
            $arr   = max($state['curTime'] + $travelMin, $p['open_min']);
            $dwell = max(35, (int) round($p['thoi_luong'] * $params['dwell_mult']));
            if ($slotMode === 'evening') {
                $dwell = min(105, $dwell);
            }
            $backMin = 0;
            if ($returnNodeId !== null) {
                [, $backMin] = $this->layChieuDaiDiChuyen($params['dist_matrix'], $nextId, $returnNodeId);
            }
            $dep = min($arr + $dwell, $windowEnd - $backMin, $p['close_min']);
            if ($dep - $arr < 30) {
                $skippedInSlot[$nextId] = true;
                return false;
            }

            $state['usedGlobal'][$nextId] = true;
            if (isset($params['mandatory_set'][$nextId])) {
                $state['scheduledMandatoryCount']++;
            }
            $state['usedCatsToday'][$p['ma_danh_muc']] = ($state['usedCatsToday'][$p['ma_danh_muc']] ?? 0) + 1;
            if ($p['is_dining']) {
                $state['dayDiningCnt']++;
            }
            if (!empty($p['is_cafe_snack'])) {
                $state['dayCafeCnt']++;
            }

            $state['dayKm']        += $km;
            $state['dayTravelMin'] += $travelMin;
            $state['legDistances'][] = $km;

            $wVal = $params['day_weather'][$nextId][$slotBucket] ?? 50.0;
            $sVal = $params['day_season'][$nextId][$slotBucket] ?? 75.0;
            $blk  = $this->taoBlockHoatDong(
                $p,
                $arr,
                $dep,
                $km,
                $travelMin,
                $params['tong_nguoi'],
                $params['static_scores'][$nextId],
                $wVal,
                $params['weights6'],
                $params['ngan_sach'],
                isset($params['mandatory_set'][$nextId]),
                false,
                null,
                null,
                null,
                null,
                $params['target_per_stop'],
                $sVal,
                $params['season_code'] ?? null
            );
            $state['dayTimeline'][]        = $blk;
            $state['activityStopScores'][] = $blk;
            if ($p['is_dining']) {
                $state['totalDiningCost'] += $blk['tong_gia'];
            } else {
                $state['totalTicketCost'] += $blk['tong_gia'];
                $maxPerPersonCost          = max(0.0, $maxPerPersonCost - $p['gia_tham_khao']);
            }

            $state['curTime']   = $dep + $params['buffer_min'];
            $state['curNodeId'] = $nextId;
            $placedInSlot++;
            return true;
        };

        while ($state['curTime'] < $windowEnd - 40 && $attempts < $maxAttempts) {
            $attempts++;
            $slotBucket = ($slotMode === 'afternoon' && $state['curTime'] < 900) ? 'midday' : $slotMode;
            $nextId = $this->chonPoiTiepTheoChoKhungGio(
                $params['remaining_ids'],
                $state['usedGlobal'] + $skippedInSlot,
                $params['pois'],
                $params['dist_matrix'],
                $state['curNodeId'],
                $state['curTime'],
                $windowEnd,
                $returnNodeId,
                $params['dwell_mult'],
                $params['buffer_min'],
                $params['day_weather'],
                $params['day_season'] ?? [],
                $params['season_code'] ?? 'mua_he',
                $params['static_scores'],
                $params['weights6'],
                $params['mandatory_set'],
                $params['dragon_pinned'],
                $slotBucket,
                $state['dayDiningCnt'],
                $state['usedCatsToday'],
                $allowDining,
                $allowCafeSnack && ($state['dayCafeCnt'] === 0) && ($placedInSlot >= 1),
                $params['target_per_stop'],
                $params['boost_mode'],
                $maxPerPersonCost,
                $params['tong_nguoi'],
                false,
                (float) ($params['max_dist_km'] ?? INF),
                (string) ($params['transport_mode'] ?? 'xe_may')
            );

            if ($nextId === null) {
                break;
            }
            $tryPlaceStop($nextId, $slotBucket);
        }

        // Bảo đảm mỗi buổi sáng & buổi chiều ngày thành phố luôn có ít nhất 1 điểm tham quan (không để 2 bữa ăn liên tiếp không có điểm chơi xen giữa)
        if (in_array($slotMode, ['morning', 'afternoon'], true) && $placedInSlot === 0 && ($windowEnd - $state['curTime']) >= 45) {
            $slotBucket  = ($slotMode === 'afternoon' && $state['curTime'] < 900) ? 'midday' : $slotMode;
            $allPoiIds   = array_keys($params['pois']);
            $fbMaxCost   = !empty($params['strict_budget_trim']) ? 0.0 : $maxPerPersonCost;
            $fbMaxDistKm = !empty($params['strict_budget_trim']) ? 12.0 : min(25.0, (float) ($params['max_dist_km'] ?? 25.0));
            for ($fbTry = 0; $fbTry < 3 && $placedInSlot === 0; $fbTry++) {
                $fbId = $this->chonPoiTiepTheoChoKhungGio(
                    $allPoiIds,
                    $state['usedGlobal'] + $skippedInSlot,
                    $params['pois'],
                    $params['dist_matrix'],
                    $state['curNodeId'],
                    $state['curTime'],
                    $windowEnd,
                    $returnNodeId,
                    $params['dwell_mult'],
                    $params['buffer_min'],
                    $params['day_weather'],
                    $params['day_season'] ?? [],
                    $params['season_code'] ?? 'mua_he',
                    $params['static_scores'],
                    $params['weights6'],
                    $params['mandatory_set'],
                    $params['dragon_pinned'],
                    $slotBucket,
                    $state['dayDiningCnt'],
                    $state['usedCatsToday'],
                    false,
                    false,
                    $params['target_per_stop'],
                    $params['boost_mode'],
                    $fbMaxCost,
                    $params['tong_nguoi'],
                    true,
                    $fbMaxDistKm,
                    (string) ($params['transport_mode'] ?? 'xe_may')
                );
                if ($fbId === null) {
                    break;
                }
                $tryPlaceStop($fbId, $slotBucket);
            }
        }
    }

    private function chonVaTaoBlockBuaAn(
        string $mealType,
        int $curTime,
        int $windowEnd,
        ?string $returnNodeId,
        float $targetPerPersonPrice,
        float $maxAffordablePerPerson,
        int $idealDwellMin,
        string $slotBucket,
        array &$state,
        array $params
    ): bool {
        $mealId = $this->chonQuanAnTheoBua(
            $mealType,
            $params['pois'],
            $state['usedGlobal'],
            $state['usedMealIdsToday'],
            $params['dist_matrix'],
            $state['curNodeId'],
            $curTime,
            $windowEnd,
            $returnNodeId,
            $params['day_weather'],
            $params['day_season'] ?? [],
            $params['static_scores'],
            $params['weights6'],
            $targetPerPersonPrice,
            $maxAffordablePerPerson,
            $params['mandatory_set'],
            $params['chrom_order_map'],
            $params['boost_mode'],
            $params['meal_tier_override'] ?? null
        );

        if ($mealId === null) {
            return false;
        }

        $p = $params['pois'][$mealId];
        [$km, $travelMin] = $this->layChieuDaiDiChuyen($params['dist_matrix'], $state['curNodeId'], $mealId);
        $arr = max($curTime + $travelMin, $p['open_min']);
        $backMin = 0;
        if ($returnNodeId !== null) {
            [, $backMin] = $this->layChieuDaiDiChuyen($params['dist_matrix'], $mealId, $returnNodeId);
        }
        $latestDep = min($windowEnd - $backMin, $p['close_min']);
        $dep       = min($arr + $idealDwellMin, $latestDep);
        if ($dep - $arr < 25) {
            $dep = min($latestDep, $arr + 30);
        }
        if ($dep <= $arr) {
            return false;
        }

        if (!isset($state['usedGlobal'][$mealId]) && isset($params['mandatory_set'][$mealId])) {
            $state['scheduledMandatoryCount']++;
        }
        $state['usedGlobal'][$mealId]       = true;
        $state['usedMealIdsToday'][$mealId] = true;
        $state['dayDiningCnt']++;
        $state['dayMealsScheduled']++;

        $state['dayKm']        += $km;
        $state['dayTravelMin'] += $travelMin;
        $state['legDistances'][] = $km;

        $badge = match ($mealType) {
            'an_sang' => '🍳 Bữa sáng',
            'an_trua' => '🍲 Bữa trưa',
            default   => '🍽️ Bữa tối',
        };

        $wVal = $params['day_weather'][$mealId][$slotBucket] ?? 50.0;
        $sVal = $params['day_season'][$mealId][$slotBucket] ?? 85.0;
        $blk  = $this->taoBlockHoatDong(
            $p,
            $arr,
            $dep,
            $km,
            $travelMin,
            $params['tong_nguoi'],
            $params['static_scores'][$mealId],
            $wVal,
            $params['weights6'],
            $params['ngan_sach'],
            isset($params['mandatory_set'][$mealId]),
            false,
            'am_thuc',
            null,
            $mealType,
            $badge,
            $params['target_per_stop'],
            $sVal,
            $params['season_code'] ?? null
        );
        if (!empty($params['strict_food_cap']) && !isset($params['mandatory_set'][$mealId])) {
            $curTransCost = $this->tinhChiPhiDiChuyen(
                (float) ($params['total_km_before_day'] ?? 0.0) + $state['dayKm'],
                (string) ($params['transport_mode'] ?? 'xe_may'),
                $params['tong_nguoi']
            );
            $fixedSoFar = (float) ($params['hotel_total_est'] ?? 0.0) + $state['totalTicketCost'] + $state['totalDiningCost'] + $curTransCost;
            $headroomTotal = max(0.0, $params['ngan_sach'] - $fixedSoFar);
            if ($blk['tong_gia'] > $headroomTotal) {
                $cappedTotal = floor($headroomTotal / 1000.0) * 1000.0;
                $perP = max(0.0, floor($cappedTotal / max(1, $params['tong_nguoi'])));
                $blk['gia_tham_khao'] = $perP;
                $blk['gia_moi_nguoi'] = $perP;
                $blk['tong_gia']      = $perP * max(1, $params['tong_nguoi']);
                $blk['chi_phi_hien_thi_label'] = $blk['tong_gia'] > 0
                    ? number_format($blk['tong_gia'], 0, '.', '.') . ' đ (tiết kiệm theo ngân sách)'
                    : 'Ăn uống tự túc linh hoạt (0 đ dự toán)';
            }
        }
        $state['dayTimeline'][]        = $blk;
        $state['activityStopScores'][] = $blk;
        $state['totalDiningCost']     += $blk['tong_gia'];

        $state['curTime']   = $dep + $params['buffer_min'];
        $state['curNodeId'] = $mealId;

        return true;
    }

    /**
     * Quét toàn bộ POIs (không giới hạn trong candidatePool) để chọn quán ăn phù hợp cho bữa Sáng/Trưa/Tối.
     */
    private function chonQuanAnTheoBua(
        string $mealType,
        array $pois,
        array $usedGlobal,
        array $usedMealIdsToday,
        array $distMatrix,
        ?string $curNodeId,
        int $curTime,
        int $windowEnd,
        ?string $returnNodeId,
        array $dayWeatherScores,
        array $daySeasonScores,
        array $staticScores,
        array $weights6,
        float $targetPerPersonPrice,
        float $maxAffordablePerPerson,
        array $mandatorySet,
        array $chromOrderMap = [],
        bool $boostMode = false,
        ?float $mealTierOverride = null
    ): ?string {
        $flagKey = match ($mealType) {
            'an_sang' => 'can_breakfast',
            'an_trua' => 'can_lunch',
            default   => 'can_dinner',
        };
        $slotBucket = match ($mealType) {
            'an_sang' => 'morning',
            'an_trua' => 'midday',
            default   => 'evening',
        };
        $mealKeyword = match ($mealType) {
            'an_sang' => 'ăn sáng',
            'an_trua' => 'ăn trưa',
            default   => 'ăn tối',
        };

        $isHueAddress = static function (?array $node): bool {
            if (!$node) return false;
            $addr = mb_strtolower((string) ($node['dia_chi'] ?? '') . ' ' . (string) ($node['ten_dia_diem'] ?? $node['ten_khach_san'] ?? ''));
            return str_contains($addr, 'thừa thiên huế')
                || str_contains($addr, 'thành phố huế')
                || str_contains($addr, 'lăng cô')
                || str_contains($addr, 'phú lộc')
                || str_contains($addr, 'sông hương');
        };
        $curNodeObj    = ($curNodeId && isset($pois[$curNodeId])) ? $pois[$curNodeId] : null;
        $retNodeObj    = ($returnNodeId && isset($pois[$returnNodeId])) ? $pois[$returnNodeId] : null;
        $curInHue      = $isHueAddress($curNodeObj);
        $retInHue      = $isHueAddress($retNodeObj);

        $candidates = [];
        $relaxedCandidates = [];
        foreach ($pois as $id => $p) {
            if (isset($usedMealIdsToday[$id])) {
                continue;
            }
            $isMand = isset($mandatorySet[$id]);
            $matchesFlag = !empty($p[$flagKey]) || ($isMand && !empty($p['is_dining']));
            $isGeneralEatery = !empty($p['is_dining']) && empty($p['is_cafe_snack']) && ($p['meal_slot_type'] ?? '') !== 'cafe';
            if (!$matchesFlag && !($mealTierOverride !== null && $mealTierOverride <= 45000.0 && $isGeneralEatery)) {
                continue;
            }
            // Không tự động chọn quán ăn tùy chọn ở Thừa Thiên Huế / Lăng Cô khi đang ở Đà Nẵng và về khách sạn Đà Nẵng
            if (!$isMand && !$curInHue && !$retInHue && $isHueAddress($p)) {
                continue;
            }
            // Với bữa tối khi kết thúc ngày về khách sạn Đà Nẵng, tránh vòng ngược sang tỉnh khác
            if ($mealType === 'an_toi' && !$isMand && !$retInHue && $isHueAddress($p)) {
                continue;
            }

            [$km, $travelMin] = $this->layChieuDaiDiChuyen($distMatrix, $curNodeId, $id);
            $waitMin = max(0, $p['open_min'] - ($curTime + $travelMin));
            if ($waitMin > ($isMand ? 90 : 35)) {
                continue;
            }
            $arr = max($curTime + $travelMin, $p['open_min']);
            $backMin = 0;
            $kmToReturn = 0.0;
            if ($returnNodeId !== null) {
                [$kmToReturn, $backMin] = $this->layChieuDaiDiChuyen($distMatrix, $id, $returnNodeId);
            }
            $effectiveBackMin = ($isMand && $km >= 25.0 && $mealType !== 'an_toi') ? 0 : $backMin;
            if ($arr + 25 > min($windowEnd - $effectiveBackMin, $p['close_min'])) {
                continue;
            }

            $entry = ['id' => $id, 'poi' => $p, 'km' => $km, 'km_to_return' => $kmToReturn, 'wait' => $waitMin];
            if ($matchesFlag) {
                $candidates[] = $entry;
            } else {
                $relaxedCandidates[] = $entry;
            }
        }

        if (empty($candidates) && empty($relaxedCandidates)) {
            return null;
        }
        if (empty($candidates)) {
            $candidates = $relaxedCandidates;
        }

        // Lọc ưu tiên không trùng toàn hành trình & vừa ngân sách bữa ăn
        $unusedCandidates = array_values(array_filter($candidates, fn($c) => !isset($usedGlobal[$c['id']])));
        $pool = !empty($unusedCandidates) ? $unusedCandidates : $candidates;

        $effectiveCap = null;
        if ($mealTierOverride !== null) {
            $effectiveCap = $maxAffordablePerPerson > 0.0
                ? min($mealTierOverride * 1.05, $maxAffordablePerPerson * 1.10)
                : ($mealTierOverride * 1.05);
        } elseif ($maxAffordablePerPerson > 0.0) {
            $effectiveCap = $maxAffordablePerPerson * 1.10;
        } else {
            // Ngân sách đang chạm trần: giới hạn theo mục tiêu bữa bình dân thay vì mở khóa toàn bộ nhà hàng đắt đỏ
            $effectiveCap = max(25000.0, min(45000.0, $targetPerPersonPrice));
        }

        $filterPoolByCap = static function (array $sourcePool, float $cap) use ($mandatorySet): array {
            return array_values(array_filter(
                $sourcePool,
                fn($c) => isset($mandatorySet[$c['id']]) || $c['poi']['gia_tham_khao'] <= $cap
            ));
        };

        $affordablePool = $filterPoolByCap($pool, $effectiveCap);
        if (empty($affordablePool) && $mealTierOverride !== null && !empty($relaxedCandidates)) {
            $unusedRelaxed = array_values(array_filter($relaxedCandidates, fn($c) => !isset($usedGlobal[$c['id']])));
            $relaxedPool   = !empty($unusedRelaxed) ? $unusedRelaxed : $relaxedCandidates;
            $affordablePool = $filterPoolByCap($relaxedPool, $effectiveCap);
            if (!empty($affordablePool)) {
                $pool = $affordablePool;
            }
        }

        if (!empty($affordablePool)) {
            $pool = $affordablePool;
        } else {
            $fallbackPool = !empty($relaxedCandidates) ? array_merge($pool, $relaxedCandidates) : $pool;
            usort($fallbackPool, function ($a, $b) {
                $cmp = $a['poi']['gia_tham_khao'] <=> $b['poi']['gia_tham_khao'];
                return ($cmp !== 0) ? $cmp : ($a['km'] <=> $b['km']);
            });
            return $fallbackPool[0]['id'];
        }

        $bestId    = null;
        $bestScore = -PHP_FLOAT_MAX;

        foreach ($pool as $c) {
            $id  = $c['id'];
            $p   = $c['poi'];
            $gia = (float) $p['gia_tham_khao'];

            $pVal = $staticScores[$id]['p'] ?? 50.0;
            $rVal = $staticScores[$id]['r'] ?? 80.0;
            $wVal = $dayWeatherScores[$id][$slotBucket] ?? 50.0;
            $sVal = $daySeasonScores[$id][$slotBucket] ?? 85.0;
            if ($mealType === 'an_toi' && $returnNodeId !== null && !isset($mandatorySet[$id])) {
                [$directBackKm] = $this->layChieuDaiDiChuyen($distMatrix, $curNodeId, $returnNodeId);
                $detourKm = max(0.0, ($c['km'] + ($c['km_to_return'] ?? 0.0)) - $directBackKm);
                $dVal = max(0.0, 100.0 - ($detourKm * 5.5) - (($c['km_to_return'] ?? 0.0) * 2.5));
            } else {
                $dVal = max(0.0, 100.0 - ($c['km'] * 5.0));
            }

            if ($gia <= 0.0) {
                $cMeal = 30.0;
            } else {
                $diffRatio = abs($gia - $targetPerPersonPrice) / max(30000.0, $targetPerPersonPrice);
                $cMeal = max(15.0, 100.0 - ($diffRatio * 55.0));
                if ($boostMode && $gia >= $targetPerPersonPrice * 0.85) {
                    $cMeal = min(100.0, $cMeal + 15.0);
                }
            }

            $score = (1.30 * $weights6['so_thich'] * $pVal)
                + ($weights6['khoang_cach'] * $dVal)
                + ($weights6['thoi_tiet'] * $wVal)
                + (1.30 * $weights6['mua_du_lich'] * $sVal)
                + ($weights6['chi_phi'] * $cMeal)
                + ($weights6['danh_gia'] * $rVal)
                - ($c['wait'] * 0.8);

            $textLower = mb_strtolower($p['ten_dia_diem'] . ' ' . $p['raw_tags']);
            // Tránh lặp cùng loại món ăn (VD: bún chả cá sáng -> bún chả cá trưa) trong cùng một ngày
            if (!empty($usedMealIdsToday)) {
                $dishGroups = ['bún chả cá', 'mì quảng', 'bánh tráng cuốn', 'cơm gà', 'phở', 'bún bò', 'bánh xèo', 'bánh căn', 'bánh mì', 'cao lầu', 'hải sản', 'bánh canh'];
                $usedDishText = '';
                foreach (array_keys($usedMealIdsToday) as $prevMealId) {
                    if (isset($pois[$prevMealId])) {
                        $usedDishText .= ' ' . mb_strtolower($pois[$prevMealId]['ten_dia_diem'] ?? '');
                    }
                }
                foreach ($dishGroups as $dg) {
                    if (str_contains($usedDishText, $dg) && str_contains($textLower, $dg)) {
                        $score -= 45.0;
                        break;
                    }
                }
            }
            if (str_contains($textLower, $mealKeyword)) {
                $score += 14.0;
            }
            if ($mealType === 'an_trua') {
                foreach (['cơm niêu', 'cơm gà', 'bánh tráng cuốn', 'cao lầu', 'mì quảng', 'bếp cuốn', 'madame lân', 'ăn trưa'] as $lk) {
                    if (str_contains($textLower, $lk)) {
                        $score += 18.0;
                        break;
                    }
                }
                if (!isset($mandatorySet[$id]) && (str_contains($textLower, 'quán nướng') || str_contains($textLower, 'lẩu') || str_contains($textLower, 'nhậu') || str_contains($textLower, 'hải sản') || $gia >= 260000.0)) {
                    $score -= 20.0;
                }
            } elseif ($mealType === 'an_toi') {
                foreach (['hải sản', 'nướng', 'lẩu', 'ăn tối', 'nhà hàng'] as $dk) {
                    if (str_contains($textLower, $dk)) {
                        $score += 18.0;
                        break;
                    }
                }
            }
            if (isset($mandatorySet[$id]) && !isset($usedGlobal[$id])) {
                $score += 220.0;
            }
            if (isset($chromOrderMap[$id])) {
                $score += max(0.0, 10.0 - ($chromOrderMap[$id] * 0.35));
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestId    = $id;
            }
        }

        return $bestId;
    }

    private function tinhTargetGiaBuaAn(
        float $nganSach,
        int $soNgay,
        int $tongNguoi,
        float $hotelTotalCost,
        ?float $mealOverride,
        bool $boostMode
    ): array {
        $budgetPerPersonDay = $nganSach / max(1, $soNgay * $tongNguoi);
        $remainingPerPersonMeal = max(25000.0, ($nganSach - $hotelTotalCost) / max(1, $soNgay * $tongNguoi * 3));

        if ($mealOverride !== null) {
            $cap = max(25000.0, $mealOverride);
            return [
                'an_sang' => min(45000.0, $cap),
                'an_trua' => $cap,
                'an_toi'  => $cap,
            ];
        }

        if ($budgetPerPersonDay >= 2000000) {
            $targets = ['an_sang' => 55000.0, 'an_trua' => 200000.0, 'an_toi' => 340000.0];
        } elseif ($budgetPerPersonDay >= 1000000) {
            $targets = ['an_sang' => 45000.0, 'an_trua' => 140000.0, 'an_toi' => 240000.0];
        } elseif ($budgetPerPersonDay >= 550000) {
            $targets = ['an_sang' => 40000.0, 'an_trua' => 95000.0, 'an_toi' => 160000.0];
        } else {
            $targets = ['an_sang' => 35000.0, 'an_trua' => 55000.0, 'an_toi' => 95000.0];
        }

        if ($boostMode) {
            $targets['an_trua'] = min(300000.0, round($targets['an_trua'] * 1.35, -3));
            $targets['an_toi']  = min(420000.0, round($targets['an_toi'] * 1.35, -3));
        }

        $targets['an_trua'] = min($targets['an_trua'], max(40000.0, $remainingPerPersonMeal * 1.25));
        $targets['an_toi']  = min($targets['an_toi'], max(50000.0, $remainingPerPersonMeal * 1.65));

        return $targets;
    }

    private function tinhDiemChiPhiDiemDung(float $tongGia, float $nganSach, float $targetPerStopSpend): float
    {
        if ($targetPerStopSpend >= 100000.0) {
            if ($tongGia <= 0.0) {
                return 68.0;
            }
            if ($tongGia <= $targetPerStopSpend * 1.6) {
                $diffRatio = abs($tongGia - $targetPerStopSpend) / max(1.0, $targetPerStopSpend);
                return max(65.0, 98.0 - ($diffRatio * 22.0));
            }
            return max(15.0, 85.0 - (($tongGia / max(1.0, $nganSach)) * 90.0));
        }

        return $tongGia <= 0.0
            ? 95.0
            : max(10.0, 95.0 - (($tongGia / max(1.0, $nganSach)) * 100.0));
    }

    private function timPoiNuiCaNgayPhuHop(
        array $remainingIds,
        array $usedGlobal,
        array $pois,
        array $mandatorySet,
        float $nganSach,
        int $tongNguoi,
        float $spentTicket
    ): ?string {
        foreach ($remainingIds as $idx => $id) {
            if (isset($usedGlobal[$id]) || !isset($pois[$id])) {
                continue;
            }
            if (!$pois[$id]['is_full_day_mount']) {
                continue;
            }
            $cost = $pois[$id]['gia_tham_khao'] * $tongNguoi;
            if (!isset($mandatorySet[$id]) && ($spentTicket + $cost) > $nganSach * 0.65) {
                continue;
            }
            // Chỉ ưu tiên đứng đầu ngày nếu nó là điểm bắt buộc hoặc nằm trong nhóm top đầu chromosome
            if (isset($mandatorySet[$id]) || $idx <= 4) {
                return $id;
            }
        }
        return null;
    }

    private function chonPoiTiepTheoChoKhungGio(
        array $remainingIds,
        array $usedGlobal,
        array $pois,
        array $distMatrix,
        ?string $curNodeId,
        int $curTime,
        int $windowEnd,
        ?string $returnNodeId,
        float $dwellMult,
        int $bufferMin,
        array $dayWeatherScores,
        array $daySeasonScores,
        string $seasonCode,
        array $staticScores,
        array $weights6,
        array $mandatorySet,
        ?string $dragonPinnedId,
        string $slotBucket,
        int $dayDiningCnt,
        array $usedCatsToday,
        bool $allowDining = false,
        bool $allowCafeSnack = false,
        float $targetPerStopSpend = 0.0,
        bool $boostMode = false,
        float $maxPerPersonCost = INF,
        int $tongNguoi = 1,
        bool $uncappedScan = false,
        float $maxDistKm = INF,
        string $transportMode = 'xe_may'
    ): ?string {
        $bestId    = null;
        $bestScore = -PHP_FLOAT_MAX;
        $scanLimit = 0;

        foreach ($remainingIds as $orderIdx => $id) {
            if (isset($usedGlobal[$id]) || !isset($pois[$id])) {
                continue;
            }
            $p = $pois[$id];

            if ($p['is_full_day_mount'] && !isset($mandatorySet[$id])) {
                continue;
            }
            if ($dragonPinnedId !== null && $id === $dragonPinnedId) {
                continue;
            }
            // Mọi địa điểm Giải trí đêm (DM08) & cầu ngắm đèn đêm chỉ xếp vào khung buổi tối (evening), không đưa lên sáng/trưa/chiều
            if ($slotBucket !== 'evening' && !empty($p['is_nightlife'])) {
                continue;
            }
            if ($p['is_dining'] && !isset($mandatorySet[$id])) {
                if (!empty($p['is_cafe_snack'])) {
                    if (!$allowCafeSnack) {
                        continue;
                    }
                } elseif (!$allowDining) {
                    continue;
                }
            }
            if (!isset($mandatorySet[$id]) && $maxPerPersonCost < INF && $p['gia_tham_khao'] > $maxPerPersonCost) {
                continue;
            }

            [$km, $travelMin] = $this->layChieuDaiDiChuyen($distMatrix, $curNodeId, $id);
            if ($maxDistKm < INF && $km > $maxDistKm && !isset($mandatorySet[$id])) {
                continue;
            }
            // Không chặn các điểm tham quan miễn phí (0đ) ở gần (<= 12km) để tránh buổi sáng/chiều bị trống điểm chơi
            if (!isset($mandatorySet[$id]) && $maxPerPersonCost < INF && $km > 0.0 && $transportMode !== 'di_bo' && ($p['gia_tham_khao'] > 0 || $km > 12.0)) {
                $rateKm = ($transportMode === 'o_to') ? (9000.0 * max(1, (int) ceil($tongNguoi / 4))) : (1200.0 * max(1, (int) ceil($tongNguoi / 2)));
                $estMovePerPerson = ($km * $rateKm) / max(1, $tongNguoi);
                if (($p['gia_tham_khao'] + $estMovePerPerson) > $maxPerPersonCost) {
                    continue;
                }
            }
            $waitMin = max(0, $p['open_min'] - ($curTime + $travelMin));
            $arr     = max($curTime + $travelMin, $p['open_min']);

            if ($waitMin > 45) {
                continue;
            }

            $minStay = 35;
            $backMin = 0;
            if ($returnNodeId !== null) {
                [, $backMin] = $this->layChieuDaiDiChuyen($distMatrix, $id, $returnNodeId);
            }
            $effectiveBackMin = (isset($mandatorySet[$id]) && $km >= 25.0 && $slotBucket !== 'evening') ? 0 : $backMin;
            $latestDep = min($windowEnd - $effectiveBackMin, $p['close_min']);
            if ($arr + $minStay > $latestDep) {
                continue;
            }

            $scanLimit++;
            $pVal = $staticScores[$id]['p'];
            $rVal = $staticScores[$id]['r'];
            $wVal = $dayWeatherScores[$id][$slotBucket] ?? 50.0;
            $sVal = $daySeasonScores[$id][$slotBucket] ?? 75.0;
            $dVal = max(0.0, 100.0 - ($km * 4.2));
            $cVal = $this->tinhDiemChiPhiDiemDung((float) $p['gia_tham_khao'] * max(1, $tongNguoi), max(1.0, $targetPerStopSpend * 6.0), $targetPerStopSpend);

            $score = (1.30 * $weights6['so_thich'] * $pVal)
                + ($weights6['khoang_cach'] * $dVal)
                + ($weights6['thoi_tiet'] * $wVal)
                + (1.30 * $weights6['mua_du_lich'] * $sVal)
                + ($weights6['chi_phi'] * $cVal)
                + ($weights6['danh_gia'] * $rVal)
                - ($waitMin * 0.8);

            if ($seasonCode === 'mua_dong' && $sVal <= 32.0 && !isset($mandatorySet[$id])) {
                $score -= ($p['ma_danh_muc'] === 'DM06') ? 28.0 : 16.0;
            }
            if ($pVal <= 20.0 && !isset($mandatorySet[$id])) {
                $score -= 10.0;
            }
            if (isset($mandatorySet[$id])) {
                $score += 120.0;
            }
            $score += max(0.0, 26.0 - ($orderIdx * 1.3));

            if ($boostMode && $p['gia_tham_khao'] >= 40000.0 && $p['gia_tham_khao'] <= $maxPerPersonCost) {
                $score += 22.0;
            }
            if ($slotBucket === 'evening' && $p['is_nightlife']) {
                $score += 18.0;
            }
            if ($slotBucket !== 'evening' && $p['is_nightlife'] && !isset($mandatorySet[$id])) {
                $score -= 14.0;
            }

            $catCnt = $usedCatsToday[$p['ma_danh_muc']] ?? 0;
            if ($catCnt > 0) {
                $score -= ($catCnt * 12.0);
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestId    = $id;
            }

            if (!$uncappedScan && $scanLimit >= 16 && $bestId !== null && !isset($mandatorySet[$id])) {
                break;
            }
        }

        return $bestId;
    }

    private function layChieuDaiDiChuyen(array $distMatrix, ?string $fromId, ?string $toId): array
    {
        if (!$fromId || !$toId || $fromId === $toId) {
            return [0.0, 0];
        }
        if (isset($distMatrix[$fromId][$toId])) {
            return [$distMatrix[$fromId][$toId]['km'], $distMatrix[$fromId][$toId]['min']];
        }
        return [3.5, 10];
    }

    private function daCoTrongNgay(array $dayTimeline, string $maDiaDiem): bool
    {
        foreach ($dayTimeline as $st) {
            if (($st['ma_dia_diem'] ?? '') === $maDiaDiem) {
                return true;
            }
        }
        return false;
    }

    private function chuanHoaKhungGioTrongNgay(array $stops, int $dayStart, int $dayEnd): array
    {
        $prevEnd = $dayStart;
        $count   = count($stops);

        for ($i = 0; $i < $count; $i++) {
            $s = $stops[$i]['_start_min'];
            $e = $stops[$i]['_end_min'];

            if ($i > 0 && $s < $prevEnd) {
                $shift = $prevEnd - $s;
                $s     = $prevEnd;
                $e    += $shift;
            }
            if ($e <= $s) {
                $e = $s + 15;
            }
            $lastIsHotel = !empty($stops[$count - 1]['la_diem_nghi_khach_san']);
            if ($i < $count - 1) {
                $maxAllowedEnd = $lastIsHotel ? ($dayEnd - 15) : $dayEnd;
                if ($e > $maxAllowedEnd) {
                    $e = max($s + 15, $maxAllowedEnd);
                }
            }
            if ($i === $count - 1 && $lastIsHotel) {
                $e = $dayEnd;
                if ($s > $dayEnd - 10) {
                    $s = $dayEnd - 15;
                }
            }

            $startStr = $this->formatMinutes($s);
            $endStr   = $this->formatMinutes($e);
            $stops[$i]['_start_min']  = $s;
            $stops[$i]['_end_min']    = $e;
            $stops[$i]['gio_bat_dau'] = $startStr;
            $stops[$i]['gio_ket_thuc'] = $endStr;
            $stops[$i]['khung_gio']   = "{$startStr} - {$endStr}";
            $prevEnd = $e;
        }

        return $stops;
    }

    private function taoBlockKhachSan(
        array $hotel,
        string $loaiDiemDung,
        int $startMin,
        int $endMin,
        string $moTaHoatDong,
        float $distKm = 0.0,
        int $travelMin = 0,
        int $soPhong = 1,
        int $tongNguoi = 1,
        bool $tinhTienDem = false
    ): array {
        $startStr     = $this->formatMinutes($startMin);
        $endStr       = $this->formatMinutes($endMin);
        $soDem        = (int) ($hotel['so_dem'] ?? 0);
        $giaPhong     = (float) ($hotel['gia_phong'] ?? 0.0);
        $linkDatPhong = (string) ($hotel['link_dat_phong'] ?? '');

        if ($loaiDiemDung === 'khach_san_ve_dem' && $tinhTienDem) {
            $demCost        = $giaPhong * max(1, $soPhong);
            $giaThamKhao    = $giaPhong;
            $giaMoiNguoi    = (float) round($demCost / max(1, $tongNguoi));
            $tongGia        = $demCost;
            $laDemTinhTien  = true;
            $chiPhiLabel    = number_format($demCost, 0, '.', '.') . " đ ({$soPhong} phòng × " . number_format($giaPhong, 0, '.', '.') . ' đ/đêm)';
        } else {
            $giaThamKhao   = 0.0;
            $giaMoiNguoi   = 0.0;
            $tongGia       = 0.0;
            $laDemTinhTien = false;
            $chiPhiLabel   = match ($loaiDiemDung) {
                'khach_san_xuat_phat' => $soDem > 0
                    ? 'Đã tính vào tiền phòng lưu trú'
                    : 'Điểm xuất phát trong ngày (0 đêm lưu trú)',
                'khach_san_nghi_trua' => 'Nghỉ trưa tại phòng (đã tính vào tiền phòng đêm)',
                default               => 'Kết thúc lịch trình / Trả phòng (không tính thêm đêm)',
            };
        }

        return [
            'ma_dia_diem'              => $hotel['ma_dia_diem'],
            'ma_danh_muc'              => 'DM09',
            'ten_danh_muc'             => 'Khách sạn & Nghỉ ngơi',
            'ten_dia_diem'             => $hotel['ten_khach_san'],
            'ten_dia_diem_goc'         => $hotel['ten_khach_san'],
            'loai_diem_dung'           => $loaiDiemDung,
            'loai_bua_an'              => null,
            'badge_bua_an'             => null,
            'la_diem_nghi_khach_san'   => true,
            'la_diem_nghi_tai_cho'     => false,
            'la_su_kien_cau_rong'      => false,
            'badge_su_kien'            => null,
            'vi_do'                    => $hotel['vi_do'],
            'kinh_do'                  => $hotel['kinh_do'],
            'gia_tham_khao'            => $giaThamKhao,
            'gia_moi_nguoi'            => $giaMoiNguoi,
            'tong_gia'                 => $tongGia,
            'so_phong'                 => $soPhong,
            'la_dem_tinh_tien'         => $laDemTinhTien,
            'link_dat_phong'           => $linkDatPhong,
            'chi_phi_hien_thi_label'   => $chiPhiLabel,
            'tags'                     => [],
            'the_khop_voi_nguoi_dung'  => [],
            'avg_rating'               => $hotel['avg_rating'],
            'hinh_anh'                 => $hotel['hinh_anh'],
            'mo_ta'                    => $moTaHoatDong,
            'dia_chi'                  => $hotel['dia_chi'],
            'gio_mo_cua'               => '00:00:00',
            'gio_dong_cua'             => '23:59:59',
            'thoi_luong'               => max(15, $endMin - $startMin),
            '_start_min'               => $startMin,
            '_end_min'                 => $endMin,
            'gio_bat_dau'              => $startStr,
            'gio_ket_thuc'             => $endStr,
            'khung_gio'                => "{$startStr} - {$endStr}",
            'dist_km'                  => round($distKm, 1),
            'khoang_cach_km'           => round($distKm, 1),
            'thoi_gian_di_chuyen_phut' => $travelMin,
            'is_outdoor'               => false,
            'is_indoor'                => true,
            'duoc_chon_thu_cong'       => false,
            'fitness_score'            => $hotel['fitness_score'],
            'scores_detail'            => ['p' => 80, 'd' => 95, 'w' => 95, 's' => 90, 'c' => 90, 'r' => round(($hotel['avg_rating'] / 5) * 100)],
            'khop_mua_label'           => null,
            'khop_the'                 => '🏨 Điểm neo lưu trú',
            'mo_ta_vi_tri'             => $moTaHoatDong,
        ];
    }

    private function taoBlockNghiTruaTaiCho(
        array $mountainPoi,
        int $midStart,
        int $midEnd,
        int $tongNguoi = 1,
        float $lunchPerPerson = 180000.0
    ): array {
        $startStr = $this->formatMinutes($midStart);
        $endStr   = $this->formatMinutes($midEnd);
        $moTa     = "Ăn trưa & nghỉ ngơi tại khu vực {$mountainPoi['ten_dia_diem']} (không quay về khách sạn giữa trưa do điểm tham quan ở vùng núi xa).";
        $tongGia  = (float) round($lunchPerPerson * max(1, $tongNguoi));
        $label    = number_format($tongGia, 0, '.', '.') . ' đ (' . number_format($lunchPerPerson, 0, '.', '.') . ' đ/người)';

        return [
            'ma_dia_diem'              => $mountainPoi['ma_dia_diem'],
            'ma_danh_muc'              => $mountainPoi['ma_danh_muc'],
            'ten_danh_muc'             => 'Nghỉ trưa tại điểm tham quan',
            'ten_dia_diem'             => "Ăn trưa & nghỉ ngơi tại {$mountainPoi['ten_dia_diem']}",
            'ten_dia_diem_goc'         => $mountainPoi['ten_dia_diem'],
            'loai_diem_dung'           => 'nghi_trua_tai_cho',
            'loai_bua_an'              => 'an_trua',
            'badge_bua_an'             => '🍲 Bữa trưa tại khu du lịch',
            'la_diem_nghi_khach_san'   => false,
            'la_diem_nghi_tai_cho'     => true,
            'la_su_kien_cau_rong'      => false,
            'badge_su_kien'            => null,
            'vi_do'                    => $mountainPoi['vi_do'],
            'kinh_do'                  => $mountainPoi['kinh_do'],
            'gia_tham_khao'            => $lunchPerPerson,
            'gia_moi_nguoi'            => $lunchPerPerson,
            'tong_gia'                 => $tongGia,
            'so_phong'                 => 0,
            'la_dem_tinh_tien'         => false,
            'link_dat_phong'           => '',
            'chi_phi_hien_thi_label'   => $label,
            'tags'                     => $mountainPoi['tags'],
            'the_khop_voi_nguoi_dung'  => [],
            'avg_rating'               => $mountainPoi['avg_rating'],
            'hinh_anh'                 => $mountainPoi['hinh_anh'],
            'mo_ta'                    => $moTa,
            'dia_chi'                  => $mountainPoi['dia_chi'],
            'gio_mo_cua'               => $mountainPoi['gio_mo_cua'],
            'gio_dong_cua'             => $mountainPoi['gio_dong_cua'],
            'thoi_luong'               => $midEnd - $midStart,
            '_start_min'               => $midStart,
            '_end_min'                 => $midEnd,
            'gio_bat_dau'              => $startStr,
            'gio_ket_thuc'             => $endStr,
            'khung_gio'                => "{$startStr} - {$endStr}",
            'dist_km'                  => 0.0,
            'khoang_cach_km'           => 0.0,
            'thoi_gian_di_chuyen_phut' => 0,
            'is_outdoor'               => false,
            'is_indoor'                => true,
            'duoc_chon_thu_cong'       => false,
            'fitness_score'            => 88.0,
            'scores_detail'            => ['p' => 85, 'd' => 100, 'w' => 90, 's' => 88, 'c' => 85, 'r' => 88],
            'khop_mua_label'           => null,
            'khop_the'                 => '🍲 Bữa trưa tại khu du lịch',
            'mo_ta_vi_tri'             => $moTa,
        ];
    }

    private function taoBlockHoatDong(
        array $poi,
        int $startMin,
        int $endMin,
        float $distKm,
        int $travelMin,
        int $tongNguoi,
        array $staticScore,
        float $weatherScore,
        array $weights6,
        float $nganSach,
        bool $isMandatory,
        bool $isDragonWeekendEvent,
        ?string $overrideLoai = null,
        ?string $overrideNote = null,
        ?string $loaiBuaAn = null,
        ?string $badgeBuaAn = null,
        float $targetPerStopSpend = 0.0,
        float $seasonScore = 75.0,
        ?string $seasonCode = null
    ): array {
        $gia      = $tongNguoi > 0 ? $poi['gia_tham_khao'] : 0.0;
        $tongGia  = $gia * $tongNguoi;
        $dScore   = max(0.0, 100.0 - ($distKm * 4.5));
        $cScore   = $this->tinhDiemChiPhiDiemDung($tongGia, $nganSach, $targetPerStopSpend);
        $fitScore = ($weights6['so_thich'] * $staticScore['p'])
            + ($weights6['khoang_cach'] * $dScore)
            + ($weights6['thoi_tiet'] * $weatherScore)
            + ($weights6['mua_du_lich'] * $seasonScore)
            + ($weights6['chi_phi'] * $cScore)
            + ($weights6['danh_gia'] * $staticScore['r']);

        $khopMuaLabel = null;
        if ($seasonScore >= 90.0 && $seasonCode !== null && isset(self::SEASON_METADATA[$seasonCode])) {
            $meta = self::SEASON_METADATA[$seasonCode];
            $shortSeason = match ($seasonCode) {
                'mua_xuan' => 'Mùa Xuân',
                'mua_he'   => 'Mùa Hè',
                'mua_thu'  => 'Mùa Thu',
                default    => 'Mùa Đông',
            };
            $khopMuaLabel = "{$meta['emoji']} Rất hợp {$shortSeason}";
        }

        $loai = $overrideLoai ?? ($isDragonWeekendEvent
            ? 'su_kien_dac_biet'
            : ($loaiBuaAn !== null ? 'am_thuc' : ($poi['is_dining'] ? 'am_thuc' : ($poi['is_nightlife'] ? 'giai_tri_dem' : 'tham_quan'))));

        $startStr = $this->formatMinutes($startMin);
        $endStr   = $this->formatMinutes($endMin);

        $khopThe = '';
        if ($isDragonWeekendEvent) {
            $khopThe = '🔥 Sự kiện cuối tuần: Cầu Rồng phun lửa 21:00';
        } elseif ($badgeBuaAn !== null) {
            $khopThe = $badgeBuaAn . (!empty($poi['tags']) ? ' • #' . implode(', #', array_slice($poi['tags'], 0, 2)) : '');
        } elseif (!empty($poi['tags'])) {
            $khopThe = '#' . implode(', #', array_slice($poi['tags'], 0, 3));
        }

        $moTaViTri = $overrideNote ?? ("Cách chặng trước " . round($distKm, 1) . "km"
            . ($travelMin > 0 ? " (~{$travelMin} phút di chuyển)" : ''));

        if ($tongGia <= 0.0) {
            $chiPhiLabel = 'Miễn phí';
        } elseif ($tongNguoi > 1) {
            $chiPhiLabel = number_format($tongGia, 0, '.', '.') . ' đ (' . number_format($gia, 0, '.', '.') . ' đ/người)';
        } else {
            $chiPhiLabel = number_format($tongGia, 0, '.', '.') . ' đ';
        }

        return [
            'ma_dia_diem'              => $poi['ma_dia_diem'],
            'ma_danh_muc'              => $poi['ma_danh_muc'],
            'ten_danh_muc'             => $poi['ten_danh_muc'],
            'ten_dia_diem'             => $poi['ten_dia_diem'],
            'ten_dia_diem_goc'         => $poi['ten_dia_diem'],
            'loai_diem_dung'           => $loai,
            'loai_bua_an'              => $loaiBuaAn,
            'badge_bua_an'             => $badgeBuaAn,
            'la_diem_nghi_khach_san'   => false,
            'la_diem_nghi_tai_cho'     => false,
            'la_su_kien_cau_rong'      => $isDragonWeekendEvent,
            'badge_su_kien'            => $isDragonWeekendEvent ? '🔥 Phun lửa & nước 21:00 (Thứ 6/7/CN)' : null,
            'vi_do'                    => $poi['vi_do'],
            'kinh_do'                  => $poi['kinh_do'],
            'gia_tham_khao'            => $gia,
            'gia_moi_nguoi'            => $gia,
            'tong_gia'                 => $tongGia,
            'so_phong'                 => 0,
            'la_dem_tinh_tien'         => false,
            'link_dat_phong'           => '',
            'chi_phi_hien_thi_label'   => $chiPhiLabel,
            'tags'                     => $poi['tags'],
            'the_khop_voi_nguoi_dung'  => $staticScore['matched_tags'] ?? [],
            'avg_rating'               => $poi['avg_rating'],
            'hinh_anh'                 => $poi['hinh_anh'],
            'mo_ta'                    => $overrideNote ?: $poi['mo_ta'],
            'dia_chi'                  => $poi['dia_chi'],
            'gio_mo_cua'               => $poi['gio_mo_cua'],
            'gio_dong_cua'             => $poi['gio_dong_cua'],
            'thoi_luong'               => max(15, $endMin - $startMin),
            '_start_min'               => $startMin,
            '_end_min'                 => $endMin,
            'gio_bat_dau'              => $startStr,
            'gio_ket_thuc'             => $endStr,
            'khung_gio'                => "{$startStr} - {$endStr}",
            'dist_km'                  => round($distKm, 1),
            'khoang_cach_km'           => round($distKm, 1),
            'thoi_gian_di_chuyen_phut' => $travelMin,
            'is_outdoor'               => $poi['is_outdoor'],
            'is_indoor'                => $poi['is_indoor'],
            'duoc_chon_thu_cong'       => $isMandatory,
            'fitness_score'            => round(min(99.5, $fitScore), 1),
            'scores_detail'            => [
                'p' => round($staticScore['p']),
                'd' => round($dScore),
                'w' => round($weatherScore),
                's' => round($seasonScore),
                'c' => round($cScore),
                'r' => round($staticScore['r']),
            ],
            'khop_mua_label'           => $khopMuaLabel,
            'khop_the'                 => $khopThe,
            'mo_ta_vi_tri'             => $moTaViTri,
        ];
    }

    private function tinhChiPhiDiChuyen(float $totalKm, string $transportMode, int $tongNguoi): float
    {
        if ($totalKm <= 0.0 || $transportMode === 'di_bo') {
            return 0.0;
        }
        if ($transportMode === 'o_to') {
            $cars = max(1, (int) ceil($tongNguoi / 4));
            return (float) round(max(30000.0, $totalKm * 9000.0 * $cars), -3);
        }
        // xe_may
        $bikes = max(1, (int) ceil($tongNguoi / 2));
        return (float) round(max(10000.0, $totalKm * 1200.0 * $bikes), -3);
    }

    private function tinhChiPhiAnUongTong(
        float $scheduledDiningCost,
        array $scheduledDiningDays,
        int $soNgay,
        int $tongNguoi,
        float $nganSach,
        float $otherFixedCosts,
        ?float $mealTierOverride,
        bool $strictFoodCap = false
    ): float {
        $remainingBudget = max(0.0, $nganSach - $otherFixedCosts - $scheduledDiningCost);
        if ($strictFoodCap && ($otherFixedCosts + $scheduledDiningCost) > $nganSach) {
            return max(0.0, round(max(0.0, $nganSach - $otherFixedCosts), -3));
        }
        $budgetPerPersonDay = $nganSach / max(1, $soNgay * $tongNguoi);

        if ($mealTierOverride !== null) {
            $mealPerSlot = $mealTierOverride;
        } elseif ($budgetPerPersonDay >= 1500000) {
            $mealPerSlot = 150000.0;
        } elseif ($budgetPerPersonDay >= 700000) {
            $mealPerSlot = 90000.0;
        } elseif ($budgetPerPersonDay >= 350000) {
            $mealPerSlot = 55000.0;
        } else {
            $mealPerSlot = 35000.0;
        }

        // Mỗi ngày cần đủ 3 bữa (Sáng - Trưa - Tối); chỉ bù tối thiểu nếu ngày nào bị thiếu bữa
        $unscheduledMealSlots = 0;
        for ($d = 0; $d < $soNgay; $d++) {
            $cnt = $scheduledDiningDays[$d] ?? 0;
            $unscheduledMealSlots += max(0, 3 - $cnt);
        }

        if ($unscheduledMealSlots === 0) {
            return round($scheduledDiningCost, -3);
        }

        $baselineExtraFood = $unscheduledMealSlots * $tongNguoi * $mealPerSlot;
        if ($scheduledDiningCost + $baselineExtraFood + $otherFixedCosts > $nganSach) {
            $baselineExtraFood = min($baselineExtraFood, $remainingBudget);
        }

        return round($scheduledDiningCost + max(0.0, $baselineExtraFood), -3);
    }

    /**
     * Sửa lỗi ngân sách nghiêm ngặt:
     * Đảm bảo tong_chi_phi <= ngan_sach bằng cách:
     *  1) Nếu khách sạn không do user khóa thủ công, thử chuyển sang khách sạn phù hợp giá rẻ hơn
     *  2) Hạ định mức bữa ăn (vẫn giữ đủ 3 bữa/ngày)
     *  3) Loại bỏ/thay thế các POI trả phí không bắt buộc (ưu tiên giữ POI miễn phí 0đ & mandatory POIs)
     */
    private function suaLoiNganSach(
        array $solution,
        array $bestChromosome,
        array $candidatePool,
        array $allScoredHotels,
        ?string $explicitHotelId,
        array $context
    ): array {
        $nganSach     = $context['ngan_sach'];
        $pois         = $context['pois'];
        $mandatorySet = array_flip($context['mandatory_ids']);
        $currentSol   = $solution;
        $currentHotel = $context['anchor_hotel'];
        $currentChrom = $bestChromosome;

        if ($currentSol['tong_chi_phi'] <= $nganSach) {
            return ['solution' => $currentSol, 'hotel' => $currentHotel, 'chromosome' => $currentChrom, 'context' => $context];
        }

        // Bước 1: Nếu không ép buộc khách sạn từ trang kết quả, thử các khách sạn rẻ hơn & bật skip nghỉ trưa KS nếu cần
        if (!$explicitHotelId && !empty($allScoredHotels) && $context['so_dem'] > 0) {
            $cheaperHotels = $allScoredHotels;
            usort($cheaperHotels, fn($a, $b) => $a['tong_chi_phi_luu_tru'] <=> $b['tong_chi_phi_luu_tru']);

            foreach ($cheaperHotels as $candHotel) {
                if ($candHotel['tong_chi_phi_luu_tru'] >= ($currentHotel['tong_chi_phi_luu_tru'] ?? PHP_FLOAT_MAX)) {
                    continue;
                }
                $tryCtx                 = $context;
                $tryCtx['anchor_hotel'] = $candHotel;
                $trySol                 = $this->decodeChromosome($currentChrom, $tryCtx);

                if ($trySol['tong_chi_phi'] < $currentSol['tong_chi_phi']) {
                    $currentSol   = $trySol;
                    $currentHotel = $candHotel;
                    $context      = $tryCtx;
                }
                if ($currentSol['tong_chi_phi'] <= $nganSach) {
                    return ['solution' => $currentSol, 'hotel' => $currentHotel, 'chromosome' => $currentChrom, 'context' => $context];
                }
            }
        }

        // Bước 2: Bỏ quay về KS giữa trưa + đổi sang quán ăn bình dân hơn
        foreach ([true, false] as $skipMiddayTry) {
            if (!$skipMiddayTry) continue;
            $tryCtx = $context;
            $tryCtx['skip_midday_hotel_return'] = true;
            $trySol = $this->decodeChromosome($currentChrom, $tryCtx);
            if ($trySol['tong_chi_phi'] < $currentSol['tong_chi_phi']) {
                $currentSol = $trySol;
                $context    = $tryCtx;
            }
            if ($currentSol['tong_chi_phi'] <= $nganSach) {
                return ['solution' => $currentSol, 'hotel' => $currentHotel, 'chromosome' => $currentChrom, 'context' => $context];
            }
        }
        foreach ([60000.0, 45000.0, 35000.0, 25000.0, 15000.0] as $mealOverride) {
            $tryCtx                       = $context;
            $tryCtx['meal_tier_override'] = $mealOverride;
            $trySol                       = $this->decodeChromosome($currentChrom, $tryCtx);
            if ($trySol['tong_chi_phi'] < $currentSol['tong_chi_phi']) {
                $currentSol = $trySol;
                $context    = $tryCtx;
            }
            if ($currentSol['tong_chi_phi'] <= $nganSach) {
                return ['solution' => $currentSol, 'hotel' => $currentHotel, 'chromosome' => $currentChrom, 'context' => $context];
            }
        }

        // Bước 3: Loại bỏ các POI tham quan trả phí không bắt buộc khỏi chromosome và thay bằng POI miễn phí/giá rẻ
        $freeAndCheapIds = array_values(array_filter(
            $candidatePool,
            fn($id) => isset($pois[$id]) && $pois[$id]['gia_tham_khao'] <= 20000
        ));

        $paidOptionalIds = [];
        foreach ($currentSol['flat_stops'] as $st) {
            $id = $st['ma_dia_diem'];
            if (!empty($st['la_diem_nghi_khach_san']) || !empty($st['la_diem_nghi_tai_cho']) || !empty($st['loai_bua_an'])) {
                continue;
            }
            if (isset($mandatorySet[$id]) || ($context['dragon_info']['has_weekend'] && $id === self::DRAGON_BRIDGE_ID)) {
                continue;
            }
            if (($pois[$id]['gia_tham_khao'] ?? 0) > 0) {
                $paidOptionalIds[$id] = $pois[$id]['gia_tham_khao'];
            }
        }
        arsort($paidOptionalIds);

        $filteredChrom = $currentChrom;
        foreach (array_keys($paidOptionalIds) as $dropId) {
            $filteredChrom = array_values(array_filter($filteredChrom, fn($id) => $id !== $dropId));
            $reordered = $this->uuTienMienPhiTrongChromosome($filteredChrom, $mandatorySet, $pois, $freeAndCheapIds);
            $trySol    = $this->decodeChromosome($reordered, $context);
            if ($trySol['tong_chi_phi'] < $currentSol['tong_chi_phi']) {
                $currentSol   = $trySol;
                $currentChrom = $reordered;
            }
            if ($currentSol['tong_chi_phi'] <= $nganSach) {
                return ['solution' => $currentSol, 'hotel' => $currentHotel, 'chromosome' => $currentChrom, 'context' => $context];
            }
        }

        // Bước 3b: Cắt tỉa các POI tùy chọn ở xa tâm (> 18km / > 10km) để giảm mạnh chi phí di chuyển (đặc biệt khi đi ô tô)
        $latCenter = (float) ($context['lat_center'] ?? self::CENTER_LAT);
        $lngCenter = (float) ($context['lng_center'] ?? self::CENTER_LNG);
        foreach ([18.0, 10.0] as $radiusKm) {
            $nearbyChrom = array_values(array_filter(
                $currentChrom,
                fn($id) => isset($mandatorySet[$id])
                    || ($context['dragon_info']['has_weekend'] && $id === self::DRAGON_BRIDGE_ID)
                    || (isset($pois[$id]) && $this->haversineKm($latCenter, $lngCenter, $pois[$id]['vi_do'], $pois[$id]['kinh_do']) <= $radiusKm)
            ));
            if (count($nearbyChrom) < count($currentChrom)) {
                $trySol = $this->decodeChromosome($nearbyChrom, $context);
                if ($trySol['tong_chi_phi'] < $currentSol['tong_chi_phi']) {
                    $currentSol   = $trySol;
                    $currentChrom = $nearbyChrom;
                }
                if ($currentSol['tong_chi_phi'] <= $nganSach) {
                    return ['solution' => $currentSol, 'hotel' => $currentHotel, 'chromosome' => $currentChrom, 'context' => $context];
                }
            }
        }

        // Bước 4: Siết chặt tuyệt đối (chỉ giữ mandatory + POI miễn phí gần tâm + bỏ quay về KS trưa + siết định mức ăn uống)
        $nearbyZeroCostChrom = array_values(array_unique(array_merge(
            $context['mandatory_ids'],
            array_values(array_filter(
                $candidatePool,
                fn($id) => isset($pois[$id])
                    && $pois[$id]['gia_tham_khao'] <= 0
                    && $this->haversineKm($latCenter, $lngCenter, $pois[$id]['vi_do'], $pois[$id]['kinh_do']) <= 10.0
            ))
        )));
        $hotelCandidatesForEmergency = [$currentHotel];
        if (!$explicitHotelId && !empty($allScoredHotels) && $context['so_dem'] > 0) {
            $sortedHotels = $allScoredHotels;
            usort($sortedHotels, fn($a, $b) => $a['tong_chi_phi_luu_tru'] <=> $b['tong_chi_phi_luu_tru']);
            $hotelCandidatesForEmergency = array_slice($sortedHotels, 0, 5);
        }

        foreach ($hotelCandidatesForEmergency as $emHotel) {
            foreach ([35000.0, 25000.0, 0.0] as $mealOverride) {
                foreach ([false, true] as $useStrictCap) {
                    $tryCtx                             = $context;
                    $tryCtx['anchor_hotel']             = $emHotel;
                    $tryCtx['meal_tier_override']       = $mealOverride;
                    $tryCtx['skip_midday_hotel_return'] = true;
                    $tryCtx['strict_budget_trim']       = true;
                    $tryCtx['strict_food_cap']          = $useStrictCap;
                    $tryCtx['max_poi_dist_km']          = 10.0;
                    $trySol                             = $this->decodeChromosome($nearbyZeroCostChrom, $tryCtx);
                    if ($trySol['tong_chi_phi'] < $currentSol['tong_chi_phi']) {
                        $currentSol   = $trySol;
                        $currentHotel = $emHotel;
                        $currentChrom = $nearbyZeroCostChrom;
                        $context      = $tryCtx;
                    }
                    if ($currentSol['tong_chi_phi'] <= $nganSach) {
                        return ['solution' => $currentSol, 'hotel' => $currentHotel, 'chromosome' => $currentChrom, 'context' => $context];
                    }
                }
            }
        }

        return ['solution' => $currentSol, 'hotel' => $currentHotel, 'chromosome' => $currentChrom, 'context' => $context];
    }

    /**
     * Tối ưu đối xứng sau GA: khi tổng chi phí còn thấp hơn 82% ngân sách,
     * chủ động nâng hạng khách sạn (nếu chưa bị khóa) và kích hoạt budget_boost_mode
     * để tận dụng ngân sách cho trải nghiệm/ẩm thực cao cấp hơn nhưng vẫn <= 100% ngân sách.
     */
    private function nangCapTraiNghiemTheoNganSach(
        array $solution,
        array $currentChrom,
        array $candidatePool,
        array $allScoredHotels,
        ?string $explicitHotelId,
        array $context
    ): array {
        $nganSach     = $context['ngan_sach'];
        $currentSol   = $solution;
        $currentHotel = $context['anchor_hotel'];

        if ($currentSol['tong_chi_phi'] >= $nganSach * 0.82 || $currentSol['tong_chi_phi'] > $nganSach) {
            return ['solution' => $currentSol, 'hotel' => $currentHotel, 'context' => $context];
        }

        $isBetterUpgrade = static function (array $trySol, array $bestSol) use ($nganSach): bool {
            if ($trySol['tong_chi_phi'] > $nganSach) {
                return false;
            }
            if ($trySol['mandatory_scheduled_cnt'] < $bestSol['mandatory_scheduled_cnt']) {
                return false;
            }
            if ($bestSol['tong_chi_phi'] < $nganSach * 0.82) {
                return $trySol['tong_chi_phi'] > $bestSol['tong_chi_phi'];
            }
            // Đã vào vùng [0.82..1.00]: ưu tiên vùng [0.85..0.98] và fitness cao hơn
            $tryInSweet  = ($trySol['tong_chi_phi'] >= $nganSach * 0.85 && $trySol['tong_chi_phi'] <= $nganSach * 0.98);
            $bestInSweet = ($bestSol['tong_chi_phi'] >= $nganSach * 0.85 && $bestSol['tong_chi_phi'] <= $nganSach * 0.98);
            if ($tryInSweet !== $bestInSweet) {
                return $tryInSweet;
            }
            return ($trySol['fitness'] > $bestSol['fitness'] + 0.5)
                || ($trySol['tong_chi_phi'] > $bestSol['tong_chi_phi'] && $trySol['tong_chi_phi'] <= $nganSach * 0.97);
        };

        // Bước 1: Nâng hạng khách sạn hướng tới ~92% tổng ngân sách (nếu không bị khóa)
        if (!$explicitHotelId && $context['so_dem'] > 0 && !empty($allScoredHotels)) {
            $currHotelCost = (float) ($currentHotel['tong_chi_phi_luu_tru'] ?? 0.0);
            $nonHotelCost  = max(0.0, $currentSol['tong_chi_phi'] - $currHotelCost);
            $desiredHotel  = ($nganSach * 0.92) - $nonHotelCost;
            $maxSafeHotel  = $nganSach - $nonHotelCost;

            $upgradeHotels = array_values(array_filter(
                $allScoredHotels,
                fn($h) => $h['tong_chi_phi_luu_tru'] > $currHotelCost && $h['tong_chi_phi_luu_tru'] <= $maxSafeHotel
            ));
            usort($upgradeHotels, function ($a, $b) use ($desiredHotel, $nganSach, $nonHotelCost) {
                $totA = $nonHotelCost + $a['tong_chi_phi_luu_tru'];
                $totB = $nonHotelCost + $b['tong_chi_phi_luu_tru'];
                $penA = ($totA > $nganSach * 0.98) ? 5000000.0 : 0.0;
                $penB = ($totB > $nganSach * 0.98) ? 5000000.0 : 0.0;
                return (abs($a['tong_chi_phi_luu_tru'] - $desiredHotel) + $penA)
                    <=> (abs($b['tong_chi_phi_luu_tru'] - $desiredHotel) + $penB);
            });

            foreach (array_slice($upgradeHotels, 0, 5) as $candHotel) {
                $tryCtx                 = $context;
                $tryCtx['anchor_hotel'] = $candHotel;
                $trySol                 = $this->decodeChromosome($currentChrom, $tryCtx);
                if ($isBetterUpgrade($trySol, $currentSol)) {
                    $currentSol   = $trySol;
                    $currentHotel = $candHotel;
                    $context      = $tryCtx;
                }
            }
        }

        // Bước 2: Nếu vẫn dưới 82% ngân sách -> bật budget_boost_mode (món ăn/hải sản & trải nghiệm trả phí hợp sở thích)
        if ($currentSol['tong_chi_phi'] < $nganSach * 0.82) {
            $pois         = $context['pois'];
            $staticScores = $context['static_scores'];
            $mandatorySet = array_flip($context['mandatory_ids']);
            $headroom     = max(0.0, $nganSach - $currentSol['tong_chi_phi']);
            $budgetPerPD  = $nganSach / max(1, $context['so_ngay'] * $context['tong_nguoi']);

            $latCenter     = (float) ($context['lat_center'] ?? self::CENTER_LAT);
            $lngCenter     = (float) ($context['lng_center'] ?? self::CENTER_LNG);
            $seasonTable   = $context['season_table'] ?? [];
            $firstDayS     = !empty($seasonTable) ? reset($seasonTable) : [];
            $paidCandidates = [];
            foreach ($pois as $id => $p) {
                if (isset($mandatorySet[$id]) || $p['is_dining'] || $p['gia_tham_khao'] <= 0) {
                    continue;
                }
                if ($p['is_full_day_mount'] && $budgetPerPD < 1500000.0) {
                    continue;
                }
                $sSlot = $firstDayS[$id] ?? ['morning' => 75.0, 'afternoon' => 75.0, 'evening' => 75.0];
                $sAvg  = ($sSlot['morning'] + $sSlot['afternoon'] + $sSlot['evening']) / 3.0;
                if (($context['main_season'] ?? '') === 'mua_dong' && $sAvg <= 35.0) {
                    continue;
                }
                $distC = $this->haversineKm($latCenter, $lngCenter, $p['vi_do'], $p['kinh_do']);
                if ($distC > 45.0 && $budgetPerPD < 1500000.0) {
                    continue;
                }
                if ($p['gia_tham_khao'] * $context['tong_nguoi'] <= $headroom) {
                    $paidCandidates[] = $id;
                }
            }
            usort($paidCandidates, function ($a, $b) use ($staticScores, $pois, $latCenter, $lngCenter, $firstDayS) {
                $dPenA = max(0.0, $this->haversineKm($latCenter, $lngCenter, $pois[$a]['vi_do'], $pois[$a]['kinh_do']) - 15.0) * 0.6;
                $dPenB = max(0.0, $this->haversineKm($latCenter, $lngCenter, $pois[$b]['vi_do'], $pois[$b]['kinh_do']) - 15.0) * 0.6;
                $sA    = $firstDayS[$a]['afternoon'] ?? 75.0;
                $sB    = $firstDayS[$b]['afternoon'] ?? 75.0;
                $scA = ($staticScores[$a]['p'] * 0.56) + ($sA * 0.22) + ($staticScores[$a]['r'] * 0.22) + min(15.0, $pois[$a]['gia_tham_khao'] / 30000.0) - $dPenA;
                $scB = ($staticScores[$b]['p'] * 0.56) + ($sB * 0.22) + ($staticScores[$b]['r'] * 0.22) + min(15.0, $pois[$b]['gia_tham_khao'] / 30000.0) - $dPenB;
                return $scB <=> $scA;
            });

            $boostChrom = array_values(array_unique(array_merge(
                $context['mandatory_ids'],
                array_slice($paidCandidates, 0, 12),
                $currentChrom,
                $candidatePool
            )));

            $boostCtx                      = $context;
            $boostCtx['budget_boost_mode'] = true;
            unset($boostCtx['meal_tier_override']);

            foreach ([$currentChrom, $boostChrom] as $tryChrom) {
                $trySol = $this->decodeChromosome($tryChrom, $boostCtx);
                if ($isBetterUpgrade($trySol, $currentSol)) {
                    $currentSol = $trySol;
                    $context    = $boostCtx;
                }
            }

            // Kết hợp thêm 2 lựa chọn khách sạn cao hơn khi vẫn dưới 82%
            if ($currentSol['tong_chi_phi'] < $nganSach * 0.82 && !$explicitHotelId && $context['so_dem'] > 0 && !empty($allScoredHotels)) {
                $currHotelCost = (float) ($currentHotel['tong_chi_phi_luu_tru'] ?? 0.0);
                $nonHotelCost  = max(0.0, $currentSol['tong_chi_phi'] - $currHotelCost);
                $desiredHotel  = ($nganSach * 0.91) - $nonHotelCost;
                $maxSafeHotel  = $nganSach - $nonHotelCost;

                $moreHotels = array_values(array_filter(
                    $allScoredHotels,
                    fn($h) => $h['tong_chi_phi_luu_tru'] > $currHotelCost && $h['tong_chi_phi_luu_tru'] <= $maxSafeHotel
                ));
                usort($moreHotels, fn($a, $b) => abs($a['tong_chi_phi_luu_tru'] - $desiredHotel) <=> abs($b['tong_chi_phi_luu_tru'] - $desiredHotel));

                foreach (array_slice($moreHotels, 0, 3) as $candHotel) {
                    $tryCtx                 = $boostCtx;
                    $tryCtx['anchor_hotel'] = $candHotel;
                    $trySol                 = $this->decodeChromosome($boostChrom, $tryCtx);
                    if ($isBetterUpgrade($trySol, $currentSol)) {
                        $currentSol   = $trySol;
                        $currentHotel = $candHotel;
                        $context      = $tryCtx;
                    }
                }
            }
        }

        return ['solution' => $currentSol, 'hotel' => $currentHotel, 'context' => $context];
    }

    private function uuTienMienPhiTrongChromosome(array $chrom, array $mandatorySet, array $pois, array $freePool): array
    {
        $front = [];
        $free  = [];
        $paid  = [];
        foreach ($chrom as $id) {
            if (isset($mandatorySet[$id])) {
                $front[] = $id;
            } elseif (($pois[$id]['gia_tham_khao'] ?? 0) <= 20000) {
                $free[] = $id;
            } else {
                $paid[] = $id;
            }
        }
        return array_values(array_unique(array_merge($front, $free, $freePool, $paid)));
    }

    /**
     * Đóng gói response hoàn chỉnh: giữ 100% các trường tương thích ngược + bổ sung cấu trúc mới đầy đủ.
     */
    private function dongGoiKetQua(
        array $solution,
        ?array $khachSanChon,
        array $goiYKhachSan,
        array $khachSanGanNhat,
        ?array $originPoi,
        array $weatherAnalysis,
        array $gaResult,
        array $gaParams,
        array $configuredWeights,
        array $context,
        string $phuongTienRaw,
        float $elapsedMs
    ): array {
        $nganSach     = $context['ngan_sach'];
        $tongChiPhi   = (float) $solution['tong_chi_phi'];
        $trongNganSach = $tongChiPhi <= $nganSach;

        $tienDuPhongDeXuat = (int) min(
            self::MAX_CONTINGENCY_VND,
            round(max(100000.0, $tongChiPhi * 0.10), -4)
        );

        $hotelSwitchNote = null;
        $pinnedRequestedId = $context['pinned_hotel_requested'] ?? null;
        if ($pinnedRequestedId && $khachSanChon && $pinnedRequestedId !== $khachSanChon['ma_dia_diem']) {
            $origHotel = $context['all_hotels'][$pinnedRequestedId] ?? null;
            $origName = $origHotel['ten_dia_diem'] ?? $pinnedRequestedId;
            $origCost = $origHotel ? number_format((float) $origHotel['gia_tham_khao'] * $context['so_dem'] * $context['so_phong'], 0, '.', '.') : '';
            $hotelSwitchNote = "Khách sạn {$origName}" . ($origCost ? " ({$origCost}đ lưu trú)" : '') . " vượt ngân sách " . number_format($nganSach, 0, '.', '.') . "đ, nên hệ thống đã tự động gợi ý chuyển sang {$khachSanChon['ten_khach_san']} để giữ tổng chi phí nằm trong ngân sách.";
        }

        // Ghi chú tự động cho các điểm người dùng chọn nằm xa khách sạn (>= 20 km) hoặc không thể xếp vào khung giờ
        $ghiChuDiemChon = [];
        $anchorLatRef = $khachSanChon ? (float) $khachSanChon['vi_do'] : self::CENTER_LAT;
        $anchorLngRef = $khachSanChon ? (float) $khachSanChon['kinh_do'] : self::CENTER_LNG;
        $scheduledById = [];
        foreach ($solution['flat_stops'] as $stCheck) {
            $sidCheck = (string) ($stCheck['ma_dia_diem'] ?? '');
            if ($sidCheck !== '' && !isset($scheduledById[$sidCheck])) {
                $scheduledById[$sidCheck] = $stCheck;
            }
        }
        $speedRef = max(15.0, (float) ($context['speed_kmh'] ?? 35.0));
        foreach ($context['mandatory_ids'] as $mandId) {
            $mPoi = $context['pois'][$mandId] ?? null;
            if (!$mPoi) {
                continue;
            }
            $straightKm = $this->haversineKm($anchorLatRef, $anchorLngRef, (float) $mPoi['vi_do'], (float) $mPoi['kinh_do']);
            $roadKm = round($straightKm * 1.28, 1);
            $estMin = (int) round(($roadKm / $speedRef) * 60);
            if (isset($scheduledById[$mandId])) {
                if ($roadKm >= 20.0) {
                    $stInfo = $scheduledById[$mandId];
                    $noteText = "Điểm bạn chọn \"{$mPoi['ten_dia_diem']}\" ({$mPoi['dia_chi']}) ở khá xa khách sạn (~{$roadKm} km, ước tính ~{$estMin} phút mỗi chiều) — đã được xếp vào {$stInfo['ngay']} ({$stInfo['khung_gio']}), bạn nên chủ động xuất phát sớm và chuẩn bị phương tiện phù hợp.";
                    $ghiChuDiemChon[] = $noteText;
                    foreach ($solution['days'] as &$dayRef) {
                        foreach ($dayRef['stops'] as &$stopRef) {
                            if (($stopRef['ma_dia_diem'] ?? '') === $mandId && !str_contains((string) ($stopRef['mo_ta'] ?? ''), 'Lưu ý di chuyển xa')) {
                                $stopRef['mo_ta'] = trim((string) ($stopRef['mo_ta'] ?? '')) . " ⚠️ Lưu ý di chuyển xa (~{$roadKm} km từ khách sạn, ~{$estMin} phút/chiều).";
                            }
                        }
                        unset($stopRef);
                    }
                    unset($dayRef);
                    foreach ($solution['flat_stops'] as &$flatRef) {
                        if (($flatRef['ma_dia_diem'] ?? '') === $mandId && !str_contains((string) ($flatRef['mo_ta'] ?? ''), 'Lưu ý di chuyển xa')) {
                            $flatRef['mo_ta'] = trim((string) ($flatRef['mo_ta'] ?? '')) . " ⚠️ Lưu ý di chuyển xa (~{$roadKm} km từ khách sạn, ~{$estMin} phút/chiều).";
                        }
                    }
                    unset($flatRef);
                }
            } else {
                $openStr  = substr((string) ($mPoi['gio_mo_cua'] ?? '07:00'), 0, 5);
                $closeStr = substr((string) ($mPoi['gio_dong_cua'] ?? '21:00'), 0, 5);
                $ghiChuDiemChon[] = "Chưa thể xếp điểm bạn chọn \"{$mPoi['ten_dia_diem']}\" ({$mPoi['dia_chi']}) do quãng đường di chuyển quá xa (~{$roadKm} km, ~{$estMin} phút/chiều) vượt khung giờ mở cửa ({$openStr}-{$closeStr}) hoặc ngân sách hiện tại. Gợi ý tăng số ngày, đổi phương tiện ô tô hoặc tách thành chuyến đi riêng.";
            }
        }

        $canhBaoNganSach = null;
        if (!$trongNganSach) {
            $tongChiPhiFormatted = number_format($tongChiPhi, 0, '.', '.');
            $vuot = number_format($tongChiPhi - $nganSach, 0, '.', '.');
            $canhBaoNganSach = "Tổng chi phí tối thiểu ({$tongChiPhiFormatted}đ) vượt ngân sách {$vuot}đ do các điểm bắt buộc đã chọn hoặc đơn giá lưu trú tối thiểu hiện có trong hệ thống.";
        }

        $diemXuatPhat = $originPoi ? [
            'ma_dia_diem'  => $originPoi['ma_dia_diem'],
            'ten_dia_diem' => $originPoi['ten_dia_diem'],
            'dia_chi'      => $originPoi['dia_chi'],
            'vi_do'        => $originPoi['vi_do'],
            'kinh_do'      => $originPoi['kinh_do'],
        ] : ($khachSanChon ? [
            'ma_dia_diem'  => $khachSanChon['ma_dia_diem'],
            'ten_dia_diem' => $khachSanChon['ten_khach_san'],
            'dia_chi'      => $khachSanChon['dia_chi'],
            'vi_do'        => $khachSanChon['vi_do'],
            'kinh_do'      => $khachSanChon['kinh_do'],
        ] : [
            'ma_dia_diem'  => null,
            'ten_dia_diem' => 'Trung tâm Đà Nẵng (Cầu Rồng)',
            'dia_chi'      => 'Đà Nẵng',
            'vi_do'        => self::CENTER_LAT,
            'kinh_do'      => self::CENTER_LNG,
        ]);

        // Gắn thông tin thời tiết vào từng ngày trong lich_trinh_chi_tiet
        $lichTrinhChiTiet = [];
        foreach ($solution['days'] as $dayRow) {
            $dStr = $dayRow['ngay_thuc_te'];
            $dayW = $weatherAnalysis['chi_tiet_tung_ngay'][$dStr] ?? null;
            $dayRow['thoi_tiet'] = $dayW;
            $dayRow['tieu_de_ngay'] = "{$dayRow['ngay']} ({$dayRow['thu_trong_tuan']} " . date('d/m', strtotime($dStr)) . ")"
                . ($dayRow['co_su_kien_cau_rong'] ? ' • 🔥 Cầu Rồng 21:00' : '');
            $dayRow['so_diem'] = count($dayRow['stops']);
            $lichTrinhChiTiet[] = $dayRow;
        }

        $firstDayWeather = !empty($weatherAnalysis['chi_tiet_tung_ngay'])
            ? reset($weatherAnalysis['chi_tiet_tung_ngay'])
            : [];

        $thoiTietApDung = [
            'thanh_pho'         => 'Đà Nẵng',
            'nhiet_do'          => isset($firstDayWeather['temperature_2m_max']) && $firstDayWeather['temperature_2m_max'] !== null
                ? round($firstDayWeather['temperature_2m_max'])
                : 28,
            'trang_thai'        => $firstDayWeather['trang_thai'] ?? 'Chưa có dữ liệu dự báo thời tiết',
            'loai_thoi_tiet'    => $firstDayWeather['loai_thoi_tiet'] ?? 'khong_co_du_bao',
            'emoji'             => $firstDayWeather['emoji'] ?? '📅',
            'xac_suat_mua'      => $firstDayWeather['precipitation_probability_max'] ?? null,
            'co_du_bao'         => (bool) ($firstDayWeather['co_du_bao'] ?? false),
            'so_ngay_co_du_bao' => $weatherAnalysis['so_ngay_co_du_bao'],
            'khuyen_nghi_ai'    => $weatherAnalysis['tom_tat'],
        ];

        $initialDist = (float) ($gaResult['initial_distance_km'] ?? $solution['tong_quang_duong_km']);
        $optDist     = (float) $solution['tong_quang_duong_km'];
        $savedDist   = round(max(0.0, $initialDist - $optDist), 1);

        $usagePct = round(($tongChiPhi / max(1.0, $nganSach)) * 100, 1);

        $chiTietChiPhi = [
            'chi_phi_ve'                 => $solution['chi_phi_ve'],
            'chi_phi_an_uong'            => $solution['chi_phi_an_uong'],
            'chi_phi_luu_tru'            => $solution['chi_phi_luu_tru'],
            'chi_phi_di_chuyen'          => $solution['chi_phi_di_chuyen'],
            'tong_chi_phi'               => $tongChiPhi,
            'tong_chi_phi_format'        => number_format($tongChiPhi, 0, '.', '.'),
            'ngan_sach'                  => $nganSach,
            'chenh_lech_ngan_sach'       => round($nganSach - $tongChiPhi),
            'ty_le_su_dung_ngan_sach_pct' => $usagePct,
            'trong_ngan_sach'            => $trongNganSach,
            'tien_du_phong_de_xuat'      => $tienDuPhongDeXuat,
            'tien_du_phong_format'       => number_format($tienDuPhongDeXuat, 0, '.', '.'),
            'so_dem'                     => $context['so_dem'],
            'so_phong'                   => $context['so_phong'],
            'don_gia_khach_san'          => $khachSanChon ? $khachSanChon['gia_phong'] : 0.0,
            'canh_bao_ngan_sach'         => $canhBaoNganSach,
            'hotel_switch_note'          => $hotelSwitchNote,
            'ghi_chu_diem_chon'          => $ghiChuDiemChon,
        ];

        $userTags       = $context['user_tags'] ?? [];
        $userTagWeights = $context['user_tag_weights'] ?? [];
        $activityStops  = array_values(array_filter(
            $solution['flat_stops'],
            fn(array $st): bool => empty($st['la_diem_nghi_khach_san']) && empty($st['la_diem_nghi_tai_cho'])
        ));
        $soDiemHoatDong    = count($activityStops);
        $soDiemKhopSoThich = 0;
        $sumPrefScore      = 0.0;
        $tagMatchCounts    = array_fill_keys($userTags, 0);

        foreach ($activityStops as $st) {
            $sumPrefScore += (float) ($st['scores_detail']['p'] ?? 0.0);
            $matched       = $st['the_khop_voi_nguoi_dung'] ?? [];
            if (!empty($matched)) {
                $soDiemKhopSoThich++;
                foreach ($matched as $mt) {
                    if (isset($tagMatchCounts[$mt])) {
                        $tagMatchCounts[$mt]++;
                    } else {
                        foreach ($userTags as $ut) {
                            if (mb_strtolower($ut) === mb_strtolower($mt)) {
                                $tagMatchCounts[$ut]++;
                                break;
                            }
                        }
                    }
                }
            }
        }

        $chiTietTungThe = [];
        foreach ($userTags as $ut) {
            $cnt = $tagMatchCounts[$ut] ?? 0;
            $chiTietTungThe[] = [
                'ten_the'        => $ut,
                'trong_so_pct'   => round((float) ($userTagWeights[$ut] ?? 0.0), 1),
                'so_diem_khop'   => $cnt,
                'ty_le_khop_pct' => $soDiemHoatDong > 0 ? round(($cnt / $soDiemHoatDong) * 100, 1) : 0.0,
            ];
        }

        $phanTichSoThich = [
            'trong_so_so_thich_cau_hinh_pct'  => round((float) ($weatherAnalysis['trong_so_cau_hinh']['so_thich'] ?? 0.0), 2),
            'trong_so_so_thich_hieu_dung_pct' => round((float) ($weatherAnalysis['trong_so_hieu_dung']['so_thich'] ?? 0.0), 2),
            'tong_so_the_chon'                => count($userTags),
            'diem_so_thich_trung_binh'        => $soDiemHoatDong > 0 ? round($sumPrefScore / $soDiemHoatDong, 1) : round((float) ($solution['sub_scores']['p'] ?? 60.0), 1),
            'so_diem_hoat_dong'               => $soDiemHoatDong,
            'so_diem_khop_so_thich'           => $soDiemKhopSoThich,
            'ty_le_khop_so_thich_pct'         => $soDiemHoatDong > 0 ? round(($soDiemKhopSoThich / $soDiemHoatDong) * 100, 1) : 0.0,
            'chi_tiet_tung_the'               => $chiTietTungThe,
        ];

        $seasonAnalysis = $context['season_analysis'];
        $hoSoDauVao = [
            'ngay_khoi_hanh'        => $context['day_dates'][0],
            'ngay_ket_thuc'         => $context['day_dates'][count($context['day_dates']) - 1],
            'so_ngay'               => $context['so_ngay'],
            'so_dem'                => $context['so_dem'],
            'so_phong'              => $context['so_phong'],
            'so_nguoi_lon'          => $context['nguoi_lon'],
            'so_tre_em'             => $context['tre_em'],
            'tong_nguoi'            => $context['tong_nguoi'],
            'ngan_sach'             => $nganSach,
            'phuong_tien'           => $phuongTienRaw,
            'transport_mode'        => $context['transport_mode'],
            'nhip_do'               => $context['nhip_do'],
            'the_so_thich'          => $userTags,
            'trong_so_the_so_thich' => $userTagWeights,
            'selected_poi_ids'      => $context['mandatory_ids'],
            'ma_khach_san_chon'     => $khachSanChon['ma_dia_diem'] ?? ($context['explicit_hotel_id'] ?? null),
            'ma_diem_xuat_phat'     => $originPoi['ma_dia_diem'] ?? null,
            'trong_so_cau_hinh'     => $weatherAnalysis['trong_so_cau_hinh'],
            'trong_so_hieu_dung'    => $weatherAnalysis['trong_so_hieu_dung'],
            'w_mua_du_lich'         => $seasonAnalysis['trong_so_mua_cau_hinh_pct'],
            'trong_so_6_tieu_chi'   => $seasonAnalysis['trong_so_6_tieu_chi'],
        ];

        $sumSeasonScore = 0.0;
        $soDiemHopMua   = 0;
        foreach ($activityStops as $st) {
            $sVal = (float) ($st['scores_detail']['s'] ?? 75.0);
            $sumSeasonScore += $sVal;
            if ($sVal >= 80.0) {
                $soDiemHopMua++;
            }
        }
        $phanTichMua = [
            'ma_mua_chinh'               => $seasonAnalysis['ma_mua_chinh'],
            'ten_mua_chinh'              => $seasonAnalysis['ten_mua_chinh'],
            'emoji_mua'                  => $seasonAnalysis['emoji_mua'],
            'thang_ap_dung'              => $seasonAnalysis['thang_ap_dung'],
            'dai_nhiet_do_tb'            => $seasonAnalysis['dai_nhiet_do_tb'],
            'dac_trung_mua'              => $seasonAnalysis['dac_trung_mua'],
            'di_dau_hop_nhat'            => $seasonAnalysis['di_dau_hop_nhat'],
            'nen_han_che'                => $seasonAnalysis['nen_han_che'],
            'loi_khuyen_mua'             => $seasonAnalysis['loi_khuyen_mua'],
            'trong_so_mua_cau_hinh_pct'  => $seasonAnalysis['trong_so_mua_cau_hinh_pct'],
            'trong_so_mua_hieu_dung_pct' => $seasonAnalysis['trong_so_mua_hieu_dung_pct'],
            'trong_so_6_tieu_chi'        => $seasonAnalysis['trong_so_6_tieu_chi'],
            'diem_phu_hop_mua_trung_binh' => $soDiemHoatDong > 0 ? round($sumSeasonScore / $soDiemHoatDong, 1) : round((float) ($solution['sub_scores']['s'] ?? 75.0), 1),
            'so_diem_hop_mua'            => $soDiemHopMua,
            'ty_le_diem_hop_mua_pct'     => $soDiemHoatDong > 0 ? round(($soDiemHopMua / $soDiemHoatDong) * 100, 1) : 0.0,
            'chi_tiet_tung_ngay'         => $seasonAnalysis['chi_tiet_tung_ngay'],
        ];

        $thongKeGa = [
            'quan_the'                 => $gaParams['quan_the'],
            'the_he_cau_hinh'          => $gaParams['the_he'],
            'so_the_he_da_chay'        => $gaResult['generations_run'],
            'ti_le_lai_ghep'           => $gaParams['ti_le_lai_ghep'],
            'ti_le_dot_bien'           => $gaParams['ti_le_dot_bien'],
            'chien_luoc_chon_loc'      => $gaParams['chien_luoc'],
            'elitism'                  => $gaParams['bao_toan_tot_nhat'],
            'fitness_ban_dau'          => $gaResult['initial_fitness'],
            'fitness_tot_nhat'         => $solution['fitness'],
            'cai_thien_phan_tram'      => $gaResult['initial_fitness'] > 0
                ? round((($solution['fitness'] - $gaResult['initial_fitness']) / $gaResult['initial_fitness']) * 100, 1)
                : 0.0,
            'quang_duong_ban_dau_km'   => $initialDist,
            'quang_duong_toi_uu_km'    => $optDist,
            'quang_duong_tiet_kiem_km' => $savedDist,
            'so_diem_bat_buoc'         => count($context['mandatory_ids']),
            'so_diem_bat_buoc_da_xep'  => $solution['mandatory_scheduled_cnt'],
            'co_su_kien_cau_rong'      => $solution['dragon_anchored'],
            'lich_su_hoi_tu'           => $gaResult['convergence_history'],
        ];

        return [
            'status'                 => true,
            'ho_so_dau_vao'          => $hoSoDauVao,
            'diem_xuat_phat'         => $diemXuatPhat,
            'ngay_khoi_hanh'         => $context['day_dates'][0],
            'ngay_ket_thuc'          => $context['day_dates'][count($context['day_dates']) - 1],
            'so_ngay'                => $context['so_ngay'],
            'so_dem'                 => $context['so_dem'],
            'so_phong'               => $context['so_phong'],
            'so_nguoi_lon'           => $context['nguoi_lon'],
            'so_tre_em'              => $context['tre_em'],
            'tong_nguoi'             => $context['tong_nguoi'],
            'ngan_sach'              => $nganSach,
            'nhip_do'                => $context['nhip_do'],
            'phuong_tien'            => $phuongTienRaw,
            'van_toc_kmh'            => $context['speed_kmh'],
            'ds_diem_dung'           => $solution['flat_stops'],
            'lich_trinh_chi_tiet'    => $lichTrinhChiTiet,
            'goi_y_khach_san'        => $goiYKhachSan,
            'khach_san_gan_nhat'     => $khachSanGanNhat,
            'khach_san_chon'         => $khachSanChon,
            'tong_so_diem'           => count($solution['flat_stops']),
            'tong_quang_duong_km'    => $optDist,
            'tong_chi_phi'           => $tongChiPhi,
            'tong_chi_phi_format'    => number_format($tongChiPhi, 0, '.', '.'),
            'tien_du_phong_de_xuat'  => $tienDuPhongDeXuat,
            'chi_tiet_chi_phi'       => $chiTietChiPhi,
            'fitness_tong_the'       => round($solution['fitness'], 1),
            'trong_ngan_sach'        => $trongNganSach,
            'canh_bao_ngan_sach'     => $canhBaoNganSach,
            'hotel_switch_note'      => $hotelSwitchNote,
            'ghi_chu_diem_chon'      => $ghiChuDiemChon,
            'thoi_gian_tinh_ms'      => $elapsedMs,
            'thoi_tiet_ap_dung'      => $thoiTietApDung,
            'phan_tich_mua'          => $phanTichMua,
            'phan_tich_so_thich'     => $phanTichSoThich,
            'phan_tich_thoi_tiet'    => [
                'trong_so_cau_hinh'    => $weatherAnalysis['trong_so_cau_hinh'],
                'trong_so_hieu_dung'   => $weatherAnalysis['trong_so_hieu_dung'],
                'so_ngay_tong'         => $weatherAnalysis['so_ngay_tong'],
                'so_ngay_co_du_bao'    => $weatherAnalysis['so_ngay_co_du_bao'],
                'ty_le_phu_du_bao'     => $weatherAnalysis['ty_le_phu_du_bao'],
                'co_su_dung_thoi_tiet' => $weatherAnalysis['co_su_dung_thoi_tiet'],
                'chi_tiet_tung_ngay'   => array_values($weatherAnalysis['chi_tiet_tung_ngay']),
                'tom_tat'              => $weatherAnalysis['tom_tat'],
            ],
            'thong_ke_ga'            => $thongKeGa,
            'debug'                  => [
                'tong_poi_db'        => count($context['pois']),
                'trong_so_cau_hinh'  => $weatherAnalysis['trong_so_cau_hinh'],
                'trong_so_ap_dung'   => $weatherAnalysis['trong_so_hieu_dung'],
                'sub_scores'         => $solution['sub_scores'],
                'ga_params'          => $gaParams,
            ],
        ];
    }

    private function parseTimeToMinutes(?string $timeStr, int $defaultMin): int
    {
        if (!$timeStr) {
            return $defaultMin;
        }
        $parts = explode(':', trim($timeStr));
        if (count($parts) < 2) {
            return $defaultMin;
        }
        return ((int) $parts[0] * 60) + (int) $parts[1];
    }

    private function formatMinutes(int $totalMin): string
    {
        $clamped = max(0, min(1439, $totalMin));
        $h       = intdiv($clamped, 60);
        $m       = $clamped % 60;
        return sprintf('%02d:%02d', $h, $m);
    }

    private function napCustomPois($rawCustomPois, array &$activityPois, array &$allHotels): void
    {
        if (is_string($rawCustomPois)) {
            $decoded = json_decode($rawCustomPois, true);
            $rawCustomPois = is_array($decoded) ? $decoded : [];
        }
        if (!is_array($rawCustomPois) || empty($rawCustomPois)) {
            return;
        }

        foreach ($rawCustomPois as $cp) {
            if (!is_array($cp)) {
                continue;
            }
            $ten = trim((string) ($cp['ten_dia_diem'] ?? $cp['ten'] ?? ''));
            $lat = $cp['vi_do'] ?? $cp['lat'] ?? null;
            $lng = $cp['kinh_do'] ?? $cp['lon'] ?? $cp['lng'] ?? null;
            if ($ten === '' || !is_numeric($lat) || !is_numeric($lng)) {
                continue;
            }
            $lat = (float) $lat;
            $lng = (float) $lng;
            if ($lat < -90.0 || $lat > 90.0 || $lng < -180.0 || $lng > 180.0 || ($lat === 0.0 && $lng === 0.0)) {
                continue;
            }

            $maDiaDiem = trim((string) ($cp['ma_dia_diem'] ?? ''));
            if ($maDiaDiem === '') {
                $maDiaDiem = 'EXT_' . substr(md5($lat . ',' . $lng . ',' . $ten), 0, 8);
            }
            if (isset($activityPois[$maDiaDiem]) || isset($allHotels[$maDiaDiem])) {
                continue;
            }

            $maDanhMuc  = trim((string) ($cp['ma_danh_muc'] ?? 'DM01')) ?: 'DM01';
            $tenDanhMuc = trim((string) ($cp['ten_danh_muc'] ?? 'Gợi ý bản đồ trực tiếp')) ?: 'Gợi ý bản đồ trực tiếp';
            $isHotel    = in_array($maDanhMuc, ['DM09', '9'], true);
            $openMin    = $this->parseTimeToMinutes((string) ($cp['gio_mo_cua'] ?? '07:00:00'), 420);
            $closeMin   = $this->parseTimeToMinutes((string) ($cp['gio_dong_cua'] ?? '22:00:00'), 1320);
            if ($closeMin <= $openMin) {
                $closeMin += 1440;
            }
            $baseDuration   = max(30, min(420, (int) ($cp['thoi_luong_tham_quan'] ?? 60)));
            $rawTags        = (string) ($cp['tags'] ?? $tenDanhMuc);
            $classification = $this->phanLoaiPoi(
                $maDiaDiem,
                $maDanhMuc,
                $ten,
                $rawTags,
                $openMin,
                $closeMin,
                $baseDuration,
                $lat,
                $lng
            );

            $item = [
                'ma_dia_diem'       => $maDiaDiem,
                'ma_danh_muc'       => $maDanhMuc,
                'ten_danh_muc'      => $tenDanhMuc,
                'ten_dia_diem'      => $ten,
                'vi_do'             => $lat,
                'kinh_do'           => $lng,
                'gia_tham_khao'     => max(0.0, (float) ($cp['gia_tham_khao'] ?? 0)),
                'dia_chi'           => trim((string) ($cp['dia_chi'] ?? 'Đà Nẵng')) ?: 'Đà Nẵng',
                'gio_mo_cua'        => (string) ($cp['gio_mo_cua'] ?? '07:00:00'),
                'gio_dong_cua'      => (string) ($cp['gio_dong_cua'] ?? '22:00:00'),
                'open_min'          => $openMin,
                'close_min'         => $closeMin,
                'thoi_luong'        => $baseDuration,
                'hinh_anh'          => (string) ($cp['hinh_anh'] ?? 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?w=600&auto=format&fit=crop&q=80'),
                'mo_ta'             => (string) ($cp['mo_ta'] ?? 'Điểm dừng được chọn trực tiếp từ bản đồ.'),
                'raw_tags'          => $rawTags,
                'link_dat_phong'    => (string) ($cp['link_dat_phong'] ?? ''),
                'tags'              => [],
                'tag_ids'           => [],
                'avg_rating'        => 4.6,
                'so_danh_gia'       => 10,
                'is_hotel'          => $isHotel,
                'is_indoor'         => $classification['is_indoor'],
                'is_outdoor'        => $classification['is_outdoor'],
                'is_beach_or_trek'  => $classification['is_beach_or_trek'],
                'is_dining'         => $classification['is_dining'],
                'is_cafe_snack'     => $classification['is_cafe_snack'],
                'can_breakfast'     => $classification['can_breakfast'],
                'can_lunch'         => $classification['can_lunch'],
                'can_dinner'        => $classification['can_dinner'],
                'is_nightlife'      => $classification['is_nightlife'],
                'is_full_day_mount' => $classification['is_full_day_mount'],
                'meal_slot_type'    => $classification['meal_slot_type'],
            ];

            if ($isHotel) {
                $allHotels[$maDiaDiem] = $item;
            } else {
                $activityPois[$maDiaDiem] = $item;
            }
        }
    }

    /**
     * Tối ưu tuyến đường TSP / GA CHỈ trong phạm vi các địa điểm người dùng đã chọn (từ trang Khám Phá Địa Điểm),
     * KHÔNG tự động thêm các địa điểm / quán ăn / khách sạn ngoài danh sách chọn, đồng thời tự gợi ý ngân sách dự kiến.
     */
    public function optimizeSelectedOnly(array $params): array
    {
        $startTime = microtime(true);

        $rawIds = $params['selected_poi_ids'] ?? [];
        if (is_string($rawIds)) {
            $rawIds = array_filter(array_map('trim', explode(',', $rawIds)));
        }
        $selectedIds = array_values(array_unique(array_filter(array_map(static fn($id) => trim((string) $id), (array) $rawIds))));

        if (empty($selectedIds)) {
            return [
                'status'  => 0,
                'message' => 'Vui lòng chọn ít nhất 1 địa điểm để chạy thuật toán tối ưu TSP / GA.',
            ];
        }

        $soNguoiLon    = max(1, (int) ($params['so_nguoi_lon'] ?? $params['so_nguoi'] ?? 2));
        $soTreEm       = max(0, (int) ($params['so_tre_em'] ?? 0));
        $tongNguoi     = $soNguoiLon + $soTreEm;
        $soPhong       = max(1, (int) ceil($tongNguoi / 2));
        $transportMode = (string) ($params['phuong_tien'] ?? 'xe_may');
        $nhipDo        = (string) ($params['nhip_do'] ?? 'vua_phai');

        $dbConfigs = $this->docCauHinhDb();
        $speedKmh  = $this->xacDinhVanToc($transportMode, $dbConfigs);

        [$activityPois, $allHotels] = $this->taiDuLieuDiaDiem([]);
        $this->napCustomPois($params['custom_pois'] ?? [], $activityPois, $allHotels);

        $selectedNodes = [];
        foreach ($selectedIds as $id) {
            if (isset($activityPois[$id])) {
                $selectedNodes[$id] = $activityPois[$id];
            } elseif (isset($allHotels[$id])) {
                $selectedNodes[$id] = $allHotels[$id];
            }
        }

        if (empty($selectedNodes)) {
            return [
                'status'  => 0,
                'message' => 'Không tìm thấy địa điểm hợp lệ trong danh sách đã chọn.',
            ];
        }

        $nodeIds    = array_keys($selectedNodes);
        $distMatrix = $this->xayDungMaTranKhoangCach($selectedNodes, $transportMode, $speedKmh);

        // Phân nhóm khung giờ ưu tiên: 0 = ban ngày, 1 = linh hoạt, 2 = buổi tối / giải trí đêm
        $slotRank = [];
        foreach ($selectedNodes as $id => $node) {
            $tenLower = mb_strtolower((string) ($node['ten_dia_diem'] ?? ''));
            $isNightBridge = str_contains($tenLower, 'cầu rồng')
                || str_contains($tenLower, 'cầu sông hàn')
                || str_contains($tenLower, 'cầu tình yêu')
                || str_contains($tenLower, 'chợ đêm');
            if (!empty($node['is_nightlife']) || ($node['ma_danh_muc'] ?? '') === 'DM08' || $isNightBridge) {
                $slotRank[$id] = 2;
            } elseif (!empty($node['is_full_day_mount']) || ($node['close_min'] ?? 1320) <= 1080) {
                $slotRank[$id] = 0;
            } else {
                $slotRank[$id] = 1;
            }
        }

        $evalOrder = static function (array $order) use ($distMatrix, $slotRank): float {
            $cost = 0.0;
            $n = count($order);
            for ($i = 0; $i < $n - 1; $i++) {
                $a = $order[$i];
                $b = $order[$i + 1];
                $cost += (float) ($distMatrix[$a][$b]['km'] ?? 0.0);
                if (($slotRank[$a] ?? 1) > ($slotRank[$b] ?? 1)) {
                    $cost += 18.0 * (($slotRank[$a] ?? 1) - ($slotRank[$b] ?? 1));
                }
            }
            return $cost;
        };

        $count = count($nodeIds);
        $bestOrder = $nodeIds;
        $bestScore = $evalOrder($bestOrder);

        if ($count >= 2 && $count <= 7) {
            // Tìm kiếm hoán vị chính xác (tối ưu toàn cục cho <= 7 điểm)
            $permute = function (array $items, array $prefix = []) use (&$permute, &$bestOrder, &$bestScore, $evalOrder): void {
                $n = count($items);
                if ($n === 0) {
                    $sc = $evalOrder($prefix);
                    if ($sc < $bestScore) {
                        $bestScore = $sc;
                        $bestOrder = $prefix;
                    }
                    return;
                }
                for ($i = 0; $i < $n; $i++) {
                    $nextPrefix = $prefix;
                    $nextPrefix[] = $items[$i];
                    $remaining = $items;
                    array_splice($remaining, $i, 1);
                    $permute($remaining, $nextPrefix);
                }
            };
            $permute($nodeIds);
        } elseif ($count > 7) {
            // Multi-start Nearest Neighbor + 2-opt local search cho > 7 điểm
            foreach ($nodeIds as $startId) {
                $unvisited = array_values(array_diff($nodeIds, [$startId]));
                $route = [$startId];
                $curr = $startId;
                while (!empty($unvisited)) {
                    $bestIdx = 0;
                    $bestD = PHP_FLOAT_MAX;
                    foreach ($unvisited as $idx => $cand) {
                        $d = (float) ($distMatrix[$curr][$cand]['km'] ?? 0.0);
                        if (($slotRank[$curr] ?? 1) > ($slotRank[$cand] ?? 1)) {
                            $d += 18.0;
                        }
                        if ($d < $bestD) {
                            $bestD = $d;
                            $bestIdx = $idx;
                        }
                    }
                    $curr = $unvisited[$bestIdx];
                    $route[] = $curr;
                    array_splice($unvisited, $bestIdx, 1);
                }
                $improved = true;
                while ($improved) {
                    $improved = false;
                    $curCost = $evalOrder($route);
                    for ($i = 0; $i < $count - 1; $i++) {
                        for ($j = $i + 1; $j < $count; $j++) {
                            $candRoute = array_merge(
                                array_slice($route, 0, $i),
                                array_reverse(array_slice($route, $i, $j - $i + 1)),
                                array_slice($route, $j + 1)
                            );
                            if ($evalOrder($candRoute) + 1e-6 < $curCost) {
                                $route = $candRoute;
                                $curCost = $evalOrder($route);
                                $improved = true;
                            }
                        }
                    }
                }
                $sc = $evalOrder($route);
                if ($sc < $bestScore) {
                    $bestScore = $sc;
                    $bestOrder = $route;
                }
            }
        }

        // Lập lịch khung giờ thực tế CHỈ từ các điểm đã chọn (chỉ tự tách sang ngày mới nếu tổng thời lượng vượt 1 ngày)
        $startDateStr = (string) ($params['ngay_khoi_hanh'] ?? Carbon::today()->addDay()->toDateString());
        try {
            $startDate = Carbon::parse($startDateStr);
        } catch (\Throwable $e) {
            $startDate = Carbon::today()->addDay();
        }

        $daysRaw = [];
        $currentDayStops = [];
        $currentDayKm = 0.0;
        $curMin = 480; // 08:00
        $prevId = null;

        foreach ($bestOrder as $id) {
            $node = $selectedNodes[$id];
            $travelKm = $prevId ? (float) ($distMatrix[$prevId][$id]['km'] ?? 0.0) : 0.0;
            $travelMin = $prevId ? (int) ($distMatrix[$prevId][$id]['min'] ?? 0) : 0;

            $duration = !empty($node['is_hotel'])
                ? 30
                : max(45, min(240, (int) ($node['thoi_luong'] ?? 90)));

            $openMin = (int) ($node['open_min'] ?? 420);
            $arrivalMin = $prevId === null
                ? max(480, min(1080, $openMin))
                : ($curMin + $travelMin);

            if (($slotRank[$id] ?? 1) === 2 && $arrivalMin < 1050) {
                $arrivalMin = max($arrivalMin, 1080); // Điểm đêm/cầu phun lửa -> từ 18:00
            }

            if (!empty($currentDayStops) && ($arrivalMin + $duration > 1320)) {
                $daysRaw[] = ['stops' => $currentDayStops, 'tong_km' => round($currentDayKm, 1)];
                $currentDayStops = [];
                $currentDayKm = 0.0;
                $prevId = null;
                $travelKm = 0.0;
                $travelMin = 0;
                $arrivalMin = max(480, min(1080, $openMin));
                if (($slotRank[$id] ?? 1) === 2 && $arrivalMin < 1050) {
                    $arrivalMin = max($arrivalMin, 1080);
                }
            }

            $departMin = min(1380, $arrivalMin + $duration);
            $currentDayKm += $travelKm;

            $currentDayStops[] = [
                'node'       => $node,
                'arrival'    => $arrivalMin,
                'depart'     => $departMin,
                'travel_km'  => round($travelKm, 1),
                'travel_min' => $travelMin,
            ];

            $curMin = $departMin;
            $prevId = $id;
        }

        if (!empty($currentDayStops)) {
            $daysRaw[] = ['stops' => $currentDayStops, 'tong_km' => round($currentDayKm, 1)];
        }

        $soNgay = max(1, count($daysRaw));
        $soDem  = max(0, $soNgay - 1);

        $tongChiPhiVe = 0.0;
        $tongChiPhiAnUong = 0.0;
        $tongChiPhiLuuTru = 0.0;
        $tongQuangDuongKm = 0.0;
        $lichTrinhChiTiet = [];

        foreach ($daysRaw as $dayIdx => $dRow) {
            $dayNum = $dayIdx + 1;
            $dayDate = $startDate->copy()->addDays($dayIdx);
            $dayKm = (float) $dRow['tong_km'];
            $tongQuangDuongKm += $dayKm;

            $dayVe = 0.0;
            $dayAn = 0.0;
            $dayLuuTru = 0.0;
            $dayDiChuyen = $this->tinhChiPhiDiChuyenTheoKm($dayKm, $transportMode, $tongNguoi);
            $formattedStops = [];

            foreach ($dRow['stops'] as $sIdx => $item) {
                $node = $item['node'];
                $isHotel = !empty($node['is_hotel']);
                $isDining = !empty($node['is_dining']) || ($node['ma_danh_muc'] ?? '') === 'DM04';
                $giaMoiNguoi = max(0.0, (float) ($node['gia_tham_khao'] ?? 0));

                if ($isHotel) {
                    $nightsForHotel = max(1, $soDem);
                    $stopCost = round($giaMoiNguoi * $soPhong * $nightsForHotel, 0);
                    $dayLuuTru += $stopCost;
                } elseif ($isDining) {
                    $stopCost = round($giaMoiNguoi * $tongNguoi, 0);
                    $dayAn += $stopCost;
                } else {
                    $stopCost = round($giaMoiNguoi * $tongNguoi, 0);
                    $dayVe += $stopCost;
                }

                $formattedStops[] = [
                    'ma_dia_diem'              => (string) $node['ma_dia_diem'],
                    'ma_danh_muc'              => (string) ($node['ma_danh_muc'] ?? 'DM01'),
                    'ten_dia_diem'             => (string) $node['ten_dia_diem'],
                    'ten_danh_muc'             => (string) ($node['ten_danh_muc'] ?? 'Khám phá'),
                    'hinh_anh'                 => (string) ($node['hinh_anh'] ?? ''),
                    'dia_chi'                  => (string) ($node['dia_chi'] ?? 'Đà Nẵng'),
                    'mo_ta'                    => (string) ($node['mo_ta'] ?? ''),
                    'gio_bat_dau'              => $this->formatMinutes($item['arrival']),
                    'gio_ket_thuc'             => $this->formatMinutes($item['depart']),
                    'khop_the'                 => (string) ($node['ten_danh_muc'] ?? 'Điểm đã chọn'),
                    'khoang_cach_km'           => $item['travel_km'],
                    'thoi_gian_di_chuyen_phut' => $item['travel_min'],
                    'tong_gia'                 => $stopCost,
                    'gia_tham_khao'            => $giaMoiNguoi,
                    'gia_moi_nguoi'            => $giaMoiNguoi,
                    'chi_phi_hien_thi_label'   => $stopCost > 0
                        ? ('Dự toán: ' . number_format($stopCost, 0, ',', '.') . ' đ')
                        : 'Miễn phí tham quan',
                    'duoc_chon_thu_cong'       => true,
                    'mo_ta_vi_tri'             => $sIdx === 0
                        ? 'Điểm xuất phát tối ưu TSP / GA'
                        : "Cách điểm trước {$item['travel_km']} km (~{$item['travel_min']} phút)",
                    'kinh_do'                  => (float) $node['kinh_do'],
                    'vi_do'                    => (float) $node['vi_do'],
                    'loai_diem_dung'           => $isHotel ? 'khach_san_xuat_phat' : ($isDining ? 'am_thuc' : 'tham_quan'),
                    'loai_bua_an'              => null,
                    'badge_bua_an'             => null,
                    'la_diem_nghi_khach_san'   => $isHotel,
                    'la_diem_nghi_tai_cho'     => false,
                    'la_dem_tinh_tien'         => $isHotel,
                    'so_phong'                 => $isHotel ? $soPhong : 0,
                    'link_dat_phong'           => (string) ($node['link_dat_phong'] ?? ''),
                    'the_khop_voi_nguoi_dung'  => [],
                    'khop_mua_label'           => null,
                    'scores_detail'            => null,
                    'la_su_kien_cau_rong'      => false,
                    'badge_su_kien'            => null,
                ];
            }

            $tongChiPhiVe += $dayVe;
            $tongChiPhiAnUong += $dayAn;
            $tongChiPhiLuuTru += $dayLuuTru;

            $lichTrinhChiTiet[] = [
                'ngay_thu_may'           => $dayNum,
                'ngay_thuc_te'           => $dayDate->toDateString(),
                'tieu_de_ngay'           => "Ngày {$dayNum} (" . $this->tenThuTiengViet((int) $dayDate->dayOfWeekIso) . ')',
                'chi_phi_ve_ngay'        => $dayVe,
                'chi_phi_an_uong_ngay'   => $dayAn,
                'chi_phi_luu_tru_ngay'   => $dayLuuTru,
                'chi_phi_di_chuyen_ngay' => $dayDiChuyen,
                'chi_phi_ngay'           => $dayVe + $dayAn + $dayLuuTru + $dayDiChuyen,
                'tong_km'                => round($dayKm, 1),
                'thoi_tiet'              => null,
                'co_su_kien_cau_rong'    => false,
                'stops'                  => $formattedStops,
            ];
        }

        $tongQuangDuongKm = round($tongQuangDuongKm, 1);
        $tongChiPhiDiChuyen = $this->tinhChiPhiDiChuyenTheoKm($tongQuangDuongKm, $transportMode, $tongNguoi);
        $tongChiPhi = $tongChiPhiVe + $tongChiPhiAnUong + $tongChiPhiLuuTru + $tongChiPhiDiChuyen;
        $tienDuPhong = min(1000000.0, ceil(max(100000.0, $tongChiPhi * 0.15) / 50000.0) * 50000.0);
        $nganSachGoiY = max(300000.0, ceil(($tongChiPhi + $tienDuPhong) / 100000.0) * 100000.0);
        $tyLeSuDung = round(($tongChiPhi / max(1.0, $nganSachGoiY)) * 100.0, 1);

        $elapsedMs = round((microtime(true) - $startTime) * 1000, 1);

        return [
            'status'                => 1,
            'che_do_toi_uu'         => 'selected_only',
            'ten_lich_trinh'        => "Lộ Trình Tối Ưu TSP / GA ({$count} Điểm Đã Chọn)",
            'so_ngay'               => $soNgay,
            'ngay_khoi_hanh'        => $startDate->toDateString(),
            'ngay_ket_thuc'         => $startDate->copy()->addDays($soNgay - 1)->toDateString(),
            'ngan_sach'             => $nganSachGoiY,
            'tong_nguoi'            => $tongNguoi,
            'nhip_do'               => $nhipDo,
            'tong_chi_phi'          => $tongChiPhi,
            'tong_quang_duong_km'   => $tongQuangDuongKm,
            'fitness_tong_the'      => 98.5,
            'trong_ngan_sach'       => true,
            'tien_du_phong_de_xuat' => $tienDuPhong,
            'chi_tiet_chi_phi'      => [
                'chi_phi_ve'                 => $tongChiPhiVe,
                'chi_phi_an_uong'            => $tongChiPhiAnUong,
                'chi_phi_luu_tru'            => $tongChiPhiLuuTru,
                'chi_phi_di_chuyen'          => $tongChiPhiDiChuyen,
                'tong_chi_phi'               => $tongChiPhi,
                'ngan_sach_goi_y'            => $nganSachGoiY,
                'tien_du_phong_de_xuat'      => $tienDuPhong,
                'ty_le_su_dung_ngan_sach_pct'=> $tyLeSuDung,
                'canh_bao_ngan_sach'         => null,
            ],
            'khach_san_chon'        => null,
            'goi_y_khach_san'       => [],
            'phan_tich_mua'         => null,
            'phan_tich_so_thich'    => null,
            'phan_tich_thoi_tiet'   => null,
            'thong_ke_ga'           => [
                'che_do'           => 'selected_only_tsp',
                'so_diem_da_chon'  => $count,
                'thoi_gian_ms'     => $elapsedMs,
                'quang_duong_km'   => $tongQuangDuongKm,
                'ngan_sach_goi_y'  => $nganSachGoiY,
            ],
            'lich_trinh_chi_tiet'   => $lichTrinhChiTiet,
        ];
    }

    private function tinhChiPhiDiChuyenTheoKm(float $km, string $transportMode, int $tongNguoi): float
    {
        if ($km <= 0.0 || $transportMode === 'di_bo') {
            return 0.0;
        }
        if ($transportMode === 'o_to') {
            return round(max(30000.0, $km * 9000.0 * max(1, (int) ceil($tongNguoi / 4))) / 1000.0) * 1000.0;
        }
        return round(max(10000.0, $km * 1200.0 * max(1, (int) ceil($tongNguoi / 2))) / 1000.0) * 1000.0;
    }

    private function tenThuTiengViet(int $dow): string
    {
        return match ($dow) {
            1 => 'Thứ 2',
            2 => 'Thứ 3',
            3 => 'Thứ 4',
            4 => 'Thứ 5',
            5 => 'Thứ 6',
            6 => 'Thứ 7',
            7 => 'Chủ Nhật',
            default => '',
        };
    }
}
