<?php

namespace App\Orders;

use App\EventSourcing\DatabaseEventStore;
use App\EventSourcing\EventSerializer;
use App\EventSourcing\EventStore;
use App\Orders\Console\ReplayProjectionsCommand;
use App\Orders\Domain\Event\DiscountApplied;
use App\Orders\Domain\Event\OrderLineAdded;
use App\Orders\Domain\Event\OrderPaid;
use App\Orders\Domain\Event\OrderPlaced;
use App\Orders\Projection\OrderHistoryProjector;
use App\Orders\Projection\OrderTotalsProjector;
use App\Orders\Projection\ProjectionRunner;
use Illuminate\Support\ServiceProvider;

final class OrdersServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Stable names in the database, independent of PHP class names.
        $this->app->singleton(EventSerializer::class, fn () => new EventSerializer([
            'order.placed' => OrderPlaced::class,
            'order.line_added' => OrderLineAdded::class,
            'order.discount_applied' => DiscountApplied::class,
            'order.paid' => OrderPaid::class,
        ]));
        $this->app->singleton(EventStore::class, DatabaseEventStore::class);
        $this->app->singleton(ProjectionRunner::class, fn ($app) => new ProjectionRunner([
            $app->make(OrderHistoryProjector::class),
            $app->make(OrderTotalsProjector::class),
        ]));
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([ReplayProjectionsCommand::class]);
        }
    }
}
