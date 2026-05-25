<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

// #[Fillable(['image', 'title', 'description', 'price', 'stock'])]
class Product extends Model
{
    /**
     * fillable
     * @var array
     */

    protected $fillable = [
        'image',
        'title',
        'description',
        'price',
        'stock'
    ];
}
