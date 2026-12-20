<?php

namespace App\Fulfillment;

enum ProcessState: string
{
    case AwaitingStock = 'awaiting_stock';
    case AwaitingPayment = 'awaiting_payment';
    case AwaitingShipment = 'awaiting_shipment';
    case Completed = 'completed';
    case Compensating = 'compensating';
    case Cancelled = 'cancelled';

    public function isFinished(): bool
    {
        return $this === self::Completed || $this === self::Cancelled;
    }
}
