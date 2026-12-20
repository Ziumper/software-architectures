<?php

namespace App\Sales\Infrastructure;

use App\Sales\Application\Port\EventPublisher;
use App\Sales\Application\Port\PaymentGateway;
use App\Sales\Application\Port\TransactionManager;
use App\Sales\Domain\OrderRepository;
use App\Sales\Infrastructure\Console\PayForOrderCommand;
use App\Sales\Infrastructure\Events\LaravelEventPublisher;
use App\Sales\Infrastructure\Http\PayForOrderController;
use App\Sales\Infrastructure\Http\PlaceOrderController;
use App\Sales\Infrastructure\Payment\FakePaymentGateway;
use App\Sales\Infrastructure\Persistence\DatabaseTransactionManager;
use App\Sales\Infrastructure\Persistence\EloquentOrderRepository;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/** The composition root: the only place that decides which adapter plugs into which port. */
final class SalesServiceProvider extends ServiceProvider
{
    public array $singletons = [
        OrderRepository::class => EloquentOrderRepository::class,
        PaymentGateway::class => FakePaymentGateway::class,
        EventPublisher::class => LaravelEventPublisher::class,
        TransactionManager::class => DatabaseTransactionManager::class,
    ];

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/migrations');

        Route::prefix('api')->middleware('api')->group(function (): void {
            Route::post('orders', PlaceOrderController::class);
            Route::post('orders/{orderId}/payment', PayForOrderController::class);
        });

        if ($this->app->runningInConsole()) {
            $this->commands([PayForOrderCommand::class]);
        }
    }
}
