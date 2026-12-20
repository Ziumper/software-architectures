<?php

namespace App\Orders\Bus;

use Illuminate\Contracts\Container\Container;

/**
 * Minimal command bus: PlaceOrder is handled by PlaceOrderHandler (same namespace, "Handler" suffix).
 * In a real project you might use a library (e.g. Symfony Messenger) or Laravel's Bus.
 */
final class CommandBus
{
    public function __construct(private readonly Container $container) {}

    public function dispatch(object $command): mixed
    {
        $handler = $this->container->make($command::class.'Handler');

        return $this->container->make('db')->transaction(fn () => $handler($command));
    }
}
