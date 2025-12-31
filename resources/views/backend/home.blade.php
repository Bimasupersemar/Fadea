@extends('backend.layout.main')
@section('main')
<div class="bg-gradient-to-r from-purple-600 to-indigo-700 text-white rounded-xl p-4 lg:p-6 mb-6">
    <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start">
        <div class="flex-1">
            <h2 class="text-xl lg:text-2xl font-bold mb-2">Selamat Datang, Admin! 👋</h2>
            <p class="text-purple-100 text-sm lg:text-base">Semua sistem berjalan dengan baik hari ini.</p>
        </div>
        <div class="mt-3 lg:mt-0 lg:text-right">
            <div class="text-xs text-purple-200">Update Terakhir</div>
            <div class="text-lg font-bold" id="current-date">Senin, 15 Jan 2024</div>
            <div class="text-xs text-purple-200" id="current-time">10:30:45</div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Total Pendapatan</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1">Rp 12.5JT</h3>
                <div class="flex items-center"><span class="bg-green-100 text-green-800 text-xs font-medium px-2 py-0.5 rounded-full"><i class="fas fa-arrow-up mr-0.5 text-xs"></i>15.2%</span><span class="text-gray-500 text-xs ml-1">vs bulan lalu</span></div>
            </div>
            <div class="bg-gradient-to-r from-green-400 to-green-600 p-2 rounded-lg shadow"><i class="fas fa-wallet text-white"></i></div>
        </div>
    </div>
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Total Pesanan</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1">1,248</h3>
                <div class="flex items-center"><span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-0.5 rounded-full"><i class="fas fa-arrow-up mr-0.5 text-xs"></i>8.7%</span><span class="text-gray-500 text-xs ml-1">vs bulan lalu</span></div>
            </div>
            <div class="bg-gradient-to-r from-blue-400 to-blue-600 p-2 rounded-lg shadow"><i class="fas fa-shopping-cart text-white"></i></div>
        </div>
    </div>
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Pelanggan Aktif</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1">856</h3>
                <div class="flex items-center"><span class="bg-purple-100 text-purple-800 text-xs font-medium px-2 py-0.5 rounded-full"><i class="fas fa-arrow-up mr-0.5 text-xs"></i>12.3%</span><span class="text-gray-500 text-xs ml-1">vs bulan lalu</span></div>
            </div>
            <div class="bg-gradient-to-r from-purple-400 to-purple-600 p-2 rounded-lg shadow"><i class="fas fa-users text-white"></i></div>
        </div>
    </div>
    <div class="stats-card bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-start">
            <div class="flex-1">
                <p class="text-gray-500 text-xs font-medium mb-1">Rating Kepuasan</p>
                <h3 class="text-xl font-bold text-gray-800 mb-1">4.8/5.0</h3>
                <div class="flex items-center"><span class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2 py-0.5 rounded-full"><i class="fas fa-star mr-0.5 text-xs"></i>98%</span><span class="text-gray-500 text-xs ml-1">pelanggan puas</span></div>
            </div>
            <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 p-2 rounded-lg shadow"><i class="fas fa-star text-white"></i></div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Pendapatan 30 Hari</h3>
            <select class="border border-gray-300 rounded-lg px-2 py-1 text-xs focus:outline-none focus:ring-2 focus:ring-purple-600"><option>30 Hari</option><option>7 Hari</option></select>
        </div>
        <div class="chart-container"><canvas id="revenueChart"></canvas></div>
    </div>
    <div class="bg-white rounded-xl shadow border border-gray-100 p-4">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Produk Terpopuler</h3>
            <button class="text-purple-600 hover:text-purple-700 font-medium text-xs">Lihat Semua</button>
        </div>
        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-green-400 to-blue-500 rounded-lg flex items-center justify-center text-white shadow"><i class="fas fa-robot text-sm"></i></div>
                    <div><h4 class="font-semibold text-gray-800 text-sm">ChatGPT Plus</h4><p class="text-gray-600 text-xs">42% total penjualan</p></div>
                </div>
                <div class="text-right"><div class="font-bold text-gray-800">524</div><div class="text-green-600 text-xs font-medium">+15%</div></div>
            </div>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 rounded-lg flex items-center justify-center text-white shadow"><i class="fas fa-film text-sm"></i></div>
                    <div><h4 class="font-semibold text-gray-800 text-sm">CapCut Pro</h4><p class="text-gray-600 text-xs">28% total penjualan</p></div>
                </div>
                <div class="text-right"><div class="font-bold text-gray-800">349</div><div class="text-green-600 text-xs font-medium">+8%</div></div>
            </div>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-red-500 to-yellow-500 rounded-lg flex items-center justify-center text-white shadow"><i class="fas fa-play-circle text-sm"></i></div>
                    <div><h4 class="font-semibold text-gray-800 text-sm">Netflix Premium</h4><p class="text-gray-600 text-xs">18% total penjualan</p></div>
                </div>
                <div class="text-right"><div class="font-bold text-gray-800">224</div><div class="text-green-600 text-xs font-medium">+12%</div></div>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow border border-gray-100 p-4">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-bold text-gray-800">Aktivitas Terbaru</h3>
        <button class="text-purple-600 hover:text-purple-700 font-medium text-xs">Lihat Semua</button>
    </div>
    <div class="space-y-3">
        <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-lg border-l-4 border-blue-500">
            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0"><i class="fas fa-shopping-cart text-blue-600 text-sm"></i></div>
            <div class="flex-1"><p class="font-semibold text-gray-800 text-sm">Pesanan Baru #FA00126</p><p class="text-gray-600 text-xs">ChatGPT Plus - 1 Bulan Plus</p><p class="text-gray-500 text-xs mt-0.5">5 menit lalu</p></div>
        </div>
        <div class="flex items-start space-x-3 p-3 bg-green-50 rounded-lg border-l-4 border-green-500">
            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0"><i class="fas fa-check text-green-600 text-sm"></i></div>
            <div class="flex-1"><p class="font-semibold text-gray-800 text-sm">Pembayaran Dikonfirmasi</p><p class="text-gray-600 text-xs">Pesanan #FA00125 diproses</p><p class="text-gray-500 text-xs mt-0.5">1 jam lalu</p></div>
        </div>
        <div class="flex items-start space-x-3 p-3 bg-purple-50 rounded-lg border-l-4 border-purple-500">
            <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0"><i class="fas fa-user-plus text-purple-600 text-sm"></i></div>
            <div class="flex-1"><p class="font-semibold text-gray-800 text-sm">Pelanggan Baru</p><p class="text-gray-600 text-xs">Andi Pratama bergabung</p><p class="text-gray-500 text-xs mt-0.5">2 jam lalu</p></div>
        </div>
    </div>
</div>
<script>
     const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: { labels: ['1', '5', '10', '15', '20', '25', '30'], datasets: [{ label: 'Pendapatan (Rp)', data: [2500000, 3200000, 2800000, 4500000, 3800000, 5200000, 4800000], borderColor: '#6366F1', backgroundColor: 'rgba(99, 102, 241, 0.1)', borderWidth: 2, fill: true, tension: 0.4 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: 'rgba(0, 0, 0, 0.1)' }, ticks: { callback: function(value) { return 'Rp ' + (value / 1000000) + 'JT'; } } }, x: { grid: { display: false } } } }
        });

        function updateDateTime() {
            const now = new Date();
            const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            const dateString = now.toLocaleDateString('id-ID', options);
            const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            document.getElementById('current-date').textContent = dateString;
            document.getElementById('current-time').textContent = timeString;
        }
        updateDateTime();
        setInterval(updateDateTime, 1000);
</script>
@endsection
