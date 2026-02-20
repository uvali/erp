<?php

namespace Tests\Feature;

use App\Models\TaskCategory;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TaskCategoriesTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_categories_page_renders_successfully(): void
    {
        $this->actingAs($this->user)
            ->get(route('tasks.categories'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Tasks/Categories')
                    ->has('categories')
            );
    }

    public function test_guests_cannot_access_categories(): void
    {
        $this->get(route('tasks.categories'))->assertRedirect(route('login'));
    }

    public function test_store_category_creates_category(): void
    {
        $this->actingAs($this->user)
            ->post(route('tasks.categories.store'), [
                'name' => 'Categorie Test',
                'color' => '#FF5733',
                'description' => 'Descriere test',
                'is_active' => true,
            ])
            ->assertRedirect(route('tasks.categories'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('task_categories', [
            'name' => 'Categorie Test',
            'slug' => 'categorie-test',
            'color' => '#FF5733',
        ]);
    }

    public function test_store_category_generates_slug_automatically(): void
    {
        $this->actingAs($this->user)
            ->post(route('tasks.categories.store'), [
                'name' => 'Sarcini Urgente',
                'color' => '#EF4444',
                'is_active' => true,
            ])
            ->assertRedirect(route('tasks.categories'));

        $this->assertDatabaseHas('task_categories', [
            'name' => 'Sarcini Urgente',
            'slug' => 'sarcini-urgente',
        ]);
    }

    public function test_store_category_generates_unique_slug_on_collision(): void
    {
        TaskCategory::create([
            'name' => 'Existent',
            'slug' => 'administrativ',
            'is_active' => true,
        ]);

        $this->actingAs($this->user)
            ->post(route('tasks.categories.store'), [
                'name' => 'Administrativ',
                'is_active' => true,
            ])
            ->assertRedirect(route('tasks.categories'));

        $this->assertDatabaseHas('task_categories', [
            'name' => 'Administrativ',
            'slug' => 'administrativ-1',
        ]);
    }

    public function test_store_category_validates_required_fields(): void
    {
        $this->actingAs($this->user)
            ->post(route('tasks.categories.store'), [])
            ->assertSessionHasErrors(['name']);
    }

    public function test_update_category_modifies_category(): void
    {
        $category = TaskCategory::create([
            'name' => 'Vechi',
            'slug' => 'vechi',
            'color' => '#000000',
            'is_active' => true,
        ]);

        $this->actingAs($this->user)
            ->put(route('tasks.categories.update', $category), [
                'name' => 'Actualizat',
                'color' => '#FFFFFF',
                'is_active' => true,
            ])
            ->assertRedirect(route('tasks.categories'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('task_categories', [
            'id' => $category->id,
            'name' => 'Actualizat',
            'slug' => 'actualizat',
            'color' => '#FFFFFF',
        ]);
    }

    public function test_update_category_keeps_same_slug_when_name_unchanged(): void
    {
        $category = TaskCategory::create([
            'name' => 'Evenimente',
            'slug' => 'evenimente',
            'color' => '#F59E0B',
            'is_active' => true,
        ]);

        $this->actingAs($this->user)
            ->put(route('tasks.categories.update', $category), [
                'name' => 'Evenimente',
                'color' => '#FF0000',
                'is_active' => true,
            ])
            ->assertRedirect(route('tasks.categories'));

        $this->assertDatabaseHas('task_categories', [
            'id' => $category->id,
            'slug' => 'evenimente',
            'color' => '#FF0000',
        ]);
    }

    public function test_destroy_category_deletes_category(): void
    {
        $category = TaskCategory::create([
            'name' => 'De Sters',
            'slug' => 'de-sters',
            'is_active' => true,
        ]);

        $this->actingAs($this->user)
            ->delete(route('tasks.categories.destroy', $category))
            ->assertRedirect(route('tasks.categories'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('task_categories', ['id' => $category->id]);
    }

    public function test_destroy_category_with_tasks_fails(): void
    {
        $category = TaskCategory::create([
            'name' => 'Cu Sarcini',
            'slug' => 'cu-sarcini',
            'is_active' => true,
        ]);

        Task::create([
            'title' => 'Sarcina Test',
            'category_id' => $category->id,
            'priority' => 'medium',
            'status' => 'todo',
            'created_by' => $this->user->id,
        ]);

        $this->actingAs($this->user)
            ->delete(route('tasks.categories.destroy', $category))
            ->assertRedirect(route('tasks.categories'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('task_categories', ['id' => $category->id]);
    }
}