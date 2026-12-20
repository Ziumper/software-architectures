<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\CategoryRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Business logic layer. In a CRUD it stays thin: there is nothing to "protect" here.
 * If this class starts collecting rules (states, exceptions to rules, many ifs),
 * it is a signal to move the area to a richer model.
 */
final class CategoryService
{
    public function __construct(
        private readonly CategoryRepository $categories,
    ) {}

    /** @return Collection<int, Category> */
    public function list(): Collection
    {
        return $this->categories->allOrderedByName();
    }

    public function create(string $name, ?string $slug = null): Category
    {
        $category = new Category([
            'name' => $name,
            'slug' => $slug ?? Str::slug($name),
        ]);

        $this->categories->save($category);

        return $category;
    }

    /** @param array{name?: string, slug?: string} $data */
    public function update(Category $category, array $data): Category
    {
        $category->fill($data);
        $this->categories->save($category);

        return $category;
    }

    public function delete(Category $category): void
    {
        $this->categories->delete($category);
    }
}
