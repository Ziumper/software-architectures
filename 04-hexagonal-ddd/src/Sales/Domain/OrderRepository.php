<?php

namespace App\Sales\Domain;

/** Port: defined by the domain, implemented in the infrastructure. */
interface OrderRepository
{
    public function get(OrderId $id): Order;

    public function save(Order $order): void;
}
