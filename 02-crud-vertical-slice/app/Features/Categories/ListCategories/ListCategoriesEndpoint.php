<?php

namespace App\Features\Categories\ListCategories;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * A read slice does not even need the model: a plain query returning exactly
 * the shape the client needs is enough.
 */
final class ListCategoriesEndpoint
{
    public function __invoke(Request $request): JsonResponse
    {
        $categories = DB::table('categories')
            ->select(['id', 'name', 'slug'])
            ->when($request->query('q'), fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))
            ->orderBy('name')
            ->paginate(20);

        return new JsonResponse($categories);
    }
}
