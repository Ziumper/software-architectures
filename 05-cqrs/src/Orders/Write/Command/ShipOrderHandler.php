<?php

namespace App\Orders\Write\Command;

use App\Orders\Write\Domain\OrderRepository;

final class ShipOrderHandler
{
    public function __construct(private readonly OrderRepository $orders) {}

    public function __invoke(ShipOrder $command): void
    {
        $order = $this->orders->get($command->orderId);
        $order->ship($command->trackingNumber);
        $this->orders->save($order);
    }
}
