<?php

namespace Tests\Unit\Models;

use App\Models\Contract;
use App\Models\Contribution;
use App\Models\Sponsor;
use App\Models\SponsorContact;
use App\Models\SponsorCommunication;
use App\Models\SupporterType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SponsorTest extends TestCase
{
    use RefreshDatabase;

    public function test_sponsor_belongs_to_supporter_type(): void
    {
        $sponsor = Sponsor::factory()->create();

        $this->assertInstanceOf(SupporterType::class, $sponsor->supporterType);
    }

    public function test_sponsor_has_many_contacts(): void
    {
        $sponsor = Sponsor::factory()->create();
        SponsorContact::factory()->count(3)->create(['sponsor_id' => $sponsor->id]);

        $this->assertCount(3, $sponsor->contacts);
    }

    public function test_sponsor_has_many_contracts(): void
    {
        $sponsor = Sponsor::factory()->create();
        Contract::factory()->count(2)->create(['sponsor_id' => $sponsor->id]);

        $this->assertCount(2, $sponsor->contracts);
    }

    public function test_sponsor_has_many_contributions(): void
    {
        $sponsor = Sponsor::factory()->create();
        Contribution::factory()->count(2)->create(['sponsor_id' => $sponsor->id]);

        $this->assertCount(2, $sponsor->contributions);
    }

    public function test_sponsor_has_many_communications(): void
    {
        $sponsor = Sponsor::factory()->create();
        $user = User::factory()->create();

        SponsorCommunication::create([
            'sponsor_id' => $sponsor->id,
            'user_id' => $user->id,
            'type' => 'email',
            'subject' => 'Test',
            'communication_date' => now(),
        ]);

        $this->assertCount(1, $sponsor->communications);
    }

    public function test_primary_contact_returns_correct_contact(): void
    {
        $sponsor = Sponsor::factory()->create();
        SponsorContact::factory()->create(['sponsor_id' => $sponsor->id, 'is_primary' => false]);
        $primary = SponsorContact::factory()->primary()->create(['sponsor_id' => $sponsor->id]);

        $this->assertEquals($primary->id, $sponsor->primaryContact()->id);
    }

    public function test_primary_contact_returns_null_when_none_set(): void
    {
        $sponsor = Sponsor::factory()->create();
        SponsorContact::factory()->create(['sponsor_id' => $sponsor->id, 'is_primary' => false]);

        $this->assertNull($sponsor->primaryContact());
    }

    public function test_total_contributions_sums_only_received(): void
    {
        $sponsor = Sponsor::factory()->create();

        Contribution::factory()->received()->create([
            'sponsor_id' => $sponsor->id,
            'amount' => 1000,
        ]);
        Contribution::factory()->received()->create([
            'sponsor_id' => $sponsor->id,
            'amount' => 2500,
        ]);
        // Pending - should NOT be counted
        Contribution::factory()->create([
            'sponsor_id' => $sponsor->id,
            'amount' => 5000,
            'status' => 'pending',
        ]);
        // Cancelled - should NOT be counted
        Contribution::factory()->cancelled()->create([
            'sponsor_id' => $sponsor->id,
            'amount' => 3000,
        ]);

        $this->assertEquals(3500.0, $sponsor->total_contributions);
    }

    public function test_total_contributions_returns_zero_when_no_contributions(): void
    {
        $sponsor = Sponsor::factory()->create();

        $this->assertEquals(0.0, $sponsor->total_contributions);
    }

    public function test_sponsor_uses_soft_deletes(): void
    {
        $sponsor = Sponsor::factory()->create();
        $sponsor->delete();

        $this->assertSoftDeleted($sponsor);
        $this->assertDatabaseHas('sponsors', ['id' => $sponsor->id]);
    }

    public function test_sponsor_casts_dates_correctly(): void
    {
        $sponsor = Sponsor::factory()->create([
            'partnership_start' => '2024-01-15',
            'partnership_end' => '2025-12-31',
        ]);

        $this->assertInstanceOf(\Carbon\Carbon::class, $sponsor->partnership_start);
        $this->assertInstanceOf(\Carbon\Carbon::class, $sponsor->partnership_end);
        $this->assertEquals('2024-01-15', $sponsor->partnership_start->format('Y-m-d'));
    }
}