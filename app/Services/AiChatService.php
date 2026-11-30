<?php

namespace App\Services;

use App\Models\BotKnowledge;
use App\Models\ChatLog;
use App\Models\DiaDiem;
use App\Models\TourDuLich;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class AiChatService
{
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

        // MẸO 2: Cache câu hỏi mở đầu phổ biến (6 tiếng) -> Tốn 0 token cho lượt sau
        $cacheKey = 'ai_chat_reply_v3_' . md5($normalized);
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

        // 2. Truy xuất & chấm điểm Địa điểm (có tags, giờ mở cửa, mô tả 200 ký tự) + Tour du lịch
        [$places, $matchedPlacesCount] = $this->findRelevantPlaces($searchText);
        [$tours, $matchedToursCount]   = $this->findRelevantTours($searchText);

        // 3. Xây dựng Few-Shot System Prompt
        $systemPrompt = $this->buildSystemPrompt($places, $tours, $knowledgeText);

        // MẸO 3: Chỉ giữ 4 tin nhắn gần nhất & cắt ngắn để giảm mạnh Input Token
        $trimmedHistory = collect($history)->slice(-4)->map(fn($item) => [
            'role'    => $item['role'],
            'content' => Str::limit((string) ($item['content'] ?? ''), 300),
        ])->values()->all();

        // 4. Thực thi chuỗi Fallback 3 tầng (Gemini -> Groq Primary -> Groq Fallback)
        $aiRes = $this->executeFallbackChain($message, $trimmedHistory, $systemPrompt, 600, 14);

        // 5. Quyết định thẻ gợi ý phù hợp theo ngữ cảnh hỏi (tránh lặp cố định cùng 3 tour mọi câu!)
        $intents = $this->detectIntents($normalized);

        $placesOut = $places->take(4)->map(fn($p) => [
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

        $showTours = $intents['asks_tour'] || $intents['asks_itinerary'] || $matchedToursCount > 0;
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
            'reply'    => $aiRes['text'],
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
     * Tìm kiếm & chấm điểm độ khớp của các địa điểm từ CSDL (dùng cột tags + bảng the_so_thichs + thông tin chi tiết)
     *
     * @return array{0: Collection, 1: int}
     */
    private function findRelevantPlaces(string $message): array
    {
        $keywords = $this->extractSearchKeywords($message);
        $normalized = mb_strtolower(trim($message));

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

        $scored = $allPlaces->map(function ($p) use ($keywords, $normalized) {
            $score = 0;
            $ten   = mb_strtolower((string) $p->ten_dia_diem);
            $tags  = mb_strtolower(trim(($p->tags ?? '') . ' ' . ($p->tag_names ?? '')));
            $cat   = mb_strtolower((string) ($p->ten_danh_muc ?? ''));
            $addr  = mb_strtolower((string) ($p->dia_chi ?? ''));
            $desc  = mb_strtolower((string) ($p->mo_ta ?? ''));

            if ($normalized !== '' && (str_contains($ten, $normalized) || str_contains($normalized, $ten))) {
                $score += 12;
            }

            foreach ($keywords as $kw) {
                if (str_contains($ten, $kw)) {
                    $score += 5;
                }
                if (str_contains($tags, $kw)) {
                    $score += 4;
                }
                if (str_contains($cat, $kw) || str_contains($addr, $kw)) {
                    $score += 3;
                }
                if (str_contains($desc, $kw)) {
                    $score += 1;
                }
            }

            $p->relevance_score = $score;
            return $p;
        });

        $matched = $scored->filter(fn($p) => $p->relevance_score > 0)
            ->sort(fn($a, $b) => ($b->relevance_score <=> $a->relevance_score) ?: ($b->rating <=> $a->rating))
            ->values();

        $matchedCount = $matched->count();

        if ($matched->isEmpty()) {
            // Chỉ khi câu hỏi quá chung chung mới lấy tối đa 6 điểm tiêu biểu (đa dạng danh mục)
            $fallback = $scored->sortByDesc('rating')->take(8)->values();
            return [$fallback, 0];
        }

        return [$matched->take(8)->values(), $matchedCount];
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
            $ten  = mb_strtolower((string) $t->ten_tour);
            $desc = mb_strtolower((string) ($t->mo_ta ?? '') . ' ' . ($t->noi_dung_bao_gom ?? ''));
            $pick = mb_strtolower((string) ($t->diem_tap_trung ?? ''));

            foreach ($keywords as $kw) {
                if (str_contains($ten, $kw)) {
                    $score += 6;
                }
                if (str_contains($desc, $kw) || str_contains($pick, $kw)) {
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
            'asks_itinerary' => (bool) preg_match('/(lịch trình|kế hoạch|mấy ngày|ngày 1|ngày 2|tự túc|tối ưu)/u', $normalized),
            'asks_place'     => (bool) preg_match('/(địa điểm|chỗ chơi|quán|ăn|uống|hải sản|check-in|biển|cầu|chùa|bảo tàng|chợ|ở đâu|ghé|tham quan)/u', $normalized),
            'asks_booking'   => (bool) preg_match('/(hủy|hoàn tiền|đơn đặt|thanh toán|vietqr|chuyển khoản|hóa đơn|e-ticket)/u', $normalized),
        ];
    }

    private function buildSuggestedActions(array $intents, array $placesOut, array $toursOut): array
    {
        $actions = [];

        if ($intents['asks_itinerary']) {
            $actions[] = ['label' => 'Mở AI Lập Lịch Trình', 'route' => '/client/ai-travel-planner', 'icon' => 'bx-trip'];
        }
        if ($intents['asks_tour'] || !empty($toursOut)) {
            $actions[] = ['label' => 'Xem Danh Mục Tour', 'route' => '/client/danh-muc-tour', 'icon' => 'bx-package'];
        }
        if ($intents['asks_place'] || !empty($placesOut)) {
            $actions[] = ['label' => 'Khám Phá Địa Điểm & Bản Đồ', 'route' => '/client/kham-pha-dia-diem', 'icon' => 'bx-map-alt'];
        }
        if ($intents['asks_booking']) {
            $actions[] = ['label' => 'Quản Lý Đơn Đặt Tour', 'route' => '/client/quan-ly-don-dat-tour', 'icon' => 'bx-receipt'];
        }

        if (empty($actions)) {
            $actions[] = ['label' => 'Mở AI Lập Lịch Trình', 'route' => '/client/ai-travel-planner', 'icon' => 'bx-trip'];
            $actions[] = ['label' => 'Khám Phá Tour', 'route' => '/client/danh-muc-tour', 'icon' => 'bx-package'];
        }

        return array_slice($actions, 0, 3);
    }

    /**
     * Xây dựng Few-Shot System Prompt kết hợp Knowledge Base + dữ liệu chi tiết không bị cắt cụt
     */
    private function buildSystemPrompt(Collection $places, Collection $tours, string $knowledge): string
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

        $toursText = $tours->map(function ($t) {
            $price = number_format((float) $t->gia_nguoi_lon, 0, ',', '.') . 'đ';
            $desc  = Str::limit(strip_tags((string) $t->mo_ta), 180);
            return "- [{$t->ma_tour}] {$t->ten_tour} ({$t->so_ngay} ngày) | Giá: {$price}/khách | Đón: {$t->diem_tap_trung} | Ghi chú: {$desc}";
        })->implode("\n");

        $knowledgeSection = $knowledge !== ''
            ? "KIẾN THỨC CHUẨN CỦA HỆ THỐNG (ƯU TIÊN TUYỆT ĐỐI):\n{$knowledge}\n\n"
            : '';

        return <<<PROMPT
Bạn là trợ lý du lịch SmartTrip Đà Nẵng. Trả lời tự nhiên, súc tích bằng tiếng Việt (tối đa 160 từ).

QUY TẮC CỨNG:
1. Ưu tiên tuyệt đối thông tin từ KIẾN THỨC CHUẨN, DỮ LIỆU ĐỊA ĐIỂM và TOUR DU LỊCH bên dưới.
2. Tuyệt đối KHÔNG tự bịa giá vé, giờ mở cửa, lịch trình sự kiện hoặc số điện thoại nếu dữ liệu không ghi. Nếu thiếu thông tin nào, nói thẳng "hệ thống chưa cập nhật mục này".
3. Khi gợi ý địa điểm, luôn nêu đủ: Tên địa điểm, Địa chỉ cụ thể, Mức giá và 1 lý do hoặc lưu ý giờ đi phù hợp (ví dụ Cầu Rồng chỉ phun lửa 21:00 Thứ 6, Thứ 7, Chủ Nhật).
4. Khi câu hỏi liên quan đến lịch trình hoặc đặt tour, nhắc nhẹ người dùng bấm vào thẻ gợi ý hoặc nút điều hướng ngay bên dưới tin nhắn để xem chi tiết / đặt ngay.

VÍ DỤ CÁCH TRẢ LỜI CHUẨN:
- Khách: "Cầu Rồng mấy giờ phun lửa?"
  Bot: "Cầu Rồng (đại lộ Võ Văn Kiệt - Nguyễn Văn Linh, Hải Châu) phun lửa và phun nước vào lúc 21:00 các ngày thứ Sáu, thứ Bảy, Chủ Nhật hàng tuần và ngày lễ lớn (miễn phí). Bạn nên đến sớm 15–20 phút tại đường Trần Hưng Đạo hoặc Bạch Đằng để có góc nhìn đẹp nhất nhé."
- Khách: "Gợi ý quán hải sản ăn tối gần biển"
  Bot: "Bạn có thể ghé Nhà hàng Hải Sản Tươi Sống Bé Mặn tại Lô 11 Võ Nguyên Giáp, Sơn Trà (ngay sát biển Mỹ Khê). Hải sản tươi chọn tại bể, chế biến nhanh, hợp đi gia đình hoặc nhóm bạn vào buổi tối."
- Khách: "Vé Bà Nà Hills tháng này giảm giá còn bao nhiêu?"
  Bot: "Hiện hệ thống chưa cập nhật chương trình khuyến mãi riêng trong tháng này. Giá vé tham khảo tại Sun World Bà Nà Hills là 900.000đ/người (mở cửa 07:30 - 21:00), bạn có thể bấm vào thẻ địa điểm hoặc tour bên dưới để xem chi tiết nhé."

{$knowledgeSection}DỮ LIỆU ĐỊA ĐIỂM HIỆN CÓ:
{$placesText}

DỮ LIỆU TOUR DU LỊCH HIỆN CÓ:
{$toursText}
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
                'temperature'     => 0.35,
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
                'temperature' => 0.35,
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
