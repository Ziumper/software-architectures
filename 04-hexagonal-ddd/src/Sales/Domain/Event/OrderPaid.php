<?php

namespace App\Sales\Domain\Event;

use App\Sales\Domain\Money;
use App\Sales\Domain\OrderId;

/** Domain event: something important happened in the domain. */
final readonly class OrderPaid
{
    public function __construct(
        public OrderId $orderId,
        public Money $amount,
    ) {}
}
