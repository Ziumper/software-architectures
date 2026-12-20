<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Support\Collection;

/**
 * Data access layer. A thin wrapper around Eloquent: queries live in one place.
 * Optional in a CRUD this simple; kept here to make the layers visible.
 */
final class CategoryRepository
{
    /** @return Collection<int, Category> */
    public function allOrderedByName(): Collection
    {
        return Category::query()->orderBy('name')->get();
    }

    public function save(Category $category): void
    {
        $category->save();
    }

    public function delete(Category $category): void
    {
        $category->delete();
    }
}
