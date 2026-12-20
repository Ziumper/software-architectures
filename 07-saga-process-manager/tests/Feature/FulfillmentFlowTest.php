<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class FulfillmentFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        DB::table('inventory_stock')->insert(['sku' => 'BOOK-1', 'available' => 5]);
    }

    public function test_an_order_goes_through_all_steps(): void
    {
        $orderId = $this->postJson('/api/orders', [
            'amountInCents' => 5_000,
            'items' => [['sku' => 'BOOK-1', 'quantity' => 2]],
        ])->json('orderId');

        $this->getJson("/api/orders/{$orderId}/fulfillment")->assertJsonPath('state', 'completed');
        $this->assertDatabaseHas('sales_orders', ['id' => $orderId, 'status' => 'completed']);
        $this->assertDatabaseHas('inventory_stock', ['sku' => 'BOOK-1', 'available' => 3]);
    }

    public function test_a_declined_payment_gives_the_stock_back(): void
    {
        $orderId = $this->postJson('/api/orders', [
            'amountInCents' => 200_000,
            'items' => [['sku' => 'BOOK-1', 'quantity' => 2]],
        ])->json('orderId');

        $this->getJson("/api/orders/{$orderId}/fulfillment")->assertJsonPath('state', 'cancelled');
        $this->assertDatabaseHas('sales_orders', ['id' => $orderId, 'status' => 'cancelled']);
        $this->assertDatabaseHas('inventory_stock', ['sku' => 'BOOK-1', 'available' => 5]);
    }
}
