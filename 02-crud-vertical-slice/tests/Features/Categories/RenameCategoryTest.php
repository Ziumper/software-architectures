<?php

namespace Tests\Features\Categories;

use App\Features\Categories\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class RenameCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_renaming_keeps_the_slug(): void
    {
        $category = Category::query()->create(['name' => 'Tools', 'slug' => 'tools']);

        $this->patchJson("/api/categories/{$category->id}", ['name' => 'Garden Tools'])
            ->assertOk();

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'slug' => 'tools']);
    }
}
