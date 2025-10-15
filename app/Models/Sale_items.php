<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale_items extends Model
{
    
    protected $fillable = [
        'sales_id',
        'product_id',
        'qty',
        'unit_price',
        'subtotal',
    ];

    public function sales(): BelongsTo
    {
        return $this->belongsTo(Sales::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Products::class);
    }

}
