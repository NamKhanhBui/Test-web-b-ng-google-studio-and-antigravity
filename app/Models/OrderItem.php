<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'food_id',
        'food_name',
        'food_image',
        'unit_price',
        'quantity',
        'selected_options',
        'extra_price',
        'total_price',
        'note',
    ];

    protected $casts = [
        'unit_price' => 'integer',
        'quantity' => 'integer',
        'selected_options' => 'array',
        'extra_price' => 'integer',
        'total_price' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function food()
    {
        return $this->belongsTo(Food::class);
    }
}
