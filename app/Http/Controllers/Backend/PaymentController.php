<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Transaction;

class PaymentController extends Controller
{
    /**
     * ======================================================
     * 🔔 MIDTRANS WEBHOOK (SATU-SATUNYA YANG UPDATE STATUS)
     * ======================================================
     */
    public function midtransCallback(Request $request)
    {
        Log::info('🔥 Midtrans Callback Masuk', $request->all());

        // 1️⃣ Validasi signature
        $serverKey = config('midtrans.server_key');

        $signature = hash(
            'sha512',
            $request->order_id .
            $request->status_code .
            $request->gross_amount .
            $serverKey
        );

        if ($signature !== $request->signature_key) {
            Log::warning('❌ Invalid Midtrans Signature', $request->all());
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // 2️⃣ Abaikan notifikasi test
        if (!str_starts_with($request->order_id, 'ORDER-')) {
            return response()->json(['message' => 'Test notification ignored']);
        }

        // 3️⃣ Ambil order
        $order = Order::where('order_number', $request->order_id)->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // 4️⃣ Update status (HANYA DI SINI)
        switch ($request->transaction_status) {
            case 'settlement':
            case 'capture':
                if ($order->payment_status !== 'paid') {
                    $order->update([
                        'payment_status' => 'paid',
                        'order_status'   => 'processing',
                        'paid_at'        => now(),
                    ]);
                }
                break;

            case 'pending':
                $order->update([
                    'payment_status' => 'pending',
                    'order_status'   => 'waiting',
                ]);
                break;

            case 'expire':
                $order->update([
                    'payment_status' => 'expired',
                    'order_status'   => 'expired',
                ]);
                break;

            case 'cancel':
            case 'deny':
                $order->update([
                    'payment_status' => 'cancelled',
                    'order_status'   => 'cancelled',
                ]);
                break;
        }

        return response()->json(['message' => 'OK']);
    }

    /**
     * ======================================================
     * 🔄 SYNC STATUS (KALAU WEBHOOK TELAT / NGROK MATI)
     * ======================================================
     */
public function syncPayment($orderNumber)
{
    try {
        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'local_status' => 'not_found'
            ], 404);
        }

        // 🔁 helper WA message
        $buildWaLink = function () use ($order) {
            $itemsText = '';
            foreach ($order->items as $item) {
                $itemsText .= "* {$item->product_name}";
                if ($item->variant_name) {
                    $itemsText .= " ({$item->variant_name})";
                }
                $itemsText .= " ({$item->quantity}x)\n";
            }

            $totalFormatted = number_format($order->amount, 0, ',', '.');

            $message =
                "Halo! Saya sudah melakukan pembayaran untuk pesanan *{$order->order_number}*.\n\n" .
                "\u{1F464} Nama: {$order->customer_name}\n" .
                "\u{1F4B0} Total: Rp {$totalFormatted}\n\n" .
                "\u{1F9FE} Detail Belanja:\n" .
                $itemsText . "\n" .
                "Mohon konfirmasi ya \u{1F64F}";

            $adminPhone = "6281268477296";

            return "https://wa.me/{$adminPhone}?text=" . urlencode($message);
        };

        // ✅ SUDAH PAID
        if ($order->payment_status === 'paid') {
            return response()->json([
                'success' => true,
                'local_status' => 'paid',
                'wa_link' => $buildWaLink()
            ]);
        }

        // 🔄 CEK MIDTRANS
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production', false);

try {
    $status = \Midtrans\Transaction::status($orderNumber);
} catch (\Exception $e) {

    // 🟡 MIDTRANS 404 = TRANSAKSI BELUM ADA
    if (str_contains($e->getMessage(), '404')) {
        return response()->json([
            'success' => true,
            'local_status' => $order->payment_status ?? 'unpaid'
        ]);
    }

    // 🔴 selain itu → error beneran
    throw $e;
}

        $transactionStatus = $status->transaction_status ?? null;

       if (in_array($transactionStatus, ['settlement', 'capture'])) {
    return response()->json([
        'success' => true,
        'local_status' => 'paid',
        'wa_link' => $buildWaLink()
    ]);
}   

        return response()->json([
            'success' => true,
            'local_status' => $order->payment_status
        ]);

    } catch (\Throwable $e) {
        \Log::error('SYNC PAYMENT ERROR', [
            'order' => $orderNumber,
            'error' => $e->getMessage(),
        ]);

        return response()->json([
            'success' => false,
            'local_status' => 'error'
        ], 500);
    }
}




    /**
     * ======================================================
     * ✅ SUCCESS PAGE (UI ONLY — TIDAK UPDATE STATUS)
     * ======================================================
     */
   public function success(Request $request)
{
    $order = Order::with('items')
        ->where('order_number', $request->order_id)
        ->firstOrFail();

    // ⛔ Kalau belum paid, tampilkan UI biasa
    if ($order->payment_status !== 'paid') {
        return view('payment.success', [
            'order' => $order,
            'pending' => true
        ]);
    }

    // 🧾 Detail belanja (pakai bullet *)
    $itemsText = '';
    foreach ($order->items as $item) {
        $itemsText .= "* {$item->product_name}";
        if ($item->variant_name) {
            $itemsText .= " ({$item->variant_name})";
        }
        $itemsText .= " ({$item->quantity}x)\n";
    }

    // 💰 Format Rupiah
    $totalFormatted = number_format($order->amount, 0, ',', '.');

    // 💬 Pesan WhatsApp (emoji pakai Unicode escape → ANTI �)
    $message =
        "Halo! Saya sudah melakukan pembayaran untuk pesanan *{$order->order_number}*.\n\n" .
        "\u{1F464} Nama: {$order->customer_name}\n" .
        "\u{1F4B0} Total: Rp {$totalFormatted}\n\n" .
        "\u{1F9FE} Detail Belanja:\n" .
        $itemsText . "\n" .
        "Mohon konfirmasi ya \u{1F64F}";

    $adminPhone = "6281268477296"; // tanpa +
    $waLink = "https://wa.me/{$adminPhone}?text=" . urlencode($message);

    // 🧹 bersihkan localStorage & redirect via frontend
    return view('payment.success', [
        'order'  => $order,
        'waLink' => $waLink
    ]);
}



    /**
     * ======================================================
     * 🔁 FINISH REDIRECT (JANGAN UPDATE DB DI SINI)
     * ======================================================
     */
    public function finish($orderNumber)
    {
        // ❌ JANGAN UPDATE STATUS DI SINI
        return redirect()->route('payment.success', [
            'order_id' => $orderNumber
        ]);
    }

    /**
     * ======================================================
     * ❌ FAILED / ERROR (UI ONLY)
     * ======================================================
     */
    public function failed()
    {
        return view('payment.failed', [
            'title'   => 'Pembayaran Dibatalkan',
            'message' => 'Transaksi dibatalkan atau belum selesai.',
        ]);
    }

    public function error()
    {
        return view('payment.error', [
            'title'   => 'Terjadi Kesalahan',
            'message' => 'Terjadi kesalahan saat memproses pembayaran.',
        ]);
    }
}
