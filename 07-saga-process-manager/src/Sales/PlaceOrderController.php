<?php

namespace App\Sales;

use App\Sales\Event\OrderPlaced;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class PlaceOrderController
{
    public function __invoke(Request $request): JsonResponse
    {
        $data = $request->validate([
            'amountInCents' => ['required', 'integer', 'min:1'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.sku' => ['required', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $orderId = (string) Str::uuid();
        DB::table('sales_orders')->insert(['id' => $orderId, 'status' => 'placed', 'amount_in_cents' => $data['amountInCents']]);

        // Sales only says what happened. The process manager takes it from here.
        event(new OrderPlaced($orderId, $data['amountInCents'], $data['items']));

        return new JsonResponse(['orderId' => $orderId], 202);
    }
}
