<?php

namespace App\Features\Categories;

use Illuminate\Database\Eloquent\Model;

/**
 * The only thing shared by the slices of this feature.
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 */
final class Category extends Model
{
    protected $fillable = ['name', 'slug'];
}
