<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Food;
use Database\Seeders\CategorySeeder;
use Database\Seeders\FoodSeeder;
use Database\Seeders\PromotionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiFoodAdvisorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            CategorySeeder::class,
            FoodSeeder::class,
            PromotionSeeder::class,
        ]);
    }

    public function test_storefront_renders_ai_widget_and_never_exposes_gemini_api_key(): void
    {
        config(['services.gemini.api_key' => 'SECRET_GEMINI_KEY_DO_NOT_EXPOSE']);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Trợ lý AI Gợi ý Món')
            ->assertSee('/api/ai/food-advisor')
            ->assertDontSee('SECRET_GEMINI_KEY_DO_NOT_EXPOSE');
    }

    public function test_ai_advisor_endpoint_validates_message(): void
    {
        $this->postJson('/api/ai/food-advisor', ['message' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['message']);

        $this->postJson('/api/ai/food-advisor', ['message' => 'a'])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['message']);
    }

    public function test_ai_advisor_reads_live_menu_calls_gemini_with_env_key_and_returns_foods(): void
    {
        config(['services.gemini.api_key' => 'TEST_ENV_GEMINI_KEY']);
        config(['services.gemini.model' => 'gemini-3-flash-preview']);

        $cat = Category::firstOrFail();
        Food::create([
            'category_id' => $cat->id,
            'name' => 'Món Tạm Ngưng Test',
            'slug' => 'mon-tam-ngung-test',
            'price' => 99000,
            'is_available' => false,
        ]);

        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'reply' => 'Trời mưa bạn dùng thử Phở Bò Tái Nạm nóng hổi kèm Trà Đào Cam Sả nhé!',
                                'recommended_slugs' => [
                                    'pho-bo-tai-nam',
                                    'tra-dao-cam-sa',
                                    'mon-tam-ngung-test',
                                    'non-existent-slug',
                                ],
                            ], JSON_UNESCAPED_UNICODE),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $response = $this->postJson('/api/ai/food-advisor', [
            'message' => 'Trời mưa lạnh ăn gì dưới 100k?',
            'history' => [
                ['role' => 'user', 'text' => 'Xin chào'],
                ['role' => 'model', 'text' => 'Chào bạn!'],
            ],
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'reply' => 'Trời mưa bạn dùng thử Phở Bò Tái Nạm nóng hổi kèm Trà Đào Cam Sả nhé!',
            ])
            ->assertJsonCount(2, 'recommended_foods')
            ->assertJsonPath('recommended_foods.0.slug', 'pho-bo-tai-nam')
            ->assertJsonPath('recommended_foods.1.slug', 'tra-dao-cam-sa');

        Http::assertSent(function ($request) {
            $body = $request->data();
            $systemText = $body['system_instruction']['parts'][0]['text'] ?? '';

            return $request->hasHeader('x-goog-api-key', 'TEST_ENV_GEMINI_KEY')
                && str_contains($systemText, 'Phở Bò Tái Nạm')
                && str_contains($systemText, 'CHAO20')
                && !str_contains($systemText, 'Món Tạm Ngưng Test');
        });
    }

    public function test_ai_advisor_falls_back_when_primary_model_is_busy(): void
    {
        config(['services.gemini.api_key' => 'TEST_ENV_GEMINI_KEY']);
        config(['services.gemini.model' => 'gemini-3-flash-preview']);
        config(['services.gemini.fallback_models' => ['gemini-flash-latest']]);

        Http::fake([
            '*/models/gemini-3-flash-preview:generateContent' => Http::response([
                'error' => ['code' => 503, 'message' => 'High demand'],
            ], 503),
            '*/models/gemini-flash-latest:generateContent' => Http::response([
                'candidates' => [[
                    'content' => [
                        'parts' => [[
                            'text' => json_encode([
                                'reply' => 'Bạn thử Cơm Tấm Sườn Bì Chả nhé!',
                                'recommended_slugs' => ['com-tam-suon-bi-cha'],
                            ], JSON_UNESCAPED_UNICODE),
                        ]],
                    ],
                ]],
            ], 200),
        ]);

        $this->postJson('/api/ai/food-advisor', [
            'message' => 'Gợi ý món cơm trưa ngon',
        ])->assertOk()
            ->assertJsonPath('recommended_foods.0.slug', 'com-tam-suon-bi-cha');
    }

    public function test_ai_advisor_handles_missing_api_key_gracefully(): void
    {
        config(['services.gemini.api_key' => '']);

        $this->postJson('/api/ai/food-advisor', [
            'message' => 'Gợi ý món ăn',
        ])->assertStatus(503)
            ->assertJson(['success' => false]);
    }
}
