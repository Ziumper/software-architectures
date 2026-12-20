<?php

namespace App\Sales\Domain;

interface OrderRepository
{
    public function find(string $id): ?Order;

    public function save(Order $order): void;
}
