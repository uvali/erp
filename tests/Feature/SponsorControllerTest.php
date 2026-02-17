<?php

namespace Tests\Feature;

use App\Models\Sponsor;
use App\Models\SponsorContact;
use App\Models\SupporterType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SponsorControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private SupporterType $supporterType;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->supporterType = SupporterType::factory()->create();
    }

    // ── Authentication ─────────────────────────────────────────

    public function test_guests_cannot_access_sponsors(): void
    {
        $this->get(route('sponsors.index'))->assertRedirect(route('login'));
        $this->get(route('sponsors.create'))->assertRedirect(route('login'));
        $this->post(route('sponsors.store'))->assertRedirect(route('login'));
    }

    // ── Index ──────────────────────────────────────────────────

    public function test_index_displays_sponsors(): void
    {
        Sponsor::factory()->count(3)->create();

        $this->actingAs($this->user)
            ->get(route('sponsors.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Sponsors/Index')
                    ->has('sponsors.data', 3)
                    ->has('supporterTypes')
                    ->has('filters')
            );
    }

    public function test_index_paginates_results(): void
    {
        Sponsor::factory()->count(20)->create();

        $this->actingAs($this->user)
            ->get(route('sponsors.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Sponsors/Index')
                    ->has('sponsors.data', 15)
            );
    }

    public function test_index_filters_by_search(): void
    {
        Sponsor::factory()->create(['name' => 'Firma Unicat XYZ']);
        Sponsor::factory()->count(3)->create();

        $this->actingAs($this->user)
            ->get(route('sponsors.index', ['search' => 'Unicat']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('sponsors.data', 1)
                    ->where('sponsors.data.0.name', 'Firma Unicat XYZ')
            );
    }

    public function test_index_filters_by_company_name(): void
    {
        Sponsor::factory()->create(['company_name' => 'Mega Corp Unic']);
        Sponsor::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('sponsors.index', ['search' => 'Mega Corp']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('sponsors.data', 1)
            );
    }

    public function test_index_filters_by_email(): void
    {
        Sponsor::factory()->create(['email' => 'unic-sponsor@test.com']);
        Sponsor::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('sponsors.index', ['search' => 'unic-sponsor@test']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('sponsors.data', 1)
            );
    }

    public function test_index_filters_by_status(): void
    {
        Sponsor::factory()->create(['status' => 'active']);
        Sponsor::factory()->create(['status' => 'active']);
        Sponsor::factory()->inactive()->create();

        $this->actingAs($this->user)
            ->get(route('sponsors.index', ['status' => 'active']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('sponsors.data', 2)
            );
    }

    public function test_index_filters_by_supporter_type(): void
    {
        $typeA = SupporterType::factory()->create();
        $typeB = SupporterType::factory()->create();

        Sponsor::factory()->count(2)->create(['supporter_type_id' => $typeA->id]);
        Sponsor::factory()->create(['supporter_type_id' => $typeB->id]);

        $this->actingAs($this->user)
            ->get(route('sponsors.index', ['type' => $typeA->id]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('sponsors.data', 2)
            );
    }

    // ── Create ─────────────────────────────────────────────────

    public function test_create_displays_form(): void
    {
        $this->actingAs($this->user)
            ->get(route('sponsors.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Sponsors/Create')
                    ->has('supporterTypes')
            );
    }

    // ── Store ──────────────────────────────────────────────────

    public function test_store_creates_sponsor(): void
    {
        $data = [
            'name' => 'Sponsor Test',
            'company_name' => 'Test SRL',
            'supporter_type_id' => $this->supporterType->id,
            'email' => 'sponsor@test.com',
            'phone' => '0722000000',
            'status' => 'active',
        ];

        $this->actingAs($this->user)
            ->post(route('sponsors.store'), $data)
            ->assertRedirect();

        $this->assertDatabaseHas('sponsors', [
            'name' => 'Sponsor Test',
            'company_name' => 'Test SRL',
            'email' => 'sponsor@test.com',
        ]);
    }

    public function test_store_redirects_to_show_with_success(): void
    {
        $data = [
            'name' => 'Sponsor Nou',
            'supporter_type_id' => $this->supporterType->id,
            'status' => 'active',
        ];

        $response = $this->actingAs($this->user)
            ->post(route('sponsors.store'), $data);

        $sponsor = Sponsor::where('name', 'Sponsor Nou')->first();
        $response->assertRedirect(route('sponsors.show', $sponsor));
        $response->assertSessionHas('success');
    }

    public function test_store_validates_required_name(): void
    {
        $this->actingAs($this->user)
            ->post(route('sponsors.store'), [
                'supporter_type_id' => $this->supporterType->id,
                'status' => 'active',
            ])
            ->assertSessionHasErrors('name');
    }

    public function test_store_validates_required_supporter_type(): void
    {
        $this->actingAs($this->user)
            ->post(route('sponsors.store'), [
                'name' => 'Test',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('supporter_type_id');
    }

    public function test_store_validates_supporter_type_exists(): void
    {
        $this->actingAs($this->user)
            ->post(route('sponsors.store'), [
                'name' => 'Test',
                'supporter_type_id' => 9999,
                'status' => 'active',
            ])
            ->assertSessionHasErrors('supporter_type_id');
    }

    public function test_store_validates_required_status(): void
    {
        $this->actingAs($this->user)
            ->post(route('sponsors.store'), [
                'name' => 'Test',
                'supporter_type_id' => $this->supporterType->id,
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_store_validates_status_in_allowed_values(): void
    {
        $this->actingAs($this->user)
            ->post(route('sponsors.store'), [
                'name' => 'Test',
                'supporter_type_id' => $this->supporterType->id,
                'status' => 'invalid_status',
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_store_validates_email_format(): void
    {
        $this->actingAs($this->user)
            ->post(route('sponsors.store'), [
                'name' => 'Test',
                'supporter_type_id' => $this->supporterType->id,
                'status' => 'active',
                'email' => 'not-an-email',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_store_validates_website_url(): void
    {
        $this->actingAs($this->user)
            ->post(route('sponsors.store'), [
                'name' => 'Test',
                'supporter_type_id' => $this->supporterType->id,
                'status' => 'active',
                'website' => 'not-a-url',
            ])
            ->assertSessionHasErrors('website');
    }

    public function test_store_validates_partnership_end_after_start(): void
    {
        $this->actingAs($this->user)
            ->post(route('sponsors.store'), [
                'name' => 'Test',
                'supporter_type_id' => $this->supporterType->id,
                'status' => 'active',
                'partnership_start' => '2025-06-01',
                'partnership_end' => '2025-01-01',
            ])
            ->assertSessionHasErrors('partnership_end');
    }

    public function test_store_allows_nullable_optional_fields(): void
    {
        $data = [
            'name' => 'Minimal Sponsor',
            'supporter_type_id' => $this->supporterType->id,
            'status' => 'pending',
        ];

        $this->actingAs($this->user)
            ->post(route('sponsors.store'), $data)
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('sponsors', ['name' => 'Minimal Sponsor']);
    }

    // ── Show ───────────────────────────────────────────────────

    public function test_show_displays_sponsor_with_relations(): void
    {
        $sponsor = Sponsor::factory()->create();
        SponsorContact::factory()->create(['sponsor_id' => $sponsor->id]);

        $this->actingAs($this->user)
            ->get(route('sponsors.show', $sponsor))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Sponsors/Show')
                    ->has('sponsor')
                    ->has('sponsor.contacts', 1)
                    ->has('sponsor.supporter_type')
            );
    }

    // ── Edit ───────────────────────────────────────────────────

    public function test_edit_displays_form_with_sponsor(): void
    {
        $sponsor = Sponsor::factory()->create();

        $this->actingAs($this->user)
            ->get(route('sponsors.edit', $sponsor))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Sponsors/Edit')
                    ->has('sponsor')
                    ->where('sponsor.id', $sponsor->id)
                    ->has('supporterTypes')
            );
    }

    // ── Update ─────────────────────────────────────────────────

    public function test_update_modifies_sponsor(): void
    {
        $sponsor = Sponsor::factory()->create(['name' => 'Vechi']);

        $this->actingAs($this->user)
            ->put(route('sponsors.update', $sponsor), [
                'name' => 'Actualizat',
                'supporter_type_id' => $this->supporterType->id,
                'status' => 'active',
            ])
            ->assertRedirect(route('sponsors.show', $sponsor))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('sponsors', [
            'id' => $sponsor->id,
            'name' => 'Actualizat',
        ]);
    }

    public function test_update_validates_same_rules_as_store(): void
    {
        $sponsor = Sponsor::factory()->create();

        $this->actingAs($this->user)
            ->put(route('sponsors.update', $sponsor), [])
            ->assertSessionHasErrors(['name', 'supporter_type_id', 'status']);
    }

    // ── Destroy ────────────────────────────────────────────────

    public function test_destroy_soft_deletes_sponsor(): void
    {
        $sponsor = Sponsor::factory()->create();

        $this->actingAs($this->user)
            ->delete(route('sponsors.destroy', $sponsor))
            ->assertRedirect(route('sponsors.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted($sponsor);
    }

    // ── Contacts ───────────────────────────────────────────────

    public function test_store_contact_creates_contact(): void
    {
        $sponsor = Sponsor::factory()->create();

        $this->actingAs($this->user)
            ->post(route('sponsors.contacts.store', $sponsor), [
                'name' => 'Ion Popescu',
                'position' => 'Director',
                'email' => 'ion@test.com',
                'phone' => '0722111111',
                'is_primary' => false,
            ])
            ->assertRedirect(route('sponsors.show', $sponsor))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('sponsor_contacts', [
            'sponsor_id' => $sponsor->id,
            'name' => 'Ion Popescu',
            'position' => 'Director',
        ]);
    }

    public function test_store_contact_validates_required_name(): void
    {
        $sponsor = Sponsor::factory()->create();

        $this->actingAs($this->user)
            ->post(route('sponsors.contacts.store', $sponsor), [
                'email' => 'test@test.com',
            ])
            ->assertSessionHasErrors('name');
    }

    public function test_store_contact_sets_primary_and_resets_others(): void
    {
        $sponsor = Sponsor::factory()->create();
        $existing = SponsorContact::factory()->primary()->create(['sponsor_id' => $sponsor->id]);

        $this->actingAs($this->user)
            ->post(route('sponsors.contacts.store', $sponsor), [
                'name' => 'Noul Primar',
                'is_primary' => true,
            ]);

        $this->assertDatabaseHas('sponsor_contacts', [
            'name' => 'Noul Primar',
            'is_primary' => true,
        ]);
        $this->assertDatabaseHas('sponsor_contacts', [
            'id' => $existing->id,
            'is_primary' => false,
        ]);
    }

    public function test_update_contact_modifies_contact(): void
    {
        $sponsor = Sponsor::factory()->create();
        $contact = SponsorContact::factory()->create([
            'sponsor_id' => $sponsor->id,
            'name' => 'Vechi',
        ]);

        $this->actingAs($this->user)
            ->put(route('sponsors.contacts.update', [$sponsor, $contact]), [
                'name' => 'Actualizat',
                'is_primary' => false,
            ])
            ->assertRedirect(route('sponsors.show', $sponsor));

        $this->assertDatabaseHas('sponsor_contacts', [
            'id' => $contact->id,
            'name' => 'Actualizat',
        ]);
    }

    public function test_update_contact_primary_resets_others(): void
    {
        $sponsor = Sponsor::factory()->create();
        $contactA = SponsorContact::factory()->primary()->create(['sponsor_id' => $sponsor->id]);
        $contactB = SponsorContact::factory()->create(['sponsor_id' => $sponsor->id]);

        $this->actingAs($this->user)
            ->put(route('sponsors.contacts.update', [$sponsor, $contactB]), [
                'name' => $contactB->name,
                'is_primary' => true,
            ]);

        $this->assertDatabaseHas('sponsor_contacts', [
            'id' => $contactA->id,
            'is_primary' => false,
        ]);
        $this->assertDatabaseHas('sponsor_contacts', [
            'id' => $contactB->id,
            'is_primary' => true,
        ]);
    }

    public function test_destroy_contact_removes_contact(): void
    {
        $sponsor = Sponsor::factory()->create();
        $contact = SponsorContact::factory()->create(['sponsor_id' => $sponsor->id]);

        $this->actingAs($this->user)
            ->delete(route('sponsors.contacts.destroy', [$sponsor, $contact]))
            ->assertRedirect(route('sponsors.show', $sponsor));

        $this->assertDatabaseMissing('sponsor_contacts', ['id' => $contact->id]);
    }
}