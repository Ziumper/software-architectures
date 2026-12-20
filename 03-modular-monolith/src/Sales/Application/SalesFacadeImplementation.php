<?php

namespace App\Sales\Application;

use App\Sales\Api\SalesFacade;
use App\Sales\Domain\OrderRepository;

/** @internal */
final class SalesFacadeImplementation implements SalesFacade
{
    public function __construct(private readonly OrderRepository $orders) {}

    public function orderStatus(string $orderId): ?string
    {
        return $this->orders->find($orderId)?->status()->value;
    }
}
