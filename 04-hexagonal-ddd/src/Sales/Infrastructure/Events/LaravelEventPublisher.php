<?php

namespace App\Sales\Infrastructure\Events;

use App\Sales\Application\Port\EventPublisher;
use Illuminate\Contracts\Events\Dispatcher;

final class LaravelEventPublisher implements EventPublisher
{
    public function __construct(private readonly Dispatcher $dispatcher) {}

    public function publish(object ...$events): void
    {
        foreach ($events as $event) {
            $this->dispatcher->dispatch($event);
        }
    }
}
