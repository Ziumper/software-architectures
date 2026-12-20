<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The source of truth. Rows are only ever inserted.
        Schema::create('event_store', function (Blueprint $table): void {
            $table->id();
            $table->string('stream_id');
            $table->unsignedInteger('version');
            $table->string('event_type');
            $table->json('payload');
            $table->dateTime('recorded_at', precision: 6);
            $table->unique(['stream_id', 'version']); // optimistic concurrency
        });

        // Read models: disposable, rebuilt by `php artisan orders:replay`.
        Schema::create('order_history', function (Blueprint $table): void {
            $table->id();
            $table->string('order_id')->index();
            $table->unsignedInteger('version');
            $table->string('description');
            $table->dateTime('happened_at', precision: 6);
        });
        Schema::create('order_totals', function (Blueprint $table): void {
            $table->string('order_id')->primary();
            $table->string('customer_id')->index();
            $table->unsignedBigInteger('subtotal_in_cents');
            $table->unsignedTinyInteger('discount_percent');
            $table->boolean('paid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_totals');
        Schema::dropIfExists('order_history');
        Schema::dropIfExists('event_store');
    }
};
