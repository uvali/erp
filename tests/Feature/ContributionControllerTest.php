<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Contribution;
use App\Models\ContributionType;
use App\Models\PaymentMethod;
use App\Models\Sponsor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ContributionControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Sponsor $sponsor;
    private ContributionType $donationType;
    private ContributionType $sponsorizareType;
    private PaymentMethod $paymentMethod;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->sponsor = Sponsor::factory()->create(['status' => 'active']);
        $this->donationType = ContributionType::factory()->donatie()->create();
        $this->sponsorizareType = ContributionType::factory()->sponsorizare()->create();
        $this->paymentMethod = PaymentMethod::factory()->create();
    }

    // ── Authentication ─────────────────────────────────────────

    public function test_guests_cannot_access_contributions(): void
    {
        $this->get(route('contributions.index'))->assertRedirect(route('login'));
        $this->get(route('contributions.create'))->assertRedirect(route('login'));
        $this->post(route('contributions.store'))->assertRedirect(route('login'));
    }

    // ── Index ──────────────────────────────────────────────────

    public function test_index_displays_contributions_with_totals(): void
    {
        Contribution::factory()->received()->create(['amount' => 1000]);
        Contribution::factory()->create(['status' => 'pending', 'amount' => 2000]);

        $this->actingAs($this->user)
            ->get(route('contributions.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Contributions/Index')
                    ->has('contributions.data', 2)
                    ->has('contributionTypes')
                    ->has('sponsors')
                    ->has('filters')
                    ->has('totals')
                    ->where('totals.received', fn ($val) => (float) $val === 1000.0)
                    ->where('totals.pending', fn ($val) => (float) $val === 2000.0)
            );
    }

    public function test_index_filters_by_search_reference_number(): void
    {
        Contribution::factory()->create(['reference_number' => 'CONT-2025-UNIC']);
        Contribution::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('contributions.index', ['search' => 'UNIC']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('contributions.data', 1)
            );
    }

    public function test_index_filters_by_search_sponsor_name(): void
    {
        $sponsor = Sponsor::factory()->create(['name' => 'Sponsor Unic Contrib']);
        Contribution::factory()->create(['sponsor_id' => $sponsor->id]);
        Contribution::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('contributions.index', ['search' => 'Unic Contrib']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('contributions.data', 1)
            );
    }

    public function test_index_filters_by_status(): void
    {
        Contribution::factory()->received()->count(2)->create();
        Contribution::factory()->create(['status' => 'pending']);

        $this->actingAs($this->user)
            ->get(route('contributions.index', ['status' => 'received']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('contributions.data', 2)
            );
    }

    public function test_index_filters_by_contribution_type(): void
    {
        Contribution::factory()->count(2)->create([
            'contribution_type_id' => $this->donationType->id,
        ]);
        Contribution::factory()->create([
            'contribution_type_id' => $this->sponsorizareType->id,
            'contract_id' => Contract::factory()->create()->id,
        ]);

        $this->actingAs($this->user)
            ->get(route('contributions.index', ['type' => $this->donationType->id]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('contributions.data', 2)
            );
    }

    public function test_index_filters_by_sponsor(): void
    {
        Contribution::factory()->create(['sponsor_id' => $this->sponsor->id]);
        Contribution::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('contributions.index', ['sponsor' => $this->sponsor->id]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('contributions.data', 1)
            );
    }

    // ── Create ─────────────────────────────────────────────────

    public function test_create_displays_form(): void
    {
        $this->actingAs($this->user)
            ->get(route('contributions.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Contributions/Create')
                    ->has('contributionTypes')
                    ->has('paymentMethods')
                    ->has('sponsors')
                    ->has('contracts')
            );
    }

    public function test_create_preselects_contract(): void
    {
        $contract = Contract::factory()->create(['status' => 'active', 'type' => 'sponsorship']);

        $this->actingAs($this->user)
            ->get(route('contributions.create', ['contract' => $contract->id]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('selectedContract')
                    ->where('selectedContract.id', $contract->id)
                    ->has('selectedSponsor')
                    ->has('selectedContributionType')
            );
    }

    // ── Store ──────────────────────────────────────────────────

    public function test_store_creates_donation_without_contract(): void
    {
        $data = [
            'sponsor_id' => $this->sponsor->id,
            'contribution_type_id' => $this->donationType->id,
            'payment_method_id' => $this->paymentMethod->id,
            'amount' => 5000,
            'currency' => 'RON',
            'contribution_date' => '2025-06-15',
            'status' => 'received',
        ];

        $this->actingAs($this->user)
            ->post(route('contributions.store'), $data)
            ->assertRedirect();

        $this->assertDatabaseHas('contributions', [
            'sponsor_id' => $this->sponsor->id,
            'amount' => 5000,
            'status' => 'received',
            'created_by' => $this->user->id,
        ]);
    }

    public function test_store_auto_generates_reference_number(): void
    {
        $data = [
            'contribution_type_id' => $this->donationType->id,
            'amount' => 100,
            'currency' => 'RON',
            'contribution_date' => '2025-01-01',
            'status' => 'pending',
        ];

        $this->actingAs($this->user)
            ->post(route('contributions.store'), $data);

        $contribution = Contribution::latest()->first();
        $this->assertStringStartsWith('CONT-', $contribution->reference_number);
    }

    public function test_store_blocks_sponsorizare_without_contract(): void
    {
        $data = [
            'sponsor_id' => $this->sponsor->id,
            'contribution_type_id' => $this->sponsorizareType->id,
            'amount' => 5000,
            'currency' => 'RON',
            'contribution_date' => '2025-06-15',
            'status' => 'pending',
        ];

        $this->actingAs($this->user)
            ->post(route('contributions.store'), $data)
            ->assertSessionHasErrors('contract_id');
    }

    public function test_store_allows_sponsorizare_with_contract(): void
    {
        $contract = Contract::factory()->sponsorship()->create([
            'sponsor_id' => $this->sponsor->id,
        ]);

        $data = [
            'sponsor_id' => $this->sponsor->id,
            'contract_id' => $contract->id,
            'contribution_type_id' => $this->sponsorizareType->id,
            'payment_method_id' => $this->paymentMethod->id,
            'amount' => 5000,
            'currency' => 'RON',
            'contribution_date' => '2025-06-15',
            'status' => 'received',
        ];

        $this->actingAs($this->user)
            ->post(route('contributions.store'), $data)
            ->assertRedirect();

        $this->assertDatabaseHas('contributions', [
            'contract_id' => $contract->id,
            'contribution_type_id' => $this->sponsorizareType->id,
        ]);
    }

    public function test_store_validates_required_fields(): void
    {
        $this->actingAs($this->user)
            ->post(route('contributions.store'), [])
            ->assertSessionHasErrors([
                'contribution_type_id',
                'currency',
                'contribution_date',
                'status',
            ]);
    }

    public function test_store_validates_status_values(): void
    {
        $this->actingAs($this->user)
            ->post(route('contributions.store'), [
                'contribution_type_id' => $this->donationType->id,
                'currency' => 'RON',
                'contribution_date' => '2025-01-01',
                'status' => 'invalid',
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_store_validates_amount_numeric(): void
    {
        $this->actingAs($this->user)
            ->post(route('contributions.store'), [
                'contribution_type_id' => $this->donationType->id,
                'currency' => 'RON',
                'contribution_date' => '2025-01-01',
                'status' => 'pending',
                'amount' => 'not-a-number',
            ])
            ->assertSessionHasErrors('amount');
    }

    public function test_store_validates_currency_size(): void
    {
        $this->actingAs($this->user)
            ->post(route('contributions.store'), [
                'contribution_type_id' => $this->donationType->id,
                'currency' => 'LONG',
                'contribution_date' => '2025-01-01',
                'status' => 'pending',
            ])
            ->assertSessionHasErrors('currency');
    }

    // ── Show ───────────────────────────────────────────────────

    public function test_show_displays_contribution_with_relations(): void
    {
        $contribution = Contribution::factory()->create();

        $this->actingAs($this->user)
            ->get(route('contributions.show', $contribution))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Contributions/Show')
                    ->has('contribution')
                    ->has('contribution.sponsor')
                    ->has('contribution.contribution_type')
            );
    }

    // ── Edit ───────────────────────────────────────────────────

    public function test_edit_displays_form(): void
    {
        $contribution = Contribution::factory()->create();

        $this->actingAs($this->user)
            ->get(route('contributions.edit', $contribution))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Contributions/Edit')
                    ->has('contribution')
                    ->has('contributionTypes')
                    ->has('paymentMethods')
                    ->has('sponsors')
                    ->has('contracts')
            );
    }

    // ── Update ─────────────────────────────────────────────────

    public function test_update_modifies_contribution(): void
    {
        $contribution = Contribution::factory()->create([
            'amount' => 1000,
            'status' => 'pending',
        ]);

        $this->actingAs($this->user)
            ->put(route('contributions.update', $contribution), [
                'contribution_type_id' => $contribution->contribution_type_id,
                'amount' => 2500,
                'currency' => 'RON',
                'contribution_date' => $contribution->contribution_date->format('Y-m-d'),
                'status' => 'received',
            ])
            ->assertRedirect(route('contributions.show', $contribution))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contributions', [
            'id' => $contribution->id,
            'amount' => 2500,
            'status' => 'received',
        ]);
    }

    public function test_update_does_not_check_sponsorizare_contract_rule(): void
    {
        // Update path does NOT enforce the Legea 32/1994 check (only store does)
        $contribution = Contribution::factory()->create([
            'contribution_type_id' => $this->sponsorizareType->id,
            'contract_id' => Contract::factory()->create()->id,
        ]);

        $this->actingAs($this->user)
            ->put(route('contributions.update', $contribution), [
                'contribution_type_id' => $this->sponsorizareType->id,
                'contract_id' => null,
                'amount' => 1000,
                'currency' => 'RON',
                'contribution_date' => $contribution->contribution_date->format('Y-m-d'),
                'status' => 'received',
            ])
            ->assertSessionHasNoErrors();
    }

    // ── Financial Amount Validation ─────────────────────────────

    public function test_store_financial_contribution_requires_amount(): void
    {
        $data = [
            'sponsor_id' => $this->sponsor->id,
            'contribution_type_id' => $this->donationType->id,
            'currency' => 'RON',
            'contribution_date' => '2025-06-15',
            'status' => 'pending',
            // amount intentionally omitted
        ];

        $this->actingAs($this->user)
            ->post(route('contributions.store'), $data)
            ->assertSessionHasErrors('amount');
    }

    public function test_store_financial_contribution_rejects_zero_amount(): void
    {
        $data = [
            'sponsor_id' => $this->sponsor->id,
            'contribution_type_id' => $this->donationType->id,
            'amount' => 0,
            'currency' => 'RON',
            'contribution_date' => '2025-06-15',
            'status' => 'pending',
        ];

        $this->actingAs($this->user)
            ->post(route('contributions.store'), $data)
            ->assertSessionHasErrors('amount');
    }

    public function test_store_non_financial_contribution_allows_no_amount(): void
    {
        $nonFinancialType = ContributionType::factory()->nonFinancial()->create();

        $data = [
            'sponsor_id' => $this->sponsor->id,
            'contribution_type_id' => $nonFinancialType->id,
            'currency' => 'RON',
            'contribution_date' => '2025-06-15',
            'status' => 'pending',
            // amount intentionally omitted
        ];

        $this->actingAs($this->user)
            ->post(route('contributions.store'), $data)
            ->assertSessionHasNoErrors();
    }

    public function test_update_financial_contribution_requires_amount(): void
    {
        $contribution = Contribution::factory()->create([
            'contribution_type_id' => $this->donationType->id,
            'amount' => 500,
        ]);

        $this->actingAs($this->user)
            ->put(route('contributions.update', $contribution), [
                'contribution_type_id' => $this->donationType->id,
                'currency' => 'RON',
                'contribution_date' => $contribution->contribution_date->format('Y-m-d'),
                'status' => 'received',
                // amount intentionally omitted
            ])
            ->assertSessionHasErrors('amount');
    }

    // ── Destroy ────────────────────────────────────────────────

    public function test_destroy_soft_deletes_contribution(): void
    {
        $contribution = Contribution::factory()->create();

        $this->actingAs($this->user)
            ->delete(route('contributions.destroy', $contribution))
            ->assertRedirect(route('contributions.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted($contribution);
    }
}