<?php

namespace Tests\Feature;

use App\Models\ResourceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ResourceCategoriesTest extends TestCase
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
            ->get(route('resources.categories'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) =>
                $page->component('Resources/Categories')
                    ->has('categories')
            );
    }

    public function test_guests_cannot_access_categories(): void
    {
        $this->get(route('resources.categories'))->assertRedirect(route('login'));
    }

    public function test_store_category_creates_category(): void
    {
        $this->actingAs($this->user)
            ->post(route('resources.categories.store'), [
                'name' => 'Instrumente Test',
                'description' => 'Categorie de test',
                'is_active' => true,
            ])
            ->assertRedirect(route('resources.categories'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('resource_categories', [
            'name' => 'Instrumente Test',
            'slug' => 'instrumente-test',
        ]);
    }

    public function test_store_category_generates_slug_automatically(): void
    {
        $this->actingAs($this->user)
            ->post(route('resources.categories.store'), [
                'name' => 'Echipamente Audio-Video',
                'is_active' => true,
            ])
            ->assertRedirect(route('resources.categories'));

        $this->assertDatabaseHas('resource_categories', [
            'name' => 'Echipamente Audio-Video',
            'slug' => 'echipamente-audio-video',
        ]);
    }

    public function test_store_category_generates_unique_slug_on_collision(): void
    {
        ResourceCategory::create([
            'name' => 'Existent',
            'slug' => 'instrumente',
            'is_active' => true,
        ]);

        $this->actingAs($this->user)
            ->post(route('resources.categories.store'), [
                'name' => 'Instrumente',
                'is_active' => true,
            ])
            ->assertRedirect(route('resources.categories'));

        $this->assertDatabaseHas('resource_categories', [
            'name' => 'Instrumente',
            'slug' => 'instrumente-1',
        ]);
    }

    public function test_store_category_validates_required_fields(): void
    {
        $this->actingAs($this->user)
            ->post(route('resources.categories.store'), [])
            ->assertSessionHasErrors(['name']);
    }

    public function test_update_category_modifies_category(): void
    {
        $category = ResourceCategory::create([
            'name' => 'Vechi',
            'slug' => 'vechi',
            'is_active' => true,
        ]);

        $this->actingAs($this->user)
            ->put(route('resources.categories.update', $category), [
                'name' => 'Actualizat',
                'is_active' => true,
            ])
            ->assertRedirect(route('resources.categories'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('resource_categories', [
            'id' => $category->id,
            'name' => 'Actualizat',
            'slug' => 'actualizat',
        ]);
    }

    public function test_update_category_keeps_same_slug_when_name_unchanged(): void
    {
        $category = ResourceCategory::create([
            'name' => 'Mobilier',
            'slug' => 'mobilier',
            'is_active' => true,
        ]);

        $this->actingAs($this->user)
            ->put(route('resources.categories.update', $category), [
                'name' => 'Mobilier',
                'description' => 'Descriere noua',
                'is_active' => true,
            ])
            ->assertRedirect(route('resources.categories'));

        $this->assertDatabaseHas('resource_categories', [
            'id' => $category->id,
            'slug' => 'mobilier',
        ]);
    }

    public function test_destroy_category_deletes_category(): void
    {
        $category = ResourceCategory::create([
            'name' => 'De Sters',
            'slug' => 'de-sters',
            'is_active' => true,
        ]);

        $this->actingAs($this->user)
            ->delete(route('resources.categories.destroy', $category))
            ->assertRedirect(route('resources.categories'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('resource_categories', ['id' => $category->id]);
    }

    public function test_destroy_category_with_resources_fails(): void
    {
        $category = ResourceCategory::create([
            'name' => 'Cu Resurse',
            'slug' => 'cu-resurse',
            'is_active' => true,
        ]);

        // Create a resource linked to the category
        \App\Models\Resource::create([
            'name' => 'Pian Test',
            'category_id' => $category->id,
            'quantity' => 1,
            'unit' => 'buc',
            'currency' => 'RON',
            'condition' => 'good',
            'status' => 'available',
        ]);

        $this->actingAs($this->user)
            ->delete(route('resources.categories.destroy', $category))
            ->assertRedirect(route('resources.categories'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('resource_categories', ['id' => $category->id]);
    }
}