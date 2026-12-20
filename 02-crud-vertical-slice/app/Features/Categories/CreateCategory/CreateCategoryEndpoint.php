<?php

namespace App\Features\Categories\CreateCategory;

use App\Features\Categories\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

/**
 * The whole "create a category" use case in one place:
 * input (request), logic (slug) and persistence (Eloquent).
 */
final class CreateCategoryEndpoint
{
    public function __invoke(CreateCategoryRequest $request): JsonResponse
    {
        $category = Category::query()->create([
            'name' => $request->validated('name'),
            'slug' => $request->validated('slug') ?? Str::slug($request->validated('name')),
        ]);

        return new JsonResponse(['id' => $category->id, 'slug' => $category->slug], 201);
    }
}
