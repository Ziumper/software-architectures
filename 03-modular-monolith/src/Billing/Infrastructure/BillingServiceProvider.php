<?php

namespace App\Billing\Infrastructure;

use App\Billing\Api\BillingFacade;
use App\Billing\Application\BillingService;
use App\Billing\Application\IssueInvoiceWhenOrderPlaced;
use App\Billing\Domain\InvoiceRepository;
use App\Billing\Infrastructure\Http\PaymentWebhookController;
use App\Billing\Infrastructure\Persistence\EloquentInvoiceRepository;
use App\Sales\Api\Event\OrderPlaced;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

final class BillingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(InvoiceRepository::class, EloquentInvoiceRepository::class);
        $this->app->singleton(BillingService::class);
        $this->app->alias(BillingService::class, BillingFacade::class);
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/migrations');

        Route::prefix('api/billing')->middleware('api')->group(function (): void {
            Route::post('payments/webhook', PaymentWebhookController::class);
        });

        Event::listen(OrderPlaced::class, IssueInvoiceWhenOrderPlaced::class);
    }
}
