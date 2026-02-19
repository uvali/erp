<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceSubscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ServiceControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    // ── Authentication ─────────────────────────────────────────

    public function test_guests_cannot_access_services(): void
    {
        $this->get(route('services.index'))->assertRedirect(route('login'));
        $this->get(route('services.create'))->assertRedirect(route('login'));
        $this->post(route('services.store'))->assertRedirect(route('login'));
    }

    public function test_guests_cannot_access_show_edit_update_destroy(): void
    {
        $service = Service::factory()->create();

        $this->get(route('services.show', $service))->assertRedirect(route('login'));
        $this->get(route('services.edit', $service))->assertRedirect(route('login'));
        $this->put(route('services.update', $service))->assertRedirect(route('login'));
        $this->delete(route('services.destroy', $service))->assertRedirect(route('login'));
    }

    // ── Index ──────────────────────────────────────────────────

    public function test_index_displays_services_with_platforms(): void
    {
        Service::factory()->count(3)->create();

        $this->actingAs($this->user)
            ->get(route('services.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Services/Index')
                    ->has('services.data', 3)
                    ->has('platforms')
                    ->has('filters')
            );
    }

    public function test_index_paginates_at_15(): void
    {
        Service::factory()->count(20)->create();

        $this->actingAs($this->user)
            ->get(route('services.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('services.data', 15)
            );
    }

    public function test_index_includes_subscriptions_count(): void
    {
        $service = Service::factory()->create();
        ServiceSubscription::factory()->count(3)->create(['service_id' => $service->id]);

        $this->actingAs($this->user)
            ->get(route('services.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->where('services.data.0.subscriptions_count', 3)
            );
    }

    public function test_index_filters_by_search_name(): void
    {
        Service::factory()->create(['name' => 'Serviciu Unic Special']);
        Service::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('services.index', ['search' => 'Unic Special']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('services.data', 1)
            );
    }

    public function test_index_filters_by_search_description(): void
    {
        Service::factory()->create(['description' => 'Descriere unica de negasit']);
        Service::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('services.index', ['search' => 'unica de negasit']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('services.data', 1)
            );
    }

    public function test_index_filters_by_status(): void
    {
        Service::factory()->count(2)->create(['status' => 'active']);
        Service::factory()->planned()->create();

        $this->actingAs($this->user)
            ->get(route('services.index', ['status' => 'planned']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('services.data', 1)
            );
    }

    public function test_index_filters_by_type(): void
    {
        Service::factory()->internal()->count(2)->create();
        Service::factory()->external()->create();

        $this->actingAs($this->user)
            ->get(route('services.index', ['type' => 'external']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('services.data', 1)
            );
    }

    // ── Create ─────────────────────────────────────────────────

    public function test_create_displays_form(): void
    {
        $this->actingAs($this->user)
            ->get(route('services.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Services/Create')
            );
    }

    // ── Store ──────────────────────────────────────────────────

    public function test_store_creates_service_with_auto_slug(): void
    {
        $this->actingAs($this->user)
            ->post(route('services.store'), [
                'name' => 'Serviciu Nou De Test',
                'type' => 'internal',
                'status' => 'active',
                'currency' => 'RON',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('services', [
            'name' => 'Serviciu Nou De Test',
            'slug' => 'serviciu-nou-de-test',
        ]);
    }

    public function test_store_validates_required_fields(): void
    {
        $this->actingAs($this->user)
            ->post(route('services.store'), [])
            ->assertSessionHasErrors(['name', 'type', 'status', 'currency']);
    }

    public function test_store_validates_type_enum(): void
    {
        $this->actingAs($this->user)
            ->post(route('services.store'), [
                'name' => 'Test',
                'type' => 'invalid',
                'status' => 'active',
                'currency' => 'RON',
            ])
            ->assertSessionHasErrors('type');
    }

    public function test_store_validates_status_enum(): void
    {
        $this->actingAs($this->user)
            ->post(route('services.store'), [
                'name' => 'Test',
                'type' => 'internal',
                'status' => 'invalid',
                'currency' => 'RON',
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_store_validates_cost_numeric(): void
    {
        $this->actingAs($this->user)
            ->post(route('services.store'), [
                'name' => 'Test',
                'type' => 'internal',
                'status' => 'active',
                'currency' => 'RON',
                'cost' => 'not-a-number',
            ])
            ->assertSessionHasErrors('cost');
    }

    public function test_store_validates_currency_size(): void
    {
        $this->actingAs($this->user)
            ->post(route('services.store'), [
                'name' => 'Test',
                'type' => 'internal',
                'status' => 'active',
                'currency' => 'INVALID',
            ])
            ->assertSessionHasErrors('currency');
    }

    public function test_store_allows_null_cost(): void
    {
        $this->actingAs($this->user)
            ->post(route('services.store'), [
                'name' => 'Serviciu Gratuit',
                'type' => 'internal',
                'status' => 'active',
                'currency' => 'RON',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('services', [
            'name' => 'Serviciu Gratuit',
            'cost' => null,
        ]);
    }

    public function test_store_validates_cost_minimum(): void
    {
        $this->actingAs($this->user)
            ->post(route('services.store'), [
                'name' => 'Test',
                'type' => 'internal',
                'status' => 'active',
                'currency' => 'RON',
                'cost' => -5,
            ])
            ->assertSessionHasErrors('cost');
    }

    // ── Show ───────────────────────────────────────────────────

    public function test_show_displays_service_with_subscriptions(): void
    {
        $service = Service::factory()->create();
        ServiceSubscription::factory()->count(2)->create(['service_id' => $service->id]);

        $this->actingAs($this->user)
            ->get(route('services.show', $service))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Services/Show')
                    ->has('service')
                    ->has('service.subscriptions', 2)
            );
    }

    // ── Edit ───────────────────────────────────────────────────

    public function test_edit_displays_form(): void
    {
        $service = Service::factory()->create();

        $this->actingAs($this->user)
            ->get(route('services.edit', $service))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Services/Edit')
                    ->has('service')
                    ->where('service.id', $service->id)
            );
    }

    // ── Update ─────────────────────────────────────────────────

    public function test_update_modifies_service_and_regenerates_slug(): void
    {
        $service = Service::factory()->create(['name' => 'Vechi', 'slug' => 'vechi']);

        $this->actingAs($this->user)
            ->put(route('services.update', $service), [
                'name' => 'Nume Actualizat',
                'type' => 'external',
                'status' => 'active',
                'currency' => 'EUR',
            ])
            ->assertRedirect(route('services.show', $service))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Nume Actualizat',
            'slug' => 'nume-actualizat',
            'type' => 'external',
        ]);
    }

    public function test_update_validates_same_rules_as_store(): void
    {
        $service = Service::factory()->create();

        $this->actingAs($this->user)
            ->put(route('services.update', $service), [])
            ->assertSessionHasErrors(['name', 'type', 'status', 'currency']);
    }

    // ── Destroy ────────────────────────────────────────────────

    public function test_destroy_soft_deletes_service(): void
    {
        $service = Service::factory()->create();

        $this->actingAs($this->user)
            ->delete(route('services.destroy', $service))
            ->assertRedirect(route('services.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted($service);
    }
}