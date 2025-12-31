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
        'product_variant_id',
        'product_name',
        'variant_name',
        'quantity',
        'price',
        'subtotal',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // 🔗 Item milik order
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // 🔗 Item berhubungan ke product (optional)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // 🔗 Item berhubungan ke variant (optional)
    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function getSubtotalAttribute($value)
    {
        return $value ?? $this->quantity * $this->price;
    }
}
