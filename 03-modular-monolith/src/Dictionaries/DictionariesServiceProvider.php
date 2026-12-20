<?php

namespace App\Dictionaries;

use App\Dictionaries\Api\DictionariesFacade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

final class DictionariesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(DictionariesFacade::class, EloquentDictionariesFacade::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/migrations');

        Route::prefix('api/dictionaries')->middleware('api')->group(function (): void {
            Route::get('currencies', [CurrencyController::class, 'index']);
            Route::post('currencies', [CurrencyController::class, 'store']);
            Route::patch('currencies/{currency}', [CurrencyController::class, 'update']);
        });
    }
}
