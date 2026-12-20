<?php

namespace App\Sales\Domain\Exception;

use App\Sales\Domain\OrderId;

final class OrderNotFoundException extends \DomainException
{
    public function __construct(OrderId $id)
    {
        parent::__construct(sprintf('Order %s not found.', $id->value));
    }
}
