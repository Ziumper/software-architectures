<?php

namespace App\Shipping\Command;

/** Command handled by the Shipping module. */
final readonly class ShipOrder
{
    public function __construct(
        public string $orderId,
        public string $reservationId,
    ) {}
}
