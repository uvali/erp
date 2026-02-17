<?php

namespace Tests\Unit\Models;

use App\Models\Platform;
use App\Models\Service;
use App\Models\ServiceSubscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceSubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_subscription_belongs_to_service(): void
    {
        $subscription = ServiceSubscription::factory()->create();

        $this->assertInstanceOf(Service::class, $subscription->service);
    }

    public function test_subscription_belongs_to_platform(): void
    {
        $subscription = ServiceSubscription::factory()->create();

        $this->assertInstanceOf(Platform::class, $subscription->platform);
    }

    public function test_subscription_can_exist_without_service(): void
    {
        $subscription = ServiceSubscription::factory()->create(['service_id' => null]);

        $this->assertNull($subscription->service);
    }

    public function test_subscription_can_exist_without_platform(): void
    {
        $subscription = ServiceSubscription::factory()->create(['platform_id' => null]);

        $this->assertNull($subscription->platform);
    }

    public function test_is_expiring_soon_within_30_days(): void
    {
        $subscription = ServiceSubscription::factory()->create([
            'end_date' => now()->addDays(15),
        ]);

        $this->assertTrue($subscription->isExpiringSoon());
    }

    public function test_is_not_expiring_soon_beyond_30_days(): void
    {
        $subscription = ServiceSubscription::factory()->create([
            'end_date' => now()->addDays(60),
        ]);

        $this->assertFalse($subscription->isExpiringSoon());
    }

    public function test_is_not_expiring_soon_with_no_end_date(): void
    {
        $subscription = ServiceSubscription::factory()->create([
            'end_date' => null,
        ]);

        $this->assertFalse($subscription->isExpiringSoon());
    }

    public function test_is_expiring_soon_with_custom_days(): void
    {
        $subscription = ServiceSubscription::factory()->create([
            'end_date' => now()->addDays(10),
        ]);

        $this->assertTrue($subscription->isExpiringSoon(15));
        $this->assertFalse($subscription->isExpiringSoon(5));
    }

    public function test_is_expiring_soon_when_already_past(): void
    {
        $subscription = ServiceSubscription::factory()->create([
            'end_date' => now()->subDays(2),
        ]);

        // Past dates have diffInDays <= 30 so they return true
        $this->assertTrue($subscription->isExpiringSoon());
    }

    public function test_casts_dates_correctly(): void
    {
        $subscription = ServiceSubscription::factory()->create([
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'next_billing_date' => '2025-02-01',
        ]);

        $this->assertInstanceOf(\Carbon\Carbon::class, $subscription->start_date);
        $this->assertInstanceOf(\Carbon\Carbon::class, $subscription->end_date);
        $this->assertInstanceOf(\Carbon\Carbon::class, $subscription->next_billing_date);
    }

    public function test_casts_auto_renew_to_boolean(): void
    {
        $subscription = ServiceSubscription::factory()->create(['auto_renew' => 1]);

        $this->assertTrue($subscription->auto_renew);
        $this->assertIsBool($subscription->auto_renew);
    }

    public function test_casts_cost_to_decimal(): void
    {
        $subscription = ServiceSubscription::factory()->create(['cost' => 99.99]);

        $this->assertEquals('99.99', $subscription->cost);
    }
}