<?php

namespace App\Sales\Domain\Exception;

use App\Sales\Domain\OrderId;
use App\Sales\Domain\OrderStatus;

final class OrderCannotBeCancelledException extends \DomainException
{
    public function __construct(OrderId $id, OrderStatus $status)
    {
        parent::__construct(sprintf('Order %s cannot be cancelled in status "%s".', $id->value, $status->value));
    }
}
