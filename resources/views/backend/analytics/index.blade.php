@extends('backend.layout.main')
@section('main')
<!-- Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <!-- Total Revenue -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Total Pendapatan</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="total-revenue">Rp 0</h3>
                <div class="flex items-center">
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-arrow-up mr-0.5 text-xs"></i>18.3%
                    </span>
                    <span class="text-gray-500 text-xs ml-1">vs bulan lalu</span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-green-400 to-green-600 p-2 rounded-lg shadow">
                <i class="fas fa-wallet text-white"></i>
            </div>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Total Pesanan</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="total-orders">0</h3>
                <div class="flex items-center">
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-arrow-up mr-0.5 text-xs"></i>12.7%
                    </span>
                    <span class="text-gray-500 text-xs ml-1">vs bulan lalu</span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-blue-400 to-blue-600 p-2 rounded-lg shadow">
                <i class="fas fa-shopping-cart text-white"></i>
            </div>
        </div>
    </div>

    <!-- Average Order Value -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Rata-rata Pesanan</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="avg-order-value">Rp 0</h3>
                <div class="flex items-center">
                    <span class="bg-purple-100 text-purple-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-arrow-up mr-0.5 text-xs"></i>5.2%
                    </span>
                    <span class="text-gray-500 text-xs ml-1">vs bulan lalu</span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-purple-400 to-purple-600 p-2 rounded-lg shadow">
                <i class="fas fa-chart-line text-white"></i>
            </div>
        </div>
    </div>

    <!-- Conversion Rate -->
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Conversion Rate</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1" id="conversion-rate">0%</h3>
                <div class="flex items-center">
                    <span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2 py-0.5 rounded-full">
                        <i class="fas fa-arrow-up mr-0.5 text-xs"></i>2.1%
                    </span>
                    <span class="text-gray-500 text-xs ml-1">vs bulan lalu</span>
                </div>
            </div>
            <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 p-2 rounded-lg shadow">
                <i class="fas fa-percentage text-white"></i>
            </div>
        </div>
    </div>
</div>

<!-- Date Range Filter -->
<div class="bg-white rounded-xl shadow border border-gray-100 p-4 mb-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h3 class="text-lg font-bold text-gray-800">Analitik Performa</h3>
            <p class="text-gray-600 text-sm">Pantau perkembangan bisnis Anda dengan data real-time</p>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="flex gap-2">
                <button class="date-range-btn bg-purple-600 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors" data-range="7d">
                    7 Hari
                </button>
                <button class="date-range-btn bg-gray-100 text-gray-700 hover:bg-purple-600 hover:text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors" data-range="30d">
                    30 Hari
                </button>
                <button class="date-range-btn bg-gray-100 text-gray-700 hover:bg-purple-600 hover:text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors" data-range="90d">
                    90 Hari
                </button>
                <button class="date-range-btn bg-gray-100 text-gray-700 hover:bg-purple-600 hover:text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors" data-range="1y">
                    1 Tahun
                </button>
            </div>
            
            <div class="flex gap-2">
                <input type="date" id="start-date" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                <span class="flex items-center text-gray-500">s/d</span>
                <input type="date" id="end-date" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                <button id="apply-date-range" class="bg-purple-600 hover:bg-purple-700 text-white py-2 px-4 rounded-lg text-sm font-medium transition-colors">
                    Terapkan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Revenue Chart -->
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-800">Pendapatan</h3>
            <div class="flex items-center space-x-2">
                <span class="flex items-center text-sm text-gray-600">
                    <span class="w-3 h-3 bg-green-500 rounded-full mr-2"></span>
                    Pendapatan
                </span>
                <span class="flex items-center text-sm text-gray-600">
                    <span class="w-3 h-3 bg-blue-500 rounded-full mr-2"></span>
                    Pesanan
                </span>
            </div>
        </div>
        <div class="chart-container" style="height: 300px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Product Performance -->
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-800">Produk Terlaris</h3>
            <select class="border border-gray-300 rounded-lg px-3 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent">
                <option>Berdasarkan Pendapatan</option>
                <option>Berdasarkan Jumlah</option>
            </select>
        </div>
        <div class="space-y-4">
            <!-- Product 1 -->
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-green-400 to-blue-500 rounded-lg flex items-center justify-center text-white">
                        <i class="fas fa-robot"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 text-sm">ChatGPT Plus</h4>
                        <p class="text-gray-600 text-xs">AI Tools</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-gray-800 text-sm">Rp 4.2JT</div>
                    <div class="text-green-600 text-xs font-medium">+15%</div>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 rounded-lg flex items-center justify-center text-white">
                        <i class="fas fa-film"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 text-sm">CapCut Pro</h4>
                        <p class="text-gray-600 text-xs">Video Editor</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-gray-800 text-sm">Rp 2.8JT</div>
                    <div class="text-green-600 text-xs font-medium">+8%</div>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-red-500 to-yellow-500 rounded-lg flex items-center justify-center text-white">
                        <i class="fas fa-play-circle"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 text-sm">Netflix Premium</h4>
                        <p class="text-gray-600 text-xs">Streaming</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-gray-800 text-sm">Rp 1.9JT</div>
                    <div class="text-green-600 text-xs font-medium">+12%</div>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-blue-400 to-purple-500 rounded-lg flex items-center justify-center text-white">
                        <i class="fas fa-palette"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 text-sm">Canva Pro</h4>
                        <p class="text-gray-600 text-xs">Design Tools</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-gray-800 text-sm">Rp 1.5JT</div>
                    <div class="text-green-600 text-xs font-medium">+5%</div>
                </div>
            </div>

            <!-- Product 5 -->
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-green-700 rounded-lg flex items-center justify-center text-white">
                        <i class="fas fa-music"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800 text-sm">Spotify Premium</h4>
                        <p class="text-gray-600 text-xs">Music</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="font-bold text-gray-800 text-sm">Rp 1.2JT</div>
                    <div class="text-green-600 text-xs font-medium">+3%</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Second Row Charts -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Traffic Sources -->
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Sumber Traffic</h3>
        <div class="chart-container" style="height: 250px;">
            <canvas id="trafficChart"></canvas>
        </div>
    </div>

    <!-- Order Status Distribution -->
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Status Pesanan</h3>
        <div class="chart-container" style="height: 250px;">
            <canvas id="orderStatusChart"></canvas>
        </div>
    </div>

    <!-- Customer Acquisition -->
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Akuisisi Pelanggan</h3>
        <div class="space-y-4">
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">Pelanggan Baru</span>
                    <span class="font-medium text-gray-800">85%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-green-500 h-2 rounded-full" style="width: 85%"></div>
                </div>
            </div>
            
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">Pelanggan Kembali</span>
                    <span class="font-medium text-gray-800">62%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-500 h-2 rounded-full" style="width: 62%"></div>
                </div>
            </div>
            
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">Repeat Order Rate</span>
                    <span class="font-medium text-gray-800">45%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-purple-500 h-2 rounded-full" style="width: 45%"></div>
                </div>
            </div>
            
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">Customer Lifetime Value</span>
                    <span class="font-medium text-gray-800">Rp 350K</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-yellow-500 h-2 rounded-full" style="width: 70%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Analytics -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Sales by Category -->
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-800">Penjualan per Kategori</h3>
            <button class="text-purple-600 hover:text-purple-700 font-medium text-sm">
                Lihat Detail
            </button>
        </div>
        <div class="space-y-4">
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">AI Tools</span>
                    <span class="font-medium text-gray-800">42%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-gradient-to-r from-green-400 to-blue-500 h-2 rounded-full" style="width: 42%"></div>
                </div>
            </div>
            
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">Video Editor</span>
                    <span class="font-medium text-gray-800">28%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full" style="width: 28%"></div>
                </div>
            </div>
            
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">Streaming</span>
                    <span class="font-medium text-gray-800">18%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-gradient-to-r from-red-500 to-yellow-500 h-2 rounded-full" style="width: 18%"></div>
                </div>
            </div>
            
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">Design Tools</span>
                    <span class="font-medium text-gray-800">8%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-gradient-to-r from-blue-400 to-purple-500 h-2 rounded-full" style="width: 8%"></div>
                </div>
            </div>
            
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="text-gray-600">Lainnya</span>
                    <span class="font-medium text-gray-800">4%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-gradient-to-r from-gray-400 to-gray-600 h-2 rounded-full" style="width: 4%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-xl shadow border border-gray-100 p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-800">Aktivitas Terbaru</h3>
            <button class="text-purple-600 hover:text-purple-700 font-medium text-sm">
                Lihat Semua
            </button>
        </div>
        <div class="space-y-4">
            <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-lg border-l-4 border-blue-500">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-shopping-cart text-blue-600 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-800 text-sm">Pesanan Baru #FA00128</p>
                    <p class="text-gray-600 text-xs">ChatGPT Plus - 1 Bulan Plus</p>
                    <p class="text-gray-500 text-xs mt-0.5">5 menit lalu</p>
                </div>
            </div>

            <div class="flex items-start space-x-3 p-3 bg-green-50 rounded-lg border-l-4 border-green-500">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-check text-green-600 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-800 text-sm">Pembayaran Dikonfirmasi</p>
                    <p class="text-gray-600 text-xs">Pesanan #FA00127 diproses</p>
                    <p class="text-gray-500 text-xs mt-0.5">1 jam lalu</p>
                </div>
            </div>

            <div class="flex items-start space-x-3 p-3 bg-purple-50 rounded-lg border-l-4 border-purple-500">
                <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-user-plus text-purple-600 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-800 text-sm">Pelanggan Baru</p>
                    <p class="text-gray-600 text-xs">Bambang Santoso bergabung</p>
                    <p class="text-gray-500 text-xs mt-0.5">2 jam lalu</p>
                </div>
            </div>

            <div class="flex items-start space-x-3 p-3 bg-yellow-50 rounded-lg border-l-4 border-yellow-500">
                <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-star text-yellow-600 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-800 text-sm">Review Baru</p>
                    <p class="text-gray-600 text-xs">Sari memberikan rating 5 bintang</p>
                    <p class="text-gray-500 text-xs mt-0.5">3 jam lalu</p>
                </div>
            </div>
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

    .chart-container {
        position: relative;
    }

    .date-range-btn {
        transition: all 0.3s ease;
    }

    .date-range-btn:hover {
        transform: translateY(-1px);
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Sample data for analytics
    const analyticsData = {
        totalRevenue: 12500000,
        totalOrders: 156,
        avgOrderValue: 80128,
        conversionRate: 4.2,
        revenueData: {
            labels: ['1 Mar', '5 Mar', '10 Mar', '15 Mar', '20 Mar', '25 Mar', '30 Mar'],
            revenue: [1200000, 1850000, 1500000, 2200000, 1900000, 2500000, 2350000],
            orders: [12, 18, 15, 22, 19, 25, 23]
        },
        trafficSources: {
            whatsapp: 45,
            instagram: 25,
            telegram: 15,
            website: 10,
            lainnya: 5
        },
        orderStatus: {
            completed: 65,
            processing: 20,
            paid: 8,
            pending: 5,
            cancelled: 2
        }
    };

    // Initialize stats
    function initializeStats() {
        document.getElementById('total-revenue').textContent = formatCurrency(analyticsData.totalRevenue);
        document.getElementById('total-orders').textContent = analyticsData.totalOrders.toLocaleString('id-ID');
        document.getElementById('avg-order-value').textContent = formatCurrency(analyticsData.avgOrderValue);
        document.getElementById('conversion-rate').textContent = `${analyticsData.conversionRate}%`;
    }

    // Format currency
    function formatCurrency(amount) {
        if (amount >= 1000000) {
            return `Rp ${(amount / 1000000).toFixed(1)}JT`;
        }
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(amount);
    }

    // Initialize Revenue Chart
    function initializeRevenueChart() {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: analyticsData.revenueData.labels,
                datasets: [
                    {
                        label: 'Pendapatan',
                        data: analyticsData.revenueData.revenue,
                        borderColor: '#10B981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Pesanan',
                        data: analyticsData.revenueData.orders,
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Pendapatan (Rp)'
                        },
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000) + 'JT';
                                }
                                return 'Rp ' + value;
                            }
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Jumlah Pesanan'
                        },
                        grid: {
                            drawOnChartArea: false,
                        },
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label === 'Pendapatan') {
                                    if (context.parsed.y !== null) {
                                        label += ': ' + formatCurrency(context.parsed.y);
                                    }
                                } else {
                                    if (context.parsed.y !== null) {
                                        label += ': ' + context.parsed.y + ' pesanan';
                                    }
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        });
    }

    // Initialize Traffic Chart
    function initializeTrafficChart() {
        const ctx = document.getElementById('trafficChart').getContext('2d');
        const trafficChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['WhatsApp', 'Instagram', 'Telegram', 'Website', 'Lainnya'],
                datasets: [{
                    data: [
                        analyticsData.trafficSources.whatsapp,
                        analyticsData.trafficSources.instagram,
                        analyticsData.trafficSources.telegram,
                        analyticsData.trafficSources.website,
                        analyticsData.trafficSources.lainnya
                    ],
                    backgroundColor: [
                        '#25D366',
                        '#E4405F',
                        '#0088CC',
                        '#6366F1',
                        '#6B7280'
                    ],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.label}: ${context.parsed}%`;
                            }
                        }
                    }
                },
                cutout: '70%'
            }
        });
    }

    // Initialize Order Status Chart
    function initializeOrderStatusChart() {
        const ctx = document.getElementById('orderStatusChart').getContext('2d');
        const orderStatusChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Selesai', 'Diproses', 'Sudah Bayar', 'Menunggu Bayar', 'Dibatalkan'],
                datasets: [{
                    data: [
                        analyticsData.orderStatus.completed,
                        analyticsData.orderStatus.processing,
                        analyticsData.orderStatus.paid,
                        analyticsData.orderStatus.pending,
                        analyticsData.orderStatus.cancelled
                    ],
                    backgroundColor: [
                        '#10B981',
                        '#8B5CF6',
                        '#3B82F6',
                        '#F59E0B',
                        '#EF4444'
                    ],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return `${context.label}: ${context.parsed}%`;
                            }
                        }
                    }
                }
            }
        });
    }

    // Date Range functionality
    function initializeDateRange() {
        const dateRangeBtns = document.querySelectorAll('.date-range-btn');
        const startDateInput = document.getElementById('start-date');
        const endDateInput = document.getElementById('end-date');
        const applyBtn = document.getElementById('apply-date-range');

        // Set default dates (last 30 days)
        const endDate = new Date();
        const startDate = new Date();
        startDate.setDate(startDate.getDate() - 30);

        startDateInput.value = startDate.toISOString().split('T')[0];
        endDateInput.value = endDate.toISOString().split('T')[0];

        dateRangeBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const range = this.getAttribute('data-range');
                
                // Update active button
                dateRangeBtns.forEach(b => {
                    b.classList.remove('bg-purple-600', 'text-white');
                    b.classList.add('bg-gray-100', 'text-gray-700', 'hover:bg-purple-600', 'hover:text-white');
                });
                
                this.classList.remove('bg-gray-100', 'text-gray-700', 'hover:bg-purple-600', 'hover:text-white');
                this.classList.add('bg-purple-600', 'text-white');

                // Calculate dates based on range
                const end = new Date();
                const start = new Date();
                
                switch (range) {
                    case '7d':
                        start.setDate(start.getDate() - 7);
                        break;
                    case '30d':
                        start.setDate(start.getDate() - 30);
                        break;
                    case '90d':
                        start.setDate(start.getDate() - 90);
                        break;
                    case '1y':
                        start.setFullYear(start.getFullYear() - 1);
                        break;
                }

                startDateInput.value = start.toISOString().split('T')[0];
                endDateInput.value = end.toISOString().split('T')[0];

                // In real app, this would fetch new data based on date range
                console.log(`Date range changed to: ${startDateInput.value} - ${endDateInput.value}`);
            });
        });

        applyBtn.addEventListener('click', function() {
            // In real app, this would fetch data based on custom date range
            console.log(`Applying custom date range: ${startDateInput.value} - ${endDateInput.value}`);
            alert(`Data akan difilter untuk periode ${startDateInput.value} hingga ${endDateInput.value}`);
        });
    }

    // Initialize all charts and functionality
    document.addEventListener('DOMContentLoaded', function() {
        initializeStats();
        initializeRevenueChart();
        initializeTrafficChart();
        initializeOrderStatusChart();
        initializeDateRange();

        console.log('📊 Analytics dashboard loaded successfully!');
    });
</script>
@endsection