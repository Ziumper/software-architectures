<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The HTTP and Eloquent adapters, together with Laravel. */
final class PayForOrderApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_order_can_be_placed_and_paid_once(): void
    {
        $orderId = $this->postJson('/api/orders', [
            'customerId' => 'c-1',
            'currency' => 'PLN',
            'lines' => [['sku' => 'BOOK-1', 'quantity' => 2, 'unitPriceInCents' => 4_999]],
        ])->assertCreated()->json('orderId');

        $payment = ['amountInCents' => 9_998, 'currency' => 'PLN', 'paymentToken' => 'tok_1'];

        $this->postJson("/api/orders/{$orderId}/payment", $payment)->assertNoContent();
        $this->postJson("/api/orders/{$orderId}/payment", $payment)->assertConflict();
    }
}
