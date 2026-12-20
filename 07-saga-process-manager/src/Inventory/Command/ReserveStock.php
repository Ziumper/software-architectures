<?php

namespace App\Inventory\Command;

/** Command handled by the Inventory module. */
final readonly class ReserveStock
{
    public function __construct(
        public string $orderId,
        /** @var list<array{sku: string, quantity: int}> */
        public array $items,
    ) {}
}
