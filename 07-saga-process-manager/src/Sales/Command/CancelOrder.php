<?php

namespace App\Sales\Command;

/** Command handled by the Sales module. */
final readonly class CancelOrder
{
    public function __construct(
        public string $orderId,
        public string $reason,
    ) {}
}
