<?php

namespace App\Sales\Domain\Exception;

use App\Sales\Domain\Money;

final class InvalidPaymentAmountException extends \DomainException
{
    public function __construct(Money $paid, Money $expected)
    {
        parent::__construct(sprintf('Paid %s, expected %s.', $paid, $expected));
    }
}
