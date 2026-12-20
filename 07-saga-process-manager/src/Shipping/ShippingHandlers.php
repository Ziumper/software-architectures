<?php

namespace App\Shipping;

use App\Shipping\Command\ShipOrder;
use App\Shipping\Event\OrderShipped;
use Illuminate\Support\Str;

final class ShippingHandlers
{
    public function ship(ShipOrder $command): void
    {
        // A real module would call a courier API here and answer later via a webhook.
        event(new OrderShipped($command->orderId, 'PL'.Str::upper(Str::random(10))));
    }
}
