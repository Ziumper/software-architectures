<?php

namespace App\Sales\Domain\Exception;

use App\Sales\Domain\OrderId;
use App\Sales\Domain\OrderStatus;

final class OrderCannotBePaidException extends \DomainException
{
    public function __construct(OrderId $id, OrderStatus $status)
    {
        parent::__construct(sprintf('Order %s cannot be paid in status "%s".', $id->value, $status->value));
    }
}
