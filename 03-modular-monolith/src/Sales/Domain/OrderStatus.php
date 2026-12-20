<?php

namespace App\Sales\Domain;

enum OrderStatus: string
{
    case Placed = 'placed';
    case Paid = 'paid';
    case Cancelled = 'cancelled';
}
