<?php

namespace App\Orders\Read\Query;

final readonly class ListCustomerOrders
{
    public function __construct(
        public string $customerId,
        public ?string $status = null,
        public int $page = 1,
        public int $perPage = 20,
    ) {}
}
