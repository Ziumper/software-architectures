<?php

namespace App\Orders\Application;

use App\EventSourcing\EventStore;
use App\EventSourcing\StoredEvent;
use App\Orders\Domain\Order;
use App\Orders\Domain\OrderRepository;
use App\Orders\Projection\ProjectionRunner;

/** Use cases. Each one: load (replay) → call the aggregate → append events → run projectors. */
final class OrderService
{
    public function __construct(
        private readonly OrderRepository $orders,
        private readonly EventStore $store,
        private readonly ProjectionRunner $projections,
    ) {}

    public function place(string $orderId, string $customerId): void
    {
        $this->commit(Order::place($orderId, $customerId));
    }

    public function addLine(string $orderId, string $sku, int $quantity, int $unitPriceInCents): void
    {
        $order = $this->orders->get($orderId);
        $order->addLine($sku, $quantity, $unitPriceInCents);
        $this->commit($order);
    }

    public function applyDiscount(string $orderId, string $code, int $percent): void
    {
        $order = $this->orders->get($orderId);
        $order->applyDiscount($code, $percent);
        $this->commit($order);
    }

    public function pay(string $orderId, int $amountInCents): void
    {
        $order = $this->orders->get($orderId);
        $order->pay($amountInCents);
        $this->commit($order);
    }

    private function commit(Order $order): void
    {
        $fromVersion = $order->version();
        $this->orders->save($order);

        // Feed the new events to the projectors (synchronously here; could be a queue).
        $new = array_slice($this->store->load(OrderRepository::stream($order->aggregateId())), $fromVersion);
        array_walk($new, fn (StoredEvent $e) => $this->projections->project($e));
    }
}
