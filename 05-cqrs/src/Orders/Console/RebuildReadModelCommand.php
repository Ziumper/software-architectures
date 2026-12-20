<?php

namespace App\Orders\Console;

use App\Orders\Read\Projection\OrderSummaryProjector;
use App\Orders\Write\Domain\Event\OrderPlaced;
use App\Orders\Write\Domain\Event\OrderShipped;
use Illuminate\Console\Command;
use Illuminate\Database\ConnectionInterface;

/**
 * The read model is disposable: it can always be rebuilt from the write side.
 * Handy after changing the screen's needs (new column, new view).
 */
final class RebuildReadModelCommand extends Command
{
    protected $signature = 'orders:rebuild-read-model';

    protected $description = 'Rebuild order_summaries from the orders table';

    public function handle(ConnectionInterface $db, OrderSummaryProjector $projector): int
    {
        $db->table('order_summaries')->truncate();

        $db->table('orders')->orderBy('created_at')->lazy()->each(function (object $row) use ($projector): void {
            $placedAt = new \DateTimeImmutable($row->created_at ?? 'now');
            $projector->onOrderPlaced(new OrderPlaced(
                $row->id, $row->customer_id, json_decode($row->lines, true, flags: JSON_THROW_ON_ERROR), $placedAt,
            ));

            if ($row->tracking_number !== null) {
                $projector->onOrderShipped(new OrderShipped($row->id, $row->tracking_number, $placedAt));
            }
        });

        $this->info('Read model rebuilt.');

        return self::SUCCESS;
    }
}
