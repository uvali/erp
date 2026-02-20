<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Leave;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LeavesPageTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_leaves_page_renders_successfully(): void
    {
        $this->actingAs($this->user)
            ->get(route('hr.leaves'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('HR/Leaves/Index')
                    ->has('leaves')
                    ->has('pendingLeaves')
            );
    }

    public function test_guests_cannot_access_leaves(): void
    {
        $this->get(route('hr.leaves'))->assertRedirect(route('login'));
    }

    public function test_leaves_page_shows_leaves_data(): void
    {
        $employee = Employee::factory()->create();
        Leave::create([
            'employee_id' => $employee->id,
            'type' => 'vacation',
            'start_date' => '2026-03-01',
            'end_date' => '2026-03-05',
            'days' => 5,
            'status' => 'pending',
        ]);

        $this->actingAs($this->user)
            ->get(route('hr.leaves'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->has('leaves.data', 1)
                    ->has('pendingLeaves', 1)
            );
    }

    public function test_store_leave_creates_leave(): void
    {
        $employee = Employee::factory()->create();

        $this->actingAs($this->user)
            ->post(route('hr.leaves.store'), [
                'employee_id' => $employee->id,
                'type' => 'vacation',
                'start_date' => '2026-03-01',
                'end_date' => '2026-03-05',
            ])
            ->assertRedirect(route('hr.leaves'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('leaves', [
            'employee_id' => $employee->id,
            'type' => 'vacation',
            'days' => 5,
            'status' => 'pending',
        ]);
    }

    public function test_store_leave_validates_required_fields(): void
    {
        $this->actingAs($this->user)
            ->post(route('hr.leaves.store'), [])
            ->assertSessionHasErrors(['employee_id', 'type', 'start_date', 'end_date']);
    }

    public function test_approve_leave_changes_status(): void
    {
        $employee = Employee::factory()->create();
        $leave = Leave::create([
            'employee_id' => $employee->id,
            'type' => 'vacation',
            'start_date' => '2026-03-01',
            'end_date' => '2026-03-05',
            'days' => 5,
            'status' => 'pending',
        ]);

        $this->actingAs($this->user)
            ->post(route('hr.leaves.approve', $leave))
            ->assertRedirect(route('hr.leaves'));

        $this->assertDatabaseHas('leaves', [
            'id' => $leave->id,
            'status' => 'approved',
        ]);
    }

    public function test_reject_leave_changes_status(): void
    {
        $employee = Employee::factory()->create();
        $leave = Leave::create([
            'employee_id' => $employee->id,
            'type' => 'sick',
            'start_date' => '2026-03-01',
            'end_date' => '2026-03-02',
            'days' => 2,
            'status' => 'pending',
        ]);

        $this->actingAs($this->user)
            ->post(route('hr.leaves.reject', $leave))
            ->assertRedirect(route('hr.leaves'));

        $this->assertDatabaseHas('leaves', [
            'id' => $leave->id,
            'status' => 'rejected',
        ]);
    }
}