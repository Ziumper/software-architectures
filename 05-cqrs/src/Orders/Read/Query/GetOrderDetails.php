<?php

namespace App\Orders\Read\Query;

final readonly class GetOrderDetails
{
    public function __construct(public string $orderId) {}
}
