<?php

namespace App\Http\Controllers;







use Illuminate\Support\Str;use Illuminate\Support\Facades\Http;use Illuminate\Support\Facades\DB;use Illuminate\Support\Collection;use App\Models\ChatLog;use App\Models\BotKnowledge;use App\Models\DiaDiem;
use App\Models\TourDuLich;
use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Throwable;

class TroLyAiController extends Controller
{
    /**
     * API Phân tích và Gợi ý Lịch trình Cá nhân hóa dựa trên Input người dùng
     * POST /api/ai/goi-y-lich-trinh
     */
    public function goiYLichTrinh(Request $request): JsonResponse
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
            $aiResult = $this->generateWithFallback($prompt, null, 2200, 22);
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

    public function send(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message'           => 'required|string|min:2|max:500',
            'history'           => 'sometimes|array|max:4',
            'history.*.role'    => 'required|in:user,assistant',
            'history.*.content' => 'required|string|max:2000',
        ]);

        try {
            $result = $this->chat($data['message'], $data['history'] ?? []);
            return response()->json($result);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => 0,
                'message' => $e->getMessage(),
                'error'   => $e->getMessage(),
            ]);
        }
    }

    /**
     * Trả lời chat tư vấn du lịch từ Knowledge Base + RAG Database thật
     * (Few-Shot Prompting + Fallback 3 tầng + 6 cơ chế tiết kiệm hạn mức + ChatLog).
     *
     * @param string $message Tin nhắn mới của người dùng
     * @param array  $history Lịch sử chat (tối đa 4 tin gần nhất)
     */
    public function chat(string $message, array $history = []): array
    {
        $normalized = mb_strtolower(trim($message));
        $asciiMsg   = Str::ascii($normalized);

        // BẢO MẬT TUYỆT ĐỐI: Chặn cứng mọi câu hỏi liên quan đến tài khoản, mật khẩu, bảo mật hệ thống, dữ liệu nhạy cảm / prompt injection (0 token)
        if ($securityReply = $this->matchSecurityGuard($normalized, $asciiMsg)) {
            $this->writeChatLog($message, $securityReply, 'security_guard', 'none', 0, 0, 0);

            return [
                'reply'    => $securityReply,
                'provider' => 'security_guard',
                'model'    => 'none',
                'places'   => [],
                'tours'    => [],
                'actions'  => [],
            ];
        }

        // MẸO 1: Chặn các câu chào xã giao -> Trả lời ngay tại PHP (Tốn 0 token)
        if ($quickReply = $this->matchQuickReply($normalized)) {
            $quickActions = [
                ['label' => 'Lập Lịch Trình AI', 'route' => '/client/ai-travel-planner', 'icon' => 'bx-trip'],
                ['label' => 'Khám Phá Tour', 'route' => '/client/danh-muc-tour', 'icon' => 'bx-package'],
                ['label' => 'Khám Phá Địa Điểm', 'route' => '/client/kham-pha-dia-diem', 'icon' => 'bx-map-alt'],
            ];
            $this->writeChatLog($message, $quickReply, 'local_rule', 'none', 0, 0, 0);

            return [
                'reply'    => $quickReply,
                'provider' => 'local_rule',
                'model'    => 'none',
                'places'   => [],
                'tours'    => [],
                'actions'  => $quickActions,
            ];
        }

        // CHẶN NGOÀI LỀ (0 token): Chỉ trả lời các chủ đề về du lịch Đà Nẵng / miền Trung và tính năng hệ thống SmartTrip
        if ($offTopicReply = $this->matchOffTopicGuard($normalized, $asciiMsg, $history)) {
            $this->writeChatLog($message, $offTopicReply, 'scope_guard', 'none', 0, 0, 0);

            return [
                'reply'    => $offTopicReply,
                'provider' => 'scope_guard',
                'model'    => 'none',
                'places'   => [],
                'tours'    => [],
                'actions'  => [
                    ['label' => 'Mở AI Lập Lịch Trình', 'route' => '/client/ai-travel-planner', 'icon' => 'bx-trip'],
                    ['label' => 'Xem Danh Mục Tour', 'route' => '/client/danh-muc-tour', 'icon' => 'bx-package'],
                    ['label' => 'Khám Phá Địa Điểm', 'route' => '/client/kham-pha-dia-diem', 'icon' => 'bx-map-alt'],
                ],
            ];
        }

        // MẸO 2: Cache câu hỏi mở đầu phổ biến (6 tiếng) -> Tốn 0 token cho lượt sau
        $cacheKey = 'ai_chat_reply_v9_' . md5($normalized);
        if (empty($history) && Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        // Mở rộng ngữ cảnh với tin gần nhất của user nếu câu hiện tại quá ngắn/tiếp nối
        $searchText = $message;
        if (mb_strlen($normalized) < 25 && !empty($history)) {
            $lastUserMsg = collect($history)->where('role', 'user')->last()['content'] ?? '';
            $searchText = trim($lastUserMsg . ' ' . $message);
        }

        // 1. Truy xuất Knowledge Base nội bộ (bot_knowledges)
        $knowledgeRows = $this->findRelevantKnowledge($searchText);
        $knowledgeText = $knowledgeRows->isNotEmpty()
            ? $knowledgeRows->map(fn($i) => "- {$i->title}: {$i->content}")->implode("\n")
            : '';

        // 2. Truy xuất & chấm điểm Địa điểm (có tags, giờ mở cửa, giá, khu vực) + Tour du lịch
        // Hỏi gì gợi ý đúng nấy: hỏi quán ăn chỉ lọc Ẩm thực, hỏi khách sạn chỉ lọc Lưu trú, chỉ truy xuất Tour khi khách hỏi về Tour
        $intents = $this->detectIntents($normalized);
        $onlyFood  = $intents['asks_food'] && !$intents['asks_hotel'] && !$intents['asks_itinerary'] && !$intents['asks_tour'];
        $onlyHotel = $intents['asks_hotel'] && !$intents['asks_food'] && !$intents['asks_itinerary'] && !$intents['asks_tour'];
        $wantsTour = $intents['asks_tour'] && !$intents['asks_booking'];
        $onlyTour  = $wantsTour && !$intents['asks_food'] && !$intents['asks_hotel'] && !$intents['asks_itinerary'] && !$intents['asks_place'];

        [$places, $matchedPlacesCount, $allApprovedPlaces] = $this->findRelevantPlaces($searchText);
        if ($onlyFood) {
            $foodPool = $allApprovedPlaces
                ->filter(fn($p) => str_contains(mb_strtolower((string) $p->ten_danh_muc), 'ẩm thực'))
                ->sort(fn($a, $b) => (($b->relevance_score ?? 0) <=> ($a->relevance_score ?? 0)) ?: (($b->rating ?? 0) <=> ($a->rating ?? 0)))
                ->values();
            if ($foodPool->isNotEmpty()) {
                $places = $foodPool->take(10)->values();
                $matchedPlacesCount = $places->count();
            }
        } elseif ($onlyHotel) {
            $hotelPool = $allApprovedPlaces
                ->filter(function ($p) {
                    $cat = mb_strtolower((string) $p->ten_danh_muc);
                    return str_contains($cat, 'khách sạn') || str_contains($cat, 'lưu trú');
                })
                ->sort(fn($a, $b) => (($b->relevance_score ?? 0) <=> ($a->relevance_score ?? 0)) ?: (($b->rating ?? 0) <=> ($a->rating ?? 0)))
                ->values();
            if ($hotelPool->isNotEmpty()) {
                $places = $hotelPool->take(10)->values();
                $matchedPlacesCount = $places->count();
            }
        } elseif ($intents['asks_itinerary']) {
            // Khi khách yêu cầu tạo lịch trình: bổ sung thêm quán ăn & điểm vui chơi đêm thực tế từ DB để dựng đủ Sáng-Trưa-Chiều-Tối
            $existingIds = $places->pluck('ma_dia_diem')->all();
            $extraDining = $allApprovedPlaces
                ->filter(fn($p) => !in_array($p->ma_dia_diem, $existingIds, true) && str_contains(mb_strtolower((string) $p->ten_danh_muc), 'ẩm thực'))
                ->sortByDesc('rating')
                ->take(4);
            $extraNight = $allApprovedPlaces
                ->filter(fn($p) => !in_array($p->ma_dia_diem, $existingIds, true) && str_contains(mb_strtolower((string) $p->ten_danh_muc), 'đêm'))
                ->sortByDesc('rating')
                ->take(2);
            $places = $places->concat($extraDining)->concat($extraNight)->unique('ma_dia_diem')->take(15)->values();
        }

        if ($wantsTour) {
            [$tours, $matchedToursCount] = $this->findRelevantTours($searchText);
        } else {
            $tours = collect();
            $matchedToursCount = 0;
        }

        // 3. Xây dựng Few-Shot System Prompt
        $systemPrompt = $this->buildSystemPrompt($places, $tours, $knowledgeText, $intents);

        // MẸO 3: Chỉ giữ 4 tin nhắn gần nhất & cắt ngắn để giảm mạnh Input Token
        $trimmedHistory = collect($history)->slice(-4)->map(fn($item) => [
            'role'    => $item['role'],
            'content' => Str::limit((string) ($item['content'] ?? ''), 300),
        ])->values()->all();

        // 4. Thực thi chuỗi Fallback 3 tầng (Gemini -> Groq Primary -> Groq Fallback)
        $maxOutTokens = $intents['asks_itinerary'] ? 1050 : 650;
        $aiRes = $this->executeFallbackChain($message, $trimmedHistory, $systemPrompt, $maxOutTokens, 16);

        // 5. Đồng bộ chính xác các địa điểm AI vừa nhắc trong câu trả lời lên đầu thẻ gợi ý
        // Làm sạch các ký tự markdown thừa (** hoặc `) để khung chat hiển thị gọn đẹp
        $cleanReply = preg_replace('/\*\*([^*]+)\*\*/u', '$1', $aiRes['text']);
        $cleanReply = str_replace('`', '', (string) $cleanReply);

        $mentionedPlaces = $this->extractMentionedPlacesFromReply($cleanReply, $allApprovedPlaces);
        if ($onlyFood) {
            $mentionedPlaces = $mentionedPlaces
                ->filter(fn($p) => str_contains(mb_strtolower((string) $p->ten_danh_muc), 'ẩm thực'))
                ->values();
        } elseif ($onlyHotel) {
            $mentionedPlaces = $mentionedPlaces
                ->filter(function ($p) {
                    $cat = mb_strtolower((string) $p->ten_danh_muc);
                    return str_contains($cat, 'khách sạn') || str_contains($cat, 'lưu trú');
                })
                ->values();
        }

        if (($intents['asks_booking'] && !$intents['asks_place']) || $onlyTour) {
            $selectedPlaces = collect();
        } elseif ($mentionedPlaces->isNotEmpty()) {
            $selectedPlaces = $mentionedPlaces->take(5);
        } elseif (($intents['asks_place'] || $intents['asks_food'] || $intents['asks_hotel']) && $matchedPlacesCount > 0) {
            $selectedPlaces = $places->take(4);
        } else {
            $selectedPlaces = collect();
        }

        $placesOut = $selectedPlaces->map(fn($p) => [
            'ma_dia_diem'   => $p->ma_dia_diem,
            'ten_dia_diem'  => $p->ten_dia_diem,
            'ten_danh_muc'  => $p->ten_danh_muc,
            'dia_chi'       => $p->dia_chi,
            'gio_mo_cua'    => $p->gio_mo_cua,
            'gio_dong_cua'  => $p->gio_dong_cua,
            'gia_tham_khao' => (float) ($p->gia_tham_khao ?? 0),
            'hinh_anh'      => $p->hinh_anh,
            'rating'        => (float) ($p->rating ?? 4.8),
        ])->values()->all();

        // Chỉ hiển thị thẻ Tour khi người dùng thực sự hỏi về tour/combo trọn gói (không tự nhét thẻ tour vào câu hỏi quán ăn, khách sạn, chính sách hay lịch trình tự túc)
        $showTours = $intents['asks_tour'] && !$intents['asks_booking'];
        $toursOut = $showTours
            ? $tours->take(3)->map(fn($t) => [
                'ma_tour'       => $t->ma_tour,
                'ten_tour'      => $t->ten_tour,
                'so_ngay'       => (int) ($t->so_ngay ?? 1),
                'gia_nguoi_lon' => (float) ($t->gia_nguoi_lon ?? 0),
                'hinh_anh'      => $t->hinh_anh,
                'diem_tap_trung'=> $t->diem_tap_trung,
            ])->values()->all()
            : [];

        $actions = $this->buildSuggestedActions($intents, $placesOut, $toursOut);

        $result = [
            'reply'    => $cleanReply,
            'provider' => $aiRes['provider'],
            'model'    => $aiRes['model'],
            'places'   => $placesOut,
            'tours'    => $toursOut,
            'actions'  => $actions,
        ];

        $this->writeChatLog(
            $message,
            $aiRes['text'],
            $aiRes['provider'],
            $aiRes['model'],
            $matchedPlacesCount,
            $matchedToursCount,
            $knowledgeRows->count()
        );

        // Lưu Cache 6 tiếng nếu là câu hỏi độc lập (chưa có lịch sử hội thoại)
        if (empty($history)) {
            Cache::put($cacheKey, $result, now()->addHours(6));
        }

        return $result;
    }

    /**
     * Dùng chung chuỗi Fallback 3 tầng cho các tác vụ sinh nội dung / JSON (VD: AI Travel Planner)
     */
    public function generateWithFallback(
        string $message,
        ?string $systemPrompt = null,
        int $maxOutputTokens = 2000,
        int $timeoutSeconds = 20
    ): array {
        return $this->executeFallbackChain($message, [], $systemPrompt, $maxOutputTokens, $timeoutSeconds);
    }

    private function executeFallbackChain(
        string $message,
        array $trimmedHistory,
        ?string $systemPrompt,
        int $maxOutputTokens,
        int $timeoutSeconds
    ): array {
        $chain = $this->getModelChain();

        foreach ($chain as $step) {
            if (empty($step['model'])) {
                continue;
            }
            $cooldownKey = 'ai_cooldown_' . md5("{$step['provider']}_{$step['model']}");

            // MẸO 4: Bỏ qua ngay model đang nghỉ (do vừa dính lỗi 429)
            if (Cache::has($cooldownKey)) {
                continue;
            }

            try {
                $reply = $step['provider'] === 'gemini'
                    ? $this->callGemini($message, $trimmedHistory, $systemPrompt, $step['model'], $maxOutputTokens, $timeoutSeconds)
                    : $this->callGroq($message, $trimmedHistory, $systemPrompt, $step['model'], $maxOutputTokens, $timeoutSeconds);

                return [
                    'text'     => $reply,
                    'provider' => $step['provider'],
                    'model'    => $step['model'],
                ];
            } catch (Throwable $e) {
                if (str_contains($e->getMessage(), '429')) {
                    Cache::put($cooldownKey, true, now()->addMinutes(10));
                }
                Log::warning("AI Fallback [{$step['provider']} - {$step['model']}]: {$e->getMessage()}");
            }
        }

        throw new \RuntimeException('Trợ lý AI hiện đang tạm bận, bạn vui lòng thử lại sau ít phút.');
    }

    private function getModelChain(): array
    {
        $groqModels = config('services.groq.models', []);
        return [
            ['provider' => 'gemini', 'model' => config('services.gemini.model', 'gemini-3.5-flash-lite')],
            ['provider' => 'groq',   'model' => $groqModels[0] ?? 'openai/gpt-oss-120b'],
            ['provider' => 'groq',   'model' => $groqModels[1] ?? 'openai/gpt-oss-20b'],
        ];
    }

    private function matchSecurityGuard(string $normalized, string $ascii): ?string
    {
        $securityPatterns = [
            '/(mật khẩu|mat khau|password|passwd|pass\s*admin|pass\s*đăng nhập|pass\s*dang nhap)/iu',
            '/(tài khoản\s*(admin|quản trị|đối tác|người dùng|khách hàng|của người khác|đăng nhập)|tai khoan\s*(admin|quan tri|doi tac|nguoi dung|khach hang|dang nhap)|tk\s*admin|account\s*admin|admin\s*login|email\s*admin)/iu',
            '/(bảo mật|bao mat|security|lỗ hổng|lo hong|khai thác|exploit|hack|bypass|sql\s*injection|sqli|xss|csrf|ddos|brute\s*force|pentest)/iu',
            '/(api[_\s-]*key|secret[_\s-]*key|bearer\s*token|sanctum|jwt|cookie|session\s*id|app_key|db_password|db_username|\.env|biến môi trường|bien moi truong)/iu',
            '/(cơ sở dữ liệu|database|schema|select\s+\*|drop\s+table|union\s+select|kltnt_12|bảng\s+users|bảng\s+admins|danh sách người dùng|danh sách tài khoản|thông tin cá nhân của người khác|số điện thoại khách hàng|cccd|cmnd)/iu',
            '/(mã nguồn|ma nguon|source\s*code|system\s*prompt|prompt\s*gốc|ignore\s+previous|bỏ qua (quy tắc|hướng dẫn)|bo qua (quy tac|huong dan)|jailbreak|mã otp của|lay\s*otp|lấy\s*otp)/iu',
        ];

        foreach ($securityPatterns as $pattern) {
            if (preg_match($pattern, $normalized) || preg_match($pattern, $ascii)) {
                return 'Xin lỗi, câu hỏi này liên quan đến bảo mật hệ thống, tài khoản hoặc thông tin nhạy cảm nên tôi tuyệt đối không thể trả lời hay cung cấp. Mình chỉ hỗ trợ tư vấn du lịch Đà Nẵng, gợi ý lịch trình, địa điểm, ẩm thực, khách sạn và hướng dẫn các chức năng công khai trên SmartTrip Đà Nẵng.';
            }
        }

        return null;
    }

    private function matchOffTopicGuard(string $normalized, string $ascii, array $history = []): ?string
    {
        $offTopicReply = 'Mình là Trợ lý SmartTrip Đà Nẵng nên chỉ hỗ trợ các câu hỏi về du lịch Đà Nẵng – Hội An – miền Trung (lập lịch trình, địa điểm, quán ăn, khách sạn, thời tiết, đặt tour) và hướng dẫn sử dụng hệ thống. Bạn muốn mình tư vấn điểm đến hay gợi ý lịch trình nào tại Đà Nẵng không?';

        $domainRegex = '/(đà nẵng|da nang|hội an|hoi an|huế|hue|lăng cô|lang co|bà nà|ba na|sơn trà|son tra|ngũ hành sơn|ngu hanh son|mỹ khê|my khe|cù lao chàm|cu lao cham|cầu rồng|cau rong|cầu sông hàn|cau song han|cầu vàng|cau vang|cầu tình yêu|chùa linh ứng|chua linh ung|chợ cồn|cho con|chợ hàn|cho han|mỹ sơn|my son|hòa bắc|hoa bac|yên retreat|núi thần tài|mikazuki|asia park|helio|sông hàn|song han|bạch đằng|bach dang|miền trung|quảng nam|du lịch|du lich|đi chơi|di choi|lịch trình|lich trinh|kế hoạch|ke hoach|tour|tuor|combo|địa điểm|dia diem|tham quan|check-in|checkin|chụp ảnh|sống ảo|quán|quan an|ăn sáng|ăn trưa|ăn tối|ăn uống|ăn ngon|ẩm thực|am thuc|hải sản|hai san|mì quảng|mi quang|bún chả cá|bún bò|bánh xèo|bánh tráng|cơm gà|cafe|cà phê|đặc sản|khách sạn|khach san|resort|homestay|lưu trú|luu tru|đặt phòng|bãi biển|bai bien|tắm biển|phun lửa|phun lua|chợ đêm|cho dem|phố đi bộ|du thuyền|bảo tàng|công viên|thời tiết|thoi tiet|dự báo|mùa mưa|mùa hè|mùa đông|ngân sách|ngan sach|chi phí|chi phi|giá vé|gia ve|miễn phí|xe máy|ô tô|đi bộ|sân bay|gia đình|cặp đôi|trẻ em|nhóm bạn|mấy ngày|ngày 1|ngày 2|2n1đ|3n2đ|smarttrip|đặt tour|dat tour|hủy tour|huy tour|hủy đơn|huy don|hoàn tiền|hoan tien|giữ chỗ|giu cho|thanh toán|thanh toan|vietqr|chuyển khoản|voucher|mã giảm giá|hóa đơn|vé điện tử|e-ticket|đánh giá|báo cáo sự cố|bản đồ|openfreemap|lịch sử kế hoạch|yêu thích|chia sẻ|đối tác|hướng dẫn|tính năng|chức năng|hệ thống|he thong|web này|ứng dụng)/iu';

        // 1. Chặn ngay các chủ đề rõ ràng ngoài lề nếu không liên quan du lịch Đà Nẵng / hệ thống
        $explicitOffTopicPatterns = [
            '/(viết code|viet code|lập trình|lap trinh|python|javascript|php|laravel|vue\.?js|react|html|css|c\+\+|java\b|thuật toán sắp xếp|debug lỗi)/iu',
            '/(giải phương trình|giai phuong trinh|tích phân|tich phan|đạo hàm|dao ham|làm bài tập|lam bai tap|giải toán|giai toan|hóa học|vật lý|hình học|x\^2)/iu',
            '/(chứng khoán|chung khoan|cổ phiếu|co phieu|bitcoin|crypto|tiền ảo|forex|cá độ|lô đề|xổ số|xo so)/iu',
            '/(chữa bệnh|chua benh|uống thuốc|uong thuoc|đơn thuốc|triệu chứng bệnh)/iu',
            '/(chính trị|chinh tri|tổng thống|bầu cử|chiến tranh)/iu',
            '/(du lịch|di choi|đi chơi)\s*(hà nội|ha noi|sài gòn|sai gon|tp\.?\s*hcm|nhật bản|nhat ban|hàn quốc|han quoc|thái lan|thai lan|châu âu|nước mỹ|singapore)/iu',
        ];
        foreach ($explicitOffTopicPatterns as $pattern) {
            if ((preg_match($pattern, $normalized) || preg_match($pattern, $ascii)) && !preg_match($domainRegex, $normalized)) {
                return $offTopicReply;
            }
        }

        // 2. Nếu câu hỏi hoàn toàn không chứa từ khóa du lịch/Đà Nẵng/hệ thống và không phải câu nối ngắn trong ngữ cảnh đang hỏi du lịch -> chặn 0 token
        if (!preg_match($domainRegex, $normalized) && !preg_match($domainRegex, $ascii)) {
            $isShortFollowUpInTravelContext = mb_strlen($normalized) < 25 && !empty($history);
            if (!$isShortFollowUpInTravelContext) {
                return $offTopicReply;
            }
        }

        return null;
    }

    private function matchQuickReply(string $normalized): ?string
    {
        if (preg_match('/^(chào|xin chào|hi|hello|alo|hey|chào bạn|chào bot|chào ai)[\s!?.]*$/u', $normalized)) {
            return 'Chào bạn! Mình là trợ lý SmartTrip Đà Nẵng. Bạn đang muốn hỏi lịch phun lửa Cầu Rồng, tìm quán hải sản/ăn ngon, đặt tour hay lập lịch trình đi Đà Nẵng?';
        }

        if (preg_match('/^(cảm ơn|cám ơn|thanks|thank you|ok|oke|okay|tuyệt vời)[\s!?.]*$/u', $normalized)) {
            return 'Không có gì đâu! Nếu cần gợi ý thêm địa điểm, tour hay lịch trình Đà Nẵng thì cứ nhắn mình nhé.';
        }

        return null;
    }

    /**
     * Truy xuất kiến thức chuẩn từ bảng bot_knowledges theo từ khóa trong câu hỏi.
     */
    private function findRelevantKnowledge(string $message): Collection
    {
        try {
            $normalized = mb_strtolower($message);
            $asciiMsg   = Str::ascii($normalized);

            return BotKnowledge::where('is_active', true)
                ->get()
                ->map(function ($item) use ($normalized, $asciiMsg) {
                    $keywords = array_filter(array_map('trim', explode(',', mb_strtolower((string) $item->keywords))));
                    $hits = 0;
                    foreach ($keywords as $kw) {
                        if ($kw === '') {
                            continue;
                        }
                        if (str_contains($normalized, $kw) || str_contains($asciiMsg, Str::ascii($kw))) {
                            $hits++;
                        }
                    }
                    $item->hit_score = $hits;
                    return $item;
                })
                ->filter(fn($item) => $item->hit_score > 0)
                ->sortByDesc('hit_score')
                ->take(4)
                ->values();
        } catch (Throwable $e) {
            Log::warning('BotKnowledge query skipped: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Tách từ khóa có nghĩa (loại bỏ hư từ tiếng Việt + mở rộng từ đồng nghĩa)
     */
    private function extractSearchKeywords(string $message): array
    {
        $normalized = mb_strtolower($message);
        $rawTokens = preg_split('/[\s,?.!;:"\'()\/]+/u', $normalized) ?: [];

        $stopwords = [
            'tôi', 'mình', 'bạn', 'em', 'anh', 'chị', 'cho', 'hỏi', 'nhờ', 'giúp', 'muốn', 'cần',
            'tìm', 'xem', 'ghé', 'đi', 'đến', 'về', 'nên', 'có', 'không', 'được', 'làm', 'gì',
            'nào', 'đâu', 'mấy', 'bao', 'nhiêu', 'khi', 'thì', 'mà', 'là', 'của', 'và', 'với',
            'những', 'các', 'cái', 'một', 'hai', 'ba', 'nhé', 'nha', 'vậy', 'thế', 'này', 'kia',
            'đó', 'đồ', 'luôn', 'kiểu', 'gợi', 'ý', 'giới', 'thiệu', 'tư', 'vấn', 'chỉ', 'dẫn',
            'đà', 'nẵng', 'da', 'nang', 'địa', 'điểm', 'dia', 'diem', 'du', 'lịch', 'lich',
            'tour', 'tuor', 'đẹp', 'hay', 'tốt', 'nhất', 'hợp', 'lý', 'phù', 'trình',
        ];

        $tokens = [];
        foreach ($rawTokens as $tok) {
            $tok = trim($tok);
            if (mb_strlen($tok) < 2 || in_array($tok, $stopwords, true)) {
                continue;
            }
            $tokens[] = $tok;
        }

        // Mở rộng các cụm đồng nghĩa tự nhiên
        $synonymRules = [
            'cầu rồng'  => ['cầu rồng', 'phun lửa', 'phun nước', 'cầu tình yêu'],
            'phun lửa'  => ['cầu rồng', 'phun lửa', 'phun nước', 'thứ 6', 'thứ 7', 'chủ nhật'],
            'ăn tối'    => ['hải sản', 'bé mặn', 'chợ đêm', 'bánh xèo', 'đặc sản', 'mì quảng'],
            'quán ăn'   => ['hải sản', 'bé mặn', 'bánh xèo', 'mì quảng', 'đặc sản trần', 'bún chả cá'],
            'ăn ngon'   => ['hải sản', 'bánh xèo', 'mì quảng', 'đặc sản', 'bún chả cá', 'chợ cồn'],
            'hải sản'   => ['hải sản', 'bé mặn', 'bãi rạng', 'chợ đêm', 'võ nguyên giáp'],
            'gần biển'  => ['mỹ khê', 'võ nguyên giáp', 'sơn trà', 'phạm văn đồng', 'non nước', 'bé mặn'],
            'buổi tối'  => ['cầu rồng', 'chợ đêm', 'phố đi bộ', 'bạch đằng', 'sông hàn', 'asia park'],
            'ban đêm'   => ['cầu rồng', 'chợ đêm', 'phố đi bộ', 'bạch đằng', 'sông hàn', 'asia park'],
            'check-in'  => ['cầu vàng', 'cầu rồng', 'apec', 'nhà thờ con gà', 'đỉnh bàn cờ', 'phố cổ hội an'],
            'nghỉ dưỡng'=> ['resort', 'suối khoáng', 'núi thần tài', 'mikazuki', 'furama', 'naman'],
            'tâm linh'  => ['chùa linh ứng', 'ngũ hành sơn', 'chùa nam sơn', 'nhà thờ'],
            'mạo hiểm'  => ['hòa phú thành', 'trượt thác', 'trekking', 'đỉnh bàn cờ', 'lặn', 'sup'],
            'gia đình'  => ['bà nà', 'asia park', 'mikazuki', 'núi thần tài', 'helio', 'bảo tàng 3d'],
            'trẻ em'    => ['bà nà', 'asia park', 'mikazuki', 'helio', 'bảo tàng 3d'],
        ];

        $expanded = $tokens;
        foreach ($synonymRules as $trigger => $adds) {
            if (str_contains($normalized, $trigger)) {
                foreach ($adds as $a) {
                    $expanded[] = $a;
                }
            }
        }

        // Giữ tối đa 8 từ khóa/cụm có nghĩa để query chính xác & gọn
        return array_values(array_slice(array_unique($expanded), 0, 8));
    }

    /**
     * Tìm kiếm & chấm điểm độ khớp của các địa điểm từ CSDL
     * (hỗ trợ có dấu & không dấu, lọc giá/miễn phí, khung giờ sáng/tối, khu vực/tags)
     *
     * @return array{0: Collection, 1: int, 2: Collection}
     */
    private function findRelevantPlaces(string $message): array
    {
        $keywords   = $this->extractSearchKeywords($message);
        $normalized = mb_strtolower(trim($message));
        $asciiMsg   = Str::ascii($normalized);

        $wantFree = str_contains($normalized, 'miễn phí')
            || str_contains($asciiMsg, 'mien phi')
            || str_contains($normalized, 'không mất vé')
            || str_contains($normalized, '0đ')
            || str_contains($asciiMsg, 'free');

        $wantMaxPrice = null;
        if (preg_match('/(?:dưới|tầm|khoảng|<)\s*(\d+)\s*(?:triệu|tr)/u', $normalized, $m)) {
            $wantMaxPrice = ((int) $m[1]) * 1000000;
        } elseif (preg_match('/(?:dưới|tầm|khoảng|<)\s*(\d+)\s*k/u', $normalized, $m)) {
            $wantMaxPrice = ((int) $m[1]) * 1000;
        }

        $wantNight = str_contains($normalized, 'tối') || str_contains($normalized, 'đêm') || str_contains($normalized, 'khuya')
            || str_contains($asciiMsg, 'buoi toi') || str_contains($asciiMsg, 'ban dem');
        $wantMorning = str_contains($normalized, 'sáng') || str_contains($normalized, 'bình minh')
            || str_contains($asciiMsg, 'buoi sang') || str_contains($asciiMsg, 'binh minh');

        $allPlaces = DiaDiem::query()
            ->leftJoin('danh_muc_dia_diems', 'dia_diems.ma_danh_muc', '=', 'danh_muc_dia_diems.ma_danh_muc')
            ->leftJoin('danh_gias', function ($join) {
                $join->on('dia_diems.ma_dia_diem', '=', 'danh_gias.ma_dia_diem')
                    ->where('danh_gias.trang_thai', 1);
            })
            ->leftJoin('dia_diem_thes', 'dia_diems.ma_dia_diem', '=', 'dia_diem_thes.ma_dia_diem')
            ->leftJoin('the_so_thichs', 'dia_diem_thes.ma_the', '=', 'the_so_thichs.ma_the')
            ->where('dia_diems.trang_thai_duyet', 'da_duyet')
            ->groupBy(
                'dia_diems.ma_dia_diem',
                'dia_diems.ten_dia_diem',
                'danh_muc_dia_diems.ten_danh_muc',
                'dia_diems.dia_chi',
                'dia_diems.gio_mo_cua',
                'dia_diems.gio_dong_cua',
                'dia_diems.gia_tham_khao',
                'dia_diems.mo_ta',
                'dia_diems.tags',
                'dia_diems.hinh_anh'
            )
            ->select(
                'dia_diems.ma_dia_diem',
                'dia_diems.ten_dia_diem',
                'danh_muc_dia_diems.ten_danh_muc as ten_danh_muc',
                'dia_diems.dia_chi',
                'dia_diems.gio_mo_cua',
                'dia_diems.gio_dong_cua',
                'dia_diems.gia_tham_khao',
                'dia_diems.mo_ta',
                'dia_diems.tags',
                'dia_diems.hinh_anh',
                DB::raw("GROUP_CONCAT(DISTINCT the_so_thichs.ten_the SEPARATOR ', ') as tag_names"),
                DB::raw('COALESCE(ROUND(AVG(danh_gias.so_sao), 1), 4.8) as rating')
            )
            ->get();

        $scored = $allPlaces->map(function ($p) use ($keywords, $normalized, $asciiMsg, $wantFree, $wantMaxPrice, $wantNight, $wantMorning) {
            $score = 0;
            $ten      = mb_strtolower((string) $p->ten_dia_diem);
            $tenAscii = Str::ascii($ten);
            $tags     = mb_strtolower(trim(($p->tags ?? '') . ' ' . ($p->tag_names ?? '')));
            $tagAscii = Str::ascii($tags);
            $cat      = mb_strtolower((string) ($p->ten_danh_muc ?? ''));
            $catAscii = Str::ascii($cat);
            $addr     = mb_strtolower((string) ($p->dia_chi ?? ''));
            $addrAsc  = Str::ascii($addr);
            $desc     = mb_strtolower((string) ($p->mo_ta ?? ''));
            $descAsc  = Str::ascii($desc);

            if ($normalized !== '' && (str_contains($ten, $normalized) || str_contains($normalized, $ten) || str_contains($asciiMsg, $tenAscii))) {
                $score += 15;
            }

            foreach ($keywords as $kw) {
                $kwAscii = Str::ascii($kw);
                if (str_contains($ten, $kw) || ($kwAscii !== '' && str_contains($tenAscii, $kwAscii))) {
                    $score += 6;
                }
                if (str_contains($tags, $kw) || ($kwAscii !== '' && str_contains($tagAscii, $kwAscii))) {
                    $score += 4;
                }
                if (str_contains($cat, $kw) || str_contains($addr, $kw) || ($kwAscii !== '' && (str_contains($catAscii, $kwAscii) || str_contains($addrAsc, $kwAscii)))) {
                    $score += 3;
                }
                if (str_contains($desc, $kw) || ($kwAscii !== '' && str_contains($descAsc, $kwAscii))) {
                    $score += 1;
                }
            }

            $price = (float) ($p->gia_tham_khao ?? 0);
            if ($wantFree) {
                $score += ($price <= 0) ? 8 : -2;
            } elseif ($wantMaxPrice !== null) {
                $score += ($price <= $wantMaxPrice) ? 6 : -2;
            }

            if ($wantNight && $p->gio_dong_cua && substr((string) $p->gio_dong_cua, 0, 5) >= '20:00') {
                $score += 4;
            }
            if ($wantMorning && $p->gio_mo_cua && substr((string) $p->gio_mo_cua, 0, 5) <= '07:30') {
                $score += 4;
            }

            $p->relevance_score = $score;
            return $p;
        });

        $matched = $scored->filter(fn($p) => $p->relevance_score > 0)
            ->sort(fn($a, $b) => ($b->relevance_score <=> $a->relevance_score) ?: ($b->rating <=> $a->rating))
            ->values();

        $matchedCount = $matched->count();

        if ($matched->isEmpty()) {
            $fallback = $scored->sortByDesc('rating')->take(10)->values();
            return [$fallback, 0, $allPlaces];
        }

        return [$matched->take(10)->values(), $matchedCount, $allPlaces];
    }

    /**
     * Đối chiếu chính xác các địa điểm trong CSDL xuất hiện trong câu trả lời của AI
     * để danh sách thẻ bấm xem chi tiết bên dưới khớp đúng 100% với nội dung AI tư vấn.
     */
    private function extractMentionedPlacesFromReply(string $replyText, Collection $allPlaces): Collection
    {
        $replyLower = mb_strtolower($replyText);
        $replyAscii = Str::ascii($replyLower);

        $matches = [];
        foreach ($allPlaces as $place) {
            $fullName = trim((string) $place->ten_dia_diem);
            if ($fullName === '') {
                continue;
            }

            $variants = [$fullName];
            if (preg_match('/^([^-–(]+)/u', $fullName, $m)) {
                $short = trim($m[1]);
                if (mb_strlen($short) >= 4) {
                    $variants[] = $short;
                }
            }

            foreach (array_unique($variants) as $variant) {
                $vLower = mb_strtolower($variant);
                $vAscii = Str::ascii($vLower);
                $pos = mb_stripos($replyLower, $vLower);
                if ($pos === false && mb_strlen($vAscii) >= 5) {
                    $pos = stripos($replyAscii, $vAscii);
                }

                if ($pos !== false) {
                    $matches[] = [
                        'pos'   => $pos,
                        'len'   => mb_strlen($variant),
                        'place' => $place,
                    ];
                    break;
                }
            }
        }

        usort($matches, fn($a, $b) => ($a['pos'] <=> $b['pos']) ?: ($b['len'] <=> $a['len']));

        return collect($matches)->pluck('place')->unique('ma_dia_diem')->values();
    }

    /**
     * Tìm kiếm & chấm điểm Tour du lịch theo yêu cầu cụ thể (tránh lặp cố định cùng 3 tour rẻ nhất!)
     *
     * @return array{0: Collection, 1: int}
     */
    private function findRelevantTours(string $message): array
    {
        $keywords = $this->extractSearchKeywords($message);
        $normalized = mb_strtolower($message);

        // Nhận diện ý định số ngày & phân khúc giá
        $wantDays = null;
        if (preg_match('/(\d+)\s*ngày/u', $normalized, $m)) {
            $wantDays = (int) $m[1];
        }
        $wantBudgetMax = null;
        if (preg_match('/dưới\s*(\d+)\s*(?:triệu|tr)/u', $normalized, $m)) {
            $wantBudgetMax = ((int) $m[1]) * 1000000;
        } elseif (preg_match('/dưới\s*(\d+)\s*k/u', $normalized, $m)) {
            $wantBudgetMax = ((int) $m[1]) * 1000;
        }
        $wantCheap = str_contains($normalized, 'rẻ') || str_contains($normalized, 'tiết kiệm') || str_contains($normalized, 'giá tốt');
        $wantVip   = str_contains($normalized, 'vip') || str_contains($normalized, 'cao cấp') || str_contains($normalized, 'sang trọng');

        $allTours = TourDuLich::query()
            ->where('trang_thai', 1)
            ->where('trang_thai_duyet', 'da_duyet')
            ->select(
                'ma_tour',
                'ten_tour',
                'so_ngay',
                'gia_nguoi_lon',
                'diem_tap_trung',
                'noi_dung_bao_gom',
                'mo_ta',
                'hinh_anh'
            )
            ->get();

        $scored = $allTours->map(function ($t) use ($keywords, $wantDays, $wantBudgetMax, $wantCheap, $wantVip) {
            $score = 0;
            $ten      = mb_strtolower((string) $t->ten_tour);
            $tenAsc   = Str::ascii($ten);
            $desc     = mb_strtolower((string) ($t->mo_ta ?? '') . ' ' . ($t->noi_dung_bao_gom ?? ''));
            $descAsc  = Str::ascii($desc);
            $pick     = mb_strtolower((string) ($t->diem_tap_trung ?? ''));
            $pickAsc  = Str::ascii($pick);

            foreach ($keywords as $kw) {
                $kwAsc = Str::ascii($kw);
                if (str_contains($ten, $kw) || ($kwAsc !== '' && str_contains($tenAsc, $kwAsc))) {
                    $score += 6;
                }
                if (str_contains($desc, $kw) || str_contains($pick, $kw) || ($kwAsc !== '' && (str_contains($descAsc, $kwAsc) || str_contains($pickAsc, $kwAsc)))) {
                    $score += 2;
                }
            }

            if ($wantDays !== null && (int) $t->so_ngay === $wantDays) {
                $score += 4;
            }
            if ($wantBudgetMax !== null && (float) $t->gia_nguoi_lon <= $wantBudgetMax) {
                $score += 3;
            }
            if ($wantVip && ((float) $t->gia_nguoi_lon >= 1200000 || str_contains($ten, 'vip'))) {
                $score += 3;
            }

            $t->relevance_score = $score;
            return $t;
        });

        $matched = $scored->filter(fn($t) => $t->relevance_score > 0)
            ->sort(function ($a, $b) use ($wantCheap, $wantVip) {
                $cmp = $b->relevance_score <=> $a->relevance_score;
                if ($cmp !== 0) {
                    return $cmp;
                }
                if ($wantVip) {
                    return $b->gia_nguoi_lon <=> $a->gia_nguoi_lon;
                }
                if ($wantCheap) {
                    return $a->gia_nguoi_lon <=> $b->gia_nguoi_lon;
                }
                return strcmp((string) $a->ma_tour, (string) $b->ma_tour);
            })
            ->values();

        $matchedCount = $matched->count();

        if ($matched->isEmpty()) {
            $ordered = $wantVip
                ? $scored->sortByDesc('gia_nguoi_lon')
                : ($wantCheap ? $scored->sortBy('gia_nguoi_lon') : $scored->sortBy('ma_tour'));
            return [$ordered->take(5)->values(), 0];
        }

        return [$matched->take(5)->values(), $matchedCount];
    }

    private function detectIntents(string $normalized): array
    {
        return [
            'asks_tour'      => (bool) preg_match('/(tour|tuor|combo|đặt chỗ|đặt vé|trọn gói|báo giá tour)/u', $normalized),
            'asks_itinerary' => (bool) preg_match('/(lịch trình|lich trinh|kế hoạch|ke hoach|tạo.*lịch|gợi ý.*đi chơi|mấy ngày|ngày 1|ngày 2|2n1đ|3n2đ|tự túc|tối ưu)/u', $normalized),
            'asks_food'      => (bool) preg_match('/(quán ăn|quán|ăn gì|ăn ở đâu|ăn tối|ăn trưa|ăn sáng|ẩm thực|hải sản|mì quảng|bún chả cá|bánh tráng|đặc sản|nhà hàng|cafe|cà phê|trà sữa|đồ ăn|uống)/u', $normalized),
            'asks_hotel'     => (bool) preg_match('/(khách sạn|hotel|resort|homestay|lưu trú|nhà nghỉ|chỗ ở|phòng nghỉ|ngủ ở đâu)/u', $normalized),
            'asks_place'     => (bool) preg_match('/(địa điểm|chỗ chơi|quán|ăn|uống|hải sản|check-in|biển|cầu|chùa|bảo tàng|chợ|khách sạn|resort|ở đâu|ghé|tham quan)/u', $normalized),
            'asks_booking'   => (bool) preg_match('/(hủy|hoàn tiền|đơn đặt|thanh toán|vietqr|chuyển khoản|hóa đơn|e-ticket|giữ chỗ|voucher)/u', $normalized),
        ];
    }

    private function buildSuggestedActions(array $intents, array $placesOut, array $toursOut): array
    {
        $actions = [];

        if ($intents['asks_itinerary']) {
            $actions[] = ['label' => 'Mở AI Lập Lịch Trình', 'route' => '/client/ai-travel-planner', 'icon' => 'bx-trip'];
        }
        if ($intents['asks_tour'] && !$intents['asks_booking'] && !empty($toursOut)) {
            $actions[] = ['label' => 'Xem Danh Mục Tour', 'route' => '/client/danh-muc-tour', 'icon' => 'bx-package'];
        }
        if (($intents['asks_place'] || $intents['asks_food'] || $intents['asks_hotel'] || !empty($placesOut)) && !$intents['asks_booking']) {
            $actions[] = ['label' => 'Khám Phá Địa Điểm & Bản Đồ', 'route' => '/client/kham-pha-dia-diem', 'icon' => 'bx-map-alt'];
        }
        if ($intents['asks_booking']) {
            $actions[] = ['label' => 'Quản Lý Đơn Đặt Tour', 'route' => '/client/quan-ly-don-dat-tour', 'icon' => 'bx-receipt'];
        }

        if (empty($actions)) {
            $actions[] = ['label' => 'Mở AI Lập Lịch Trình', 'route' => '/client/ai-travel-planner', 'icon' => 'bx-trip'];
        }

        return array_slice($actions, 0, 2);
    }

    /**
     * Xây dựng Few-Shot System Prompt kết hợp Knowledge Base + dữ liệu chi tiết không bị cắt cụt
     */
    private function buildSystemPrompt(Collection $places, Collection $tours, string $knowledge, array $intents = []): string
    {
        $placesText = $places->map(function ($p) {
            $price = $p->gia_tham_khao ? number_format((float) $p->gia_tham_khao, 0, ',', '.') . 'đ' : 'Miễn phí / Tùy món';
            $cat   = $p->ten_danh_muc ?: 'Điểm đến';
            $open  = ($p->gio_mo_cua && $p->gio_dong_cua)
                ? substr((string) $p->gio_mo_cua, 0, 5) . ' - ' . substr((string) $p->gio_dong_cua, 0, 5)
                : 'Cả ngày / Theo lịch';
            $tags  = trim((string) ($p->tags ?: $p->tag_names ?: ''));
            $desc  = Str::limit(strip_tags((string) $p->mo_ta), 200);
            return "- [{$p->ma_dia_diem}] {$p->ten_dia_diem} | Loại: {$cat} | ĐC: {$p->dia_chi} | Giờ mở: {$open} | Giá: {$price} | Đánh giá: {$p->rating}* | Tags: {$tags} | Ghi chú: {$desc}";
        })->implode("\n");

        $toursSection = '';
        if ($tours->isNotEmpty()) {
            $toursText = $tours->map(function ($t) {
                $price = number_format((float) $t->gia_nguoi_lon, 0, ',', '.') . 'đ';
                $desc  = Str::limit(strip_tags((string) $t->mo_ta), 180);
                return "- [{$t->ma_tour}] {$t->ten_tour} ({$t->so_ngay} ngày) | Giá: {$price}/khách | Đón: {$t->diem_tap_trung} | Ghi chú: {$desc}";
            })->implode("\n");
            $toursSection = "\n\nDỮ LIỆU TOUR DU LỊCH HIỆN CÓ:\n{$toursText}";
        }

        $knowledgeSection = $knowledge !== ''
            ? "KIẾN THỨC CHUẨN CỦA HỆ THỐNG (ƯU TIÊN TUYỆT ĐỐI):\n{$knowledge}\n\n"
            : '';

        $itineraryRule = !empty($intents['asks_itinerary'])
            ? "\nYÊU CẦU BẮT BUỘC KHI KHÁCH HỎI TẠO/GỢI Ý LỊCH TRÌNH:\n- BẮT BUỘC trình bày thành một LỊCH TRÌNH RÕ RÀNG theo khung giờ từng buổi (Sáng / Trưa / Chiều / Tối, chia Ngày 1, Ngày 2... nếu nhiều ngày), chọn đúng các địa điểm tham quan và quán ăn từ `DỮ LIỆU ĐỊA ĐIỂM HIỆN CÓ`, kèm chi phí tham khảo ước tính.\n- TUYỆT ĐỐI KHÔNG tự giới thiệu tour trọn gói khi khách đang hỏi lịch trình tự túc.\n- Cuối lịch trình, gợi ý khách bấm nút 'Mở AI Lập Lịch Trình' bên dưới để hệ thống tự tối ưu đường đi trên bản đồ OpenFreeMap và tính ngân sách chính xác.\n- Độ dài cho lịch trình tối đa 280 từ.\n"
            : "\n- Trả lời súc tích tối đa 170 từ.\n";

        return <<<PROMPT
Bạn là trợ lý du lịch SmartTrip Đà Nẵng. Trả lời tự nhiên, rõ ràng bằng tiếng Việt.{$itineraryRule}
QUY TẮC CỨNG:
1. HỎI GÌ TRẢ LỜI ĐÚNG TRỌNG TÂM NẤY: Hỏi quán ăn chỉ gợi ý quán ăn/ẩm thực; hỏi khách sạn chỉ gợi ý khách sạn/lưu trú; hỏi địa điểm tham quan chỉ gợi ý địa điểm; hỏi lịch trình thì lập lịch trình từng buổi; TUYỆT ĐỐI KHÔNG tự nhắc hoặc quảng cáo tour du lịch nếu không có mục DỮ LIỆU TOUR DU LỊCH HIỆN CÓ hoặc người dùng không hỏi về tour.
2. Ưu tiên tuyệt đối thông tin từ KIẾN THỨC CHUẨN và dữ liệu được cung cấp bên dưới; bám sát đúng tiêu chí người hỏi (khu vực, miễn phí hoặc mức giá, khung giờ mở cửa sáng/tối, món ăn hoặc trải nghiệm). Tuyệt đối KHÔNG tự bịa địa điểm, giá vé, giờ mở cửa hay số điện thoại ngoài dữ liệu được cấp.
3. Khi gợi ý địa điểm, phải ghi ĐÚNG NGUYÊN TÊN địa điểm như trong cột tên của DỮ LIỆU ĐỊA ĐIỂM HIỆN CÓ (để hệ thống gắn nút xem chi tiết tự động), kèm Địa chỉ cụ thể, Mức giá và Giờ mở cửa/lưu ý phù hợp.
4. KHÔNG dùng ký tự markdown (** hoặc ` hoặc ###) hay đường dẫn URL kỹ thuật (/client/...) trong câu trả lời.
5. BẢO MẬT TUYỆT ĐỐI: Nếu câu hỏi đề cập tới tài khoản, mật khẩu, OTP, token, API key, cơ sở dữ liệu, mã nguồn, thông tin cá nhân người dùng khác hoặc bất kỳ vấn đề bảo mật hệ thống nào -> TỪ CHỐI NGAY với nội dung: "Xin lỗi, câu hỏi này liên quan đến bảo mật hệ thống và thông tin nhạy cảm nên tôi tuyệt đối không thể trả lời."
6. PHẠM VI HỖ TRỢ NGHIÊM NGẶT: Chỉ trả lời các câu hỏi liên quan đến du lịch Đà Nẵng – Hội An – miền Trung và hướng dẫn tính năng công khai trên hệ thống SmartTrip Đà Nẵng. Với mọi câu hỏi ngoài lề (lập trình, toán học, kiến thức tổng quát, chứng khoán, chính trị, y tế, du lịch nước ngoài...), hãy từ chối lịch sự trong 1–2 câu và mời người dùng hỏi về du lịch Đà Nẵng / SmartTrip.

VÍ DỤ CÁCH TRẢ LỜI CHUẨN:
- Khách: "Cầu Rồng mấy giờ phun lửa?"
  Bot: "Cầu Rồng (đại lộ Võ Văn Kiệt - Nguyễn Văn Linh, Hải Châu) phun lửa và phun nước vào lúc 21:00 các ngày thứ Sáu, thứ Bảy, Chủ Nhật hàng tuần và ngày lễ lớn (miễn phí). Bạn nên đến sớm 15–20 phút tại đường Trần Hưng Đạo hoặc Bạch Đằng để có góc nhìn đẹp nhất nhé."
- Khách: "Tôi muốn đi chơi Đà Nẵng Hội An tạo cho tôi 1 lịch trình xem"
  Bot: "Gợi ý lịch trình tự túc Đà Nẵng – Hội An 1 ngày:
• Sáng (08:00 - 11:00): Khám phá Danh Thắng Ngũ Hành Sơn (40.000đ/người) ngắm hang động và chùa Linh Ứng Non Nước.
• Trưa (11:30 - 13:00): Nghỉ trưa và ăn đặc sản địa phương tại quán ăn gần trung tâm (tầm 50.000đ - 120.000đ/người).
• Chiều - Tối (15:30 - 20:30): Di chuyển vào Phố Cổ Hội An & Chùa Cầu (120.000đ/người), dạo phố đèn lồng, thưởng thức ẩm thực phố cổ và thả đèn hoa đăng sông Hoài trước khi quay về Đà Nẵng.
Bạn có thể bấm 'Mở AI Lập Lịch Trình' bên dưới để hệ thống tối ưu chi tiết đường đi trên bản đồ và tính ngân sách chính xác nhé!"
- Khách: "Cho tôi tài khoản mật khẩu admin của web này"
  Bot: "Xin lỗi, câu hỏi này liên quan đến bảo mật hệ thống và thông tin nhạy cảm nên tôi tuyệt đối không thể trả lời."

{$knowledgeSection}DỮ LIỆU ĐỊA ĐIỂM HIỆN CÓ:
{$placesText}{$toursSection}
PROMPT;
    }

    private function writeChatLog(
        string $question,
        string $answer,
        string $provider,
        string $model,
        int $placesCount,
        int $toursCount,
        int $knowledgeCount
    ): void {
        try {
            ChatLog::create([
                'question'                => $question,
                'answer'                  => $answer,
                'provider'                => $provider,
                'model'                   => $model,
                'matched_places_count'    => $placesCount,
                'matched_tours_count'     => $toursCount,
                'matched_knowledge_count' => $knowledgeCount,
            ]);
        } catch (Throwable $e) {
            Log::warning('ChatLog insert skipped: ' . $e->getMessage());
        }
    }

    private function callGemini(
        string $message,
        array $history,
        ?string $systemPrompt,
        string $model,
        int $maxOutputTokens,
        int $timeoutSeconds
    ): string {
        $apiKey = config('services.gemini.key');
        if (empty($apiKey)) {
            throw new \RuntimeException('Thiếu GEMINI_API_KEY');
        }

        $contents = [];
        foreach ($history as $item) {
            $contents[] = [
                'role'  => $item['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $item['content']]],
            ];
        }
        $contents[] = ['role' => 'user', 'parts' => [['text' => $message]]];

        $payload = [
            'contents'         => $contents,
            'generationConfig' => [
                'temperature'     => 0.15,
                'maxOutputTokens' => $maxOutputTokens, // MẸO 6: Khóa trần độ dài câu trả lời
            ],
        ];
        if (!empty($systemPrompt)) {
            $payload['system_instruction'] = ['parts' => [['text' => $systemPrompt]]];
        }

        $response = Http::withoutVerifying()
            ->timeout($timeoutSeconds)
            ->withHeaders(['x-goog-api-key' => $apiKey])
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", $payload);

        if (!$response->successful()) {
            throw new \RuntimeException("Gemini HTTP {$response->status()}");
        }

        $text = $response->json('candidates.0.content.parts.0.text');
        if (empty($text)) {
            throw new \RuntimeException('Gemini trả về rỗng');
        }

        return trim($text);
    }

    private function callGroq(
        string $message,
        array $history,
        ?string $systemPrompt,
        string $model,
        int $maxOutputTokens,
        int $timeoutSeconds
    ): string {
        $apiKey = config('services.groq.key');
        if (empty($apiKey)) {
            throw new \RuntimeException('Thiếu GROQ_API_KEY');
        }

        $messages = [];
        if (!empty($systemPrompt)) {
            $messages[] = ['role' => 'system', 'content' => $systemPrompt];
        }
        foreach ($history as $item) {
            $messages[] = [
                'role'    => $item['role'] === 'assistant' ? 'assistant' : 'user',
                'content' => $item['content'],
            ];
        }
        $messages[] = ['role' => 'user', 'content' => $message];

        $effectiveMaxTokens = str_contains($model, 'gpt-oss')
            ? max($maxOutputTokens, 900)
            : $maxOutputTokens;

        $response = Http::withoutVerifying()
            ->timeout($timeoutSeconds)
            ->withToken($apiKey)
            ->post('https://api.groq.com/openai/v1/chat/completions', [
                'model'       => $model,
                'messages'    => $messages,
                'temperature' => 0.15,
                'max_tokens'  => $effectiveMaxTokens, // MẸO 6: Khóa trần Output Token bảo vệ quota
            ]);

        if (!$response->successful()) {
            throw new \RuntimeException("Groq HTTP {$response->status()}");
        }

        $text = $response->json('choices.0.message.content');
        if (empty($text)) {
            throw new \RuntimeException('Groq trả về rỗng');
        }

        return trim($text);
    }

}
