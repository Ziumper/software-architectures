<?php

namespace App\Sales\Application;

final readonly class PlaceOrder
{
    /** @param list<array{sku: string, quantity: int, unitPriceInCents: int}> $lines */
    public function __construct(
        public string $customerId,
        public string $currency,
        public array $lines,
    ) {}
}
