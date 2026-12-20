<?php

namespace App\Sales\Application\Port;

use App\Sales\Domain\Money;
use App\Sales\Domain\OrderId;

/** Driven port: what the application needs from a payment provider. */
interface PaymentGateway
{
    /** @return string the provider's transaction id */
    public function charge(OrderId $orderId, Money $amount, string $paymentToken): string;
}
