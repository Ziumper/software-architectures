<?php

namespace App\Inventory;

use App\Inventory\Command\ReleaseStock;
use App\Inventory\Command\ReserveStock;
use App\Inventory\Event\StockReserved;
use App\Inventory\Event\StockUnavailable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** Simplified Inventory module: a local transaction per step, an event as the answer. */
final class InventoryHandlers
{
    public function reserve(ReserveStock $command): void
    {
        try {
            $reservationId = DB::transaction(function () use ($command): string {
                foreach ($command->items as $item) {
                    $updated = DB::table('inventory_stock')
                        ->where('sku', $item['sku'])
                        ->where('available', '>=', $item['quantity'])
                        ->decrement('available', $item['quantity']);

                    if ($updated === 0) {
                        throw new OutOfStock($item['sku']); // rolls back the items decremented so far
                    }
                }

                $reservationId = (string) Str::uuid();
                DB::table('inventory_reservations')->insert([
                    'id' => $reservationId,
                    'order_id' => $command->orderId,
                    'items' => json_encode($command->items),
                ]);

                return $reservationId;
            });
        } catch (OutOfStock $e) {
            event(new StockUnavailable($command->orderId, $e->sku));

            return;
        }

        event(new StockReserved($command->orderId, $reservationId));
    }

    /** Compensation: give the reserved items back. */
    public function release(ReleaseStock $command): void
    {
        DB::transaction(function () use ($command): void {
            $reservation = DB::table('inventory_reservations')->where('id', $command->reservationId)->first();
            if ($reservation === null) {
                return; // already released (idempotent)
            }

            foreach (json_decode($reservation->items, true) as $item) {
                DB::table('inventory_stock')->where('sku', $item['sku'])->increment('available', $item['quantity']);
            }
            DB::table('inventory_reservations')->where('id', $command->reservationId)->delete();
        });
    }
}
