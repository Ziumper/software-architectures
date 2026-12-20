<?php

namespace App\Orders\Console;

use App\EventSourcing\EventStore;
use App\Orders\Projection\ProjectionRunner;
use Illuminate\Console\Command;

/** Read models are disposable: drop them and replay the whole history. */
final class ReplayProjectionsCommand extends Command
{
    protected $signature = 'orders:replay';

    protected $description = 'Rebuild all read models from the event store';

    public function handle(EventStore $store, ProjectionRunner $runner): int
    {
        $count = $runner->replay($store->all());
        $this->info("Replayed {$count} events.");

        return self::SUCCESS;
    }
}
