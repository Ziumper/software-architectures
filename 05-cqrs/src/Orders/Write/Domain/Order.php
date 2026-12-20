<?php

namespace App\Orders\Write\Domain;

use App\Orders\Write\Domain\Event\OrderPlaced;
use App\Orders\Write\Domain\Event\OrderShipped;

/**
 * Write model: optimized for enforcing rules, not for displaying data.
 * It has no getters for screens; the read side does not use it at all.
 */
final class Order
{
    /** @var list<object> */
    private array $events = [];

    /** @param list<array{sku: string, quantity: int, unitPriceInCents: int}> $lines */
    private function __construct(
        private readonly string $id,
        private readonly string $customerId,
        private readonly array $lines,
        private OrderStatus $status,
        private ?string $trackingNumber = null,
    ) {}

    /** @param list<array{sku: string, quantity: int, unitPriceInCents: int}> $lines */
    public static function place(string $id, string $customerId, array $lines): self
    {
        if ($lines === []) {
            throw new \DomainException('An order needs at least one line.');
        }

        $order = new self($id, $customerId, $lines, OrderStatus::Placed);
        $order->events[] = new OrderPlaced($id, $customerId, $lines, new \DateTimeImmutable());

        return $order;
    }

    /** @param list<array{sku: string, quantity: int, unitPriceInCents: int}> $lines */
    public static function reconstitute(string $id, string $customerId, array $lines, OrderStatus $status, ?string $trackingNumber): self
    {
        return new self($id, $customerId, $lines, $status, $trackingNumber);
    }

    public function ship(string $trackingNumber): void
    {
        if ($this->status !== OrderStatus::Placed) {
            throw new \DomainException("Order {$this->id} has already been shipped.");
        }

        $this->status = OrderStatus::Shipped;
        $this->trackingNumber = $trackingNumber;
        $this->events[] = new OrderShipped($this->id, $trackingNumber, new \DateTimeImmutable());
    }

    /** @return array{id: string, customer_id: string, lines: list<array<string, mixed>>, status: string, tracking_number: ?string} */
    public function toPersistence(): array
    {
        return [
            'id' => $this->id,
            'customer_id' => $this->customerId,
            'lines' => $this->lines,
            'status' => $this->status->value,
            'tracking_number' => $this->trackingNumber,
        ];
    }

    /** @return list<object> */
    public function releaseEvents(): array
    {
        [$events, $this->events] = [$this->events, []];

        return $events;
    }
}
