<?php

namespace Tests\Unit\Models;

use App\Models\Service;
use App\Models\ServiceSubscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_has_many_subscriptions(): void
    {
        $service = Service::factory()->create();
        ServiceSubscription::factory()->count(3)->create(['service_id' => $service->id]);

        $this->assertCount(3, $service->subscriptions);
    }

    public function test_service_uses_soft_deletes(): void
    {
        $service = Service::factory()->create();
        $service->delete();

        $this->assertSoftDeleted($service);
        $this->assertDatabaseHas('services', ['id' => $service->id]);
    }

    public function test_service_casts_cost_to_decimal(): void
    {
        $service = Service::factory()->create(['cost' => 1234.56]);

        $this->assertEquals('1234.56', $service->cost);
    }
}