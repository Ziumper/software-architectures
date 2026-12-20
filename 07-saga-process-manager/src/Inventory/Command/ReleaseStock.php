<?php

namespace App\Inventory\Command;

/** Command handled by the Inventory module. */
final readonly class ReleaseStock
{
    public function __construct(
        public string $orderId,
        public string $reservationId,
    ) {}
}
