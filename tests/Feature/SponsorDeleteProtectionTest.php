<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Contribution;
use App\Models\ContributionType;
use App\Models\PaymentMethod;
use App\Models\Sponsor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SponsorDeleteProtectionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_cannot_delete_sponsor_with_active_contracts(): void
    {
        $sponsor = Sponsor::factory()->create();
        Contract::factory()->create([
            'sponsor_id' => $sponsor->id,
            'status' => 'active',
        ]);

        $this->actingAs($this->user)
            ->delete(route('sponsors.destroy', $sponsor))
            ->assertRedirect(route('sponsors.show', $sponsor))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('sponsors', ['id' => $sponsor->id, 'deleted_at' => null]);
    }

    public function test_cannot_delete_sponsor_with_draft_contracts(): void
    {
        $sponsor = Sponsor::factory()->create();
        Contract::factory()->draft()->create([
            'sponsor_id' => $sponsor->id,
        ]);

        $this->actingAs($this->user)
            ->delete(route('sponsors.destroy', $sponsor))
            ->assertRedirect(route('sponsors.show', $sponsor))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('sponsors', ['id' => $sponsor->id, 'deleted_at' => null]);
    }

    public function test_cannot_delete_sponsor_with_pending_contributions(): void
    {
        $sponsor = Sponsor::factory()->create();
        Contribution::factory()->create([
            'sponsor_id' => $sponsor->id,
            'status' => 'pending',
        ]);

        $this->actingAs($this->user)
            ->delete(route('sponsors.destroy', $sponsor))
            ->assertRedirect(route('sponsors.show', $sponsor))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('sponsors', ['id' => $sponsor->id, 'deleted_at' => null]);
    }

    public function test_can_delete_sponsor_with_only_completed_contracts(): void
    {
        $sponsor = Sponsor::factory()->create();
        Contract::factory()->completed()->create([
            'sponsor_id' => $sponsor->id,
        ]);

        $this->actingAs($this->user)
            ->delete(route('sponsors.destroy', $sponsor))
            ->assertRedirect(route('sponsors.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted($sponsor);
    }

    public function test_can_delete_sponsor_with_only_received_contributions(): void
    {
        $sponsor = Sponsor::factory()->create();
        Contribution::factory()->received()->create([
            'sponsor_id' => $sponsor->id,
        ]);

        $this->actingAs($this->user)
            ->delete(route('sponsors.destroy', $sponsor))
            ->assertRedirect(route('sponsors.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted($sponsor);
    }

    public function test_can_delete_sponsor_without_contracts_or_contributions(): void
    {
        $sponsor = Sponsor::factory()->create();

        $this->actingAs($this->user)
            ->delete(route('sponsors.destroy', $sponsor))
            ->assertRedirect(route('sponsors.index'))
            ->assertSessionHas('success');

        $this->assertSoftDeleted($sponsor);
    }
}