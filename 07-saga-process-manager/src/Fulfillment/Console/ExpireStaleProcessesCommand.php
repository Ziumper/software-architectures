<?php

namespace App\Fulfillment\Console;

use App\Fulfillment\ProcessRepository;
use Illuminate\Console\Command;
use App\Shared\CommandBus;

/** Scheduled every minute (bootstrap/app.php): processes stuck on a step get compensated. */
final class ExpireStaleProcessesCommand extends Command
{
    protected $signature = 'fulfillment:expire-stale {--minutes=30}';

    protected $description = 'Compensate fulfillment processes that waited too long for a step';

    public function handle(ProcessRepository $processes, CommandBus $commands): int
    {
        $now = new \DateTimeImmutable();
        $limit = new \DateInterval('PT'.(int) $this->option('minutes').'M');

        foreach ($processes->unfinishedStepsOlderThan($now->sub($limit)) as $process) {
            $toDispatch = $process->timeOut($now, $limit);
            $processes->save($process);
            foreach ($toDispatch as $command) {
                $commands->dispatch($command);
            }
            $this->warn("Process {$process->orderId} timed out and was compensated.");
        }

        return self::SUCCESS;
    }
}
