<?php

namespace App\Features\Categories\DeleteCategory;

use App\Features\Categories\Category;
use Illuminate\Http\Response;

final class DeleteCategoryEndpoint
{
    public function __invoke(Category $category): Response
    {
        $category->delete();

        return response()->noContent();
    }
}
