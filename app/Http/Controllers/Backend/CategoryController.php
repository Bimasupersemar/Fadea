<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Menampilkan semua kategori.
     * Jika request AJAX → kirim JSON
     * Jika bukan → tampilkan view
     */
    public function index(Request $request)
    {
        // Cek apakah request dari AJAX
        if ($request->ajax() || $request->has('ajax') || $request->has('categories')) {
    try {
        Log::info('Request AJAX kategori diterima', ['params' => $request->all()]);

        // Ambil semua kategori dan jumlah produk terkait
        $categories = Category::withCount('products')
            ->orderBy('created_at', 'desc')
            ->get();

        // Statistik tambahan (opsional)
        $stats = [
            'total_categories'   => Category::count(),
            'active_categories'  => Category::where('status', 'active')->count(),
            'inactive_categories'=> Category::where('status', 'inactive')->count(),
        ];

        Log::info('Data kategori berhasil dimuat', [
            'jumlah_kategori' => count($categories)
        ]);

        return response()->json([
            'success'     => true,
            'message'     => 'Data kategori berhasil dimuat',
            'categories'  => $categories,
            'stats'       => $stats
        ]);
    } catch (\Exception $e) {
        Log::error('Error memuat kategori: ' . $e->getMessage());

        return response()->json([
            'success'     => false,
            'message'     => 'Terjadi kesalahan saat memuat data kategori',
            'categories'  => [],
            'stats'       => [
                'total_categories'   => 0,
                'active_categories'  => 0,
                'inactive_categories'=> 0
            ]
        ]);
    }
}


        // Kalau bukan AJAX → tampilkan view Blade
        $categories = Category::latest()->get();
        return view('backend.categories.index', compact('categories'));
    }

    /**
     * Simpan kategori baru.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:categories,slug',
        'description' => 'nullable|string',
        'status' => 'required|in:1,0,active,inactive',
        'featured_category' => 'nullable|boolean',
        'icon' => 'required|string|max:255',
        'color' => 'required|string|max:255',
    ]);

    $status = $validated['status'];
    if ($status === '1' || $status === 1) $status = 'active';
    if ($status === '0' || $status === 0) $status = 'inactive';

    $slug = $validated['slug'] ?: Str::slug($validated['name']);

    $category = Category::create([
        'name' => $validated['name'],
        'slug' => $slug,
        'description' => $validated['description'] ?? null,
        'status' => $status,
        'featured' => $request->boolean('featured_category'),
        'icon' => $validated['icon'] ?? 'fas fa-tag',
        'color' => $validated['color'] ?? '#6366f1',
    ]);

    return response()->json([
        'success' => true,
        'category' => $category
    ]);
    dd($request->all());

}


public function update(Request $request, $id)
{
    $category = Category::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:categories,slug,' . $category->id,
        'description' => 'nullable|string',
        'status' => 'required|in:1,0,active,inactive',
        'featured_category' => 'nullable|boolean',
        'icon' => 'required|string|max:255',
        'color' => 'required|string|max:255',
    ]);

    $status = $validated['status'];
    if ($status === '1' || $status === 1) $status = 'active';
    if ($status === '0' || $status === 0) $status = 'inactive';

    $slug = $validated['slug'] ?: Str::slug($validated['name']);

    $category->update([
        'name' => $validated['name'],
        'slug' => $slug,
        'icon' => $validated['icon'] ?? 'fas fa-tag',
        'color' => $validated['color'] ?? '#6366f1',
        'description' => $validated['description'] ?? null,
        'status' => $status,
        'featured' => $request->boolean('featured_category'),
    ]);

    return response()->json([
        'success' => true,
        'category' => $category
    ]);
}



    /**
     * Hapus kategori.
     */
    public function destroy(Request $request, $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori berhasil dihapus'
            ]);
        }

        return redirect()->route('backend.categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
