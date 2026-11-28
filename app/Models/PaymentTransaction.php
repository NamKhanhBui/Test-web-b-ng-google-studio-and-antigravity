<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'transaction_code',
        'gateway',
        'amount',
        'status',
        'is_sandbox',
        'payload',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'integer',
        'is_sandbox' => 'boolean',
        'payload' => 'array',
        'paid_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
