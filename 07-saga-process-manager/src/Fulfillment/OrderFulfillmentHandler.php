<?php

namespace App\Fulfillment;

use App\Sales\Event\OrderPlaced;
use App\Shared\CommandBus;
use Illuminate\Database\ConnectionInterface;

/**
 * Glue between Laravel and the process: loads the process, feeds it the event,
 * saves the new state and dispatches the returned commands, all in one transaction.
 * (In production: an outbox table, so commands are not lost if dispatch fails.)
 */
final class OrderFulfillmentHandler
{
    public function __construct(
        private readonly ProcessRepository $processes,
        private readonly CommandBus $commands,
        private readonly ConnectionInterface $db,
    ) {}

    public function onOrderPlaced(OrderPlaced $event): void
    {
        $this->db->transaction(function () use ($event): void {
            if ($this->processes->find($event->orderId) !== null) {
                return; // already started: duplicate event
            }

            [$process, $commands] = OrderFulfillmentProcess::start($event, new \DateTimeImmutable());
            $this->processes->save($process);
            $this->dispatchAll($commands);
        });
    }

    /** Handles every other event of the process (they all carry an orderId). */
    public function onStepEvent(object $event): void
    {
        $this->db->transaction(function () use ($event): void {
            $process = $this->processes->find($event->orderId);
            if ($process === null) {
                return;
            }

            $commands = $process->handle($event, new \DateTimeImmutable());
            $this->processes->save($process);
            $this->dispatchAll($commands);
        });
    }

    /** @param list<object> $commands */
    private function dispatchAll(array $commands): void
    {
        foreach ($commands as $command) {
            $this->commands->dispatch($command);
        }
    }
}
