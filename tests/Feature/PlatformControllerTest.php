<?php

namespace Tests\Feature;

use App\Models\Platform;
use App\Models\ServiceSubscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PlatformControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    // ── Authentication ─────────────────────────────────────────

    public function test_guests_cannot_access_platforms(): void
    {
        $this->get(route('platforms.index'))->assertRedirect(route('login'));
        $this->get(route('platforms.create'))->assertRedirect(route('login'));
        $this->post(route('platforms.store'))->assertRedirect(route('login'));
    }

    // ── Index ──────────────────────────────────────────────────

    public function test_index_displays_platforms(): void
    {
        Platform::factory()->count(3)->create();

        $this->actingAs($this->user)
            ->get(route('platforms.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Platforms/Index')
                    ->has('platforms.data', 3)
                    ->has('filters')
            );
    }

    public function test_index_includes_subscriptions_count(): void
    {
        $platform = Platform::factory()->create();
        ServiceSubscription::factory()->count(2)->create(['platform_id' => $platform->id]);

        $this->actingAs($this->user)
            ->get(route('platforms.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->where('platforms.data.0.subscriptions_count', 2)
            );
    }

    public function test_index_filters_by_search_name(): void
    {
        Platform::factory()->create(['name' => 'Platforma Unica XYZ']);
        Platform::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('platforms.index', ['search' => 'Unica XYZ']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('platforms.data', 1)
            );
    }

    public function test_index_filters_by_search_url(): void
    {
        Platform::factory()->create(['url' => 'https://unic-platform-test.example.com']);
        Platform::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('platforms.index', ['search' => 'unic-platform-test']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('platforms.data', 1)
            );
    }

    public function test_index_filters_by_type(): void
    {
        Platform::factory()->website()->count(2)->create();
        Platform::factory()->socialMedia()->create();

        $this->actingAs($this->user)
            ->get(route('platforms.index', ['type' => 'social_media']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('platforms.data', 1)
            );
    }

    public function test_index_filters_by_status(): void
    {
        Platform::factory()->count(2)->create(['status' => 'active']);
        Platform::factory()->maintenance()->create();

        $this->actingAs($this->user)
            ->get(route('platforms.index', ['status' => 'maintenance']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('platforms.data', 1)
            );
    }

    public function test_guests_cannot_access_show_edit_update_destroy(): void
    {
        $platform = Platform::factory()->create();

        $this->get(route('platforms.show', $platform))->assertRedirect(route('login'));
        $this->get(route('platforms.edit', $platform))->assertRedirect(route('login'));
        $this->put(route('platforms.update', $platform))->assertRedirect(route('login'));
        $this->delete(route('platforms.destroy', $platform))->assertRedirect(route('login'));
    }

    public function test_index_paginates_at_15(): void
    {
        Platform::factory()->count(20)->create();

        $this->actingAs($this->user)
            ->get(route('platforms.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('platforms.data', 15)
            );
    }

    // ── Create ─────────────────────────────────────────────────

    public function test_create_displays_form(): void
    {
        $this->actingAs($this->user)
            ->get(route('platforms.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Platforms/Create')
            );
    }

    // ── Store ──────────────────────────────────────────────────

    public function test_store_creates_platform_with_auto_slug(): void
    {
        $this->actingAs($this->user)
            ->post(route('platforms.store'), [
                'name' => 'Site Asociatie',
                'type' => 'website',
                'url' => 'https://asociatie.ro',
                'status' => 'active',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('platforms', [
            'name' => 'Site Asociatie',
            'slug' => 'site-asociatie',
            'type' => 'website',
            'url' => 'https://asociatie.ro',
        ]);
    }

    public function test_store_validates_required_fields(): void
    {
        $this->actingAs($this->user)
            ->post(route('platforms.store'), [])
            ->assertSessionHasErrors(['name', 'type', 'status']);
    }

    public function test_store_validates_type_enum(): void
    {
        $this->actingAs($this->user)
            ->post(route('platforms.store'), [
                'name' => 'Test',
                'type' => 'invalid',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('type');
    }

    public function test_store_validates_status_enum(): void
    {
        $this->actingAs($this->user)
            ->post(route('platforms.store'), [
                'name' => 'Test',
                'type' => 'website',
                'status' => 'invalid',
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_store_validates_url_format(): void
    {
        $this->actingAs($this->user)
            ->post(route('platforms.store'), [
                'name' => 'Test',
                'type' => 'website',
                'status' => 'active',
                'url' => 'not-a-url',
            ])
            ->assertSessionHasErrors('url');
    }

    public function test_store_allows_null_url(): void
    {
        $this->actingAs($this->user)
            ->post(route('platforms.store'), [
                'name' => 'Platforma Fara URL',
                'type' => 'application',
                'status' => 'active',
            ])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('platforms', ['name' => 'Platforma Fara URL']);
    }

    // ── Show ───────────────────────────────────────────────────

    public function test_show_displays_platform_with_subscriptions(): void
    {
        $platform = Platform::factory()->create();
        ServiceSubscription::factory()->count(2)->create(['platform_id' => $platform->id]);

        $this->actingAs($this->user)
            ->get(route('platforms.show', $platform))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Platforms/Show')
                    ->has('platform')
                    ->has('platform.subscriptions', 2)
            );
    }

    public function test_show_does_not_expose_credentials(): void
    {
        $platform = Platform::factory()->create([
            'credentials' => ['api_key' => 'secret123'],
        ]);

        $this->actingAs($this->user)
            ->get(route('platforms.show', $platform))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->missing('platform.credentials')
            );
    }

    // ── Edit ───────────────────────────────────────────────────

    public function test_edit_displays_form(): void
    {
        $platform = Platform::factory()->create();

        $this->actingAs($this->user)
            ->get(route('platforms.edit', $platform))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Platforms/Edit')
                    ->has('platform')
            );
    }

    // ── Update ─────────────────────────────────────────────────

    public function test_update_modifies_platform(): void
    {
        $platform = Platform::factory()->create(['name' => 'Vechi']);

        $this->actingAs($this->user)
            ->put(route('platforms.update', $platform), [
                'name' => 'Actualizat',
                'type' => 'social_media',
                'status' => 'maintenance',
            ])
            ->assertRedirect(route('platforms.show', $platform))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('platforms', [
            'id' => $platform->id,
            'name' => 'Actualizat',
            'slug' => 'actualizat',
            'type' => 'social_media',
            'status' => 'maintenance',
        ]);
    }

    public function test_update_validates_required_fields(): void
    {
        $platform = Platform::factory()->create();

        $this->actingAs($this->user)
            ->put(route('platforms.update', $platform), [])
            ->assertSessionHasErrors(['name', 'type', 'status']);
    }

    public function test_update_validates_url_format(): void
    {
        $platform = Platform::factory()->create();

        $this->actingAs($this->user)
            ->put(route('platforms.update', $platform), [
                'name' => 'Test',
                'type' => 'website',
                'status' => 'active',
                'url' => 'not-a-url',
            ])
            ->assertSessionHasErrors('url');
    }

    // ── Destroy ────────────────────────────────────────────────

    public function test_destroy_hard_deletes_platform(): void
    {
        $platform = Platform::factory()->create();

        $this->actingAs($this->user)
            ->delete(route('platforms.destroy', $platform))
            ->assertRedirect(route('platforms.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('platforms', ['id' => $platform->id]);
    }
}