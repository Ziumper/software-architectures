<?php

namespace App\Sales\Application;

use App\Sales\Application\Port\EventPublisher;
use App\Sales\Domain\Currency;
use App\Sales\Domain\Money;
use App\Sales\Domain\Order;
use App\Sales\Domain\OrderId;
use App\Sales\Domain\OrderLine;
use App\Sales\Domain\OrderRepository;

final class PlaceOrderHandler
{
    public function __construct(
        private readonly OrderRepository $orders,
        private readonly EventPublisher $events,
    ) {}

    public function __invoke(PlaceOrder $command): OrderId
    {
        $currency = Currency::from($command->currency);
        $lines = array_map(
            fn (array $l) => new OrderLine($l['sku'], $l['quantity'], new Money($l['unitPriceInCents'], $currency)),
            $command->lines,
        );

        $order = Order::place(OrderId::generate(), $command->customerId, $lines);
        $this->orders->save($order);
        $this->events->publish(...$order->releaseEvents());

        return $order->id();
    }
}
