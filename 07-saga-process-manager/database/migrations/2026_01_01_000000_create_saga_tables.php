<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_fulfillment_processes', function (Blueprint $table): void {
            $table->uuid('order_id')->primary();
            $table->string('state', 30)->index();
            $table->unsignedBigInteger('amount_in_cents');
            $table->uuid('reservation_id')->nullable();
            $table->uuid('payment_id')->nullable();
            $table->string('failure_reason')->nullable();
            $table->dateTime('last_step_at')->index();
        });

        Schema::create('sales_orders', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('status', 20);
            $table->unsignedBigInteger('amount_in_cents');
            $table->string('cancel_reason')->nullable();
        });
        Schema::create('inventory_stock', function (Blueprint $table): void {
            $table->string('sku')->primary();
            $table->unsignedInteger('available');
        });
        Schema::create('inventory_reservations', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('order_id')->index();
            $table->json('items');
        });
        Schema::create('payments', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->uuid('order_id')->index();
            $table->unsignedBigInteger('amount_in_cents');
            $table->string('status', 20);
        });
    }

    public function down(): void
    {
        foreach (['payments', 'inventory_reservations', 'inventory_stock', 'sales_orders', 'order_fulfillment_processes'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
