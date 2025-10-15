<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payments extends Model
{
    
    protected $fillable = [
        'sales_id',
        'amount',
        'method',
        'paid_at',
    ];

    public function sales(): BelongsTo
    {
        return $this->belongsTo(Sales::class);
    }
}
