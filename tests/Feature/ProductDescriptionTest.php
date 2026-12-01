<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ProductDescriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_gets_a_description_from_routerplus(): void
    {
        config([
            'ai.provider' => 'routerplus',
            'ai.providers.routerplus.api_key' => 'tm_vk_test',
            'ai.providers.routerplus.base_url' => 'https://api.routerplus.com/v1',
        ]);

        Http::fake([
            'api.routerplus.com/*' => Http::response([
                'choices' => [['message' => ['content' => 'Áo thun cotton mềm mại, phù hợp mặc hằng ngày.']]],
                'usage' => ['cost' => 0.0001],
            ], 200, ['x-request-id' => 'req_test']),
        ]);

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin)->postJson(route('admin.products.description'), [
            'name' => 'Áo thun cotton',
            'category' => 'Thời trang',
        ]);

        $response->assertOk()
            ->assertJson(['description' => 'Áo thun cotton mềm mại, phù hợp mặc hằng ngày.']);

        Http::assertSent(function (Request $request) {
            return $request->url() === 'https://api.routerplus.com/v1/chat/completions'
                && $request->hasHeader('Authorization', 'Bearer tm_vk_test')
                && $request['model'] === 'gpt-4o-mini'
                && $request['max_tokens'] === 400
                && str_contains($request['messages'][1]['content'], 'Áo thun cotton');
        });
    }

    public function test_it_reports_a_missing_routerplus_key(): void
    {
        config([
            'ai.provider' => 'routerplus',
            'ai.providers.routerplus.api_key' => '',
        ]);

        Http::fake();

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $response = $this->actingAs($admin)->postJson(route('admin.products.description'), [
            'name' => 'Áo thun cotton',
        ]);

        $response->assertStatus(502)
            ->assertJson(['message' => 'Chưa cấu hình API key cho routerplus. Hãy đặt biến môi trường ROUTERPLUS_API_KEY.']);

        Http::assertNothingSent();
    }

    public function test_customers_cannot_generate_descriptions(): void
    {
        Http::fake();

        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)
            ->postJson(route('admin.products.description'), ['name' => 'Áo thun cotton'])
            ->assertForbidden();

        Http::assertNothingSent();
    }
}
