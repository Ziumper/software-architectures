<?php

namespace App\Shared;

use Illuminate\Contracts\Container\Container;

/** Maps a command class to [handler class, method] and resolves the handler from the container. */
final class ContainerCommandBus implements CommandBus
{
    /** @param array<class-string, array{class-string, string}> $handlers */
    public function __construct(
        private readonly Container $container,
        private readonly array $handlers,
    ) {}

    public function dispatch(object $command): void
    {
        [$class, $method] = $this->handlers[$command::class]
            ?? throw new \LogicException('No handler for '.$command::class);

        $this->container->make($class)->{$method}($command);
    }
}
