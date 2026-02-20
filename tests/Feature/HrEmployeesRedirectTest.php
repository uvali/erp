<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HrEmployeesRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_employees_redirects_to_employees_index(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/hr/employees')
            ->assertRedirect(route('employees.index'));
    }

    public function test_hr_employees_requires_authentication(): void
    {
        $this->get('/hr/employees')
            ->assertRedirect(route('login'));
    }
}