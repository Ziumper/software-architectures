<?php

namespace App\Orders\Domain;

use App\EventSourcing\EventStore;
use App\EventSourcing\StoredEvent;

/** Loads an order by replaying its stream and saves it by appending the new events. */
final class OrderRepository
{
    public function __construct(private readonly EventStore $store) {}

    public function get(string $orderId, ?\DateTimeImmutable $until = null): Order
    {
        $history = $this->store->load(self::stream($orderId), $until);
        if ($history === []) {
            throw new \DomainException("Order {$orderId} not found.");
        }

        return Order::reconstituteFrom(array_map(fn (StoredEvent $e) => $e->event, $history));
    }

    public function save(Order $order): void
    {
        $expectedVersion = $order->version();
        $this->store->append(self::stream($order->aggregateId()), $expectedVersion, $order->releaseEvents());
    }

    public static function stream(string $orderId): string
    {
        return "order-{$orderId}";
    }
}
