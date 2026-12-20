<?php

namespace App\Sales\Infrastructure\Persistence;

use Illuminate\Database\Eloquent\Model;

/**
 * Eloquent (Active Record) lives only in the infrastructure.
 * It is a persistence model, not the domain model.
 */
final class OrderRecord extends Model
{
    protected $table = 'orders';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $guarded = [];

    protected $casts = ['lines' => 'array'];
}
