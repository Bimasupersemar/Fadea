<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'order_number',
        'amount',
        'discount',
        'currency',
        'voucher_code',
        'payment_method',
        'payment_status',
        'transaction_id',
        'payment_url',
        'gateway_response',
        'paid_at',
        'payment_expired_at',
        'order_status',
    ];

    protected $casts = [
        'gateway_response' => 'array',
        'paid_at' => 'datetime',
        'payment_expired_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // 🔗 Order dimiliki oleh user (optional)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔗 1 order punya banyak item
   public function items()
{
    return $this->hasMany(OrderItem::class, 'order_id');
}


    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    // 🧾 Total harga semua item
    public function getItemsTotalAttribute()
    {
        return $this->items->sum('subtotal');
    }

    // 🔢 Total akhir setelah diskon
    public function getFinalAmountAttribute()
    {
        return max(0, $this->items_total - $this->discount);
    }

    // 🎟️ Generate kode order unik otomatis
    protected static function booted()
    {
        static::creating(function ($order) {
            if (!$order->order_number) {
                $order->order_number = 'ORDER-' . strtoupper(Str::random(10));
            }
        });
    }

    // 🔄 Update status pembayaran (buat Midtrans/Xendit callback)
    public function markAsPaid($gatewayResponse = null)
    {
        $this->update([
            'payment_status' => 'paid',
            'order_status' => 'processing',
            'paid_at' => now(),
            'gateway_response' => $gatewayResponse,
        ]);
    }
}
