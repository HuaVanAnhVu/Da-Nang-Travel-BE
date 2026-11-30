<?php

namespace App\Http\Controllers;

use App\Models\DiaDiem;
use App\Models\TourDuLich;
use App\Models\Voucher;
use App\Services\AiChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class ChatAiController extends Controller
{
    /**
     * API Phân tích và Gợi ý Lịch trình Cá nhân hóa dựa trên Input người dùng
     * POST /api/ai/goi-y-lich-trinh
     */
    public function goiYLichTrinh(Request $request, AiChatService $aiChatService): JsonResponse
    {
        $ngayKhoiHanh = $request->input('ngay_khoi_hanh', '16/06/2026');
        $ngayKetThuc  = $request->input('ngay_ket_thuc', '18/06/2026');
        $thanhVien    = $request->input('thanh_vien', 'couple');
        $phuongTien   = $request->input('phuong_tien', 'bike');
        $nganSach     = (int) $request->input('ngan_sach', 5000000);
        $nhipDo       = $request->input('nhip_do', 'vua_phai');
        $theSoThich   = $request->input('the_so_thich', []);
        $diemDon      = $request->input('diem_don', 'Sân bay Đà Nẵng (DAD)');
        $diaChiKs     = $request->input('dia_chi_ks', 'Khu vực ven biển Mỹ Khê');

        // Lấy danh sách tour và địa điểm thực tế từ Database (ưu tiên khớp ngân sách)
        $tours = TourDuLich::where('trang_thai', 1)
            ->where('trang_thai_duyet', 'da_duyet')
            ->select('ma_tour', 'ten_tour', 'gia_nguoi_lon', 'so_ngay', 'hinh_anh', 'mo_ta', 'diem_tap_trung')
            ->orderByRaw('CASE WHEN gia_nguoi_lon <= ? THEN 0 ELSE 1 END, gia_nguoi_lon ASC', [$nganSach])
            ->take(10)
            ->get();

        $diaDiems = DiaDiem::where('trang_thai_duyet', 'da_duyet')
            ->select('ma_dia_diem', 'ten_dia_diem', 'dia_chi', 'gia_tham_khao', 'mo_ta', 'hinh_anh')
            ->take(15)
            ->get();

        $vouchers = Voucher::where('trang_thai_kich_hoat', 1)
            ->select('ma_voucher', 'ma_giam_gia', 'loai_giam_gia', 'gia_tri_giam')
            ->take(4)
            ->get();

        $thanhVienText = [
            'solo'    => 'Đi 1 mình (Du lịch độc hành)',
            'couple'  => 'Cặp đôi (2 người, lãng mạn)',
            'friends' => 'Nhóm bạn trẻ (3-5 người, năng động)',
            'family'  => 'Gia đình có trẻ nhỏ / người lớn tuổi',
            'other'   => 'Nhóm / Gia đình tùy chỉnh',
        ][$thanhVien] ?? $thanhVien;

        $phuongTienText = [
            'bike' => 'Xe máy tự lái (linh hoạt hẻm phố)',
            'car'  => 'Ô tô / Taxi Grab (tiện nghi, mát mẻ)',
            'walk' => 'Đi bộ & Xe đạp (chậm rãi ven biển)',
        ][$phuongTien] ?? $phuongTien;

        $nhipDoText = [
            'thong_tha' => 'Thong thả (3 điểm/ngày, nghỉ dưỡng)',
            'vua_phai'  => 'Vừa phải (4-5 điểm/ngày, cân bằng)',
            'day_dac'   => 'Dày đặc (6-7 điểm/ngày, khám phá tối đa)',
        ][$nhipDo] ?? $nhipDo;

        $theSoThichText = is_array($theSoThich) ? implode(', ', $theSoThich) : (string)$theSoThich;
        $nganSachFmt = number_format($nganSach, 0, ',', '.') . 'đ';

        $dbToursPayload = $tours->take(4)->map(function ($t) {
            return [
                'id'             => $t->ma_tour,
                'ma_tour'        => $t->ma_tour,
                'ten_tour'       => $t->ten_tour,
                'gia_tour'       => (float) $t->gia_nguoi_lon,
                'so_ngay'        => (int) $t->so_ngay,
                'hinh_anh'       => $t->hinh_anh,
                'mo_ta'          => $t->mo_ta,
                'diem_tap_trung' => $t->diem_tap_trung,
            ];
        })->values();

        // Cache 15 phút cho cùng bộ thông số đầu vào để tiết kiệm quota AI
        $plannerCacheKey = 'ai_planner_rec_' . md5(json_encode([
            $ngayKhoiHanh, $ngayKetThuc, $thanhVien, $phuongTien, $nganSach, $nhipDo, $theSoThichText, $diemDon
        ]));
        if (Cache::has($plannerCacheKey)) {
            $cached = Cache::get($plannerCacheKey);
            $cached['cached'] = true;
            return response()->json($cached);
        }

        $prompt = "Bạn là Chuyên gia Tư Vấn Du Lịch AI của 'Da Nang Smart Trip Planner'.
Hãy phân tích hồ sơ chuyến đi của du khách dưới đây và tạo kế hoạch gợi ý tối ưu:
- Ngày đi: {$ngayKhoiHanh} đến {$ngayKetThuc}
- Đối tượng: {$thanhVienText}
- Phương tiện: {$phuongTienText}
- Ngân sách dự kiến: {$nganSachFmt} / người
- Nhịp độ tham quan: {$nhipDoText}
- Sở thích quan tâm: {$theSoThichText}
- Điểm đón: {$diemDon} | Nơi lưu trú: {$diaChiKs}

DỮ LIỆU TOUR VÀ ĐỊA ĐIỂM THỰC TẾ TRONG HỆ THỐNG:
Tour có sẵn:
" . $tours->map(fn($t) => "- [Mã: {$t->ma_tour}] {$t->ten_tour} ({$t->so_ngay} ngày) - " . number_format($t->gia_nguoi_lon, 0, ',', '.') . 'đ')->implode("\n") . "

Địa điểm có sẵn:
" . $diaDiems->map(fn($d) => "- {$d->ten_dia_diem} ({$d->dia_chi})")->implode("\n") . "

HÃY PHẢN HỒI THEO ĐÚNG ĐỊNH DẠNG JSON (chỉ trả về chuỗi JSON thuần túy, không có markdown code block ```json):
{
  \"tong_quan\": \"Lời nhận xét tổng quan ngắn gọn, chuyên nghiệp về tính khả thi của chuyến đi, đánh giá mức ngân sách và nhịp độ.\",
  \"loi_khuyen_ai\": [
    \"Lời khuyên 1 về thời điểm tham quan hoặc chuẩn bị\",
    \"Lời khuyên 2 về ẩm thực đặc sản\",
    \"Lời khuyên 3 về mẹo tiết kiệm chi phí hoặc thời tiết\"
  ],
  \"diem_den_de_xuat\": [
    {\"ten\": \"Tên địa điểm từ danh sách trên\", \"ly_do\": \"Lý do tại sao nên đi dựa theo sở thích\", \"thoi_diem_ly_tuong\": \"Buổi sáng (08:00 - 10:30)\", \"chi_phi_du_kien\": \"Miễn phí / 100.000đ\"},
    {\"ten\": \"Tên địa điểm thứ 2\", \"ly_do\": \"Lý do tại sao nên đi dựa theo sở thích\", \"thoi_diem_ly_tuong\": \"Buổi chiều (14:30 - 17:00)\", \"chi_phi_du_kien\": \"Khoảng 50.000đ\"},
    {\"ten\": \"Tên địa điểm thứ 3\", \"ly_do\": \"Lý do tại sao nên đi dựa theo sở thích\", \"thoi_diem_ly_tuong\": \"Buổi tối (18:30 - 21:30)\", \"chi_phi_du_kien\": \"Miễn phí\"}
  ],
  \"tour_phu_hop\": [
    {\"ten_tour\": \"Tên tour khớp từ danh sách trên\", \"gia\": \"Giá tiền VND\", \"ly_do\": \"Lý do tour này hợp ngân sách và thời gian\"}
  ],
  \"phan_bo_ngan_sach\": {
    \"an_uong\": {\"so_tien\": \"Số tiền VND\", \"phan_tram\": 30, \"ghi_chu\": \"Đặc sản Mì Quảng, Hải sản, Bánh xèo\"},
    \"ve_tham_quan\": {\"so_tien\": \"Số tiền VND\", \"phan_tram\": 25, \"ghi_chu\": \"Vé Bà Nà Hills, Ngũ Hành Sơn, Bảo tàng\"},
    \"luu_tru\": {\"so_tien\": \"Số tiền VND\", \"phan_tram\": 25, \"ghi_chu\": \"Khách sạn / Homestay ven biển Mỹ Khê\"},
    \"di_chuyen\": {\"so_tien\": \"Số tiền VND\", \"phan_tram\": 10, \"ghi_chu\": \"Thuê xe máy hoặc Grab di chuyển nội thành\"},
    \"du_phong\": {\"so_tien\": \"Số tiền VND\", \"phan_tram\": 10, \"ghi_chu\": \"Mua quà đặc sản, cà phê sống ảo\"}
  },
  \"lich_trinh_tung_ngay\": [
    {
      \"ngay\": \"Ngày 1\",
      \"tieu_de\": \"Chạm ngõ Đà Nẵng - Biển Mỹ Khê & Sông Hàn về đêm\",
      \"cac_hoat_dong\": [
        {\"thoi_gian\": \"08:30\", \"hoat_dong\": \"Đón tại Sân bay DAD, nhận phòng khách sạn ven biển\"},
        {\"thoi_gian\": \"14:30\", \"hoat_dong\": \"Tắm biển Mỹ Khê và thưởng thức nước dừa ngắm hoàng hôn\"},
        {\"thoi_gian\": \"18:30\", \"hoat_dong\": \"Khám phá Chợ Đêm Sơn Trà và ngắm Cầu Rồng phun lửa\"}
      ]
    },
    {
      \"ngay\": \"Ngày 2\",
      \"tieu_de\": \"Kỳ quan Bà Nà Hills - Cầu Vàng trên mây\",
      \"cac_hoat_dong\": [
        {\"thoi_gian\": \"08:00\", \"hoat_dong\": \"Khởi hành lên Sun World Bà Nà Hills, đi cáp treo ngắm rừng nguyên sinh\"},
        {\"thoi_gian\": \"12:00\", \"hoat_dong\": \"Thưởng thức tiệc buffet quốc tế tại Làng Pháp\"},
        {\"thoi_gian\": \"18:30\", \"hoat_dong\": \"Về lại trung tâm phố, cà phê view sông ngắm Cầu Thuận Phước lung linh\"}
      ]
    },
    {
      \"ngay\": \"Ngày 3\",
      \"tieu_de\": \"Bán Đảo Sơn Trà - Chợ Cồn - Tạm biệt Đà Nẵng\",
      \"cac_hoat_dong\": [
        {\"thoi_gian\": \"08:00\", \"hoat_dong\": \"Viếng Chùa Linh Ứng Bãi Bụt, ngắm toàn cảnh vịnh Đà Nẵng\"},
        {\"thoi_gian\": \"11:00\", \"hoat_dong\": \"Càn quét thiên đường ẩm thực Chợ Cồn mua chả bò đặc sản\"},
        {\"thoi_gian\": \"15:00\", \"hoat_dong\": \"Làm thủ tục trả phòng, xe đưa ra sân bay DAD kết thúc chuyến đi\"}
      ]
    }
  ]
}";

        try {
            $aiResult = $aiChatService->generateWithFallback($prompt, null, 2200, 22);
            $rawText = $aiResult['text'] ?? '';
            $cleanJson = preg_replace('/^```(?:json)?\s*/i', '', trim($rawText));
            $cleanJson = preg_replace('/\s*```$/', '', $cleanJson);

            $parsed = json_decode($cleanJson, true);
            if (is_array($parsed) && isset($parsed['tong_quan'])) {
                // Đối chiếu & gắn ma_dia_diem / hinh_anh thật từ DB nếu tên khớp
                if (!empty($parsed['diem_den_de_xuat']) && is_array($parsed['diem_den_de_xuat'])) {
                    $parsed['diem_den_de_xuat'] = collect($parsed['diem_den_de_xuat'])->map(function ($item) use ($diaDiems) {
                        $tenItem = mb_strtolower((string) ($item['ten'] ?? ''));
                        $matched = $diaDiems->first(function ($d) use ($tenItem) {
                            $tenDb = mb_strtolower((string) $d->ten_dia_diem);
                            return $tenItem !== '' && (str_contains($tenDb, $tenItem) || str_contains($tenItem, $tenDb));
                        });
                        if ($matched) {
                            $item['ma_dia_diem'] = $matched->ma_dia_diem;
                            $item['hinh_anh']    = $matched->hinh_anh;
                            $item['dia_chi']     = $matched->dia_chi;
                        }
                        return $item;
                    })->values()->all();
                }

                $parsed['db_tours'] = $dbToursPayload;

                $payload = [
                    'status'   => 1,
                    'message'  => 'Tạo gợi ý địa điểm & tour từ AI thành công!',
                    'data'     => $parsed,
                    'provider' => $aiResult['provider'],
                    'model'    => $aiResult['model'],
                ];
                Cache::put($plannerCacheKey, $payload, now()->addMinutes(15));

                return response()->json($payload);
            }

            Log::warning('AI GoiY JSON parse failed: ' . substr($rawText, 0, 300));
        } catch (Throwable $e) {
            Log::warning('AI GoiY Fallback to DB rules: ' . $e->getMessage());
        }

        // Fallback gợi ý tự động từ dữ liệu thật
        $fallbackData = $this->generateFallbackPlannerData($nganSach, $thanhVienText, $tours, $diaDiems);

        return response()->json([
            'status'   => 1,
            'message'  => 'Gợi ý địa điểm & tour dựa trên dữ liệu hệ thống',
            'data'     => $fallbackData,
            'provider' => 'db_smart_rules',
            'model'    => 'db_smart_rules',
        ]);
    }

    /**
     * Fallback cho Planner khi API AI gián đoạn
     */
    private function generateFallbackPlannerData(int $nganSach, string $thanhVienText, $tours, $diaDiems): array
    {
        $phuHopTour = $tours->firstWhere('gia_nguoi_lon', '<=', $nganSach) ?? $tours->first();
        $samplePois = $diaDiems->take(4);

        $anUong   = (int) ($nganSach * 0.30);
        $veTham   = (int) ($nganSach * 0.25);
        $luuTru   = (int) ($nganSach * 0.25);
        $diLai    = (int) ($nganSach * 0.10);
        $duPhong  = $nganSach - ($anUong + $veTham + $diLai + $luuTru);

        return [
            'tong_quan' => "Với ngân sách " . number_format($nganSach, 0, ',', '.') . "đ và đối tượng {$thanhVienText}, đây là cấu hình lý tưởng để trải nghiệm trọn vẹn cả biển xanh, ẩm thực địa phương và các kỳ quan kiến trúc nổi tiếng tại Đà Nẵng.",
            'loi_khuyen_ai' => [
                "Nên đi Bà Nà Hills vào sáng sớm (trước 8h30) để ngắm Cầu Vàng trong sương mù và tránh đông đúc.",
                "Buổi tối ngắm Cầu Rồng phun lửa vào lúc 21h00 thứ Bảy và Chủ Nhật tại đầu cầu đường Bạch Đằng.",
                "Thưởng thức Mì Quảng ếch hoặc Bánh tráng cuốn thịt heo hai đầu da tại khu vực trung tâm Hải Châu."
            ],
            'diem_den_de_xuat' => $samplePois->map(fn($d) => [
                'ten'               => $d->ten_dia_diem,
                'ly_do'             => "Điểm nhấn check-in không thể bỏ qua tại {$d->dia_chi}",
                'thoi_diem_ly_tuong'=> 'Buổi sáng (08:30 - 11:00)',
                'chi_phi_du_kien'   => $d->gia_tham_khao > 0 ? (number_format($d->gia_tham_khao, 0, ',', '.') . 'đ') : 'Miễn phí',
            ])->toArray(),
            'tour_phu_hop' => [
                [
                    'ten_tour' => $phuHopTour ? $phuHopTour->ten_tour : 'Tour Khám Phá Đà Nẵng 3N2Đ',
                    'gia'      => $phuHopTour ? (number_format($phuHopTour->gia_nguoi_lon, 0, ',', '.') . 'đ') : '4.500.000đ',
                    'ly_do'    => 'Trọn gói vé cáp treo, xe đưa đón và khách sạn tiêu chuẩn phù hợp ngân sách đã chọn.',
                ]
            ],
            'phan_bo_ngan_sach' => [
                'an_uong'      => ['so_tien' => number_format($anUong, 0, ',', '.') . 'đ', 'phan_tram' => 30, 'ghi_chu' => 'Ẩm thực đặc sản miền Trung, hải sản'],
                've_tham_quan' => ['so_tien' => number_format($veTham, 0, ',', '.') . 'đ', 'phan_tram' => 25, 'ghi_chu' => 'Vé Bà Nà Hills, Ngũ Hành Sơn'],
                'luu_tru'      => ['so_tien' => number_format($luuTru, 0, ',', '.') . 'đ', 'phan_tram' => 25, 'ghi_chu' => 'Khách sạn / Homestay ven biển'],
                'di_chuyen'    => ['so_tien' => number_format($diLai, 0, ',', '.') . 'đ', 'phan_tram' => 10, 'ghi_chu' => 'Xe máy tự lái / Grab'],
                'du_phong'     => ['so_tien' => number_format($duPhong, 0, ',', '.') . 'đ', 'phan_tram' => 10, 'ghi_chu' => 'Cà phê view đẹp, quà lưu niệm'],
            ],
            'lich_trinh_tung_ngay' => [
                [
                    'ngay' => 'Ngày 1',
                    'tieu_de' => 'Khởi hành - Khách sạn biển Mỹ Khê - Chợ Đêm Sơn Trà',
                    'cac_hoat_dong' => [
                        ['thoi_gian' => '08:30', 'hoat_dong' => 'Đến sân bay DAD, xe đưa về khách sạn ven biển check-in'],
                        ['thoi_gian' => '15:00', 'hoat_dong' => 'Tắm biển Mỹ Khê, dạo bộ ngắm hàng dừa xanh mát'],
                        ['thoi_gian' => '19:00', 'hoat_dong' => 'Thưởng thức ẩm thực Chợ Đêm Sơn Trà và check-in Cầu Rồng']
                    ]
                ],
                [
                    'ngay' => 'Ngày 2',
                    'tieu_de' => 'Trọn ngày Sun World Bà Nà Hills & Cầu Vàng',
                    'cac_hoat_dong' => [
                        ['thoi_gian' => '08:00', 'hoat_dong' => 'Lên cáp treo Bà Nà ngắm thung lũng, check-in Cầu Vàng'],
                        ['thoi_gian' => '12:00', 'hoat_dong' => 'Buffet trưa hơn 100 món tại nhà hàng Làng Pháp'],
                        ['thoi_gian' => '18:30', 'hoat_dong' => 'Về phố ngắm Cầu Sông Hàn quay lúc nửa đêm']
                    ]
                ],
                [
                    'ngay' => 'Ngày 3',
                    'tieu_de' => 'Ngũ Hành Sơn - Chùa Linh Ứng - Chợ Cồn',
                    'cac_hoat_dong' => [
                        ['thoi_gian' => '08:00', 'hoat_dong' => 'Khám phá động Huyền Không tại danh thắng Ngũ Hành Sơn'],
                        ['thoi_gian' => '11:00', 'hoat_dong' => 'Mua chả bò, tré và mực một nắng tại Chợ Cồn'],
                        ['thoi_gian' => '15:30', 'hoat_dong' => 'Ra sân bay Đà Nẵng, kết thúc chuyến đi tuyệt vời']
                    ]
                ]
            ],
            'db_tours' => $tours->take(4)->map(function ($t) {
                return [
                    'id'             => $t->ma_tour,
                    'ma_tour'        => $t->ma_tour,
                    'ten_tour'       => $t->ten_tour,
                    'gia_tour'       => (float) $t->gia_nguoi_lon,
                    'so_ngay'        => (int) $t->so_ngay,
                    'hinh_anh'       => $t->hinh_anh,
                    'mo_ta'          => $t->mo_ta,
                    'diem_tap_trung' => $t->diem_tap_trung,
                ];
            })->values()
        ];
    }
}
