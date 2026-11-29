<?php

namespace App\Services;

use App\Models\Food;
use App\Models\Promotion;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GeminiFoodAdvisorService
{
    /**
     * Advise dishes using Google Gemini API grounded in live database menu & promotions.
     *
     * @param  string  $message
     * @param  array<int, array{role: string, text: string}>  $history
     * @return array{reply: string, recommended_foods: array<int, array<string, mixed>>, model: string}
     */
    public function advise(string $message, array $history = []): array
    {
        $apiKey = trim((string) config('services.gemini.api_key'));
        if ($apiKey === '') {
            throw new RuntimeException('Chưa cấu hình GEMINI_API_KEY trên máy chủ.');
        }

        $foods = Food::with('category')
            ->available()
            ->orderByDesc('is_featured')
            ->orderByDesc('sold_count')
            ->orderBy('sort_order')
            ->get();

        if ($foods->isEmpty()) {
            return [
                'reply' => 'Hiện thực đơn đang được cập nhật, bạn vui lòng quay lại sau ít phút nhé!',
                'recommended_foods' => [],
                'model' => 'none',
            ];
        }

        $promotions = Promotion::where('is_active', true)
            ->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()))
            ->orderBy('min_order_amount')
            ->get();

        $systemInstruction = $this->buildSystemInstruction($foods, $promotions);
        $contents = $this->buildContents($history, $message);

        $payload = [
            'system_instruction' => [
                'parts' => [
                    ['text' => $systemInstruction],
                ],
            ],
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.7,
                'maxOutputTokens' => 2048,
                'thinkingConfig' => [
                    'thinkingBudget' => 0,
                ],
                'responseMimeType' => 'application/json',
                'responseSchema' => [
                    'type' => 'OBJECT',
                    'properties' => [
                        'recommended_slugs' => [
                            'type' => 'ARRAY',
                            'items' => ['type' => 'STRING'],
                            'description' => 'Danh sách từ 1 đến 4 slug món ăn có thật trong thực đơn được gợi ý.',
                        ],
                        'reply' => [
                            'type' => 'STRING',
                            'description' => 'Câu trả lời tư vấn thân thiện bằng tiếng Việt cho khách hàng.',
                        ],
                    ],
                    'required' => ['recommended_slugs', 'reply'],
                ],
            ],
        ];

        [$responseData, $usedModel] = $this->callGeminiWithFallback($apiKey, $payload);

        $rawText = (string) ($responseData['candidates'][0]['content']['parts'][0]['text'] ?? '');
        $parsed = $this->parseModelOutput($rawText);

        $recommendedFoods = $this->resolveRecommendedFoods($foods, $parsed['recommended_slugs']);

        return [
            'reply' => $parsed['reply'],
            'recommended_foods' => $recommendedFoods,
            'model' => $usedModel,
        ];
    }

    /**
     * Build grounded system instruction containing real DB menu, options, and promotions.
     */
    private function buildSystemInstruction(Collection $foods, Collection $promotions): string
    {
        $menuLines = $foods->map(function (Food $food) {
            $category = $food->category?->name ?? 'Khác';
            $effective = number_format($food->effective_price, 0, ',', '.');
            $priceText = $food->sale_price && $food->sale_price < $food->price
                ? "{$effective}đ (giảm từ " . number_format($food->price, 0, ',', '.') . "đ)"
                : "{$effective}đ";

            $meta = [];
            if ($food->calories) {
                $meta[] = "{$food->calories} kcal";
            }
            if ($food->prep_time_minutes) {
                $meta[] = "chuẩn bị {$food->prep_time_minutes} phút";
            }
            if ($food->is_featured) {
                $meta[] = 'Nổi bật';
            }
            if ($food->sold_count > 0) {
                $meta[] = "đã bán {$food->sold_count}";
            }

            $options = $food->options ?? [];
            $optParts = [];
            if (!empty($options['sizes'])) {
                $sizes = collect($options['sizes'])->map(fn ($s) => ($s['name'] ?? '') . ($s['price'] > 0 ? ' +' . number_format($s['price'], 0, ',', '.') . 'đ' : ''))->implode(', ');
                $optParts[] = "Size: {$sizes}";
            }
            if (!empty($options['toppings'])) {
                $tops = collect($options['toppings'])->map(fn ($t) => ($t['name'] ?? '') . ($t['price'] > 0 ? ' +' . number_format($t['price'], 0, ',', '.') . 'đ' : ''))->implode(', ');
                $optParts[] = "Topping: {$tops}";
            }

            $line = "- [{$food->slug}] {$food->name} | Danh mục: {$category} | Giá: {$priceText}";
            if (!empty($meta)) {
                $line .= ' | ' . implode(', ', $meta);
            }
            if (!empty($optParts)) {
                $line .= ' | Tùy chọn: ' . implode('; ', $optParts);
            }
            if ($food->description) {
                $line .= ' | Mô tả: ' . trim(preg_replace('/\s+/', ' ', $food->description));
            }

            return $line;
        })->implode("\n");

        $promoLines = $promotions->map(function (Promotion $promo) {
            $discount = $promo->discount_type === Promotion::TYPE_PERCENT
                ? "giảm {$promo->discount_value}%" . ($promo->max_discount_amount ? ' tối đa ' . number_format($promo->max_discount_amount, 0, ',', '.') . 'đ' : '')
                : 'giảm ' . number_format($promo->discount_value, 0, ',', '.') . 'đ';
            $minOrder = $promo->min_order_amount > 0
                ? 'cho đơn từ ' . number_format($promo->min_order_amount, 0, ',', '.') . 'đ'
                : 'không yêu cầu đơn tối thiểu';

            return "- Mã {$promo->code}: {$promo->name} ({$discount}, {$minOrder})";
        })->implode("\n");

        if ($promoLines === '') {
            $promoLines = '- Hiện chưa có mã khuyến mãi đặc biệt.';
        }

        $now = now()->format('H:i d/m/Y');

        return <<<PROMPT
Bạn là Trợ lý AI ẩm thực của nhà hàng trực tuyến "Bếp Việt Express" (thời điểm hiện tại: {$now}).
Nhiệm vụ: Tư vấn, gợi ý món ăn phù hợp nhất cho khách hàng dựa trên sở thích, tâm trạng, thời tiết, số lượng người ăn hoặc ngân sách.

QUY TẮC BẮT BUỘC:
1. CHỈ gợi ý những món ăn có thật trong DANH SÁCH THỰC ĐƠN ĐANG BÁN dưới đây. Tuyệt đối KHÔNG bịa ra món ngoài thực đơn hoặc sai giá.
2. Luôn trả lời bằng tiếng Việt tự nhiên, thân thiện, ngắn gọn (khoảng 3-6 câu, dễ đọc trên khung chat nhỏ), nêu rõ tên món, giá tiền và lý do phù hợp.
3. Nếu khách hỏi theo ngân sách (ví dụ "dưới 100k", "2 người 150k"), hãy tính toán combo hợp lý (có thể gợi ý thêm đồ uống hoặc mã giảm giá phù hợp).
4. Chính sách giao hàng: Phí ship tiêu chuẩn 15.000đ, MIỄN PHÍ giao hàng cho đơn từ 150.000đ trở lên.
5. Trong JSON output:
   - "reply": nội dung tư vấn (không chèn raw slug trong ngoặc vuông).
   - "recommended_slugs": mảng chứa từ 1 đến 4 slug CHÍNH XÁC (nằm trong dấu [...] ở đầu mỗi dòng thực đơn) của các món bạn vừa gợi ý. Nếu câu hỏi chỉ chào hỏi chung chưa cần gợi ý cụ thể, có thể gợi ý 2-3 món nổi bật/bán chạy.

DANH SÁCH THỰC ĐƠN ĐANG BÁN:
{$menuLines}

MÃ KHUYẾN MÃI ĐANG ÁP DỤNG:
{$promoLines}
PROMPT;
    }

    /**
     * Build conversation contents for Gemini multi-turn chat.
     *
     * @param  array<int, array{role: string, text: string}>  $history
     * @return array<int, array<string, mixed>>
     */
    private function buildContents(array $history, string $message): array
    {
        $contents = [];

        foreach (array_slice($history, -6) as $turn) {
            $role = ($turn['role'] ?? '') === 'model' ? 'model' : 'user';
            $text = trim((string) ($turn['text'] ?? ''));
            if ($text !== '') {
                $contents[] = [
                    'role' => $role,
                    'parts' => [['text' => mb_substr($text, 0, 800)]],
                ];
            }
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => trim($message)]],
        ];

        return $contents;
    }

    /**
     * Call Gemini REST API with automatic model fallback on transient unavailability/404/timeout.
     *
     * @return array{0: array<string, mixed>, 1: string}
     */
    private function callGeminiWithFallback(string $apiKey, array $payload): array
    {
        $baseUrl = rtrim((string) config('services.gemini.base_url'), '/');
        $timeout = (int) config('services.gemini.timeout', 25);
        $models = array_values(array_unique(array_filter(array_merge(
            [(string) config('services.gemini.model')],
            (array) config('services.gemini.fallback_models', [])
        ))));

        $lastError = 'Không thể kết nối tới dịch vụ AI.';

        foreach ($models as $model) {
            $endpoint = "{$baseUrl}/models/{$model}:generateContent";

            try {
                $response = Http::timeout($timeout)
                    ->acceptJson()
                    ->withHeaders([
                        'x-goog-api-key' => $apiKey,
                    ])
                    ->post($endpoint, $payload);

                if ($response->successful()) {
                    return [$response->json(), $model];
                }

                $status = $response->status();
                $errMessage = (string) ($response->json('error.message') ?? "HTTP {$status}");
                $lastError = $errMessage;

                Log::warning('Gemini API non-200 response', [
                    'model' => $model,
                    'status' => $status,
                    'message' => $errMessage,
                ]);

                if (in_array($status, [404, 429, 500, 502, 503, 504], true)) {
                    continue;
                }

                break;
            } catch (\Throwable $e) {
                $lastError = $e->getMessage();
                Log::warning('Gemini API request exception', [
                    'model' => $model,
                    'error' => $lastError,
                ]);
            }
        }

        throw new RuntimeException('Trợ lý AI hiện đang bận, vui lòng thử lại sau ít giây.');
    }

    /**
     * Parse structured JSON output cleanly with text fallback.
     *
     * @return array{reply: string, recommended_slugs: array<int, string>}
     */
    private function parseModelOutput(string $rawText): array
    {
        $clean = trim($rawText);
        if (str_starts_with($clean, '```')) {
            $clean = preg_replace('/^```(?:json)?\s*|\s*```$/s', '', $clean) ?? $clean;
        }

        $decoded = json_decode($clean, true);
        if (is_array($decoded) && isset($decoded['reply'])) {
            $slugs = array_values(array_unique(array_filter(
                array_map('strval', (array) ($decoded['recommended_slugs'] ?? []))
            )));

            return [
                'reply' => trim((string) $decoded['reply']),
                'recommended_slugs' => array_slice($slugs, 0, 4),
            ];
        }

        // Defensive recovery in case an upstream model truncates JSON output.
        $recoveredSlug = [];
        if (preg_match('/"recommended_slugs"\s*:\s*\[([^\]]*)\]/s', $clean, $slugMatch)) {
            preg_match_all('/"([^"]+)"/', $slugMatch[1], $items);
            $recoveredSlug = array_slice(array_values(array_unique($items[1] ?? [])), 0, 4);
        }
        if (preg_match('/"reply"\s*:\s*"((?:[^"\\\\]|\\\\.)*)/s', $clean, $replyMatch)) {
            $replyText = stripcslashes($replyMatch[1]);
            if (trim($replyText) !== '') {
                return [
                    'reply' => trim($replyText),
                    'recommended_slugs' => $recoveredSlug,
                ];
            }
        }

        return [
            'reply' => $clean !== '' ? $clean : 'Mình chưa hiểu rõ yêu cầu lắm, bạn có thể chia sẻ thêm khẩu vị hoặc ngân sách để mình gợi ý nhé!',
            'recommended_slugs' => $recoveredSlug,
        ];
    }

    /**
     * Map Gemini recommended slugs to authoritative database food records.
     *
     * @param  Collection<int, Food>  $foods
     * @param  array<int, string>  $slugs
     * @return array<int, array<string, mixed>>
     */
    private function resolveRecommendedFoods(Collection $foods, array $slugs): array
    {
        if (empty($slugs)) {
            return [];
        }

        $bySlug = $foods->keyBy('slug');
        $emojiMap = [
            'com' => '🍚',
            'pho' => '🍜',
            'bun' => '🥢',
            'do-an-nhanh' => '🥖',
            'do-uong' => '🧋',
        ];

        $results = [];
        foreach ($slugs as $slug) {
            /** @var Food|null $food */
            $food = $bySlug->get($slug);
            if (!$food) {
                continue;
            }

            $catSlug = $food->category?->slug ?? 'default';
            $isRemote = $food->image && (str_starts_with($food->image, 'http://') || str_starts_with($food->image, 'https://'));
            $hasRealImage = $isRemote || ($food->image && file_exists(public_path($food->image)));

            $results[] = [
                'id' => $food->id,
                'name' => $food->name,
                'slug' => $food->slug,
                'category_name' => $food->category?->name ?? 'Món Việt',
                'price' => $food->price,
                'effective_price' => $food->effective_price,
                'formatted_price' => number_format($food->effective_price, 0, ',', '.') . 'đ',
                'image_url' => $isRemote ? $food->image : ($hasRealImage ? asset($food->image) : null),
                'emoji' => $emojiMap[$catSlug] ?? '🍽️',
                'url' => route('foods.show', $food->slug),
            ];
        }

        return $results;
    }
}
