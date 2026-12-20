<?php

namespace App\Orders\Write\Domain;

interface OrderRepository
{
    public function get(string $id): Order;

    public function save(Order $order): void;
}
