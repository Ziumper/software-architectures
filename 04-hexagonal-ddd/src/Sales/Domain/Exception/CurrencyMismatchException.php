<?php

namespace App\Sales\Domain\Exception;

use App\Sales\Domain\Currency;

final class CurrencyMismatchException extends \DomainException
{
    public function __construct(Currency $expected, Currency $actual)
    {
        parent::__construct(sprintf('Expected %s, got %s.', $expected->value, $actual->value));
    }
}
