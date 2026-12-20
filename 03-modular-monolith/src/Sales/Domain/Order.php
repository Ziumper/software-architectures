<?php

namespace App\Sales\Domain;

use App\Sales\Domain\Exception\OrderCannotBePaidException;

/**
 * The Sales model is deliberately small here. If it grows, the module can switch
 * to a hexagonal architecture without touching other modules (see ../04-hexagonal-ddd).
 */
final class Order
{
    /** @param list<array{sku: string, quantity: int, unitPriceInCents: int}> $lines */
    public function __construct(
        public readonly string $id,
        public readonly string $customerId,
        public readonly string $currency,
        public readonly array $lines,
        private OrderStatus $status = OrderStatus::Placed,
    ) {}

    public function totalInCents(): int
    {
        return array_sum(array_map(
            fn (array $line): int => $line['quantity'] * $line['unitPriceInCents'],
            $this->lines,
        ));
    }

    public function markAsPaid(): void
    {
        if ($this->status !== OrderStatus::Placed) {
            throw new OrderCannotBePaidException($this->id, $this->status);
        }

        $this->status = OrderStatus::Paid;
    }

    public function status(): OrderStatus
    {
        return $this->status;
    }
}
