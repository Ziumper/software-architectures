<?php

namespace App\Inventory\Event;

/** Event published by the Inventory module. */
final readonly class StockReserved
{
    public function __construct(
        public string $orderId,
        public string $reservationId,
    ) {}
}
