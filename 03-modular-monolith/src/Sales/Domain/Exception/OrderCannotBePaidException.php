<?php

namespace App\Sales\Domain\Exception;

use App\Sales\Domain\OrderStatus;

final class OrderCannotBePaidException extends \DomainException
{
    public function __construct(string $orderId, OrderStatus $status)
    {
        parent::__construct(sprintf('Order %s cannot be paid in status "%s".', $orderId, $status->value));
    }
}
