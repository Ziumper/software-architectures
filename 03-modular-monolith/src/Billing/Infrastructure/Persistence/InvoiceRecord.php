<?php

namespace App\Billing\Infrastructure\Persistence;

use Illuminate\Database\Eloquent\Model;

final class InvoiceRecord extends Model
{
    protected $table = 'billing_invoices';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    protected $casts = ['paid_at' => 'immutable_datetime'];
}
