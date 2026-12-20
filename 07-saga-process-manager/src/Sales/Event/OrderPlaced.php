<?php

namespace App\Sales\Event;

/** Event published by the Sales module. */
final readonly class OrderPlaced
{
    public function __construct(
        public string $orderId,
        public int $amountInCents,
        /** @var list<array{sku: string, quantity: int}> */
        public array $items,
    ) {}
}
