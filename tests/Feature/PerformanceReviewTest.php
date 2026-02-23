<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\PerformanceReview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PerformanceReviewTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Employee $employee;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->employee = Employee::factory()->create();
    }

    // ── Autentificare ──────────────────────────────────────────

    public function test_guests_cannot_store_review(): void
    {
        $this->post(route('employees.reviews.store', $this->employee))
            ->assertRedirect(route('login'));
    }

    public function test_guests_cannot_update_review(): void
    {
        $review = PerformanceReview::factory()->create(['employee_id' => $this->employee->id]);

        $this->put(route('employees.reviews.update', [$this->employee, $review]))
            ->assertRedirect(route('login'));
    }

    public function test_guests_cannot_delete_review(): void
    {
        $review = PerformanceReview::factory()->create(['employee_id' => $this->employee->id]);

        $this->delete(route('employees.reviews.destroy', [$this->employee, $review]))
            ->assertRedirect(route('login'));
    }

    // ── Store ──────────────────────────────────────────────────

    public function test_can_store_review_with_all_fields(): void
    {
        $this->actingAs($this->user)
            ->post(route('employees.reviews.store', $this->employee), [
                'period' => 'Q1 2025',
                'review_date' => '2025-03-31',
                'rating' => 4,
                'strengths' => 'Foarte bun la comunicare',
                'areas_for_improvement' => 'Gestionarea timpului',
                'goals' => 'Certificare profesională',
                'comments' => 'Angajat valoros',
                'status' => 'draft',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('performance_reviews', [
            'employee_id' => $this->employee->id,
            'reviewer_id' => $this->user->id,
            'period' => 'Q1 2025',
            'rating' => 4,
            'status' => 'draft',
        ]);
    }

    public function test_can_store_review_with_minimal_fields(): void
    {
        $this->actingAs($this->user)
            ->post(route('employees.reviews.store', $this->employee), [
                'period' => 'An 2025',
                'review_date' => '2025-12-31',
                'status' => 'acknowledged',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('performance_reviews', [
            'employee_id' => $this->employee->id,
            'period' => 'An 2025',
            'status' => 'acknowledged',
        ]);
    }

    public function test_store_reviewer_id_is_set_to_authenticated_user(): void
    {
        $this->actingAs($this->user)
            ->post(route('employees.reviews.store', $this->employee), [
                'period' => 'Q2 2025',
                'review_date' => '2025-06-30',
                'status' => 'draft',
            ]);

        $this->assertDatabaseHas('performance_reviews', [
            'employee_id' => $this->employee->id,
            'reviewer_id' => $this->user->id,
        ]);
    }

    public function test_store_requires_period(): void
    {
        $this->actingAs($this->user)
            ->post(route('employees.reviews.store', $this->employee), [
                'review_date' => '2025-06-30',
                'status' => 'draft',
            ])
            ->assertSessionHasErrors('period');
    }

    public function test_store_requires_review_date(): void
    {
        $this->actingAs($this->user)
            ->post(route('employees.reviews.store', $this->employee), [
                'period' => 'Q2 2025',
                'status' => 'draft',
            ])
            ->assertSessionHasErrors('review_date');
    }

    public function test_store_requires_valid_status(): void
    {
        $this->actingAs($this->user)
            ->post(route('employees.reviews.store', $this->employee), [
                'period' => 'Q2 2025',
                'review_date' => '2025-06-30',
                'status' => 'submitted',
            ])
            ->assertSessionHasErrors('status');
    }

    public function test_store_requires_rating_between_1_and_5(): void
    {
        $this->actingAs($this->user)
            ->post(route('employees.reviews.store', $this->employee), [
                'period' => 'Q2 2025',
                'review_date' => '2025-06-30',
                'status' => 'draft',
                'rating' => 6,
            ])
            ->assertSessionHasErrors('rating');
    }

    // ── Update ─────────────────────────────────────────────────

    public function test_can_update_review(): void
    {
        $review = PerformanceReview::factory()->create([
            'employee_id' => $this->employee->id,
            'status' => 'draft',
        ]);

        $this->actingAs($this->user)
            ->put(route('employees.reviews.update', [$this->employee, $review]), [
                'period' => 'Q3 2025',
                'review_date' => '2025-09-30',
                'rating' => 5,
                'strengths' => 'Excelent',
                'areas_for_improvement' => null,
                'goals' => null,
                'comments' => null,
                'status' => 'acknowledged',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('performance_reviews', [
            'id' => $review->id,
            'period' => 'Q3 2025',
            'rating' => 5,
            'status' => 'acknowledged',
        ]);
    }

    public function test_update_requires_valid_status(): void
    {
        $review = PerformanceReview::factory()->create(['employee_id' => $this->employee->id]);

        $this->actingAs($this->user)
            ->put(route('employees.reviews.update', [$this->employee, $review]), [
                'period' => 'Q3 2025',
                'review_date' => '2025-09-30',
                'status' => 'invalid_status',
            ])
            ->assertSessionHasErrors('status');
    }

    // ── Destroy ────────────────────────────────────────────────

    public function test_can_delete_review(): void
    {
        $review = PerformanceReview::factory()->create(['employee_id' => $this->employee->id]);

        $this->actingAs($this->user)
            ->delete(route('employees.reviews.destroy', [$this->employee, $review]))
            ->assertRedirect();

        $this->assertDatabaseMissing('performance_reviews', ['id' => $review->id]);
    }

    public function test_cannot_delete_review_of_another_employee(): void
    {
        $otherEmployee = Employee::factory()->create();
        $review = PerformanceReview::factory()->create(['employee_id' => $otherEmployee->id]);

        $this->actingAs($this->user)
            ->delete(route('employees.reviews.destroy', [$this->employee, $review]))
            ->assertStatus(404);

        $this->assertDatabaseHas('performance_reviews', ['id' => $review->id]);
    }
}