<?php

namespace App\Sales\Domain\Exception;

final class EmptyOrderException extends \DomainException
{
    public function __construct()
    {
        parent::__construct('An order must have at least one line.');
    }
}
