<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'duration', 
        'price',
        'stock',
        'discount_enabled',
        'discount_type',
        'discount_value',
        'status'
    ];

    protected $casts = [
        'discount_enabled' => 'boolean',
        'price' => 'decimal:2',
        'discount_value' => 'decimal:2'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Calculate final price
    public function getFinalPriceAttribute()
    {
        if (!$this->discount_enabled) {
            return $this->price;
        }

        if ($this->discount_type === 'percentage') {
            return $this->price - ($this->price * $this->discount_value / 100);
        } else {
            return max(0, $this->price - $this->discount_value);
        }
    }

    // Format duration
    public function getFormattedDurationAttribute()
    {
        if ($this->duration === 9999) return 'Lifetime';
        if ($this->duration >= 365) return round($this->duration/365) . ' Tahun';
        if ($this->duration >= 30) return round($this->duration/30) . ' Bulan';
        return $this->duration . ' Hari';
    }
}