<?php

namespace App\Features\Categories\RenameCategory;

use App\Features\Categories\Category;
use Illuminate\Http\JsonResponse;

/**
 * Named after the use case ("rename"), not after the HTTP verb ("update").
 * The slug intentionally stays the same so existing links keep working.
 */
final class RenameCategoryEndpoint
{
    public function __invoke(RenameCategoryRequest $request, Category $category): JsonResponse
    {
        $category->update(['name' => $request->validated('name')]);

        return new JsonResponse(['id' => $category->id, 'name' => $category->name]);
    }
}
