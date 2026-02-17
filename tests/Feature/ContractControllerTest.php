<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Contribution;
use App\Models\Sponsor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ContractControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Sponsor $sponsor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->sponsor = Sponsor::factory()->create(['status' => 'active']);
    }

    // ── Authentication ─────────────────────────────────────────

    public function test_guests_cannot_access_contracts(): void
    {
        $this->get(route('contracts.index'))->assertRedirect(route('login'));
        $this->get(route('contracts.create'))->assertRedirect(route('login'));
        $this->post(route('contracts.store'))->assertRedirect(route('login'));
    }

    // ── Index ──────────────────────────────────────────────────

    public function test_index_displays_contracts(): void
    {
        Contract::factory()->count(3)->create();

        $this->actingAs($this->user)
            ->get(route('contracts.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Contracts/Index')
                    ->has('contracts.data', 3)
                    ->has('sponsors')
                    ->has('filters')
            );
    }

    public function test_index_filters_by_search_contract_number(): void
    {
        Contract::factory()->create(['contract_number' => 'CTR-2025-UNIC']);
        Contract::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('contracts.index', ['search' => 'UNIC']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('contracts.data', 1)
            );
    }

    public function test_index_filters_by_search_title(): void
    {
        Contract::factory()->create(['title' => 'Contract Special Unic']);
        Contract::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('contracts.index', ['search' => 'Special Unic']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('contracts.data', 1)
            );
    }

    public function test_index_filters_by_search_sponsor_name(): void
    {
        $sponsor = Sponsor::factory()->create(['name' => 'Sponsor Unic Cautare']);
        Contract::factory()->create(['sponsor_id' => $sponsor->id]);
        Contract::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('contracts.index', ['search' => 'Unic Cautare']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('contracts.data', 1)
            );
    }

    public function test_index_filters_by_status(): void
    {
        Contract::factory()->count(2)->create(['status' => 'active']);
        Contract::factory()->draft()->create();

        $this->actingAs($this->user)
            ->get(route('contracts.index', ['status' => 'draft']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('contracts.data', 1)
            );
    }

    public function test_index_filters_by_type(): void
    {
        Contract::factory()->sponsorship()->count(2)->create();
        Contract::factory()->donation()->create();

        $this->actingAs($this->user)
            ->get(route('contracts.index', ['type' => 'donation']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('contracts.data', 1)
            );
    }

    public function test_index_filters_by_sponsor_id(): void
    {
        Contract::factory()->create(['sponsor_id' => $this->sponsor->id]);
        Contract::factory()->count(2)->create();

        $this->actingAs($this->user)
            ->get(route('contracts.index', ['sponsor_id' => $this->sponsor->id]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('contracts.data', 1)
            );
    }

    // ── Create ─────────────────────────────────────────────────

    public function test_create_displays_form_with_generated_number(): void
    {
        $this->actingAs($this->user)
            ->get(route('contracts.create'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Contracts/Create')
                    ->has('sponsors')
                    ->has('contractNumber')
            );
    }

    public function test_create_preselects_sponsor_when_passed(): void
    {
        $this->actingAs($this->user)
            ->get(route('contracts.create', ['sponsor' => $this->sponsor->id]))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('selectedSponsor')
                    ->where('selectedSponsor.id', $this->sponsor->id)
            );
    }

    // ── Store ──────────────────────────────────────────────────

    public function test_store_creates_contract(): void
    {
        $data = [
            'sponsor_id' => $this->sponsor->id,
            'contract_number' => 'CTR-2025-0099',
            'title' => 'Contract de Test',
            'type' => 'sponsorship',
            'total_value' => 15000,
            'currency' => 'RON',
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'payment_schedule' => 'quarterly',
            'status' => 'active',
        ];

        $this->actingAs($this->user)
            ->post(route('contracts.store'), $data)
            ->assertRedirect();

        $this->assertDatabaseHas('contracts', [
            'title' => 'Contract de Test',
            'contract_number' => 'CTR-2025-0099',
            'created_by' => $this->user->id,
        ]);
    }

    public function test_store_handles_document_upload(): void
    {
        Storage::fake('public');

        $data = [
            'sponsor_id' => $this->sponsor->id,
            'contract_number' => 'CTR-2025-0100',
            'title' => 'Contract cu Document',
            'type' => 'donation',
            'currency' => 'RON',
            'start_date' => '2025-01-01',
            'payment_schedule' => 'one_time',
            'status' => 'draft',
            'document' => UploadedFile::fake()->create('contract.pdf', 1024, 'application/pdf'),
        ];

        $this->actingAs($this->user)
            ->post(route('contracts.store'), $data)
            ->assertRedirect();

        $contract = Contract::where('contract_number', 'CTR-2025-0100')->first();
        $this->assertNotNull($contract->document_path);
        Storage::disk('public')->assertExists($contract->document_path);
    }

    public function test_store_validates_required_fields(): void
    {
        $this->actingAs($this->user)
            ->post(route('contracts.store'), [])
            ->assertSessionHasErrors([
                'sponsor_id',
                'contract_number',
                'title',
                'type',
                'currency',
                'start_date',
                'payment_schedule',
                'status',
            ]);
    }

    public function test_store_validates_unique_contract_number(): void
    {
        Contract::factory()->create(['contract_number' => 'CTR-2025-0001']);

        $this->actingAs($this->user)
            ->post(route('contracts.store'), [
                'sponsor_id' => $this->sponsor->id,
                'contract_number' => 'CTR-2025-0001',
                'title' => 'Duplicat',
                'type' => 'donation',
                'currency' => 'RON',
                'start_date' => '2025-01-01',
                'payment_schedule' => 'one_time',
                'status' => 'draft',
            ])
            ->assertSessionHasErrors('contract_number');
    }

    public function test_store_validates_type_values(): void
    {
        $this->actingAs($this->user)
            ->post(route('contracts.store'), [
                'sponsor_id' => $this->sponsor->id,
                'contract_number' => 'CTR-2025-0001',
                'title' => 'Test',
                'type' => 'invalid',
                'currency' => 'RON',
                'start_date' => '2025-01-01',
                'payment_schedule' => 'one_time',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('type');
    }

    public function test_store_validates_end_date_after_start_date(): void
    {
        $this->actingAs($this->user)
            ->post(route('contracts.store'), [
                'sponsor_id' => $this->sponsor->id,
                'contract_number' => 'CTR-2025-0001',
                'title' => 'Test',
                'type' => 'donation',
                'currency' => 'RON',
                'start_date' => '2025-06-01',
                'end_date' => '2025-01-01',
                'payment_schedule' => 'one_time',
                'status' => 'active',
            ])
            ->assertSessionHasErrors('end_date');
    }

    public function test_store_validates_document_type(): void
    {
        $this->actingAs($this->user)
            ->post(route('contracts.store'), [
                'sponsor_id' => $this->sponsor->id,
                'contract_number' => 'CTR-2025-0001',
                'title' => 'Test',
                'type' => 'donation',
                'currency' => 'RON',
                'start_date' => '2025-01-01',
                'payment_schedule' => 'one_time',
                'status' => 'draft',
                'document' => UploadedFile::fake()->create('virus.exe', 500),
            ])
            ->assertSessionHasErrors('document');
    }

    public function test_store_validates_document_max_size(): void
    {
        $this->actingAs($this->user)
            ->post(route('contracts.store'), [
                'sponsor_id' => $this->sponsor->id,
                'contract_number' => 'CTR-2025-0001',
                'title' => 'Test',
                'type' => 'donation',
                'currency' => 'RON',
                'start_date' => '2025-01-01',
                'payment_schedule' => 'one_time',
                'status' => 'draft',
                'document' => UploadedFile::fake()->create('huge.pdf', 3000, 'application/pdf'),
            ])
            ->assertSessionHasErrors('document');
    }

    // ── Show ───────────────────────────────────────────────────

    public function test_show_displays_contract_with_relations(): void
    {
        $contract = Contract::factory()->create();
        Contribution::factory()->create(['contract_id' => $contract->id]);

        $this->actingAs($this->user)
            ->get(route('contracts.show', $contract))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Contracts/Show')
                    ->has('contract')
                    ->has('contract.sponsor')
                    ->has('contract.contributions', 1)
            );
    }

    // ── Edit ───────────────────────────────────────────────────

    public function test_edit_displays_form(): void
    {
        $contract = Contract::factory()->create();

        $this->actingAs($this->user)
            ->get(route('contracts.edit', $contract))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Contracts/Edit')
                    ->has('contract')
                    ->has('sponsors')
            );
    }

    // ── Update ─────────────────────────────────────────────────

    public function test_update_modifies_contract(): void
    {
        $contract = Contract::factory()->create(['title' => 'Vechi']);

        $this->actingAs($this->user)
            ->put(route('contracts.update', $contract), [
                'sponsor_id' => $contract->sponsor_id,
                'contract_number' => $contract->contract_number,
                'title' => 'Titlu Actualizat',
                'type' => $contract->type,
                'currency' => 'RON',
                'start_date' => $contract->start_date->format('Y-m-d'),
                'payment_schedule' => $contract->payment_schedule,
                'status' => $contract->status,
            ])
            ->assertRedirect(route('contracts.show', $contract))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'title' => 'Titlu Actualizat',
        ]);
    }

    public function test_update_allows_same_contract_number(): void
    {
        $contract = Contract::factory()->create(['contract_number' => 'CTR-2025-0001']);

        $this->actingAs($this->user)
            ->put(route('contracts.update', $contract), [
                'sponsor_id' => $contract->sponsor_id,
                'contract_number' => 'CTR-2025-0001',
                'title' => $contract->title,
                'type' => $contract->type,
                'currency' => 'RON',
                'start_date' => $contract->start_date->format('Y-m-d'),
                'payment_schedule' => $contract->payment_schedule,
                'status' => $contract->status,
            ])
            ->assertSessionHasNoErrors();
    }

    public function test_update_replaces_document(): void
    {
        Storage::fake('public');

        $oldFile = UploadedFile::fake()->create('old.pdf', 500, 'application/pdf');
        $oldPath = $oldFile->store('contracts', 'public');

        $contract = Contract::factory()->create(['document_path' => $oldPath]);

        $this->actingAs($this->user)
            ->put(route('contracts.update', $contract), [
                'sponsor_id' => $contract->sponsor_id,
                'contract_number' => $contract->contract_number,
                'title' => $contract->title,
                'type' => $contract->type,
                'currency' => 'RON',
                'start_date' => $contract->start_date->format('Y-m-d'),
                'payment_schedule' => $contract->payment_schedule,
                'status' => $contract->status,
                'document' => UploadedFile::fake()->create('new.pdf', 500, 'application/pdf'),
            ]);

        $contract->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($contract->document_path);
    }

    // ── Destroy ────────────────────────────────────────────────

    public function test_destroy_soft_deletes_contract(): void
    {
        $contract = Contract::factory()->create(['document_path' => null]);

        $this->actingAs($this->user)
            ->delete(route('contracts.destroy', $contract))
            ->assertRedirect(route('contracts.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted($contract);
    }

    public function test_destroy_removes_document_file(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('doc.pdf', 500, 'application/pdf');
        $path = $file->store('contracts', 'public');

        $contract = Contract::factory()->create(['document_path' => $path]);

        $this->actingAs($this->user)
            ->delete(route('contracts.destroy', $contract));

        Storage::disk('public')->assertMissing($path);
    }
}