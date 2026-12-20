<?php

namespace App\Inventory\Event;

/** Event published by the Inventory module. */
final readonly class StockUnavailable
{
    public function __construct(
        public string $orderId,
        public string $sku,
    ) {}
}
