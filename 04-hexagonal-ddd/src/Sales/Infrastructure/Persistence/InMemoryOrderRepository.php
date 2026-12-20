<?php

namespace App\Sales\Infrastructure\Persistence;

use App\Sales\Domain\Exception\OrderNotFoundException;
use App\Sales\Domain\Order;
use App\Sales\Domain\OrderId;
use App\Sales\Domain\OrderRepository;

/** A second adapter for the same port: used in tests, swapping it needs no domain change. */
final class InMemoryOrderRepository implements OrderRepository
{
    /** @var array<string, Order> */
    private array $orders = [];

    public function get(OrderId $id): Order
    {
        return $this->orders[$id->value] ?? throw new OrderNotFoundException($id);
    }

    public function save(Order $order): void
    {
        $this->orders[$order->id()->value] = $order;
    }
}
