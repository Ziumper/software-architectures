<?php

namespace App\Sales\Command;

/** Command handled by the Sales module. */
final readonly class ConfirmOrder
{
    public function __construct(
        public string $orderId,
    ) {}
}
