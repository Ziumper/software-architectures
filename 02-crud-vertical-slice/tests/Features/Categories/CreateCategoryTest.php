<?php

namespace Tests\Features\Categories;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class CreateCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_category(): void
    {
        $this->postJson('/api/categories', ['name' => 'Garden Tools'])
            ->assertCreated()
            ->assertJsonPath('slug', 'garden-tools');
    }
}
