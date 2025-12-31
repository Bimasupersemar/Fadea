@extends('backend.layout.main')
@section('main')
<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Total Customers -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Total Pelanggan</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="total-customers">0</h3>
                <div class="flex items-center">
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-arrow-up mr-0.5 text-xs"></i>12.5%
                    </span>
                    <span class="text-gray-500 text-xs ml-1">vs bulan lalu</span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-green-400 to-green-600 p-2 rounded-lg shadow">
                <i class="fas fa-users text-white"></i>
            </div>
        </div>
    </div>

    <!-- Active Customers -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Pelanggan Aktif</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="active-customers">0</h3>
                <div class="flex items-center">
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-user-check mr-0.5 text-xs"></i>85%
                    </span>
                    <span class="text-gray-500 text-xs ml-1">dari total</span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-blue-400 to-blue-600 p-2 rounded-lg shadow">
                <i class="fas fa-user-check text-white"></i>
            </div>
        </div>
    </div>

    <!-- New This Month -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Baru Bulan Ini</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="new-customers">0</h3>
                <div class="flex items-center">
                    <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-user-plus mr-0.5 text-xs"></i>24
                    </span>
                    <span class="text-gray-500 text-xs ml-1">pelanggan</span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-purple-400 to-purple-600 p-2 rounded-lg shadow">
                <i class="fas fa-user-plus text-white"></i>
            </div>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Total Pendapatan</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="total-revenue">Rp 0</h3>
                <div class="flex items-center">
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-chart-line mr-0.5 text-xs"></i>18.3%
                    </span>
                    <span class="text-gray-500 text-xs ml-1">vs bulan lalu</span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 p-2 rounded-lg shadow">
                <i class="fas fa-wallet text-white"></i>
            </div>
        </div>
    </div>
</div>

<!-- Action Buttons & Search -->
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
    <div>
        <h2 class="text-xl font-bold text-gray-800">Manajemen Pelanggan</h2>
        <p class="text-gray-600 text-sm">Kelola data pelanggan dan riwayat transaksi</p>
    </div>
    <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <div class="relative">
            <input type="text" id="search-customers" placeholder="Cari pelanggan..." class="w-full sm:w-64 pl-9 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent text-sm">
            <i class="fas fa-search absolute left-2.5 top-2.5 text-gray-400 text-sm"></i>
        </div>
        <button id="export-customers" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center space-x-2 text-sm">
            <i class="fas fa-download"></i>
            <span>Export</span>
        </button>
    </div>
</div>

<!-- Filters -->
<div class="bg-white rounded-xl shadow border border-gray-100 p-4 mb-6">
    <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
        <div class="flex flex-wrap gap-2">
            <button class="filter-btn bg-purple-600 text-white py-1.5 px-3 rounded-full text-xs font-medium transition-colors" data-filter="all">
                Semua
            </button>
            <button class="filter-btn bg-gray-100 text-gray-700 hover:bg-purple-600 hover:text-white py-1.5 px-3 rounded-full text-xs font-medium transition-colors" data-filter="active">
                Aktif
            </button>
            <button class="filter-btn bg-gray-100 text-gray-700 hover:bg-purple-600 hover:text-white py-1.5 px-3 rounded-full text-xs font-medium transition-colors" data-filter="inactive">
                Nonaktif
            </button>
            <button class="filter-btn bg-gray-100 text-gray-700 hover:bg-purple-600 hover:text-white py-1.5 px-3 rounded-full text-xs font-medium transition-colors" data-filter="premium">
                Premium
            </button>
            <button class="filter-btn bg-gray-100 text-gray-700 hover:bg-purple-600 hover:text-white py-1.5 px-3 rounded-full text-xs font-medium transition-colors" data-filter="new">
                Baru
            </button>
        </div>
        
        <div class="sm:ml-auto flex gap-2">
            <select id="sort-customers" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                <option value="newest">Terbaru</option>
                <option value="oldest">Terlama</option>
                <option value="name">Nama A-Z</option>
                <option value="spent">Total Belanja</option>
            </select>
        </div>
    </div>
</div>

<!-- Customers Table -->
<div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden mb-8">
    <div class="overflow-x-auto">
       <table class="w-full">
    <thead class="bg-gray-50 border-b">
        <tr>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bergabung</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Order</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Belanja</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
        </tr>
    </thead>

    <tbody class="divide-y divide-gray-200">
        @foreach ($customers as $customer)
        <tr class="hover:bg-gray-50">

            <!-- Pelanggan -->
            <td class="px-4 py-3 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br {{ $customer['avatarColor'] }} flex items-center justify-center text-white font-bold">
                    {{ $customer['avatar'] }}
                </div>

                <div>
                    <div class="font-semibold">{{ $customer['name'] }}</div>
                    <div class="text-sm text-gray-500">{{ $customer['email'] }}</div>
                </div>
            </td>

            <!-- Kontak -->
            <td class="px-4 py-3">
                {{ $customer['phone'] ?? '-' }}
            </td>

            <!-- Bergabung -->
            <td class="px-4 py-3 text-sm text-gray-500">
                {{ $customer['joinDate'] }}
            </td>

            <!-- Total Order -->
            <td class="px-4 py-3">
                {{ $customer['totalOrders'] }} order
            </td>

            <!-- Total Belanja -->
            <td class="px-4 py-3">
                Rp {{ number_format($customer['totalSpent'], 0, ',', '.') }}
            </td>

            <!-- Status -->
            <td class="px-4 py-3">
                <span class="px-2 py-1 text-xs rounded-full 
                    {{ $customer['status'] === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                    {{ ucfirst($customer['status']) }}
                </span>
            </td>

            <!-- Aksi -->
            <td class="px-4 py-3">
                <button class="px-3 py-1 text-xs bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    Detail
                </button>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>

    </div>
</div>

<!-- Customer Detail Modal -->
<div id="customer-modal" class="modal">
    <div class="modal-content" style="max-width: 600px;">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800" id="customer-modal-title">Detail Pelanggan</h3>
                <button class="text-gray-400 hover:text-gray-600 close-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="space-y-6">
                <!-- Customer Info -->
                <div class="bg-gray-50 rounded-xl p-4">
                    <h4 class="font-semibold text-gray-800 mb-3">Informasi Pelanggan</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <p class="text-gray-900 font-medium" id="detail-name">-</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <p class="text-gray-900" id="detail-email">-</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp</label>
                            <p class="text-gray-900" id="detail-phone">-</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Bergabung</label>
                            <p class="text-gray-900" id="detail-joined">-</p>
                        </div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center p-3 bg-blue-50 rounded-lg">
                        <div class="text-2xl font-bold text-blue-600" id="detail-total-orders">0</div>
                        <div class="text-xs text-blue-600">Total Order</div>
                    </div>
                    <div class="text-center p-3 bg-green-50 rounded-lg">
                        <div class="text-2xl font-bold text-green-600" id="detail-total-spent">0</div>
                        <div class="text-xs text-green-600">Total Belanja</div>
                    </div>
                    <div class="text-center p-3 bg-purple-50 rounded-lg">
                        <div class="text-2xl font-bold text-purple-600" id="detail-active-subscriptions">0</div>
                        <div class="text-xs text-purple-600">Langganan Aktif</div>
                    </div>
                    <div class="text-center p-3 bg-yellow-50 rounded-lg">
                        <div class="text-2xl font-bold text-yellow-600" id="detail-avg-order">0</div>
                        <div class="text-xs text-yellow-600">Rata-rata Order</div>
                    </div>
                </div>

                <!-- Recent Orders -->
                <div>
                    <h4 class="font-semibold text-gray-800 mb-3">Riwayat Order Terbaru</h4>
                    <div class="space-y-2" id="recent-orders">
                        <!-- Recent orders will be populated here -->
                    </div>
                </div>

                <!-- Actions -->
                <div class="border-t pt-4">
                    <div class="flex space-x-3">
                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg font-medium transition-colors flex items-center justify-center space-x-2">
                            <i class="fas fa-envelope"></i>
                            <span>Kirim Email</span>
                        </button>
                        <button class="flex-1 bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded-lg font-medium transition-colors flex items-center justify-center space-x-2">
                            <i class="fab fa-whatsapp"></i>
                            <span>Chat WhatsApp</span>
                        </button>
                        <button class="flex-1 bg-gray-600 hover:bg-gray-700 text-white py-2 px-4 rounded-lg font-medium transition-colors flex items-center justify-center space-x-2">
                            <i class="fas fa-edit"></i>
                            <span>Edit</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Customer Modal -->
<div id="add-customer-modal" class="modal">
    <div class="modal-content" style="max-width: 500px;">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-800">Tambah Pelanggan Baru</h3>
                <button class="text-gray-400 hover:text-gray-600 close-modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form id="add-customer-form" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" required>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                        <input type="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">WhatsApp *</label>
                        <input type="tel" name="phone" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent" required>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat (Opsional)</label>
                    <textarea name="address" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent"></textarea>
                </div>
                
                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="send_welcome" id="send_welcome" class="rounded text-purple-600 focus:ring-purple-500" checked>
                    <label for="send_welcome" class="text-sm text-gray-700">Kirim email selamat datang</label>
                </div>
                
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" class="px-4 py-2 text-gray-600 hover:text-gray-800 close-modal">Batal</button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        Simpan Pelanggan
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

    .customer-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: white;
        font-size: 14px;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }

    .order-item {
        padding: 8px 12px;
        background: #f8fafc;
        border-radius: 8px;
        border-left: 3px solid #6366f1;
    }
</style>

<script>
    // Data statis pelanggan
    let customers = [
        {
            id: 1,
            name: "Andi Pratama",
            email: "andi.pratama@email.com",
            phone: "+6281234567890",
            joinDate: "2024-01-15",
            totalOrders: 8,
            totalSpent: 1250000,
            status: "active",
            avatar: "AP",
            avatarColor: "from-purple-500 to-indigo-600",
            recentOrders: [
                { id: "FA00126", product: "ChatGPT Plus", date: "2024-03-20", amount: 85000 },
                { id: "FA00125", product: "CapCut Pro", date: "2024-03-18", amount: 25000 },
                { id: "FA00120", product: "Netflix Premium", date: "2024-03-15", amount: 45000 }
            ]
        },
        {
            id: 2,
            name: "Sari Dewi",
            email: "sari.dewi@email.com",
            phone: "+6282345678901",
            joinDate: "2024-02-10",
            totalOrders: 12,
            totalSpent: 1850000,
            status: "active",
            avatar: "SD",
            avatarColor: "from-green-500 to-teal-600",
            recentOrders: [
                { id: "FA00124", product: "YouTube Premium", date: "2024-03-19", amount: 55000 },
                { id: "FA00122", product: "ChatGPT Plus", date: "2024-03-17", amount: 85000 }
            ]
        },
        {
            id: 3,
            name: "Rizky Maulana",
            email: "rizky.maulana@email.com",
            phone: "+6283456789012",
            joinDate: "2024-01-28",
            totalOrders: 3,
            totalSpent: 350000,
            status: "inactive",
            avatar: "RM",
            avatarColor: "from-yellow-500 to-orange-500",
            recentOrders: [
                { id: "FA00118", product: "Netflix Premium", date: "2024-02-28", amount: 45000 }
            ]
        },
        {
            id: 4,
            name: "Dian Sastro",
            email: "dian.sastro@email.com",
            phone: "+6284567890123",
            joinDate: "2024-03-05",
            totalOrders: 15,
            totalSpent: 2450000,
            status: "premium",
            avatar: "DS",
            avatarColor: "from-pink-500 to-rose-600",
            recentOrders: [
                { id: "FA00123", product: "Adobe Photoshop", date: "2024-03-20", amount: 120000 },
                { id: "FA00121", product: "Canva Pro", date: "2024-03-19", amount: 35000 },
                { id: "FA00119", product: "Microsoft 365", date: "2024-03-18", amount: 60000 }
            ]
        },
        {
            id: 5,
            name: "Budi Santoso",
            email: "budi.santoso@email.com",
            phone: "+6285678901234",
            joinDate: "2024-03-12",
            totalOrders: 2,
            totalSpent: 150000,
            status: "new",
            avatar: "BS",
            avatarColor: "from-blue-500 to-cyan-600",
            recentOrders: [
                { id: "FA00117", product: "Spotify Premium", date: "2024-03-12", amount: 30000 }
            ]
        },
        {
            id: 6,
            name: "Maya Sari",
            email: "maya.sari@email.com",
            phone: "+6286789012345",
            joinDate: "2024-02-22",
            totalOrders: 6,
            totalSpent: 750000,
            status: "active",
            avatar: "MS",
            avatarColor: "from-purple-500 to-pink-600",
            recentOrders: [
                { id: "FA00116", product: "Disney+ Hotstar", date: "2024-03-15", amount: 40000 },
                { id: "FA00114", product: "CapCut Pro", date: "2024-03-10", amount: 25000 }
            ]
        }
    ];

    // DOM Elements
    const customersTableBody = document.getElementById('customers-table-body');
    const customerModal = document.getElementById('customer-modal');
    const addCustomerModal = document.getElementById('add-customer-modal');
    const searchInput = document.getElementById('search-customers');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const sortSelect = document.getElementById('sort-customers');
    const exportBtn = document.getElementById('export-customers');

    // Format currency
    function formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(amount);
    }

    // Format date
    function formatDate(dateString) {
        const options = { 
            day: 'numeric', 
            month: 'long', 
            year: 'numeric' 
        };
        return new Date(dateString).toLocaleDateString('id-ID', options);
    }

    // Calculate statistics
    function calculateStats() {
        const totalCustomers = customers.length;
        const activeCustomers = customers.filter(c => c.status === 'active' || c.status === 'premium').length;
        const newCustomers = customers.filter(c => {
            const joinDate = new Date(c.joinDate);
            const today = new Date();
            const diffTime = Math.abs(today - joinDate);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            return diffDays <= 30;
        }).length;
        const totalRevenue = customers.reduce((total, customer) => total + customer.totalSpent, 0);

        document.getElementById('total-customers').textContent = totalCustomers;
        document.getElementById('active-customers').textContent = activeCustomers;
        document.getElementById('new-customers').textContent = newCustomers;
        document.getElementById('total-revenue').textContent = formatCurrency(totalRevenue);
    }

    // Get status badge
    function getStatusBadge(status) {
        const statusConfig = {
            active: { class: 'bg-green-100 text-green-800', text: 'Aktif' },
            inactive: { class: 'bg-red-100 text-red-800', text: 'Nonaktif' },
            premium: { class: 'bg-purple-100 text-purple-800', text: 'Premium' },
            new: { class: 'bg-blue-100 text-blue-800', text: 'Baru' }
        };
        
        const config = statusConfig[status] || statusConfig.active;
        return `<span class="status-badge ${config.class}">${config.text}</span>`;
    }

    // Render customers table
    function renderCustomers(filteredCustomers = customers) {
        customersTableBody.innerHTML = '';
        
        if (filteredCustomers.length === 0) {
            customersTableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-users text-3xl text-gray-300 mb-2"></i>
                        <p>Tidak ada pelanggan yang ditemukan</p>
                    </td>
                </tr>
            `;
            return;
        }
        
        filteredCustomers.forEach(customer => {
            const avgOrder = customer.totalOrders > 0 ? customer.totalSpent / customer.totalOrders : 0;
            
            const row = document.createElement('tr');
            row.className = 'hover:bg-gray-50 transition-colors duration-200';
            row.innerHTML = `
                <td class="px-4 py-3">
                    <div class="flex items-center space-x-3">
                        <div class="customer-avatar bg-gradient-to-r ${customer.avatarColor}">
                            ${customer.avatar}
                        </div>
                        <div>
                            <div class="font-medium text-gray-900">${customer.name}</div>
                            <div class="text-gray-500 text-xs">ID: FA${customer.id.toString().padStart(4, '0')}</div>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3">
                    <div class="text-sm text-gray-900">${customer.email}</div>
                    <div class="text-gray-500 text-xs">${customer.phone}</div>
                </td>
                <td class="px-4 py-3">
                    <div class="text-sm text-gray-900">${formatDate(customer.joinDate)}</div>
                </td>
                <td class="px-4 py-3">
                    <div class="text-sm font-medium text-gray-900">${customer.totalOrders}</div>
                    <div class="text-gray-500 text-xs">orders</div>
                </td>
                <td class="px-4 py-3">
                    <div class="text-sm font-bold text-gray-900">${formatCurrency(customer.totalSpent)}</div>
                    <div class="text-gray-500 text-xs">${formatCurrency(avgOrder)}/order</div>
                </td>
                <td class="px-4 py-3">
                    ${getStatusBadge(customer.status)}
                </td>
                <td class="px-4 py-3">
                    <div class="flex items-center space-x-2">
                        <button class="text-blue-600 hover:text-blue-800 view-customer" data-id="${customer.id}" title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="text-green-600 hover:text-green-800" title="Chat WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </button>
                        <button class="text-purple-600 hover:text-purple-800" title="Kirim Email">
                            <i class="fas fa-envelope"></i>
                        </button>
                    </div>
                </td>
            `;
            customersTableBody.appendChild(row);
        });

        // Add event listeners to view buttons
        document.querySelectorAll('.view-customer').forEach(button => {
            button.addEventListener('click', function() {
                const customerId = parseInt(this.getAttribute('data-id'));
                showCustomerDetail(customerId);
            });
        });
    }

    // Show customer detail
    function showCustomerDetail(customerId) {
        const customer = customers.find(c => c.id === customerId);
        if (!customer) return;

        // Populate customer details
        document.getElementById('detail-name').textContent = customer.name;
        document.getElementById('detail-email').textContent = customer.email;
        document.getElementById('detail-phone').textContent = customer.phone;
        document.getElementById('detail-joined').textContent = formatDate(customer.joinDate);
        document.getElementById('detail-total-orders').textContent = customer.totalOrders;
        document.getElementById('detail-total-spent').textContent = formatCurrency(customer.totalSpent);
        
        const activeSubscriptions = customer.recentOrders.length;
        document.getElementById('detail-active-subscriptions').textContent = activeSubscriptions;
        
        const avgOrder = customer.totalOrders > 0 ? customer.totalSpent / customer.totalOrders : 0;
        document.getElementById('detail-avg-order').textContent = formatCurrency(avgOrder);

        // Populate recent orders
        const recentOrdersContainer = document.getElementById('recent-orders');
        recentOrdersContainer.innerHTML = '';
        
        if (customer.recentOrders.length === 0) {
            recentOrdersContainer.innerHTML = '<p class="text-gray-500 text-sm">Belum ada riwayat order</p>';
        } else {
            customer.recentOrders.forEach(order => {
                const orderElement = document.createElement('div');
                orderElement.className = 'order-item';
                orderElement.innerHTML = `
                    <div class="flex justify-between items-center">
                        <div>
                            <div class="font-medium text-gray-800">${order.product}</div>
                            <div class="text-gray-500 text-xs">${order.id} • ${formatDate(order.date)}</div>
                        </div>
                        <div class="font-bold text-gray-800">${formatCurrency(order.amount)}</div>
                    </div>
                `;
                recentOrdersContainer.appendChild(orderElement);
            });
        }

        // Show modal
        customerModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    // Filter customers
    function filterCustomers() {
        const searchTerm = searchInput.value.toLowerCase();
        const activeFilter = document.querySelector('.filter-btn.bg-purple-600')?.getAttribute('data-filter') || 'all';
        
        let filtered = customers.filter(customer => {
            const matchesSearch = 
                customer.name.toLowerCase().includes(searchTerm) ||
                customer.email.toLowerCase().includes(searchTerm) ||
                customer.phone.includes(searchTerm);
            
            const matchesFilter = 
                activeFilter === 'all' || 
                customer.status === activeFilter;
            
            return matchesSearch && matchesFilter;
        });

        // Sort customers
        const sortBy = sortSelect.value;
        filtered.sort((a, b) => {
            switch (sortBy) {
                case 'newest':
                    return new Date(b.joinDate) - new Date(a.joinDate);
                case 'oldest':
                    return new Date(a.joinDate) - new Date(b.joinDate);
                case 'name':
                    return a.name.localeCompare(b.name);
                case 'spent':
                    return b.totalSpent - a.totalSpent;
                default:
                    return 0;
            }
        });

        renderCustomers(filtered);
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
    searchInput.addEventListener('input', filterCustomers);

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            filterBtns.forEach(b => {
                b.classList.remove('bg-purple-600', 'text-white');
                b.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-purple-600', 'hover:text-white');
            });
            
            this.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-purple-600', 'hover:text-white');
            this.classList.add('bg-purple-600', 'text-white');
            
            filterCustomers();
        });
    });

    sortSelect.addEventListener('change', filterCustomers);

    document.querySelectorAll('.close-modal').forEach(button => {
        button.addEventListener('click', (e) => {
            const modal = e.target.closest('.modal');
            closeModal(modal);
        });
    });

    exportBtn.addEventListener('click', () => {
        // In real app, this would generate and download CSV/Excel
        alert('Fitur export akan mengunduh data pelanggan dalam format CSV');
    });

    // Initialize
    calculateStats();
    renderCustomers();

    console.log('✅ Customers page loaded successfully!');
    console.log('👥 Customers:', customers);
</script>
@endsection