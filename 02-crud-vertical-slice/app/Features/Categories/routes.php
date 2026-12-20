<?php

use App\Features\Categories\CreateCategory\CreateCategoryEndpoint;
use App\Features\Categories\DeleteCategory\DeleteCategoryEndpoint;
use App\Features\Categories\ListCategories\ListCategoriesEndpoint;
use App\Features\Categories\RenameCategory\RenameCategoryEndpoint;
use Illuminate\Support\Facades\Route;

Route::prefix('categories')->group(function (): void {
    Route::get('/', ListCategoriesEndpoint::class);
    Route::post('/', CreateCategoryEndpoint::class);
    Route::patch('{category}', RenameCategoryEndpoint::class);
    Route::delete('{category}', DeleteCategoryEndpoint::class);
});
