<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\TaskTimeEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTimeEntryTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Task $task;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->task = Task::factory()->create(['created_by' => $this->user->id]);
    }

    // ── Autentificare ──────────────────────────────────────────

    public function test_guests_cannot_store_time_entry(): void
    {
        $this->post(route('tasks.time-entries.store', $this->task))
            ->assertRedirect(route('login'));
    }

    public function test_guests_cannot_delete_time_entry(): void
    {
        $entry = TaskTimeEntry::factory()->create(['task_id' => $this->task->id]);

        $this->delete(route('tasks.time-entries.destroy', [$this->task, $entry]))
            ->assertRedirect(route('login'));
    }

    // ── Store ──────────────────────────────────────────────────

    public function test_can_store_time_entry(): void
    {
        $this->actingAs($this->user)
            ->post(route('tasks.time-entries.store', $this->task), [
                'started_at' => '2025-06-01 09:00:00',
                'ended_at' => '2025-06-01 11:30:00',
                'description' => 'Lucrat la implementare',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('task_time_entries', [
            'task_id' => $this->task->id,
            'user_id' => $this->user->id,
            'description' => 'Lucrat la implementare',
        ]);
    }

    public function test_store_sets_user_id_to_authenticated_user(): void
    {
        $this->actingAs($this->user)
            ->post(route('tasks.time-entries.store', $this->task), [
                'started_at' => '2025-06-01 09:00:00',
                'ended_at' => '2025-06-01 10:00:00',
            ]);

        $this->assertDatabaseHas('task_time_entries', [
            'task_id' => $this->task->id,
            'user_id' => $this->user->id,
        ]);
    }

    public function test_duration_is_calculated_automatically(): void
    {
        $this->actingAs($this->user)
            ->post(route('tasks.time-entries.store', $this->task), [
                'started_at' => '2025-06-01 08:00:00',
                'ended_at' => '2025-06-01 10:30:00',
            ]);

        $this->assertDatabaseHas('task_time_entries', [
            'task_id' => $this->task->id,
            'duration_minutes' => 150,
        ]);
    }

    public function test_store_requires_started_at(): void
    {
        $this->actingAs($this->user)
            ->post(route('tasks.time-entries.store', $this->task), [
                'ended_at' => '2025-06-01 10:00:00',
            ])
            ->assertSessionHasErrors('started_at');
    }

    public function test_store_requires_ended_at(): void
    {
        $this->actingAs($this->user)
            ->post(route('tasks.time-entries.store', $this->task), [
                'started_at' => '2025-06-01 09:00:00',
            ])
            ->assertSessionHasErrors('ended_at');
    }

    public function test_ended_at_must_be_after_started_at(): void
    {
        $this->actingAs($this->user)
            ->post(route('tasks.time-entries.store', $this->task), [
                'started_at' => '2025-06-01 10:00:00',
                'ended_at' => '2025-06-01 09:00:00',
            ])
            ->assertSessionHasErrors('ended_at');
    }

    public function test_can_store_time_entry_without_description(): void
    {
        $this->actingAs($this->user)
            ->post(route('tasks.time-entries.store', $this->task), [
                'started_at' => '2025-06-01 09:00:00',
                'ended_at' => '2025-06-01 10:00:00',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('task_time_entries', [
            'task_id' => $this->task->id,
            'description' => null,
        ]);
    }

    // ── Destroy ────────────────────────────────────────────────

    public function test_can_delete_time_entry(): void
    {
        $entry = TaskTimeEntry::factory()->create(['task_id' => $this->task->id]);

        $this->actingAs($this->user)
            ->delete(route('tasks.time-entries.destroy', [$this->task, $entry]))
            ->assertRedirect();

        $this->assertDatabaseMissing('task_time_entries', ['id' => $entry->id]);
    }

    public function test_cannot_delete_time_entry_of_another_task(): void
    {
        $otherTask = Task::factory()->create(['created_by' => $this->user->id]);
        $entry = TaskTimeEntry::factory()->create(['task_id' => $otherTask->id]);

        $this->actingAs($this->user)
            ->delete(route('tasks.time-entries.destroy', [$this->task, $entry]))
            ->assertStatus(404);

        $this->assertDatabaseHas('task_time_entries', ['id' => $entry->id]);
    }
}