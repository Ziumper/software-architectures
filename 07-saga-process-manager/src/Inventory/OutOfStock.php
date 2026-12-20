<?php

namespace App\Inventory;

/** @internal used only to roll back the reservation transaction */
final class OutOfStock extends \RuntimeException
{
    public function __construct(public readonly string $sku)
    {
        parent::__construct("Out of stock: {$sku}");
    }
}
