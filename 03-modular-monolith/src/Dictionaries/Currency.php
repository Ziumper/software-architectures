<?php

namespace App\Dictionaries;

use Illuminate\Database\Eloquent\Model;

/**
 * A simple CRUD module: the Eloquent model is the whole model.
 *
 * @property string $code
 * @property string $name
 * @property bool $active
 */
final class Currency extends Model
{
    protected $table = 'dictionaries_currencies';

    protected $primaryKey = 'code';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['code', 'name', 'active'];

    protected $casts = ['active' => 'bool'];
}
