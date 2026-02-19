<?php

namespace Tests\Feature;

use App\Models\Platform;
use App\Models\Service;
use App\Models\ServiceSubscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SubscriptionControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Service $service;
    private Platform $platform;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->service = Service::factory()->create(['status' => 'active']);
        $this->platform = Platform::factory()->create(['status' => 'active']);
    }

    // ── Authentication ─────────────────────────────────────────

    public function test_guests_cannot_access_subscriptions(): void
    {
        $this->get(route('subscriptions.index'))->assertRedirect(route('login'));
        $this->get(route('subscriptions.create'))->assertRedirect(route('login'));
        $this->post(route('subscriptions.store'))->assertRedirect(route('login'));
    }

    public function test_guests_cannot_access_show_edit_update_destroy(): void
    {
        $subscription = ServiceSubscription::factory()->create();

        $this->get(route('subscriptions.show', $subscription))->assertRedirect(route('login'));
        $this->get(route('subscriptions.edit', $subscription))->assertRedirect(route('login'));
        $this->put(route('subscriptions.update', $subscription))->assertRedirect(route('login'));
        $this->delete(route('subscriptions.destroy', $subscription))->assertRedirect(route('login'));
    }

    // ── Index ──────────────────────────────────────────────────

    public function test_index_paginates_at_15(): void
    {
        ServiceSubscription::factory()->count(20)->create();

        $this->actingAs($this->user)
            ->get(route('subscriptions.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('subscriptions.data', 15)
            );
    }

    public function test_index_displays_subscriptions_with_stats(): void
    {
        ServiceSubscription::factory()->monthly(100)->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('subscriptions.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Subscriptions/Index')
                    ->has('subscriptions.data', 2)
                    ->has('expiringSoon')
                    ->has('filters')
                    ->has('stats')
                    ->has('stats.total')
                    ->has('stats.monthly_cost')
                    ->has('stats.yearly_cost')
            );
    }

    public function test_index_calculates_monthly_cost_from_mixed_cycles(): void
    {
        ServiceSubscription::factory()->monthly(120)->create();    // 120/mo
        ServiceSubscription::factory()->quarterly(300)->create();   // 100/mo
        ServiceSubscription::factory()->yearly(1200)->create();     // 100/mo
        ServiceSubscription::factory()->oneTime(500)->create();     // 0/mo

        $this->actingAs($this->user)
            ->get(route('subscriptions.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->where('stats.monthly_cost', fn ($val) => (float) $val === 320.0)
                    ->where('stats.yearly_cost', fn ($val) => (float) $val === 3840.0)
            );
    }

    public function test_index_excludes_inactive_from_cost_stats(): void
    {
        ServiceSubscription::factory()->monthly(100)->create(['status' => 'active']);
        ServiceSubscription::factory()->monthly(200)->cancelled()->create();

        $this->actingAs($this->user)
            ->get(route('subscriptions.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->where('stats.total', 1)
                    ->where('stats.monthly_cost', fn ($val) => (float) $val === 100.0)
            );
    }

    public function test_index_shows_expiring_soon_subscriptions(): void
    {
        ServiceSubscription::factory()->expiringSoon()->create();
        ServiceSubscription::factory()->create([
            'status' => 'active',
            'end_date' => now()->addDays(60),
        ]);

        $this->actingAs($this->user)
            ->get(route('subscriptions.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('expiringSoon', 1)
            );
    }

    public function test_index_filters_by_search_name(): void
    {
        ServiceSubscription::factory()->create(['name' => 'Abonament Unic XYZ']);
        ServiceSubscription::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('subscriptions.index', ['search' => 'Unic XYZ']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('subscriptions.data', 1)
            );
    }

    public function test_index_filters_by_search_provider(): void
    {
        ServiceSubscription::factory()->create(['provider' => 'Provider Unic Special']);
        ServiceSubscription::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('subscriptions.index', ['search' => 'Unic Special']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('subscriptions.data', 1)
            );
    }

    public function test_index_filters_by_status(): void
    {
        ServiceSubscription::factory()->count(2)->create(['status' => 'active']);
        ServiceSubscription::factory()->cancelled()->create();

        $this->actingAs($this->user)
            ->get(route('subscriptions.index', ['status' => 'cancelled']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('subscriptions.data', 1)
            );
    }

    public function test_index_filters_by_billing_cycle(): void
    {
        ServiceSubscription::factory()->monthly()->count(2)->create();
        ServiceSubscription::factory()->yearly()->create();

        $this->actingAs($this->user)
            ->get(route('subscriptions.index', ['billing_cycle' => 'yearly']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('subscriptions.data', 1)
            );
    }

    // ── Create ─────────────────────────────────────────────────

    public function test_create_displays_form_with_services_and_platforms(): void
    {
        $this->actingAs($this->user)
            ->get(route('subscriptions.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Subscriptions/Create')
                    ->has('services')
                    ->has('platforms')
            );
    }

    // ── Store ──────────────────────────────────────────────────

    public function test_store_creates_subscription(): void
    {
        $data = [
            'service_id' => $this->service->id,
            'platform_id' => $this->platform->id,
            'name' => 'Licența Office 365',
            'provider' => 'Microsoft',
            'cost' => 50,
            'currency' => 'EUR',
            'billing_cycle' => 'monthly',
            'start_date' => '2025-01-01',
            'auto_renew' => true,
            'status' => 'active',
        ];

        $this->actingAs($this->user)
            ->post(route('subscriptions.store'), $data)
            ->assertRedirect();

        $this->assertDatabaseHas('service_subscriptions', [
            'name' => 'Licența Office 365',
            'provider' => 'Microsoft',
            'billing_cycle' => 'monthly',
        ]);
    }

    public function test_store_allows_null_service_and_platform(): void
    {
        $this->actingAs($this->user)
            ->post(route('subscriptions.store'), [
                'name' => 'Abonament Independent',
                'provider' => 'Generic',
                'cost' => 25,
                'currency' => 'RON',
                'billing_cycle' => 'monthly',
                'start_date' => '2025-01-01',
                'status' => 'active',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('service_subscriptions', [
            'name' => 'Abonament Independent',
            'service_id' => null,
            'platform_id' => null,
        ]);
    }

    public function test_store_validates_required_fields(): void
    {
        $this->actingAs($this->user)
            ->post(route('subscriptions.store'), [])
            ->assertSessionHasErrors([
                'name',
                'provider',
                'cost',
                'currency',
                'billing_cycle',
                'start_date',
                'status',
            ]);
    }

    public function test_store_validates_billing_cycle_enum(): void
    {
        $this->actingAs($this->user)
            ->post(route('subscriptions.store'), [
                'name' => 'Test',
                'provider' => 'Test',
                'cost' => 10,
                'currency' => 'RON',
                'billing_cycle' => 'weekly',
                'start_date' => '2025-01-01',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('billing_cycle');
    }

    public function test_store_validates_status_enum(): void
    {
        $this->actingAs($this->user)
            ->post(route('subscriptions.store'), [
                'name' => 'Test',
                'provider' => 'Test',
                'cost' => 10,
                'currency' => 'RON',
                'billing_cycle' => 'monthly',
                'start_date' => '2025-01-01',
                'status' => 'invalid',
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_store_validates_end_date_after_start_date(): void
    {
        $this->actingAs($this->user)
            ->post(route('subscriptions.store'), [
                'name' => 'Test',
                'provider' => 'Test',
                'cost' => 10,
                'currency' => 'RON',
                'billing_cycle' => 'monthly',
                'start_date' => '2025-06-01',
                'end_date' => '2025-01-01',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('end_date');
    }

    public function test_store_validates_service_exists(): void
    {
        $this->actingAs($this->user)
            ->post(route('subscriptions.store'), [
                'service_id' => 9999,
                'name' => 'Test',
                'provider' => 'Test',
                'cost' => 10,
                'currency' => 'RON',
                'billing_cycle' => 'monthly',
                'start_date' => '2025-01-01',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('service_id');
    }

    public function test_store_validates_platform_exists(): void
    {
        $this->actingAs($this->user)
            ->post(route('subscriptions.store'), [
                'platform_id' => 9999,
                'name' => 'Test',
                'provider' => 'Test',
                'cost' => 10,
                'currency' => 'RON',
                'billing_cycle' => 'monthly',
                'start_date' => '2025-01-01',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('platform_id');
    }

    public function test_store_validates_currency_size(): void
    {
        $this->actingAs($this->user)
            ->post(route('subscriptions.store'), [
                'name' => 'Test',
                'provider' => 'Test',
                'cost' => 10,
                'currency' => 'INVALID',
                'billing_cycle' => 'monthly',
                'start_date' => '2025-01-01',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('currency');
    }

    public function test_store_validates_cost_minimum(): void
    {
        $this->actingAs($this->user)
            ->post(route('subscriptions.store'), [
                'name' => 'Test',
                'provider' => 'Test',
                'cost' => -10,
                'currency' => 'RON',
                'billing_cycle' => 'monthly',
                'start_date' => '2025-01-01',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('cost');
    }

    // ── Show ───────────────────────────────────────────────────

    public function test_show_displays_subscription_with_relations(): void
    {
        $subscription = ServiceSubscription::factory()->create();

        $this->actingAs($this->user)
            ->get(route('subscriptions.show', $subscription))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Subscriptions/Show')
                    ->has('subscription')
                    ->has('subscription.service')
                    ->has('subscription.platform')
            );
    }

    // ── Edit ───────────────────────────────────────────────────

    public function test_edit_displays_form(): void
    {
        $subscription = ServiceSubscription::factory()->create();

        $this->actingAs($this->user)
            ->get(route('subscriptions.edit', $subscription))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Subscriptions/Edit')
                    ->has('subscription')
                    ->has('services')
                    ->has('platforms')
            );
    }

    // ── Update ─────────────────────────────────────────────────

    public function test_update_modifies_subscription(): void
    {
        $subscription = ServiceSubscription::factory()->create([
            'name' => 'Vechi',
            'cost' => 50,
        ]);

        $this->actingAs($this->user)
            ->put(route('subscriptions.update', $subscription), [
                'name' => 'Actualizat',
                'provider' => $subscription->provider,
                'cost' => 99,
                'currency' => 'EUR',
                'billing_cycle' => 'yearly',
                'start_date' => $subscription->start_date->format('Y-m-d'),
                'status' => 'active',
            ])
            ->assertRedirect(route('subscriptions.show', $subscription))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('service_subscriptions', [
            'id' => $subscription->id,
            'name' => 'Actualizat',
            'cost' => 99,
            'billing_cycle' => 'yearly',
        ]);
    }

    public function test_update_validates_same_rules_as_store(): void
    {
        $subscription = ServiceSubscription::factory()->create();

        $this->actingAs($this->user)
            ->put(route('subscriptions.update', $subscription), [])
            ->assertSessionHasErrors([
                'name',
                'provider',
                'cost',
                'currency',
                'billing_cycle',
                'start_date',
                'status',
            ]);
    }

    // ── Destroy ────────────────────────────────────────────────

    public function test_destroy_deletes_subscription(): void
    {
        $subscription = ServiceSubscription::factory()->create();

        $this->actingAs($this->user)
            ->delete(route('subscriptions.destroy', $subscription))
            ->assertRedirect(route('subscriptions.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('service_subscriptions', ['id' => $subscription->id]);
    }
}