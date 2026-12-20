<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->string('name');
        });

        // Write model: normalized for the aggregate.
        Schema::create('orders', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('customer_id');
            $table->json('lines');
            $table->string('status', 20);
            $table->string('tracking_number')->nullable();
            $table->timestamps();
        });

        // Read model: denormalized for the screens, rebuilt from events.
        Schema::create('order_summaries', function (Blueprint $table): void {
            $table->uuid('order_id')->primary();
            $table->string('customer_id')->index();
            $table->string('customer_name')->nullable();
            $table->unsignedInteger('items_count');
            $table->unsignedBigInteger('total_in_cents');
            $table->string('status', 20)->index();
            $table->string('status_label', 50);
            $table->string('tracking_number')->nullable();
            $table->dateTime('placed_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_summaries');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('customers');
    }
};
