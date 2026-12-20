<?php

namespace Tests\Unit\Domain;

use App\Sales\Domain\Currency;
use App\Sales\Domain\Money;
use App\Sales\Domain\Order;
use App\Sales\Domain\OrderId;
use App\Sales\Domain\OrderLine;

/** Object Mother: readable test data builders. */
final class OrderMother
{
    public static function withTotal(int $amountInCents, Currency $currency): Order
    {
        return Order::place(OrderId::generate(), 'customer-1', [
            new OrderLine('SKU-1', 1, new Money($amountInCents, $currency)),
        ]);
    }
}
