<?php

namespace App\Orders\Bus;

use Illuminate\Contracts\Container\Container;

/** Queries never open a write transaction and never touch the aggregate. */
final class QueryBus
{
    public function __construct(private readonly Container $container) {}

    public function ask(object $query): mixed
    {
        return $this->container->make($query::class.'Handler')($query);
    }
}
