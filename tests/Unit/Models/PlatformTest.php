<?php

namespace Tests\Unit\Models;

use App\Models\Platform;
use App\Models\ServiceSubscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_platform_has_many_subscriptions(): void
    {
        $platform = Platform::factory()->create();
        ServiceSubscription::factory()->count(2)->create(['platform_id' => $platform->id]);

        $this->assertCount(2, $platform->subscriptions);
    }

    public function test_credentials_are_hidden_from_serialization(): void
    {
        $platform = Platform::factory()->create([
            'credentials' => ['username' => 'admin', 'password' => 'secret'],
        ]);

        $array = $platform->toArray();

        $this->assertArrayNotHasKey('credentials', $array);
    }

    public function test_credentials_are_accessible_directly(): void
    {
        $platform = Platform::factory()->create([
            'credentials' => ['username' => 'admin', 'api_key' => 'abc123'],
        ]);

        $platform->refresh();

        $this->assertEquals('admin', $platform->credentials['username']);
        $this->assertEquals('abc123', $platform->credentials['api_key']);
    }

    public function test_platform_does_not_use_soft_deletes(): void
    {
        $platform = Platform::factory()->create();
        $platform->delete();

        $this->assertDatabaseMissing('platforms', ['id' => $platform->id]);
    }
}