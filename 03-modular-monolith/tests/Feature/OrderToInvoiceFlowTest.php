<?php

namespace Tests\Feature;

use App\Billing\Application\BillingService;
use App\Dictionaries\Currency;
use App\Sales\Api\SalesFacade;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** End-to-end flow across three modules, communicating only via APIs and events. */
final class OrderToInvoiceFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_placing_an_order_issues_an_invoice_and_payment_marks_the_order_paid(): void
    {
        Currency::query()->create(['code' => 'PLN', 'name' => 'Polish zloty']);

        $orderId = $this->postJson('/api/sales/orders', [
            'customerId' => 'c-1',
            'currency' => 'PLN',
            'lines' => [['sku' => 'BOOK-1', 'quantity' => 2, 'unitPriceInCents' => 4_999]],
        ])->assertCreated()->json('orderId');

        $invoiceId = DB::table('billing_invoices')->where('order_id', $orderId)->value('id');
        self::assertNotNull($invoiceId, 'Billing should issue an invoice after OrderPlaced');

        app(BillingService::class)->registerPayment($invoiceId);

        self::assertSame('paid', app(SalesFacade::class)->orderStatus($orderId));
    }

    public function test_an_unsupported_currency_is_rejected_via_the_dictionaries_api(): void
    {
        $this->postJson('/api/sales/orders', [
            'customerId' => 'c-1',
            'currency' => 'XYZ',
            'lines' => [['sku' => 'BOOK-1', 'quantity' => 1, 'unitPriceInCents' => 100]],
        ])->assertUnprocessable();
    }
}
