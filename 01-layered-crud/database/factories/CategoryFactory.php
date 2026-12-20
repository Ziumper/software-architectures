<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Category> */
final class CategoryFactory extends Factory
{
    protected $model = Category::class;

    /** @return array<string, string> */
    public function definition(): array
    {
        $name = $this->faker->unique()->words(2, true);

        return ['name' => $name, 'slug' => Str::slug($name)];
    }
}
