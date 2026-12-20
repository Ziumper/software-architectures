<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * In a CRUD the most valuable tests go through HTTP and the database:
 * there is little logic to test in isolation.
 */
final class CategoryApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_category_with_a_generated_slug(): void
    {
        $this->postJson('/api/categories', ['name' => 'Garden Tools'])
            ->assertCreated()
            ->assertJsonPath('data.slug', 'garden-tools');

        $this->assertDatabaseHas('categories', ['slug' => 'garden-tools']);
    }

    public function test_it_rejects_a_missing_name(): void
    {
        $this->postJson('/api/categories', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_it_lists_categories_by_name(): void
    {
        Category::factory()->create(['name' => 'B', 'slug' => 'b']);
        Category::factory()->create(['name' => 'A', 'slug' => 'a']);

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'A');
    }
}
