<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            
            // 🧍 Optional: user login (boleh null untuk guest)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');

            // 👤 Data pembeli (guest)
            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->string('customer_phone')->nullable();

            // 🧾 Informasi order
            $table->string('order_number')->unique(); // contoh: ORDER-ABC123
            $table->decimal('amount', 15, 2);
            $table->decimal('discount', 15, 2)->default(0);
            $table->string('currency', 10)->default('IDR');

            // 🎁 Voucher (optional)
            $table->string('voucher_code')->nullable();

            // 💳 Payment Gateway
            $table->string('payment_method')->nullable(); // e.g. 'midtrans', 'xendit', 'manual'
            $table->string('payment_status')->default('pending'); // pending, paid, failed, expired
            $table->string('transaction_id')->nullable(); // ID dari gateway
            $table->text('payment_url')->nullable(); // URL redirect pembayaran
            $table->json('gateway_response')->nullable(); // simpan JSON dari API gateway

            // ⏰ Waktu penting
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('payment_expired_at')->nullable();

            // 📦 Status order (selain payment)
            $table->string('order_status')->default('waiting'); // waiting, processing, shipped, completed, cancelled

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
