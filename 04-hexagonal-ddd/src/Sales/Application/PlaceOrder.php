<?php

namespace App\Sales\Application;

/** Command: a plain data object, no behaviour. */
final readonly class PlaceOrder
{
    /** @param list<array{sku: string, quantity: int, unitPriceInCents: int}> $lines */
    public function __construct(
        public string $customerId,
        public string $currency,
        public array $lines,
    ) {}
}
