<?php

namespace App\Orders;

use App\Orders\Console\RebuildReadModelCommand;
use App\Orders\Read\Projection\OrderSummaryProjector;
use App\Orders\Write\Domain\OrderRepository;
use App\Orders\Write\Infrastructure\DatabaseOrderRepository;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

final class OrdersServiceProvider extends ServiceProvider
{
    public array $singletons = [
        OrderRepository::class => DatabaseOrderRepository::class,
    ];

    public function boot(): void
    {
        foreach (OrderSummaryProjector::subscriptions() as $event => $method) {
            Event::listen($event, [OrderSummaryProjector::class, $method]);
        }

        if ($this->app->runningInConsole()) {
            $this->commands([RebuildReadModelCommand::class]);
        }
    }
}
