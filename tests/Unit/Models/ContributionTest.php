<?php

namespace Tests\Unit\Models;

use App\Models\Contract;
use App\Models\Contribution;
use App\Models\ContributionItem;
use App\Models\ContributionType;
use App\Models\PaymentMethod;
use App\Models\Sponsor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContributionTest extends TestCase
{
    use RefreshDatabase;

    public function test_contribution_belongs_to_sponsor(): void
    {
        $contribution = Contribution::factory()->create();

        $this->assertInstanceOf(Sponsor::class, $contribution->sponsor);
    }

    public function test_contribution_belongs_to_contract(): void
    {
        $contract = Contract::factory()->create();
        $contribution = Contribution::factory()->create(['contract_id' => $contract->id]);

        $this->assertInstanceOf(Contract::class, $contribution->contract);
    }

    public function test_contribution_can_exist_without_contract(): void
    {
        $contribution = Contribution::factory()->create(['contract_id' => null]);

        $this->assertNull($contribution->contract);
    }

    public function test_contribution_belongs_to_contribution_type(): void
    {
        $contribution = Contribution::factory()->create();

        $this->assertInstanceOf(ContributionType::class, $contribution->contributionType);
    }

    public function test_contribution_belongs_to_payment_method(): void
    {
        $contribution = Contribution::factory()->create();

        $this->assertInstanceOf(PaymentMethod::class, $contribution->paymentMethod);
    }

    public function test_contribution_belongs_to_created_by_user(): void
    {
        $user = User::factory()->create();
        $contribution = Contribution::factory()->create(['created_by' => $user->id]);

        $this->assertEquals($user->id, $contribution->createdBy->id);
    }

    public function test_contribution_has_many_items(): void
    {
        $contribution = Contribution::factory()->create();

        ContributionItem::create([
            'contribution_id' => $contribution->id,
            'item_name' => 'Laptop',
            'quantity' => 2,
            'estimated_value' => 3000,
        ]);
        ContributionItem::create([
            'contribution_id' => $contribution->id,
            'item_name' => 'Proiector',
            'quantity' => 1,
            'estimated_value' => 1500,
        ]);

        $this->assertCount(2, $contribution->items);
    }

    public function test_auto_generates_reference_number_on_create(): void
    {
        $contribution = Contribution::factory()->create(['reference_number' => null]);

        $this->assertNotNull($contribution->reference_number);
        $this->assertStringStartsWith('CONT-' . date('Y') . '-', $contribution->reference_number);
    }

    public function test_does_not_overwrite_provided_reference_number(): void
    {
        $contribution = Contribution::factory()->create([
            'reference_number' => 'CUSTOM-REF-001',
        ]);

        $this->assertEquals('CUSTOM-REF-001', $contribution->reference_number);
    }

    public function test_contribution_uses_soft_deletes(): void
    {
        $contribution = Contribution::factory()->create();
        $contribution->delete();

        $this->assertSoftDeleted($contribution);
    }

    public function test_contribution_casts_dates(): void
    {
        $contribution = Contribution::factory()->create([
            'contribution_date' => '2024-06-15',
            'due_date' => '2024-07-15',
        ]);

        $this->assertInstanceOf(\Carbon\Carbon::class, $contribution->contribution_date);
        $this->assertInstanceOf(\Carbon\Carbon::class, $contribution->due_date);
    }

    public function test_contribution_casts_amount_to_decimal(): void
    {
        $contribution = Contribution::factory()->create(['amount' => 1234.56]);

        $this->assertEquals('1234.56', $contribution->amount);
    }
}