<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'food_id',
        'quantity',
        'selected_options',
        'options_hash',
        'extra_price',
        'note',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'selected_options' => 'array',
        'extra_price' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function food()
    {
        return $this->belongsTo(Food::class);
    }

    public function getUnitPriceAttribute(): int
    {
        $base = $this->food ? $this->food->effective_price : 0;
        return $base + $this->extra_price;
    }

    public function getLineTotalAttribute(): int
    {
        return $this->unit_price * $this->quantity;
    }
}
