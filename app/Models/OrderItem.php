<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    /**
     * Sipariş detayının ait olduğu sipariş
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Sipariş detayının ürünü
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
