<?php

namespace App\Orders\Write\Domain;

enum OrderStatus: string
{
    case Placed = 'placed';
    case Shipped = 'shipped';
}
