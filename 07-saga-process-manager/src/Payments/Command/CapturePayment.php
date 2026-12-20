<?php

namespace App\Payments\Command;

/** Command handled by the Payments module. */
final readonly class CapturePayment
{
    public function __construct(
        public string $orderId,
        public int $amountInCents,
    ) {}
}
