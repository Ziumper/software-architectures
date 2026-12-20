<?php

namespace App\Sales\Infrastructure;

use App\Billing\Api\Event\InvoicePaid;
use App\Sales\Api\SalesFacade;
use App\Sales\Application\MarkOrderPaidWhenInvoicePaid;
use App\Sales\Application\SalesFacadeImplementation;
use App\Sales\Domain\OrderRepository;
use App\Sales\Infrastructure\Http\PlaceOrderController;
use App\Sales\Infrastructure\Persistence\EloquentOrderRepository;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/** Wires the Sales module into Laravel: bindings, routes, migrations and listeners. */
final class SalesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(OrderRepository::class, EloquentOrderRepository::class);
        $this->app->singleton(SalesFacade::class, SalesFacadeImplementation::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/migrations');

        Route::prefix('api/sales')->middleware('api')->group(function (): void {
            Route::post('orders', PlaceOrderController::class);
        });

        Event::listen(InvoicePaid::class, MarkOrderPaidWhenInvoicePaid::class);
    }
}
