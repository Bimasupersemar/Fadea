<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Voucher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class OrderController extends Controller
{
    /**
     * 🧾 Semua order (admin)
     */
    public function index()
    {
        $orders = Order::with(['user', 'items.product', 'items.variant'])
            ->latest()
            ->get();

        return response()->json($orders);
    }

    /**
     * 🧍‍♂️ List order user yang login
     */
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['items.product', 'items.variant'])
            ->latest()
            ->get();

        return response()->json($orders);
    }

    /**
     * 🛒 Buat order baru + integrasi Midtrans
     */
    public function store(Request $request)
{
    // ✅ Validasi input
    $validated = $request->validate([
        'method' => 'required|string',
        'voucher_code' => 'nullable|string',
        'amount' => 'required|numeric',
        'discount' => 'nullable|numeric',
        'customer_name' => 'required|string|max:100',
        'customer_email' => 'nullable|email|max:150',
        'customer_phone' => 'nullable|string|max:50',
        'product_id' => 'nullable|exists:products,id',
        'variant_id' => 'nullable|exists:product_variants,id',
        'items' => 'nullable|array',
        'items.*.product_id' => 'required_with:items|exists:products,id',
        'items.*.variant_id' => 'required_with:items|exists:product_variants,id',
        'items.*.quantity' => 'nullable|integer|min:1',
    ]);

    return DB::transaction(function () use ($validated) {
        $voucherCode = $validated['voucher_code'] ?? null;
        $discount = $validated['discount'] ?? 0;
        $amount = (float) $validated['amount'];

        // 🚫 Cegah transaksi 0
        if ($amount <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Total pembayaran tidak boleh 0.',
            ], 422);
        }

        // 🧾 Buat order
        $order = Order::create([
            'order_number' => 'ORDER-' . strtoupper(Str::random(10)),
            'user_id' => Auth::id(),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'] ?? null,
            'customer_phone' => $validated['customer_phone'] ?? null,
            'amount' => $amount,
            'discount' => $discount,
            'currency' => 'IDR',
            'voucher_code' => $voucherCode,
            'payment_method' => $validated['method'],
            'payment_status' => 'pending',
            'order_status' => 'waiting',
        ]);

        // 🛒 CART MODE
        if (!empty($validated['items'])) {
            foreach ($validated['items'] as $item) {
                $product = Product::find($item['product_id']);
                $variant = ProductVariant::find($item['variant_id']);
                $quantity = $item['quantity'] ?? 1;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $product->brand_name ?? $product->name,
                    'variant_name' => $variant->name,
                    'quantity' => $quantity,
                    'price' => $variant->price,
                    'subtotal' => $variant->price * $quantity,
                ]);
            }
        }
        // 🟢 DIRECT ORDER
        elseif (!empty($validated['product_id']) && !empty($validated['variant_id'])) {
            $product = Product::find($validated['product_id']);
            $variant = ProductVariant::find($validated['variant_id']);

            $order->items()->create([
                'product_id' => $product->id,
                'product_variant_id' => $variant->id,
                'product_name' => $product->brand_name ?? $product->name,
                'variant_name' => $variant->name,
                'quantity' => 1,
                'price' => $variant->price,
                'subtotal' => $variant->price,
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada produk untuk diproses.',
            ], 400);
        }

        // 🏦 MIDTRANS INTEGRASI
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        // 🧩 Tambahkan callbacks agar tidak redirect ke example.com
       $params = [
    'transaction_details' => [
        'order_id' => $order->order_number,
        'gross_amount' => (int) $order->amount,
    ],
    'customer_details' => [
        'first_name' => $order->customer_name,
        'email' => $order->customer_email,
        'phone' => $order->customer_phone,
    ],
   'callbacks' => [
    'finish' => url('/payment/finish/' . $order->order_number)
   ],
];


        $snap = Snap::createTransaction($params);

        $order->update([
            'transaction_id' => $snap->token ?? null,
            'payment_url' => $snap->redirect_url ?? null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibuat!',
            'order' => $order->load('items'),
            'snap_token' => $snap->token,
            'redirect_url' => $snap->redirect_url,
        ]);
    });
}

/**
 * 📌 Ambil daftar customer unik dari tabel orders
 */
public function customers()
{
    // Ambil customer unik dari orders
    $orders = Order::with('items.product')
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy('customer_phone'); 

    $customers = [];

    foreach ($orders as $email => $customerOrders) {

        $firstOrder = $customerOrders->first();

        // Avatar (2 huruf pertama nama)
        $avatar = strtoupper(substr($firstOrder->customer_name, 0, 2));

        // Avatar Color (random gradient)
        $colors = [
            "from-purple-500 to-indigo-600",
            "from-pink-500 to-rose-600",
            "from-blue-500 to-cyan-600",
            "from-amber-500 to-orange-600",
            "from-emerald-500 to-teal-600"
        ];
        $avatarColor = $colors[array_rand($colors)];

        // Recent 3 orders
        $recentOrders = $customerOrders->take(3)->map(function ($order) {
            return [
                'id' => $order->order_number,
                'product' => $order->items->first()->product_name ?? "-",
                'date' => $order->created_at->format('Y-m-d'),
                'amount' => $order->amount,
            ];
        });

        // Total spent
        $totalSpent = $customerOrders->sum('amount');

        $customers[] = [
            'id'          => $firstOrder->id,
            'name'        => $firstOrder->customer_name,
            'email'       => $firstOrder->customer_email,
            'phone'       => $firstOrder->customer_phone,
            'joinDate'    => $firstOrder->created_at->format('Y-m-d'),
            'totalOrders' => $customerOrders->count(),
            'totalSpent'  => $totalSpent,
            'status'      => 'active',
            'avatar'      => $avatar,
            'avatarColor' => $avatarColor,
            'recentOrders'=> $recentOrders,
        ];
    }

    return view('backend.customer.index', compact('customers'));
}


public function recreatePayment(Request $request)
{
    $request->validate([
        'order_number' => 'required|string'
    ]);

    $order = Order::where('order_number', $request->order_number)->first();

    if (!$order) {
        return response()->json([
            'success' => false,
            'message' => 'Order tidak ditemukan'
        ], 404);
    }

    // ✅ KALAU SUDAH PAID
    if ($order->payment_status === 'paid') {
        return response()->json([
            'success' => false,
            'message' => 'Pesanan sudah dibayar'
        ], 400);
    }

    // ✅ KALAU SNAP LAMA MASIH ADA → PAKAI ULANG
    if ($order->transaction_id && $order->payment_status === 'pending') {
        return response()->json([
            'success' => true,
            'snap_token' => $order->transaction_id,
            'reuse' => true
        ]);
    }

    // ❌ JANGAN CREATE SNAP BARU DENGAN ORDER ID SAMA
    return response()->json([
        'success' => false,
        'message' => 'Sesi pembayaran sudah kadaluarsa. Silakan checkout ulang.'
    ], 410);
}



  public function cancel($orderNumber)
{
    try {
        $order = \App\Models\Order::where('order_number', $orderNumber)->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order tidak ditemukan.'
            ], 404);
        }

        // ✅ Hanya bisa dibatalkan jika masih pending / waiting
        if ($order->payment_status !== 'pending' && $order->order_status !== 'waiting') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan tidak dapat dibatalkan (sudah diproses atau dibayar).'
            ], 400);
        }

        // ✅ Update status order
        $order->payment_status = 'cancelled'; // atau 'failed', tergantung sistem kamu
        $order->order_status = 'cancelled';
        $order->save();

        // ✅ Kembalikan stok (jika ada relasi order_items)
        if (method_exists($order, 'items')) {
            foreach ($order->items as $item) {
                $product = $item->product ?? null;
                if ($product) {
                    $product->stock += $item->quantity;
                    $product->save();
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Pesanan berhasil dibatalkan.'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan: ' . $e->getMessage()
        ], 500);
    }
}


    /**
     * 🔍 Cek status order (guest)
     */
    public function checkOrder($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with('items')
            ->firstOrFail();

        return response()->json([
            'order_number' => $order->order_number,
            'status' => $order->payment_status,
            'amount' => $order->amount,
            'method' => $order->payment_method,
            'items' => $order->items,
            'updated_at' => $order->updated_at,
        ]);
    }
}
