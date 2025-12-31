<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'brand_name', 'image' ,'brand_description', 'status'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function applicableVouchers()
    {
        return $this->belongsToMany(Voucher::class, 'voucher_applicable_products');
    }
}