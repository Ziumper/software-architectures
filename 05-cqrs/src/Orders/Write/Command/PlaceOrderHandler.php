<?php

namespace App\Orders\Write\Command;

use App\Orders\Write\Domain\Order;
use App\Orders\Write\Domain\OrderRepository;

final class PlaceOrderHandler
{
    public function __construct(private readonly OrderRepository $orders) {}

    public function __invoke(PlaceOrder $command): void
    {
        $this->orders->save(Order::place($command->orderId, $command->customerId, $command->lines));
    }
}
