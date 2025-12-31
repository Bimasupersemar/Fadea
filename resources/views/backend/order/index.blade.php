@extends('backend.layout.main')
@section('main')
<!-- Stats Grid -->
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Total Orders -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Total Pesanan</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="total-orders">0</h3>
                <div class="flex items-center">
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-arrow-up mr-0.5 text-xs"></i>8.2%
                    </span>
                    <span class="text-gray-500 text-xs ml-1">vs bulan lalu</span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-green-400 to-green-600 p-2 rounded-lg shadow">
                <i class="fas fa-shopping-cart text-white"></i>
            </div>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Menunggu Diproses</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="pending-orders">0</h3>
                <div class="flex items-center">
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-clock mr-0.5 text-xs"></i>Perlu Tindakan
                    </span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 p-2 rounded-lg shadow">
                <i class="fas fa-clock text-white"></i>
            </div>
        </div>
    </div>

    <!-- Completed Orders -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Selesai</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="completed-orders">0</h3>
                <div class="flex items-center">
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-check mr-0.5 text-xs"></i>92%
                    </span>
                    <span class="text-gray-500 text-xs ml-1">success rate</span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-blue-400 to-blue-600 p-2 rounded-lg shadow">
                <i class="fas fa-check-circle text-white"></i>
            </div>
        </div>
    </div>

    <!-- Revenue Today -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Pendapatan Hari Ini</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="revenue-today">Rp 0</h3>
                <div class="flex items-center">
                    <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-chart-line mr-0.5 text-xs"></i>15.3%
                    </span>
                    <span class="text-gray-500 text-xs ml-1">vs kemarin</span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-purple-400 to-purple-600 p-2 rounded-lg shadow">
                <i class="fas fa-wallet text-white"></i>
            </div>
        </div>
    </div>
</div>

<!-- Action Buttons & Search -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Manajemen Pesanan</h2>
        <p class="text-gray-600 text-sm">Kelola semua pesanan dan proses pengiriman akun</p>
    </div>
    <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <div class="relative">
            <input type="text" id="search-orders" placeholder="Cari pesanan..." class="w-full sm:w-64 pl-9 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent text-sm">
            <i class="fas fa-search absolute left-2.5 top-2.5 text-gray-400 text-sm"></i>
        </div>
        <button id="export-orders" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2 text-sm">
            <i class="fas fa-download"></i>
            <span>Export</span>
        </button>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white rounded-xl shadow border border-gray-100 p-4 mb-6">
    <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
        <div class="flex flex-wrap gap-2">
            <button class="filter-btn bg-purple-600 text-white py-1.5 px-3 rounded-full text-xs font-medium transition-colors" data-filter="all">
                Semua Pesanan
            </button>
            <button class="filter-btn bg-gray-100 text-gray-700 hover:bg-purple-600 hover:text-white py-1.5 px-3 rounded-full text-xs font-medium transition-colors" data-filter="pending">
                Menunggu Pembayaran
            </button>
            <button class="filter-btn bg-gray-100 text-gray-700 hover:bg-purple-600 hover:text-white py-1.5 px-3 rounded-full text-xs font-medium transition-colors" data-filter="paid">
                Sudah Bayar
            </button>
            <button class="filter-btn bg-gray-100 text-gray-700 hover:bg-purple-600 hover:text-white py-1.5 px-3 rounded-full text-xs font-medium transition-colors" data-filter="processing">
                Diproses
            </button>
            <button class="filter-btn bg-gray-100 text-gray-700 hover:bg-purple-600 hover:text-white py-1.5 px-3 rounded-full text-xs font-medium transition-colors" data-filter="completed">
                Selesai
            </button>
            <button class="filter-btn bg-gray-100 text-gray-700 hover:bg-purple-600 hover:text-white py-1.5 px-3 rounded-full text-xs font-medium transition-colors" data-filter="cancelled">
                Dibatalkan
            </button>
        </div>
        
        <div class="sm:ml-auto flex gap-2">
            <select id="sort-orders" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                <option value="newest">Terbaru</option>
                <option value="oldest">Terlama</option>
                <option value="amount">Total Tertinggi</option>
                <option value="customer">Nama Pelanggan</option>
            </select>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden mb-8">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200" id="orders-table-body">
                <!-- Data pesanan akan dimuat di sini -->
            </tbody>
        </table>
    </div>
</div>

<!-- Order Detail Modal -->
<div id="order-modal" class="modal hidden">
    <div class="modal-content" style="max-width: 700px;">
        <div class="p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-bold text-gray-800" id="order-modal-title">Detail Pesanan</h3>
                    <p class="text-gray-600 text-sm" id="order-id">#FA00000</p>
                </div>
                <button class="text-gray-400 hover:text-gray-600 close-modal p-2 rounded-full hover:bg-gray-100">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div class="space-y-6">
                <!-- Order Status & Timeline -->
                <div class="bg-gray-50 rounded-xl p-5 border border-gray-200">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="font-semibold text-gray-800">Status Pesanan</h4>
                        <div id="order-status-badge" class="px-3 py-1 rounded-full text-sm font-medium">-</div>
                    </div>
                    
                    <!-- Order Timeline -->
                    <div class="relative pl-9 space-y-6">
    <!-- Garis timeline -->

    <!-- Pesanan Dibuat -->
    <div class="timeline-step relative">
        <div class="absolute -left-11 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white text-sm z-10">
            <i class="fas fa-check"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-800">Pesanan Dibuat</p>
            <p class="text-xs text-gray-500 mt-1" id="timeline-waiting">-</p>
        </div>
    </div>

    <!-- Pembayaran Dikonfirmasi -->
    <div class="timeline-step relative">
        <div class="absolute -left-11 w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm z-10">
            <i class="fas fa-money-bill"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-800">Pembayaran Dikonfirmasi</p>
            <p class="text-xs text-gray-500 mt-1" id="timeline-processing">-</p>
        </div>
    </div>


    <!-- Akun Dikirim -->
    <div class="timeline-step relative">
        <div class="absolute -left-11 w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center text-white text-sm z-10">
            <i class="fas fa-paper-plane"></i>
        </div>
        <div>
            <p class="text-sm font-medium text-gray-800">Akun Dikirim</p>
            <p class="text-xs text-gray-500 mt-1" id="timeline-completed">-</p>
        </div>
    </div>
</div>
                </div>

                <!-- Order Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Customer Info -->
                    <div class="bg-white border border-gray-200 rounded-xl p-5">
                        <h4 class="font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-user mr-2 text-blue-500"></i>
                            Informasi Pelanggan
                        </h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                                <p class="text-gray-900 font-medium" id="customer-name">-</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <p class="text-gray-900 font-medium" id="customer-email">-</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp</label>
                                <p class="text-gray-900 font-medium" id="customer-phone">-</p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Info -->
                    <div class="bg-white border border-gray-200 rounded-xl p-5">
                        <h4 class="font-semibold text-gray-800 mb-4 flex items-center">
                            <i class="fas fa-shopping-cart mr-2 text-blue-500"></i>
                            Informasi Pesanan
                        </h4>
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pesan</label>
                                <p class="text-gray-900 font-medium" id="order-date">-</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                                <p class="text-gray-900 font-medium" id="payment-method">-</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">No. Referensi</label>
                                <p class="text-gray-900 font-medium" id="payment-reference">-</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
               <!-- Order Items -->
<div class="bg-white border border-gray-200 rounded-xl p-5">
    <h4 class="font-semibold text-gray-800 mb-4 flex items-center">
        <i class="fas fa-box mr-2 text-blue-500"></i>
        Detail Produk
    </h4>
    <div id="items-container" class="space-y-4">
        <!-- Item pesanan akan dimuat di sini oleh JavaScript -->
    </div>
</div>

                <!-- Order Summary -->
                <div class="bg-white border border-gray-200 rounded-xl p-5">
                    <h4 class="font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-receipt mr-2 text-blue-500"></i>
                        Ringkasan Pembayaran
                    </h4>
                    <div class="space-y-3">
                        <div class="flex justify-between py-2">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="text-gray-800 font-medium" id="subtotal">-</span>
                        </div>
                        <div class="flex justify-between py-2 border-t border-gray-100">
                            <span class="text-gray-600">Diskon</span>
                            <span class="text-green-600 font-medium" id="discount">-</span>
                        </div>
                        <div class="flex justify-between py-3 border-t border-gray-200 mt-2">
                            <span class="text-gray-800 font-bold text-lg">Total</span>
                            <span class="text-gray-800 font-bold text-lg" id="order-total">-</span>
                        </div>
                    </div>
                </div>

                <!-- Account Details (for completed orders) -->
                <div id="account-details" class="bg-white border border-gray-200 rounded-xl p-5 hidden">
                    <h4 class="font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-key mr-2 text-blue-500"></i>
                        Detail Akun
                    </h4>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center space-x-2 mb-3">
                            <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            <span class="font-medium text-green-800">Akun telah dikirim ke pelanggan</span>
                        </div>
                        <div class="space-y-3 text-sm">
                            <div class="flex items-center">
                                <label class="font-medium text-gray-700 w-40">Username/Email:</label>
                                <span class="text-gray-900 font-medium ml-2" id="account-username">-</span>
                            </div>
                            <div class="flex items-center">
                                <label class="font-medium text-gray-700 w-40">Password:</label>
                                <span class="text-gray-900 font-medium ml-2" id="account-password">-</span>
                            </div>
                            <div class="flex items-start">
                                <label class="font-medium text-gray-700 w-40">Catatan:</label>
                                <span class="text-gray-900 ml-2 flex-1" id="account-notes">-</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="border-t border-gray-200 pt-6">
                    <div class="flex flex-col sm:flex-row gap-3">
                        <button id="process-order" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg font-medium transition-colors flex items-center justify-center space-x-2">
                            <i class="fas fa-cog"></i>
                            <span>Proses Pesanan</span>
                        </button>
                        <button id="send-account" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-3 px-4 rounded-lg font-medium transition-colors flex items-center justify-center space-x-2">
                            <i class="fas fa-paper-plane"></i>
                            <span>Kirim Akun</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Process Order Modal -->
<div id="whatsapp-modal" class="modal">
    <div class="modal-content" style="max-width: 500px;">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">Proses Pesanan</h3>
                <button class="text-gray-400 hover:text-gray-600 close-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="whatsapp-form" class="space-y-4">
    <input type="hidden" id="process-order-id">

    <!-- Dynamic rows -->
    <div id="product-summary" class="bg-purple-50 p-3 rounded-lg text-sm mb-4"></div>
    <div id="account-rows" class="space-y-4">
        <div class="account-row p-4 border border-gray-200 rounded-lg relative">

            <button type="button" class="remove-row absolute top-2 right-2 text-red-500 hover:text-red-700 hidden">
                <i class="fas fa-times"></i>
            </button>

            <label class="block text-sm font-medium text-gray-700 mb-1">Email Akun *</label>
            <input type="text" name="username[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">

            <label class="block text-sm font-medium text-gray-700 mb-1 mt-3">Password Akun *</label>
            <input type="text" name="password[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">

            <label class="block text-sm font-medium text-gray-700 mb-1 mt-3">Catatan (Opsional)</label>
            <textarea name="notes[]" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent"></textarea>
        </div>
    </div>

    <!-- Tombol tambah akun -->
    <button type="button" id="add-account-row"
        class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-lg font-medium">
        + Tambah Akun
    </button>

    <div class="flex justify-end space-x-3 pt-4">
        <button type="button" class="px-4 py-2 text-gray-600 hover:text-gray-800 close-modal">Batal</button>
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
            Simpan & Kirim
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

    .status-badge {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .order-timeline .completed {
        color: #10B981;
    }

    .order-timeline .pending {
        color: #6B7280;
    }
</style>

<script>
    // Data statis pesanan
    
    let orders = [];

async function fetchOrders() {
    try {
        const response = await fetch('/orders');
        orders = await response.json();
        calculateStats();
        renderOrders();
    } catch (error) {
        console.error('Gagal mengambil data orders:', error);
    }
}

fetchOrders();


    // DOM Elements
    const ordersTableBody = document.getElementById('orders-table-body');
    const orderModal = document.getElementById('order-modal');
    const processModal = document.getElementById('whatsapp-modal');
    const searchInput = document.getElementById('search-orders');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const sortSelect = document.getElementById('sort-orders');
    const exportBtn = document.getElementById('export-orders');

    // Format currency
    function formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(amount);
    }

    // Format datetime
    function formatDateTime(dateTimeString) {
        const options = { 
            day: 'numeric', 
            month: 'short', 
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        };
        return new Date(dateTimeString).toLocaleDateString('id-ID', options);
    }

    // Format date only
    function formatDate(dateTimeString) {
        const options = { 
            day: 'numeric', 
            month: 'short', 
            year: 'numeric'
        };
        return new Date(dateTimeString).toLocaleDateString('id-ID', options);
    }

    // Calculate statistics
    // Calculate statistics
function calculateStats() {
    const totalOrders = orders.length;
    const pendingOrders = orders.filter(o => o.order_status === 'pending').length;
    const completedOrders = orders.filter(o => o.order_status === 'completed').length;
    
    // Calculate today's revenue
    const today = new Date().toDateString();
    const revenueToday = orders
        .filter(order => {
            const orderDate = new Date(order.created_at).toDateString();
            return orderDate === today && (order.order_status === 'completed' || order.order_status === 'processing' || order.order_status === 'paid');
        })
        .reduce((total, order) => total + order.amount, 0);

    document.getElementById('total-orders').textContent = totalOrders;
    document.getElementById('pending-orders').textContent = pendingOrders;
    document.getElementById('completed-orders').textContent = completedOrders;
    document.getElementById('revenue-today').textContent = formatCurrency(revenueToday);
}

    // Get status badge
    function getStatusBadge(status) {
        const statusConfig = {
            expired: { class: 'bg-red-100 text-red-800', text: 'Expired', icon: 'fas fa-clock' },
            pending: { class: 'bg-yellow-100 text-yellow-800', text: 'Menunggu Bayar', icon: 'fas fa-clock' },
            processing: { class: 'bg-purple-100 text-purple-800', text: 'Sudah Bayar', icon: 'fas fa-check' },
            completed: { class: 'bg-green-100 text-green-800', text: 'Selesai', icon: 'fas fa-check-circle' },
            cancelled: { class: 'bg-red-100 text-red-800', text: 'Dibatalkan', icon: 'fas fa-times-circle' }
        };
        
        const config = statusConfig[status] || statusConfig.pending;
        return `<span class="status-badge ${config.class} flex items-center space-x-1"><i class="${config.icon} text-xs"></i><span>${config.text}</span></span>`;
    }

    // Get payment method badge
    function getPaymentMethodBadge(method) {
        const methodConfig = {
            'QRIS': { class: 'bg-purple-100 text-purple-800', icon: 'fas fa-qrcode' },
            'DANA': { class: 'bg-blue-100 text-blue-800', icon: 'fas fa-wallet' },
            'BCA Transfer': { class: 'bg-green-100 text-green-800', icon: 'fas fa-university' },
            'Mandiri Transfer': { class: 'bg-red-100 text-red-800', icon: 'fas fa-university' }
        };
        
        const config = methodConfig[method] || methodConfig.QRIS;
        return `<span class="inline-flex items-center space-x-1 px-2 py-1 rounded-full text-xs ${config.class}"><i class="${config.icon}"></i><span>${method}</span></span>`;
    }

    // Render orders table
  // Render orders table
function renderOrders(filteredOrders = orders) {
    ordersTableBody.innerHTML = '';

    if (filteredOrders.length === 0) {
        ordersTableBody.innerHTML = `
            <tr>
                <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                    <i class="fas fa-shopping-cart text-3xl text-gray-300 mb-2"></i>
                    <p>Tidak ada pesanan yang ditemukan</p>
                </td>
            </tr>
        `;
        return;
    }

    filteredOrders.forEach(order => {
        // Buat baris pertama
        const row = document.createElement('tr');
        row.className = 'hover:bg-gray-50 transition-colors duration-200';

        row.innerHTML = `
            <td class="px-4 py-3 align-top">
                <div class="font-medium text-gray-900">${order.id}</div>
                <div class="text-gray-500 text-xs">${getPaymentMethodBadge(order.payment_method)}</div>
            </td>

            <td class="px-4 py-3 align-top">
                <div class="font-medium text-gray-900">${order.customer_name}</div>
                <div class="text-gray-500 text-xs">${order.customer_email ?? '-'}</div>
            </td>

         <td class="px-4 py-3">
    ${order.items && order.items.length > 0
        ? order.items
            .map(item => {
                return `
                    <div class="space-y-1">
                        <div class="font-medium text-gray-900">${item.product_name}</div>
                        <div class="text-gray-500 text-xs">${item.variant_name ?? ''}</div>
                    </div>
                `;
            })
            .join('')
        : '-'
    }
</td>


            <td class="px-4 py-3 align-top">
                <div class="text-sm text-gray-900">${formatDate(order.created_at)}</div>
                <div class="text-gray-500 text-xs">${new Date(order.created_at).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })}</div>
            </td>

            <td class="px-4 py-3 align-top">
                <div class="font-bold text-gray-900">${formatCurrency(order.amount)}</div>
                ${order.discount > 0 ? `<div class="text-green-600 text-xs">Diskon ${formatCurrency(order.discount)}</div>` : ''}
            </td>

            <td class="px-4 py-3 align-top">
                ${getStatusBadge(order.order_status)}
            </td>

          <td class="px-4 py-3 align-top"> 
    <div class="flex items-center space-x-2">

        ${order.order_status === 'processing' ? `
            <button class="text-blue-600 hover:text-blue-800 view-order" 
                data-action="view" 
                data-id="${order.id}" 
                title="Lihat Detail">
                <i class="fas fa-eye"></i>
            </button>

            <button data-action="whatsapp" 
                data-id="${order.id}" 
                class="text-green-600 hover:text-green-800">
                <i class="fab fa-whatsapp"></i>
            </button>

            
        ` : ''}
        ${order.order_status === 'waiting' ? `
            <button class="text-blue-600 hover:text-blue-800 view-order" 
                data-action="view" 
                data-id="${order.id}" 
                title="Lihat Detail">
                <i class="fas fa-eye"></i>
            </button>

            
        ` : ''}
        ${order.order_status === 'completed' ? `
            <button class="text-blue-600 hover:text-blue-800 view-order" 
                data-action="view" 
                data-id="${order.id}" 
                title="Lihat Detail">
                <i class="fas fa-eye"></i>
            </button>

            
        ` : ''}

    </div>
</td>

        `;

        ordersTableBody.appendChild(row);
    });
}


    // Show order detail

    
function showOrderDetail(orderId) {
    const order = orders.find(o => o.id == orderId);
    if (!order) {
        console.error("Order tidak ditemukan:", orderId);
        return;
    }

    // === Basic Info ===
    document.getElementById('order-id').textContent = `#${order.id}`;
    document.getElementById('order-status-badge').innerHTML = getStatusBadge(order.order_status || 'waiting');

    // === Timeline ===

order.timeline = {
    waiting: order.created_at,
    processing: order.paid_at,
    completed: order.order_status === 'completed'
        ? order.updated_at
        : null
};


  const timelineMap = {
    waiting: 'timeline-waiting',
    processing: 'timeline-processing',
    completed: 'timeline-completed'
};

Object.entries(timelineMap).forEach(([key, id]) => {
    const el = document.getElementById(id);
    if (el) {
        el.textContent = order.timeline?.[key]
            ? formatDateTime(order.timeline[key])
            : '-';
    }
});


    // === Customer Info ===
    document.getElementById('customer-name').textContent = order.customer_name || '-';
    document.getElementById('customer-email').textContent = order.customer_email || '-';
    document.getElementById('customer-phone').textContent = order.customer_phone || '-';

    // === Order Info ===
    document.getElementById('order-date').textContent = order.created_at ? formatDateTime(order.created_at) : '-';
    document.getElementById('payment-method').textContent = order.payment_method || '-';
    document.getElementById('payment-reference').textContent = order.payment_reference || '-';

    // === Order Items ===
    const itemsContainer = document.getElementById("items-container");
    if (!itemsContainer) {
        console.error("Element #items-container tidak ditemukan!");
        return;
    }

    if (order.items && order.items.length > 0) {
        itemsContainer.innerHTML = '';
        order.items.forEach(item => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'flex justify-between items-start p-4 bg-gray-50 rounded-lg border border-gray-200';
            itemDiv.innerHTML = `
                <div class="flex-1">
                    <h5 class="font-semibold text-gray-800">${item.product_name || '-'}</h5>
                    <div class="flex flex-wrap gap-2 mt-2">
                        ${item.variant_name ? `
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-tag mr-1"></i> ${item.variant_name}
                            </span>
                        ` : ''}
                        ${item.duration ? `
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                <i class="fas fa-clock mr-1"></i> ${item.duration}
                            </span>
                        ` : ''}
                    </div>
                </div>
                <div class="text-right ml-4">
                    <div class="font-bold text-gray-800">${formatCurrency(item.price || 0)}</div>
                    <div class="text-sm text-gray-600 mt-1">Qty: ${item.quantity || 1}</div>
                    ${item.subtotal ? `<div class="text-sm mt-1">Subtotal: ${formatCurrency(item.subtotal)}</div>` : ''}
                </div>
            `;
            itemsContainer.appendChild(itemDiv);
        });
    } else {
        itemsContainer.innerHTML = `
            <div class="text-center py-8">
                <i class="fas fa-box-open text-gray-300 text-3xl mb-3"></i>
                <p class="text-gray-500">Tidak ada item dalam pesanan ini</p>
            </div>
        `;
    }

    // === Order Summary ===
    document.getElementById('subtotal').textContent = formatCurrency(order.amount || 0);
    document.getElementById('discount').textContent = order.discount > 0 ? `-${formatCurrency(order.discount)}` : '-';
    document.getElementById('order-total').textContent = formatCurrency((order.amount - (order.discount || 0)) || 0);

    // === Account Details ===
    const accountDetails = document.getElementById('account-details');
    if (order.account_details) {
        accountDetails.classList.remove('hidden');
        document.getElementById('account-username').textContent = order.account_details.username || '-';
        document.getElementById('account-password').textContent = order.account_details.password || '-';
        document.getElementById('account-notes').textContent = order.account_details.notes || '-';
    } else {
        accountDetails.classList.add('hidden');
    }

    // === Action Buttons Visibility ===
    const processBtn = document.getElementById('process-order');
    const sendBtn = document.getElementById('send-account');
    processBtn.classList.add('hidden');
    sendBtn.classList.add('hidden');

    if (order.order_status === 'sudahbayar') {
        processBtn.classList.remove('hidden');
    } else if (order.order_status === 'processing') {
        sendBtn.classList.remove('hidden');
    }

    // === Event Listeners untuk Tombol ===
    processBtn.onclick = () => openProcessModal(orderId);
    sendBtn.onclick = () => openWhatsAppModal(orderId);

    // === Tampilkan Modal ===
    orderModal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

    const rowsContainer = document.getElementById("account-rows");
const addBtn = document.getElementById("add-account-row");

addBtn.addEventListener("click", () => {
    const newRow = document.createElement("div");
    newRow.className = "account-row p-4 border border-gray-200 rounded-lg relative";

    newRow.innerHTML = `
        <button type="button" class="remove-row absolute top-2 right-2 text-red-500 hover:text-red-700">
            <i class="fas fa-times"></i>
        </button>

        <label class="block text-sm font-medium text-gray-700 mb-1">Username/Email Akun *</label>
        <input type="text" name="username[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600" required>

        <label class="block text-sm font-medium text-gray-700 mb-1 mt-3">Password Akun *</label>
        <input type="text" name="password[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600" required>

        <label class="block text-sm font-medium text-gray-700 mb-1 mt-3">Catatan (Opsional)</label>
        <textarea name="notes[]" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600"></textarea>
    `;

    rowsContainer.appendChild(newRow);

    updateRemoveButtons();
});

function updateRemoveButtons() {
    const rows = document.querySelectorAll(".account-row");
    const removeBtns = document.querySelectorAll(".remove-row");

    removeBtns.forEach(btn => btn.classList.remove("hidden"));

    if (rows.length === 1) {
        removeBtns[0].classList.add("hidden");
    }
}

// remove row
rowsContainer.addEventListener("click", (e) => {
    if (e.target.closest(".remove-row")) {
        e.target.closest(".account-row").remove();
        updateRemoveButtons();
    }
});

    // Open process modal
   function openProcessModal(orderId) {
    const order = orders.find(o => o.id == orderId); // pakai == untuk auto-convert

    if (!order) return;

document.getElementById('process-order-id').value = orderId;
    
    // Pre-fill form if account exists
    if (order.account_details) {
        document.getElementById('account-username-input').value = order.account_details.username || '';
        document.getElementById('account-password-input').value = order.account_details.password || '';
        document.getElementById('account-notes-input').value = order.account_details.notes || '';
    } else {
        document.getElementById('account-username-input').value = '';
        document.getElementById('account-password-input').value = '';
        document.getElementById('account-notes-input').value = '';
    }

    processModal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

    // Send account to customer
    function sendAccount(orderId) {
        const order = orders.find(o => o.id == orderId); // pakai == untuk auto-convert

        if (!order || !order.account) return;

        // Update order status and timeline
        order.status = 'completed';
        order.timeline.completed = new Date().toISOString();

        // Show success message
        alert(`Akun untuk pesanan ${orderId} berhasil dikirim ke ${order.customer.name}`);
        
        // Close modal and refresh
        closeModal(orderModal);
        calculateStats();
        renderOrders();
    }

    function convertToInternationalPhone(number) {
    number = number.trim();

    if (number.startsWith('+62')) {
        return number;                 // Sudah benar
    }
    if (number.startsWith('62')) {
        return '+' + number;           // Tambah "+"
    }
    if (number.startsWith('08')) {
        return '+62' + number.substring(1);  // 08xxxx → +628xxxx
    }

    return number; // fallback
}


    // Filter orders
   // Filter orders
function filterOrders() {
    const searchTerm = searchInput.value.toLowerCase();
    const activeFilter = document.querySelector('.filter-btn.bg-purple-600')?.getAttribute('data-filter') || 'all';
    
    let filtered = orders.filter(order => {
        const matchesSearch = 
            order.id.toLowerCase().includes(searchTerm) ||
            order.customer_name.toLowerCase().includes(searchTerm) ||
            (order.customer_email && order.customer_email.toLowerCase().includes(searchTerm)) ||
            (order.items && order.items.length > 0 && order.items[0].product_name.toLowerCase().includes(searchTerm));
        
        const matchesFilter = activeFilter === 'all' || order.order_status === activeFilter;
        
        return matchesSearch && matchesFilter;
    });

    // Sort orders
    const sortBy = sortSelect.value;
    filtered.sort((a, b) => {
        switch (sortBy) {
            case 'newest':
                return new Date(b.created_at) - new Date(a.created_at);
            case 'oldest':
                return new Date(a.created_at) - new Date(b.created_at);
            case 'amount':
                return b.amount - a.amount;
            case 'customer':
                return a.customer_name.localeCompare(b.customer_name);
            default:
                return 0;
        }
    });

    renderOrders(filtered);
}

    // Modal functions
    function openModal(modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // Fungsi untuk membuka modal WhatsApp
// ==== OPEN WHATSAPP MODAL ====
function openWhatsAppModal(orderId) {
    const order = orders.find(o => o.id == orderId);
    if (!order) return;

    document.getElementById('process-order-id').value = orderId;

    const productSummary = document.getElementById("product-summary");
    const rowsContainer = document.getElementById("account-rows");

    // ============================
    // 1. Tampilkan daftar produk
    // ============================
    productSummary.innerHTML = `
        <h4 class="font-semibold text-purple-700 mb-2">Produk yang dibeli:</h4>
        <ul class="list-disc ml-5 space-y-1">
            ${order.items
                .map(
                    item => `
                <li>
                    <span class="font-medium">${item.product_name}</span>
                    <span class="text-gray-500 text-xs">${item.variant_name ?? ''}</span>
                </li>
            `
                )
                .join("")}
        </ul>
    `;

    // ============================
    // 2. Generate Form Akun
    // ============================
    rowsContainer.innerHTML = "";

    order.items.forEach((item, index) => {
        const row = document.createElement("div");
        row.className =
            "account-row p-4 border border-gray-200 rounded-lg bg-gray-50";

        row.innerHTML = `
            <h4 class="font-semibold text-purple-700 mb-3">
                ${item.product_name} 
                <span class="text-gray-500 text-xs">${item.variant_name ?? ''}</span>
            </h4>

            <label class="block text-sm font-medium text-gray-700 mb-1">Username/Email *</label>
            <input type="text" name="username[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600" >

            <label class="block text-sm font-medium text-gray-700 mb-1 mt-3">Password *</label>
            <input type="text" name="password[]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600" >

             <label class="block text-sm font-medium text-gray-700 mb-1 mt-3">Catatan/Link</label>
            <textarea name="notes[]" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent"></textarea>

            <input type="hidden" name="product_name[]" value="${item.product_name}">
            <input type="hidden" name="variant_name[]" value="${item.variant_name ?? ''}">
        `;

        rowsContainer.appendChild(row);
    });

    // ============================
    // 3. Generate Pesan WhatsApp
    // ============================
    let waText = `Halo ${order.customer_name}, berikut detail pesanan Anda (#${order.id}):\n\n`;

    order.items.forEach(item => {
        waText += `• ${item.product_name} ${item.variant_name ?? ''}\n`;
    });

    waText += `\nSilakan cek detail akun di bawah ini setelah admin mengirimkan.\n`;

    // simpan ke hidden field (pastikan punya field ini)
    const msgField = document.getElementById("whatsapp-message");
    if (msgField) msgField.value = waText;

    // ============================
    // 4. Buka Modal
    // ============================
    document.getElementById('whatsapp-modal').classList.add('active');
    document.body.style.overflow = 'hidden';
}




// Fungsi closeModal
function closeModal(modal) {
    modal.classList.remove("active");
    document.body.style.overflow = "auto";
}


    // Event Listeners
    searchInput.addEventListener('input', filterOrders);

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => {
                b.classList.remove('bg-purple-600', 'text-white');
                b.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-purple-600', 'hover:text-white');
            });
            
            this.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-purple-600', 'hover:text-white');
            this.classList.add('bg-purple-600', 'text-white');
            
            filterOrders();
        });
    });

    sortSelect.addEventListener('change', filterOrders);

    document.querySelectorAll('.close-modal').forEach(button => {
        button.addEventListener('click', (e) => {
            const modal = e.target.closest('.modal');
            closeModal(modal);
        });
    });

    exportBtn.addEventListener('click', () => {
        alert('Fitur export akan mengunduh data pesanan dalam format CSV');
    });

    // Process form submission
    

    // Initialize
    calculateStats();
    renderOrders();
   // ==== EVENT DELEGATION FOR BUTTONS ====
document.addEventListener("click", function (e) {

    // ===== VIEW ORDER =====
    const viewBtn = e.target.closest("[data-action='view']");
    if (viewBtn) {
        const orderId = viewBtn.dataset.id;
        showOrderDetail(orderId);
        return;
    }

    // ===== WHATSAPP BUTTON =====
    const waBtn = e.target.closest("[data-action='whatsapp']");
    if (waBtn) {
        const orderId = waBtn.dataset.id;
        openWhatsAppModal(orderId);
        return;
    }

    // ===== PROCESS ORDER BUTTON =====
    const processBtn = e.target.closest("[data-action='process']");
    if (processBtn) {
        const orderId = processBtn.dataset.id;
        openProcessModal(orderId);
        return;
    }

    // ===== CLOSE MODAL =====
    if (e.target.closest(".close-modal")) {
        const modal = e.target.closest(".modal");
        closeModal(modal);
        return;
    }
});

const csrfToken = document.querySelector('meta[name="csrf-token"]').content;


document.getElementById('whatsapp-form').addEventListener('submit', async function(e) {
    e.preventDefault();

    const orderId = document.getElementById('process-order-id').value;
    const order = orders.find(o => o.id == orderId);
    if (!order) return;

    // ===== Ambil seluruh akun dari form dinamis =====
    const usernameInputs = document.querySelectorAll('input[name="username[]"]');
    const passwordInputs = document.querySelectorAll('input[name="password[]"]');
    const notesInputs    = document.querySelectorAll('textarea[name="notes[]"]');
    const productInputs  = document.querySelectorAll('input[name="product_name[]"]');
    const variantInputs  = document.querySelectorAll('input[name="variant_name[]"]');

    let accounts = [];

    usernameInputs.forEach((input, i) => {
        accounts.push({
            product_name: productInputs[i].value,
            variant_name: variantInputs[i].value,
            username: usernameInputs[i].value,
            password: passwordInputs[i].value,
            notes: notesInputs[i].value
        });
    });

    // ===== Format WhatsApp Message =====
    let waText = `Halo ${order.customer_name}, berikut detail akun pesanan Anda (#${order.id}):\n\n`;

    accounts.forEach(acc => {
        waText += `• *${acc.product_name}* ${acc.variant_name}\n`;
        waText += `  Username: ${acc.username}\n`;
        waText += `  Password: ${acc.password}\n`;
        if (acc.notes) waText += `  Catatan: ${acc.notes}\n`;
        waText += `\n`;
    });

    // ===== Convert Nomor HP =====
    let phone = order.customer_phone || "";
    phone = phone.replace(/[^\d]/g, "");

    if (phone.startsWith("0")) {
        phone = "62" + phone.slice(1);
    }

    // ===== Buka WhatsApp =====
    window.open(`https://wa.me/${phone}?text=${encodeURIComponent(waText)}`, "_blank");

    // ===== Update status ke completed =====
    await fetch(`/backend/admin/orders/${orderId}/complete`, {
        method: "POST",
        headers: { "X-CSRF-TOKEN": csrfToken }
    });

    order.order_status = "completed";

    closeModal(document.getElementById("whatsapp-modal"));
    renderOrders();
});







    console.log('✅ Orders page loaded successfully!');
    console.log('🛒 Orders:', orders);
</script>
@endsection