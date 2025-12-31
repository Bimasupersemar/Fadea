<?php

namespace App\Http\Controllers\Backend;

use App\Models\Product;
use App\Models\Voucher;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Laravel\Pail\ValueObjects\Origin\Console;

class ProductController extends Controller
{

    public function index(Request $request)
    {
        // Jika request AJAX, return JSON
        if ($request->ajax() || $request->has('ajax') || $request->has('vouchers')) {
            try {
                \Log::info('Request AJAX diterima', ['params' => $request->all()]);
    
                // Ambil data produk
                $products = Product::with(['variants', 'category'])
                    ->where('status', 'active')
                    ->get();
    
                // Ambil data voucher
                $vouchers = Voucher::with('applicableProducts')->get();
    
                $stats = [
                    'total_brands' => Product::where('status', 'active')->count(),
                    'total_variants' => ProductVariant::count(),
                    'total_vouchers' => Voucher::where('status', 'active')->count()
                ];
    
                \Log::info('Mengembalikan data', [
                    'jumlah_produk' => count($products),
                    'jumlah_voucher' => count($vouchers)
                ]);
    
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil dimuat',
                    'products' => $products,
                    'vouchers' => $vouchers,
                    'stats' => $stats
                ]);
    
            } catch (\Exception $e) {
                \Log::error('Error loading data: ' . $e->getMessage());
                
                return response()->json([
                    'success' => true,
                    'message' => 'Data berhasil dimuat',
                    'products' => [],
                    'vouchers' => [],
                    'stats' => [
                        'total_brands' => 0,
                        'total_variants' => 0,
                        'total_vouchers' => 0
                    ]
                ]);
            }
        }
    
        // Jika bukan AJAX, return view normal
        $categories = Category::where('status', 'active')->get();
        return view('backend.product.index', compact('categories'));
    }
    
    public function landing(Request $request)
{

    $products = Product::with(['variants', 'category'])
        ->where('status', 'active')
        ->get();

     $categories = Category::where('status', 'active')
        ->orderBy('name', 'asc')
        ->get();

    $vouchers = Voucher::where('status', 'active')->get();

    return view('frontend.landingpage', compact('products', 'categories', 'vouchers'));
}


    // Edit product - untuk get data product
    public function edit($id)
    {
        try {
            $product = Product::with(['variants', 'category'])->findOrFail($id);
            return response()->json([
                'success' => true,
                'data' => $product
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan'
            ]);
        }
    }

    // Store product with variants
    public function store(Request $request)
    {
        try {
            // Validasi data
            $request->validate([
                'brand_name' => 'required|string|max:255',
                'category_id' => 'required|exists:categories,id',
                'variant_name' => 'required|array',
                'variant_name.*' => 'required|string|max:255',
                'variant_duration' => 'required|array',
                'variant_duration.*' => 'required|integer|min:1',
                'variant_price' => 'required|array',
                'variant_price.*' => 'required|numeric|min:0',
                'variant_stock' => 'required|array',
                'variant_stock.*' => 'required|integer|min:0',
                'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', 
            ]);

            $imagePath = null;

       if ($request->hasFile('image')) {
        $image = $request->file('image');
        $filename = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('assets/statis'), $filename);
        $imagePath = 'assets/statis/' . $filename;
    }



            DB::transaction(function () use ($request, $imagePath) {
                // Create product
                $product = Product::create([
                    'category_id' => $request->category_id,
                    'brand_name' => $request->brand_name,
                    'brand_description' => $request->brand_description,
                    'status' => 'active',
                    'image' => $imagePath,

                ]);

                // Create variants
                foreach ($request->variant_name as $index => $variantName) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'name' => $variantName,
                        'duration' => $request->variant_duration[$index],
                        'price' => $request->variant_price[$index],
                        'stock' => $request->variant_stock[$index],
                        'discount_enabled' => isset($request->variant_enable_discount[$index]) ? true : false,
                        'discount_type' => $request->variant_discount_type[$index] ?? 'percentage',
                        'discount_value' => $request->variant_discount_value[$index] ?? 0
                    ]);
                }
            });

            return response()->json([
                'success' => true, 
                'message' => 'Brand berhasil ditambahkan!'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error storing product: ' . $e->getMessage());
            return response()->json([
                'success' => false, 
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    // Update product
    public function update(Request $request, $id)
{
    try {
        $product = Product::findOrFail($id);

        $request->validate([
            'brand_name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Jika upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama kalau ada
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            $image = $request->file('image');
            $filename = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('assets/statis'), $filename);
            $product->image = 'assets/statis/' . $filename;
        }

        $product->update([
            'category_id' => $request->category_id,
            'brand_name' => $request->brand_name,
            'brand_description' => $request->brand_description,
            'status' => 'active',
        ]);

        return response()->json(['success' => true, 'message' => 'Produk berhasil diperbarui!']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
    }
}

    // Delete product (soft delete)
    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);
            $product->update(['status' => 'inactive']);
            
            return response()->json([
                'success' => true, 
                'message' => 'Brand berhasil dihapus!'
            ]);
        } catch (\Exception $e) {
            \Log::error('Error deleting product: ' . $e->getMessage());
            return response()->json([
                'success' => false, 
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    // Store voucher - ENABLE KEMBALI
public function storeVoucher(Request $request)
{
    try {
        // Validasi data voucher
        $request->validate([
            'voucher_code' => 'required|string|max:50|unique:vouchers,code',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'max_usage' => 'required|integer|min:1',
            'min_purchase' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'voucher_type' => 'required|in:universal,specific',
        ]);

        DB::transaction(function () use ($request) {
            // Create voucher
            $voucher = Voucher::create([
                'code' => strtoupper($request->voucher_code),
                'type' => $request->voucher_type,
                'discount_type' => $request->discount_type,
                'discount_value' => $request->discount_value,
                'max_usage' => $request->max_usage,
                'min_purchase' => $request->min_purchase ?? 0,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => 'active'
            ]);

            // Attach applicable products jika voucher specific
            if ($request->voucher_type === 'specific' && $request->has('applicable_products')) {
                $voucher->applicableProducts()->attach($request->applicable_products);
            }
        });

        return response()->json([
            'success' => true, 
            'message' => 'Voucher berhasil ditambahkan!'
        ]);
    } catch (\Exception $e) {
        \Log::error('Error storing voucher: ' . $e->getMessage());
        return response()->json([
            'success' => false, 
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}

// Delete voucher - ENABLE KEMBALI
public function destroyVoucher($id)
{
    try {
        $voucher = Voucher::findOrFail($id);
        $voucher->delete();
        
        return response()->json([
            'success' => true, 
            'message' => 'Voucher berhasil dihapus!'
        ]);
    } catch (\Exception $e) {
        \Log::error('Error deleting voucher: ' . $e->getMessage());
        return response()->json([
            'success' => false, 
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}
public function checkVoucher(Request $request)
{
    $code = $request->query('code');

    // Kalau "auto", ambil semua voucher aktif
    if ($code === 'auto') {
        $vouchers = Voucher::with('applicableProducts')
            ->where('status', 'active')
            ->get()
            ->map(function ($v) {
                return [
                    'code' => $v->code,
                    'discount_type' => $v->discount_type,
                    'discount_value' => $v->discount_value,
                    'min_purchase' => $v->min_purchase,
                    'applicable_to' => $v->applicableProducts->pluck('id')->toArray(),
                ];
            });

        return response()->json([
            'success' => true,
            'vouchers' => $vouchers,
        ]);
    }

    // Kalau bukan auto, tetap logika voucher tunggal
    $voucher = Voucher::with('applicableProducts')
        ->where('code', $code)
        ->where('status', 'active')
        ->first();

    if (!$voucher) {
        return response()->json([
            'success' => false,
            'message' => 'Kode voucher tidak ditemukan atau tidak aktif.'
        ]);
    }

    return response()->json([
        'success' => true,
        'discount_type' => $voucher->discount_type,
        'discount_value' => $voucher->discount_value,
        'min_purchase' => $voucher->min_purchase,
        'applicable_to' => $voucher->applicableProducts->pluck('id'),
        'message' => 'Voucher berhasil diterapkan!',
    ]);
}





}