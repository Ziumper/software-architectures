<?php

namespace App\Sales\Domain\Exception;

final class UnsupportedCurrencyException extends \DomainException
{
    public function __construct(string $currency)
    {
        parent::__construct(sprintf('Currency "%s" is not supported.', $currency));
    }
}
