<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    protected $fillable = [
        'code',
        'type',
        'discount_type', 
        'discount_value',
        'max_usage',
        'used_count',
        'min_purchase',
        'start_date',
        'end_date',
        'status'
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_purchase' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date'
    ];

   public function applicableProducts()
{
    return $this->belongsToMany(
        Product::class, // model tujuan
        'voucher_applicable_products', // nama tabel pivot
        'voucher_id', // kolom foreign key voucher di pivot
        'product_id'  // kolom foreign key product di pivot
    )->select('products.id', 'products.brand_name');
}


    public function getIsActiveAttribute()
    {
        return $this->status === 'active' && 
               $this->used_count < $this->max_usage &&
               now()->between($this->start_date, $this->end_date);
    }
}