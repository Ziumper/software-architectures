<?php

namespace App\Sales\Infrastructure\Persistence;

use Illuminate\Database\Eloquent\Model;

/**
 * Eloquent model used only inside Sales infrastructure.
 * Its table belongs to Sales; no other module may query it.
 */
final class OrderRecord extends Model
{
    protected $table = 'sales_orders';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    protected $casts = ['lines' => 'array'];
}
