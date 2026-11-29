<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_health_check_returns_ok_and_status_200(): void
    {
        $response = $this->get('/health');

        $response->assertStatus(200)
            ->assertSee('OK');
    }

    public function test_https_is_forced_when_in_production(): void
    {
        // Verify URL::forceScheme('https') logic in AppServiceProvider
        $this->app['env'] = 'production';
        $provider = new \App\Providers\AppServiceProvider($this->app);
        $provider->boot();

        $this->assertTrue(str_starts_with(url('/health'), 'https://'));
    }
}

