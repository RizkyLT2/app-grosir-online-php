<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sales extends Model
{
    
    protected $fillable = [
        'invoice',
        'user_id',
        'customer_id',
        'total',
        'status',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customers::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
