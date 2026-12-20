<?php

namespace App\Orders\Write\Command;

final readonly class PlaceOrder
{
    /** @param list<array{sku: string, quantity: int, unitPriceInCents: int}> $lines */
    public function __construct(
        public string $orderId,
        public string $customerId,
        public array $lines,
    ) {}
}
