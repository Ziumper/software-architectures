<?php

namespace App\Fulfillment;

use App\Fulfillment\Console\ExpireStaleProcessesCommand;
use App\Inventory\Command\ReleaseStock;
use App\Inventory\Command\ReserveStock;
use App\Inventory\Event\StockReserved;
use App\Inventory\Event\StockUnavailable;
use App\Inventory\InventoryHandlers;
use App\Payments\Command\CapturePayment;
use App\Payments\Command\RefundPayment;
use App\Payments\Event\PaymentCaptured;
use App\Payments\Event\PaymentFailed;
use App\Payments\PaymentHandlers;
use App\Sales\Command\CancelOrder;
use App\Sales\Command\ConfirmOrder;
use App\Sales\Event\OrderPlaced;
use App\Sales\SalesHandlers;
use App\Shipping\Command\ShipOrder;
use App\Shipping\Event\OrderShipped;
use App\Shared\CommandBus;
use App\Shared\ContainerCommandBus;
use App\Shipping\ShippingHandlers;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

final class FulfillmentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Commands -> the modules that execute them
        $this->app->singleton(CommandBus::class, fn ($app) => new ContainerCommandBus($app, [
            ReserveStock::class => [InventoryHandlers::class, 'reserve'],
            ReleaseStock::class => [InventoryHandlers::class, 'release'],
            CapturePayment::class => [PaymentHandlers::class, 'capture'],
            RefundPayment::class => [PaymentHandlers::class, 'refund'],
            ShipOrder::class => [ShippingHandlers::class, 'ship'],
            CancelOrder::class => [SalesHandlers::class, 'cancel'],
            ConfirmOrder::class => [SalesHandlers::class, 'confirm'],
        ]));
    }

    public function boot(): void
    {
        // Events -> process manager
        Event::listen(OrderPlaced::class, [OrderFulfillmentHandler::class, 'onOrderPlaced']);
        foreach ([StockReserved::class, StockUnavailable::class, PaymentCaptured::class, PaymentFailed::class, OrderShipped::class] as $event) {
            Event::listen($event, [OrderFulfillmentHandler::class, 'onStepEvent']);
        }

        if ($this->app->runningInConsole()) {
            $this->commands([ExpireStaleProcessesCommand::class]);
        }
    }
}
