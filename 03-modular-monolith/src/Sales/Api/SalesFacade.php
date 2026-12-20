<?php

namespace App\Sales\Api;

/** Public API of the Sales module. */
interface SalesFacade
{
    public function orderStatus(string $orderId): ?string;
}
