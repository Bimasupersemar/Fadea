@extends('backend.layout.main')
@section('main')
<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Total Products -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Total Brand</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="total-brands">0</h3>
                <div class="flex items-center">
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-box mr-0.5 text-xs"></i>Brand
                    </span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-green-400 to-green-600 p-2 rounded-lg shadow">
                <i class="fas fa-box text-white"></i>
            </div>
        </div>
    </div>

    <!-- Total Variants -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Total Varian</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="total-variants">0</h3>
                <div class="flex items-center">
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-layer-group mr-0.5 text-xs"></i>Varian
                    </span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-blue-400 to-blue-600 p-2 rounded-lg shadow">
                <i class="fas fa-cubes text-white"></i>
            </div>
        </div>
    </div>

    <!-- Active Vouchers -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Voucher Aktif</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="total-vouchers">0</h3>
                <div class="flex items-center">
                    <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-tag mr-0.5 text-xs"></i>Diskon
                    </span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-purple-400 to-purple-600 p-2 rounded-lg shadow">
                <i class="fas fa-ticket-alt text-white"></i>
            </div>
        </div>
    </div>

    <!-- Revenue -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Pendapatan</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1">Rp 12.5JT</h3>
                <div class="flex items-center">
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-chart-line mr-0.5 text-xs"></i>8.7%
                    </span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 p-2 rounded-lg shadow">
                <i class="fas fa-wallet text-white"></i>
            </div>
        </div>
    </div>
</div>

<!-- Action Buttons -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Daftar Produk & Varian</h2>
        <p class="text-gray-600 text-sm">Kelola brand produk dan varian durasi</p>
    </div>
    <div class="flex space-x-3">
        <button id="add-voucher-btn" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2">
            <i class="fas fa-tag"></i>
            <span>Tambah Voucher</span>
        </button>
        <button id="add-product-btn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2">
            <i class="fas fa-plus"></i>
            <span>Tambah Brand</span>
        </button>
    </div>
</div>

<!-- Products Table -->
<div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden mb-8">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Brand & Varian</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durasi</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Normal</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Final</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200" id="products-table-body">
                <!-- Data produk akan dimuat di sini -->
            </tbody>
        </table>
    </div>
</div>

<!-- Voucher Section -->
<div class="mb-8">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Daftar Voucher</h2>
            <p class="text-gray-600 text-sm">Kelola kode voucher untuk semua produk atau produk tertentu</p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="vouchers-container">
        <!-- Data voucher akan dimuat di sini -->
    </div>
</div>

<!-- Modal Tambah Produk dengan Varian -->
<div id="product-modal" class="modal">
    <div class="modal-content" style="max-width: 700px;">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800" id="product-modal-title">Tambah Brand dengan Varian</h3>
                <button class="text-gray-400 hover:text-gray-600 close-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="product-form" class="space-y-4" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="product_id" id="product_id">
                
                <!-- Info Produk Utama -->
                <div class="bg-gray-50 p-4 rounded-lg">
    <h4 class="font-semibold text-gray-800 mb-3">Informasi Brand Utama</h4>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Nama Brand -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Brand *</label>
            <input type="text" name="brand_name"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent"
                   placeholder="Contoh: Canva, Gemini, Netflix" required>
        </div>

        <!-- Kategori -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
            <select name="category_id"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent"
                    required>
                <option value="">Pilih Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Deskripsi -->
    <div class="mt-3">
        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Brand</label>
        <textarea name="brand_description" rows="2"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent"
                  placeholder="Deskripsi singkat tentang brand..."></textarea>
    </div>

    <!-- Upload Gambar -->
    <div class="mt-3">
        <label class="block text-sm font-medium text-gray-700 mb-1">Logo / Gambar Brand</label>
        <input type="file" name="image" id="brand-image"
               accept="image/*"
               class="w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">

        <!-- Preview -->
        <div class="mt-2">
            <img id="brand-image-preview" src="#" alt="Preview Gambar"
                 class="hidden w-32 h-32 object-cover rounded-lg border border-gray-300">
        </div>
    </div>
</div>

                <!-- Section Varian -->
                <div class="border-t pt-4">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="font-semibold text-gray-800">Varian Produk</h4>
                        <button type="button" id="add-variant-btn" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors flex items-center space-x-2">
                            <i class="fas fa-plus"></i>
                            <span>Tambah Varian</span>
                        </button>
                    </div>
                    
                    <div id="variants-container" class="space-y-4">
                        <!-- Varian akan ditambahkan di sini -->
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" class="px-4 py-2 text-gray-600 hover:text-gray-800 close-modal">Batal</button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        Simpan Brand
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Template Varian -->
<template id="variant-template">
    <div class="variant-item bg-white border border-gray-200 rounded-lg p-4">
        <div class="flex justify-between items-start mb-3">
            <h5 class="font-medium text-gray-800">Varian Baru</h5>
            <button type="button" class="text-red-500 hover:text-red-700 remove-variant">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Varian *</label>
                <input type="text" name="variant_name[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent" placeholder="Contoh: 1 Bulan, 1 Tahun, Lifetime" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Durasi (Hari) *</label>
                <input type="number" name="variant_duration[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent" placeholder="30, 365, 9999" required>
                <p class="text-xs text-gray-500 mt-1">9999 = Lifetime</p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Harga Normal *</label>
                <input type="number" name="variant_price[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Stok *</label>
                <input type="number" name="variant_stock[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-600 focus:border-transparent" value="999" required>
            </div>
        </div>
        
        <!-- Diskon Manual per Varian -->
        <div class="mt-3 border-t pt-3">
            <div class="flex items-center space-x-2 mb-2">
                <input type="checkbox" name="variant_enable_discount[]" class="variant-discount-toggle rounded text-purple-600 focus:ring-purple-500">
                <label class="text-sm font-medium text-gray-700">Aktifkan Diskon untuk Varian ini</label>
            </div>
            
            <div class="variant-discount-fields hidden grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Diskon</label>
                    <select name="variant_discount_type[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                        <option value="percentage">Persentase (%)</option>
                        <option value="fixed">Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Diskon</label>
                    <input type="number" name="variant_discount_value[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" value="0">
                </div>
            </div>
        </div>
    </div>
</template>

<!-- Modal Tambah Voucher -->
<div id="voucher-modal" class="modal">
    <div class="modal-content">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">Tambah Voucher Baru</h3>
                <button class="text-gray-400 hover:text-gray-600 close-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="voucher-form" class="space-y-4">
                <input type="hidden" name="voucher_id" id="voucher_id">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Voucher *</label>
                    <input type="text" name="voucher_code" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent uppercase" placeholder="CONTOH: WELCOME50" required>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Diskon *</label>
                        <select name="discount_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" required>
                            <option value="percentage">Persentase (%)</option>
                            <option value="fixed">Nominal (Rp)</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nilai Diskon *</label>
                        <input type="number" name="discount_value" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Voucher *</label>
                    <select name="voucher_type" id="voucher-type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" required>
                        <option value="universal">Universal (Semua Produk)</option>
                        <option value="specific">Produk Tertentu</option>
                    </select>
                </div>
                
                <div id="specific-products-field" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Produk</label>
                    <div class="space-y-2 max-h-40 overflow-y-auto border border-gray-300 rounded-lg p-3">
                        <!-- Product options will be populated here -->
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Maksimal Penggunaan *</label>
                        <input type="number" name="max_usage" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" value="100" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Minimal Pembelian (Rp)</label>
                        <input type="number" name="min_purchase" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" value="0">
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai *</label>
                        <input type="date" name="start_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Berakhir *</label>
                        <input type="date" name="end_date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" required>
                    </div>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" class="px-4 py-2 text-gray-600 hover:text-gray-800 close-modal">Batal</button>
                    <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        Simpan Voucher
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .stats-card {
        transition: all 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
    }

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        backdrop-filter: blur(5px);
    }

    .modal.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        width: 90%;
        max-width: 500px;
        max-height: 90vh;
        overflow-y: auto;
        transform: scale(0.9);
        opacity: 0;
        transition: all 0.3s ease;
    }

    .modal.active .modal-content {
        transform: scale(1);
        opacity: 1;
    }

    .variant-item {
        transition: all 0.3s ease;
    }

    .variant-item:hover {
        border-color: #6366f1;
    }

    .brand-row {
        background-color: #f8fafc;
        font-weight: 600;
    }

    .variant-row {
        background-color: white;
    }
</style>

<script>
    // DOM Elements
    const productsTableBody = document.getElementById('products-table-body');
    const vouchersContainer = document.getElementById('vouchers-container');
    const productModal = document.getElementById('product-modal');
    const voucherModal = document.getElementById('voucher-modal');
    const addProductBtn = document.getElementById('add-product-btn');
    const addVoucherBtn = document.getElementById('add-voucher-btn');
    const productForm = document.getElementById('product-form');
    const voucherForm = document.getElementById('voucher-form');
    const variantsContainer = document.getElementById('variants-container');
    const addVariantBtn = document.getElementById('add-variant-btn');
    const variantTemplate = document.getElementById('variant-template');
    
    // Base URL untuk API
    const BASE_URL = '{{ url("/") }}';
    
    // Format currency

    document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('brand-image');
    const preview = document.getElementById('brand-image-preview');

    input.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) {
            preview.classList.add('hidden');
            preview.src = '#';
            return;
        }

        const reader = new FileReader();
        reader.onload = function (event) {
            preview.src = event.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    });
});
    function formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(amount);
    }
    
    // Format duration
    function formatDuration(days) {
        if (days === 9999) return 'Lifetime';
        if (days >= 365) return `${Math.round(days/365)} Tahun`;
        if (days >= 30) return `${Math.round(days/30)} Bulan`;
        return `${days} Hari`;
    }
    
    // Load products from server
    async function loadProducts() {
        try {
            console.log('🔄 Loading products from:', `${BASE_URL}/backend/product?ajax=1`);
            const response = await fetch(`${BASE_URL}/backend/product?ajax=1`);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                throw new Error(`Expected JSON but got: ${contentType}`);
            }
            
            const data = await response.json();
            console.log('📦 Products API response:', data);
            
            if (data.success) {
                renderProducts(data.products || []);
                updateStatistics(data.stats || {});
            } else {
                throw new Error(data.message || 'Unknown error from server');
            }
        } catch (error) {
            console.error('❌ Error loading products:', error);
            showError('products', `Failed to load products: ${error.message}`);
        }
    }
    
    // Load vouchers from server  
    async function loadVouchers() {
        try {
            console.log('🔄 Loading vouchers from:', `${BASE_URL}/backend/product?vouchers=1`);
            const response = await fetch(`${BASE_URL}/backend/product?vouchers=1`);
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                // Jika bukan JSON, skip vouchers (mungkin belum ada fitur)
                console.log('ℹ️ Vouchers feature not available yet');
                renderVouchers([]);
                return;
            }
            
            const data = await response.json();
            console.log('🎫 Vouchers API response:', data);
            
            if (data.success) {
                renderVouchers(data.vouchers || []);
            } else {
                console.warn('Vouchers not available:', data.message);
                renderVouchers([]);
            }
        } catch (error) {
            console.error('❌ Error loading vouchers:', error);
            renderVouchers([]);
        }
    }

    // Load produk untuk pilihan voucher
    async function loadProductsForVoucher() {
        try {
            const response = await fetch(`${BASE_URL}/backend/product?ajax=1`);
            const data = await response.json();
            
            if (data.success) {
                const productsContainer = document.querySelector('#specific-products-field .space-y-2');
                productsContainer.innerHTML = '';
                
                data.products.forEach(product => {
                    const productOption = document.createElement('label');
                    productOption.className = 'flex items-center space-x-2 p-2 hover:bg-gray-50 rounded';
                    productOption.innerHTML = `
                        <input type="checkbox" name="applicable_products[]" value="${product.id}" class="rounded text-purple-600 focus:ring-purple-500">
                        <span class="text-sm text-gray-700">${product.brand_name}</span>
                    `;
                    productsContainer.appendChild(productOption);
                });
            }
        } catch (error) {
            console.error('Error loading products for voucher:', error);
        }
    }
    
    // Show error message
    function showError(type, message) {
        if (type === 'products') {
            productsTableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-exclamation-triangle text-4xl mb-2 text-red-300"></i>
                        <p class="text-red-600 font-medium mb-2">${message}</p>
                        <p class="text-sm text-gray-500 mb-4">Please check if the server is running and routes are configured correctly.</p>
                        <button onclick="loadProducts()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                            <i class="fas fa-refresh mr-2"></i>Try Again
                        </button>
                    </td>
                </tr>
            `;
        }
    }
    
    // Update statistics
    function updateStatistics(stats) {
        console.log('📊 Updating statistics:', stats);
        document.getElementById('total-brands').textContent = stats.total_brands || 0;
        document.getElementById('total-variants').textContent = stats.total_variants || 0;
        document.getElementById('total-vouchers').textContent = stats.total_vouchers || 0;
    }
    
    // Render products table
    function renderProducts(products) {
        console.log('🎨 Rendering products:', products);
        productsTableBody.innerHTML = '';
        
        if (!products || products.length === 0) {
            console.log('ℹ️ No products to display');
            productsTableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-box text-4xl mb-2 text-gray-300"></i>
                        <p class="text-gray-600 mb-4">Belum ada produk</p>
                        <button id="add-first-product" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium transition-colors flex items-center space-x-2 mx-auto">
                            <i class="fas fa-plus"></i>
                            <span>Tambah Produk Pertama</span>
                        </button>
                    </td>
                </tr>
            `;
            
            document.getElementById('add-first-product').addEventListener('click', () => {
                addProductBtn.click();
            });
            return;
        }
        
        products.forEach(product => {
            console.log('📝 Rendering product:', product);
            
            // Brand row
            const brandRow = document.createElement('tr');
            brandRow.className = 'brand-row';
            brandRow.innerHTML = `
                <td class="px-4 py-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center text-white">
                            <i class="fas fa-box"></i>
                        </div>
                        <div>
                            <div class="font-bold text-gray-900">${product.brand_name}</div>
                            <div class="text-gray-500 text-sm">${product.brand_description || '-'}</div>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        ${product.category ? product.category.name : 'No Category'}
                    </span>
                </td>
                <td class="px-4 py-3 text-sm text-gray-500">-</td>
                <td class="px-4 py-3 text-sm text-gray-500">-</td>
                <td class="px-4 py-3 text-sm text-gray-500">-</td>
                <td class="px-4 py-3 text-sm text-gray-500">-</td>
                <td class="px-4 py-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${product.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                        ${product.status === 'active' ? 'Aktif' : 'Nonaktif'}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center space-x-2">
                        <button class="text-blue-600 hover:text-blue-800 edit-product" data-id="${product.id}">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="text-red-600 hover:text-red-800 delete-product" data-id="${product.id}">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            `;
            productsTableBody.appendChild(brandRow);
    
            // Variant rows
            if (product.variants && product.variants.length > 0) {
                product.variants.forEach(variant => {
                    const finalPrice = calculateFinalPrice(variant);
                    const hasDiscount = variant.discount_enabled;
    
                    const variantRow = document.createElement('tr');
                    variantRow.className = 'variant-row';
                    variantRow.innerHTML = `
                        <td class="px-4 py-3 pl-12">
                            <div class="flex items-center space-x-3">
                                <div class="w-2 h-2 bg-gray-400 rounded-full"></div>
                                <div>
                                    <div class="font-medium text-gray-700">${variant.name}</div>
                                    <div class="text-gray-400 text-xs">${product.brand_name}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">-</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                ${formatDuration(variant.duration)}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm text-gray-900">${formatCurrency(variant.price)}</div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="text-sm font-bold ${hasDiscount ? 'text-green-600' : 'text-gray-900'}">
                                ${formatCurrency(finalPrice)}
                            </div>
                            ${hasDiscount ? `
                                <div class="text-xs text-green-600">
                                    Diskon ${variant.discount_type === 'percentage' ? 
                                    `${variant.discount_value}%` : 
                                    formatCurrency(variant.discount_value)}
                                </div>
                            ` : ''}
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${variant.stock > 10 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                ${variant.stock}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Aktif
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-2">
                                <button class="text-blue-600 hover:text-blue-800 edit-variant" data-product-id="${product.id}" data-variant-id="${variant.id}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="text-red-600 hover:text-red-800 delete-variant" data-product-id="${product.id}" data-variant-id="${variant.id}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    `;
                    productsTableBody.appendChild(variantRow);
                });
            }
        });
    
        attachProductEventListeners();
        console.log('✅ Products table rendered successfully');
    }
    
    // Calculate final price
    function calculateFinalPrice(variant) {
        if (!variant.discount_enabled) {
            return variant.price;
        }
        
        if (variant.discount_type === 'percentage') {
            return variant.price - (variant.price * variant.discount_value / 100);
        } else {
            return Math.max(0, variant.price - variant.discount_value);
        }
    }
    
    // Render vouchers
    function renderVouchers(vouchers) {
        console.log('🎨 Rendering vouchers:', vouchers);
        vouchersContainer.innerHTML = '';
        
        if (!vouchers || vouchers.length === 0) {
            vouchersContainer.innerHTML = `
                <div class="col-span-3 text-center py-8 text-gray-500">
                    <i class="fas fa-tag text-4xl mb-2 text-gray-300"></i>
                    <p class="text-gray-600 mb-4">Belum ada voucher</p>
                    <button class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors" onclick="document.getElementById('add-voucher-btn').click()">
                        <i class="fas fa-plus mr-2"></i>Tambah Voucher Pertama
                    </button>
                </div>
            `;
            return;
        }
        
        vouchers.forEach(voucher => {
            const voucherCard = document.createElement('div');
            voucherCard.className = 'bg-white rounded-lg shadow border border-gray-200 p-4';
            voucherCard.innerHTML = `
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 mb-2">
                            ${voucher.code}
                        </span>
                        <h4 class="font-bold text-gray-900">${voucher.discount_value}${voucher.discount_type === 'percentage' ? '%' : ' Rp'}</h4>
                        <p class="text-sm text-gray-600">${voucher.type === 'universal' ? 'Semua Produk' : 'Produk Tertentu'}</p>
                    </div>
                    <button class="text-red-500 hover:text-red-700 delete-voucher" data-id="${voucher.id}">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                <div class="space-y-1 text-xs text-gray-600">
                    <div class="flex justify-between">
                        <span>Maks Penggunaan:</span>
                        <span class="font-medium">${voucher.max_usage}x</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Min Belanja:</span>
                        <span class="font-medium">${formatCurrency(voucher.min_purchase)}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Periode:</span>
                        <span class="font-medium">${new Date(voucher.start_date).toLocaleDateString('id-ID')} - ${new Date(voucher.end_date).toLocaleDateString('id-ID')}</span>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${voucher.status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                        ${voucher.status === 'active' ? 'Aktif' : 'Nonaktif'}
                    </span>
                </div>
            `;
            vouchersContainer.appendChild(voucherCard);
        });
        
        // Attach event listeners untuk delete voucher
        document.querySelectorAll('.delete-voucher').forEach(button => {
            button.addEventListener('click', async (e) => {
                const voucherId = e.target.closest('.delete-voucher').dataset.id;
                
                if (confirm('Yakin ingin menghapus voucher ini?')) {
                    try {
                        const response = await fetch(`${BASE_URL}/backend/product/voucher/${voucherId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            await loadVouchers();
                            alert(result.message);
                        } else {
                            alert(result.message || 'Error deleting voucher');
                        }
                    } catch (error) {
                        console.error('Error deleting voucher:', error);
                        alert('Error deleting voucher');
                    }
                }
            });
        });
    }
    
    // Attach event listeners untuk products
    function attachProductEventListeners() {
        // Edit product
        document.querySelectorAll('.edit-product').forEach(button => {
            button.addEventListener('click', async (e) => {
                const productId = e.target.closest('.edit-product').dataset.id;
                await loadProductForEdit(productId);
            });
        });
    
        // Delete product
        document.querySelectorAll('.delete-product').forEach(button => {
            button.addEventListener('click', async (e) => {
                const productId = e.target.closest('.delete-product').dataset.id;
                
                if (confirm('Yakin ingin menghapus brand ini?')) {
                    try {
                        const response = await fetch(`${BASE_URL}/backend/product/${productId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            }
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            await loadProducts();
                            alert(result.message);
                        } else {
                            alert(result.message || 'Error deleting product');
                        }
                    } catch (error) {
                        console.error('Error deleting product:', error);
                        alert('Error deleting product');
                    }
                }
            });
        });
    }
    
    // Load product data untuk edit
    async function loadProductForEdit(productId) {
        try {
            const response = await fetch(`${BASE_URL}/backend/product/${productId}/edit`);
            const data = await response.json();
            
            if (data.success && data.data) {
                const product = data.data;
                
                // Isi form dengan data product
                document.getElementById('product_id').value = product.id;
                document.querySelector('input[name="brand_name"]').value = product.brand_name;
                document.querySelector('select[name="category_id"]').value = product.category_id || '';
                document.querySelector('textarea[name="brand_description"]').value = product.brand_description || '';
                
                // Clear variants container
                variantsContainer.innerHTML = '';
                
                // Add variants
                if (product.variants && product.variants.length > 0) {
                    product.variants.forEach(variant => {
                        addVariantWithData(variant);
                    });
                } else {
                    addVariant();
                }
                
                document.getElementById('product-modal-title').textContent = 'Edit Brand dengan Varian';
                openModal(productModal);
            } else {
                alert('Error loading product data: ' + data.message);
            }
            
        } catch (error) {
            console.error('Error loading product for edit:', error);
            alert('Error loading product data');
        }
    }
    
    // Add variant dengan data
    function addVariantWithData(variant) {
        const variantClone = variantTemplate.content.cloneNode(true);
        const variantElement = variantClone.querySelector('.variant-item');
        
        // Isi data variant
        variantElement.querySelector('input[name="variant_name[]"]').value = variant.name;
        variantElement.querySelector('input[name="variant_duration[]"]').value = variant.duration;
        variantElement.querySelector('input[name="variant_price[]"]').value = variant.price;
        variantElement.querySelector('input[name="variant_stock[]"]').value = variant.stock;
        
        // Handle discount fields
        const discountToggle = variantElement.querySelector('.variant-discount-toggle');
        const discountFields = variantElement.querySelector('.variant-discount-fields');
        
        if (variant.discount_enabled) {
            discountToggle.checked = true;
            discountFields.classList.remove('hidden');
            variantElement.querySelector('select[name="variant_discount_type[]"]').value = variant.discount_type;
            variantElement.querySelector('input[name="variant_discount_value[]"]').value = variant.discount_value;
        }
        
        // Add event listener for discount toggle
        discountToggle.addEventListener('change', function() {
            if (this.checked) {
                discountFields.classList.remove('hidden');
            } else {
                discountFields.classList.add('hidden');
            }
        });
        
        // Add event listener for remove button
        const removeBtn = variantElement.querySelector('.remove-variant');
        removeBtn.addEventListener('click', function() {
            if (variantsContainer.children.length > 1) {
                variantElement.remove();
            } else {
                alert('Minimal harus ada 1 varian!');
            }
        });
        
        variantsContainer.appendChild(variantElement);
    }
    
    // Add variant function
    function addVariant() {
        const variantClone = variantTemplate.content.cloneNode(true);
        const variantElement = variantClone.querySelector('.variant-item');
        
        // Add event listener for discount toggle
        const discountToggle = variantElement.querySelector('.variant-discount-toggle');
        const discountFields = variantElement.querySelector('.variant-discount-fields');
        
        discountToggle.addEventListener('change', function() {
            if (this.checked) {
                discountFields.classList.remove('hidden');
            } else {
                discountFields.classList.add('hidden');
            }
        });
        
        // Add event listener for remove button
        const removeBtn = variantElement.querySelector('.remove-variant');
        removeBtn.addEventListener('click', function() {
            if (variantsContainer.children.length > 1) {
                variantElement.remove();
            } else {
                alert('Minimal harus ada 1 varian!');
            }
        });
        
        variantsContainer.appendChild(variantElement);
    }
    
    // Modal functions
    function openModal(modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    
    function closeModal(modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
    
    // Event Listeners
    addProductBtn.addEventListener('click', () => {
        productForm.reset();
        productForm.querySelector('input[name="product_id"]').value = '';
        document.getElementById('product-modal-title').textContent = 'Tambah Brand dengan Varian';
        
        // Clear variants and add one default
        variantsContainer.innerHTML = '';
        addVariant();
        
        openModal(productModal);
    });
    
    addVoucherBtn.addEventListener('click', () => {
        voucherForm.reset();
        voucherForm.querySelector('input[name="voucher_id"]').value = '';
        loadProductsForVoucher(); // Load produk untuk pilihan
        openModal(voucherModal);
    });
    
    addVariantBtn.addEventListener('click', addVariant);
    
    document.querySelectorAll('.close-modal').forEach(button => {
        button.addEventListener('click', (e) => {
            const modal = e.target.closest('.modal');
            closeModal(modal);
        });
    });
    
    // Handler untuk toggle jenis voucher
    document.getElementById('voucher-type').addEventListener('change', function() {
        const specificField = document.getElementById('specific-products-field');
        if (this.value === 'specific') {
            specificField.classList.remove('hidden');
        } else {
            specificField.classList.add('hidden');
        }
    });
    
    // Product form submission
    productForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = new FormData(productForm); // <-- biar file ikut terkirim
    const productId = formData.get('product_id');

    try {
        const url = productId
            ? `${BASE_URL}/backend/product/${productId}`
            : `${BASE_URL}/backend/product`;

        const method = productId ? 'POST' : 'POST'; 
        // kalau pakai Laravel, untuk update via FormData bisa kirim _method=PUT

        if (productId) {
            formData.append('_method', 'PUT');
        }

        const response = await fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
                // JANGAN pakai 'Content-Type': 'application/json'
                // biar browser otomatis set multipart/form-data
            },
            body: formData
        });

        const result = await response.json();

        if (result.success) {
            await loadProducts();
            closeModal(productModal);
            alert(result.message);
        } else {
            alert(result.message || 'Error saving product');
        }
    } catch (error) {
        console.error('Error saving product:', error);
        alert('Error saving product: ' + error.message);
    }
});


    // Voucher form submission
    voucherForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        const formData = new FormData(voucherForm);
        const voucherData = {
            voucher_code: formData.get('voucher_code'),
            discount_type: formData.get('discount_type'),
            discount_value: formData.get('discount_value'),
            max_usage: formData.get('max_usage'),
            min_purchase: formData.get('min_purchase') || 0,
            start_date: formData.get('start_date'),
            end_date: formData.get('end_date'),
            voucher_type: formData.get('voucher_type'),
            applicable_products: formData.get('voucher_type') === 'specific' ? 
                Array.from(document.querySelectorAll('input[name="applicable_products[]"]:checked')).map(cb => cb.value) : 
                []
        };
        
        try {
            const response = await fetch(`${BASE_URL}/backend/product/voucher`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(voucherData)
            });
            
            const result = await response.json();
            
            if (result.success) {
                await loadVouchers();
                closeModal(voucherModal);
                alert(result.message);
            } else {
                alert(result.message || 'Error saving voucher');
            }
        } catch (error) {
            console.error('Error saving voucher:', error);
            alert('Error saving voucher: ' + error.message);
        }
    });
    
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        console.log('🚀 Initializing products management system...');
        loadProducts();
        loadVouchers();
    });
</script>
@endsection