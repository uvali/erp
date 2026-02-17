<?php

namespace Tests\Unit\Models;

use App\Models\Contract;
use App\Models\Contribution;
use App\Models\Sponsor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_contract_belongs_to_sponsor(): void
    {
        $contract = Contract::factory()->create();

        $this->assertInstanceOf(Sponsor::class, $contract->sponsor);
    }

    public function test_contract_belongs_to_created_by_user(): void
    {
        $user = User::factory()->create();
        $contract = Contract::factory()->create(['created_by' => $user->id]);

        $this->assertEquals($user->id, $contract->createdBy->id);
    }

    public function test_contract_has_many_contributions(): void
    {
        $contract = Contract::factory()->create();
        Contribution::factory()->count(3)->create(['contract_id' => $contract->id]);

        $this->assertCount(3, $contract->contributions);
    }

    public function test_paid_amount_sums_only_received_contributions(): void
    {
        $contract = Contract::factory()->create();

        Contribution::factory()->received()->create([
            'contract_id' => $contract->id,
            'amount' => 1000,
        ]);
        Contribution::factory()->received()->create([
            'contract_id' => $contract->id,
            'amount' => 2000,
        ]);
        // Pending - should NOT count
        Contribution::factory()->create([
            'contract_id' => $contract->id,
            'amount' => 5000,
            'status' => 'pending',
        ]);

        $this->assertEquals(3000.0, $contract->paid_amount);
    }

    public function test_paid_amount_is_zero_with_no_contributions(): void
    {
        $contract = Contract::factory()->create();

        $this->assertEquals(0.0, $contract->paid_amount);
    }

    public function test_remaining_amount_calculation(): void
    {
        $contract = Contract::factory()->create(['total_value' => 10000]);

        Contribution::factory()->received()->create([
            'contract_id' => $contract->id,
            'amount' => 3000,
        ]);

        $this->assertEquals(7000.0, $contract->remaining_amount);
    }

    public function test_remaining_amount_never_negative(): void
    {
        $contract = Contract::factory()->create(['total_value' => 1000]);

        Contribution::factory()->received()->create([
            'contract_id' => $contract->id,
            'amount' => 5000,
        ]);

        $this->assertEquals(0.0, $contract->remaining_amount);
    }

    public function test_remaining_amount_with_null_total_value(): void
    {
        $contract = Contract::factory()->create(['total_value' => null]);

        $this->assertEquals(0.0, $contract->remaining_amount);
    }

    public function test_progress_percentage_calculation(): void
    {
        $contract = Contract::factory()->create(['total_value' => 10000]);

        Contribution::factory()->received()->create([
            'contract_id' => $contract->id,
            'amount' => 2500,
        ]);

        $this->assertEquals(25.0, $contract->progress_percentage);
    }

    public function test_progress_percentage_capped_at_100(): void
    {
        $contract = Contract::factory()->create(['total_value' => 1000]);

        Contribution::factory()->received()->create([
            'contract_id' => $contract->id,
            'amount' => 5000,
        ]);

        $this->assertEquals(100.0, $contract->progress_percentage);
    }

    public function test_progress_percentage_zero_when_no_total_value(): void
    {
        $contract = Contract::factory()->create(['total_value' => null]);

        $this->assertEquals(0.0, $contract->progress_percentage);
    }

    public function test_progress_percentage_zero_when_total_value_is_zero(): void
    {
        $contract = Contract::factory()->create(['total_value' => 0]);

        $this->assertEquals(0.0, $contract->progress_percentage);
    }

    public function test_is_expired_when_end_date_past_and_active(): void
    {
        $contract = Contract::factory()->expired()->create();

        $this->assertTrue($contract->isExpired());
    }

    public function test_is_not_expired_when_end_date_future(): void
    {
        $contract = Contract::factory()->create([
            'status' => 'active',
            'end_date' => now()->addMonth(),
        ]);

        $this->assertFalse($contract->isExpired());
    }

    public function test_is_not_expired_when_status_completed(): void
    {
        $contract = Contract::factory()->create([
            'status' => 'completed',
            'end_date' => now()->subDay(),
        ]);

        $this->assertFalse($contract->isExpired());
    }

    public function test_is_not_expired_when_no_end_date(): void
    {
        $contract = Contract::factory()->create([
            'status' => 'active',
            'end_date' => null,
        ]);

        $this->assertFalse($contract->isExpired());
    }

    public function test_is_fully_paid(): void
    {
        $contract = Contract::factory()->create(['total_value' => 5000]);

        Contribution::factory()->received()->create([
            'contract_id' => $contract->id,
            'amount' => 5000,
        ]);

        $this->assertTrue($contract->isFullyPaid());
    }

    public function test_is_not_fully_paid_when_partial(): void
    {
        $contract = Contract::factory()->create(['total_value' => 5000]);

        Contribution::factory()->received()->create([
            'contract_id' => $contract->id,
            'amount' => 2000,
        ]);

        $this->assertFalse($contract->isFullyPaid());
    }

    public function test_is_not_fully_paid_when_no_total_value(): void
    {
        $contract = Contract::factory()->create(['total_value' => null]);

        $this->assertFalse($contract->isFullyPaid());
    }

    public function test_generate_contract_number_format(): void
    {
        $number = Contract::generateContractNumber();
        $year = date('Y');

        $this->assertMatchesRegularExpression("/^CTR-{$year}-\d{4}$/", $number);
    }

    public function test_generate_contract_number_increments(): void
    {
        Contract::factory()->create([
            'contract_number' => 'CTR-' . date('Y') . '-0001',
        ]);

        $number = Contract::generateContractNumber();

        $this->assertEquals('CTR-' . date('Y') . '-0002', $number);
    }

    public function test_generate_contract_number_starts_at_one_for_new_year(): void
    {
        // No contracts exist for current year
        $number = Contract::generateContractNumber();

        $this->assertEquals('CTR-' . date('Y') . '-0001', $number);
    }

    public function test_contract_uses_soft_deletes(): void
    {
        $contract = Contract::factory()->create();
        $contract->delete();

        $this->assertSoftDeleted($contract);
    }

    public function test_contract_casts_dates(): void
    {
        $contract = Contract::factory()->create([
            'start_date' => '2024-06-01',
            'end_date' => '2025-06-01',
        ]);

        $this->assertInstanceOf(\Carbon\Carbon::class, $contract->start_date);
        $this->assertInstanceOf(\Carbon\Carbon::class, $contract->end_date);
    }

    public function test_contract_appends_computed_attributes(): void
    {
        $contract = Contract::factory()->create(['total_value' => 10000]);
        $array = $contract->toArray();

        $this->assertArrayHasKey('paid_amount', $array);
        $this->assertArrayHasKey('remaining_amount', $array);
        $this->assertArrayHasKey('progress_percentage', $array);
    }
}