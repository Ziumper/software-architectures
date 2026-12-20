<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

final class CqrsFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_command_updates_the_read_model_through_events(): void
    {
        DB::table('customers')->insert(['id' => 'c-1', 'name' => 'Anna Nowak']);

        $orderId = $this->postJson('/api/orders', [
            'customerId' => 'c-1',
            'lines' => [
                ['sku' => 'BOOK-1', 'quantity' => 2, 'unitPriceInCents' => 4_999],
                ['sku' => 'PEN-1', 'quantity' => 1, 'unitPriceInCents' => 500],
            ],
        ])->assertAccepted()->json('orderId');

        $this->postJson("/api/orders/{$orderId}/ship", ['trackingNumber' => 'PL123'])->assertNoContent();

        $this->getJson('/api/customers/c-1/orders')
            ->assertOk()
            ->assertJsonPath('0.customerName', 'Anna Nowak')
            ->assertJsonPath('0.itemsCount', 3)
            ->assertJsonPath('0.total', '104,98 zł')
            ->assertJsonPath('0.statusLabel', 'Wysłane')
            ->assertJsonPath('0.trackingNumber', 'PL123');
    }
}
