<?php

namespace App\Sales\Infrastructure\Console;

use App\Sales\Application\PayForOrder;
use App\Sales\Application\PayForOrderHandler;
use Illuminate\Console\Command;

/**
 * A second driving adapter for the same use case. The handler does not care
 * whether the call came from HTTP or from the console.
 */
final class PayForOrderCommand extends Command
{
    protected $signature = 'orders:pay {orderId} {amountInCents} {currency} {--token=manual}';

    protected $description = 'Pay for an order (e.g. a payment confirmed by phone)';

    public function handle(PayForOrderHandler $handler): int
    {
        $handler(new PayForOrder(
            $this->argument('orderId'),
            (int) $this->argument('amountInCents'),
            $this->argument('currency'),
            $this->option('token'),
        ));

        $this->info('Order paid.');

        return self::SUCCESS;
    }
}
