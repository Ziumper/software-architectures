<?php

namespace App\Sales;

use App\Sales\Command\CancelOrder;
use App\Sales\Command\ConfirmOrder;
use Illuminate\Support\Facades\DB;

final class SalesHandlers
{
    public function cancel(CancelOrder $command): void
    {
        DB::table('sales_orders')->where('id', $command->orderId)
            ->update(['status' => 'cancelled', 'cancel_reason' => $command->reason]);
    }

    public function confirm(ConfirmOrder $command): void
    {
        DB::table('sales_orders')->where('id', $command->orderId)->update(['status' => 'completed']);
    }
}
