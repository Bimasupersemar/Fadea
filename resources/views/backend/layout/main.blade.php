<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Fadea Apps Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 0; overflow-x: hidden; }
        .sidebar { background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%); box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1); transition: all 0.3s ease; position: fixed; top: 0; left: 0; height: 100vh; z-index: 1000; overflow-y: auto; }
        .sidebar.collapsed { width: 70px !important; }
        .sidebar:not(.collapsed) { width: 280px !important; }
        .sidebar-text { transition: all 0.3s ease; }
        .sidebar.collapsed .sidebar-text { opacity: 0; visibility: hidden; width: 0; height: 0; overflow: hidden; }
        .sidebar-item { transition: all 0.3s ease; border-radius: 8px; margin: 2px 0; white-space: nowrap; overflow: hidden; }
        .sidebar-item:hover { background: rgba(99, 102, 241, 0.1); }
        .sidebar-item.active { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); }
        .mobile-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0, 0, 0, 0.5); z-index: 999; backdrop-filter: blur(5px); }
        .mobile-overlay.active { display: block; }
        .main-content { transition: all 0.3s ease; min-height: 100vh; }
        .sidebar:not(.collapsed) + .main-content { margin-left: 280px; width: calc(100% - 280px); }
        .sidebar.collapsed + .main-content { margin-left: 70px; width: calc(100% - 70px); }
        @media (max-width: 1023px) {
            .sidebar { transform: translateX(-100%); width: 280px !important; }
            .sidebar.active { transform: translateX(0); }
            .sidebar + .main-content { margin-left: 0 !important; width: 100% !important; }
            .desktop-toggle { display: none !important; }
        }
        @media (min-width: 1024px) { .mobile-toggle { display: none !important; } .mobile-overlay { display: none !important; } }
        .stats-card { transition: all 0.3s ease; }
        .stats-card:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1); }
        .notification-badge { animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.1); } }
        .chart-container { height: 300px; position: relative; }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Mobile Overlay -->
    <div id="mobile-overlay" class="mobile-overlay"></div>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar text-white">
        <div class="p-4 border-b border-gray-700 relative">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center shadow-lg flex-shrink-0">
                    <i class="fas fa-rocket text-white"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h1 class="text-lg font-bold sidebar-text truncate">Fadea Apps</h1>
                    <p class="text-gray-400 text-xs sidebar-text truncate">Admin Panel</p>
                </div>
            </div>
            <button id="desktop-toggle-btn" class="desktop-toggle absolute -right-0 top-1/2 transform -translate-y-1/2 bg-purple-600 text-white p-2 rounded-full shadow-lg hover:bg-purple-700 transition-colors border-2 border-gray-800 w-6 h-6 flex items-center justify-center">
                <i class="fas fa-chevron-left text-xs"></i>
            </button>
            <button id="mobile-close-btn" class="mobile-toggle absolute right-3 top-3 bg-gray-800/70 text-white p-2 rounded-lg shadow-lg hover:bg-gray-800 transition-colors" aria-label="Tutup sidebar">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <nav class="p-3 space-y-1">
            <a href="/backend/home"
               class="sidebar-item flex items-center space-x-3 p-3 font-medium {{ request()->is('home') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt w-4 text-center flex-shrink-0  {{ request()->is('home') ? 'text-purple-300' : '' }}"></i>
                <span class="sidebar-text text-sm">Dashboard</span>
            </a>
        
            @php
            $isProductOpen = request()->is('backend/product*') || request()->is('categories*');
          @endphp
          
          <!-- Produk dengan dropdown kategori -->
          <div class="space-y-1">
            <button
              type="button"
              class="sidebar-item flex items-center justify-between w-full p-3 font-medium {{ $isProductOpen ? 'active' : 'text-gray-300' }}"
              id="toggle-produk"
            >
              <div class="flex items-center space-x-3">
                <i class="fas fa-shopping-bag w-4 text-center flex-shrink-0 {{ $isProductOpen ? 'text-purple-300' : '' }}"></i>
                <span class="sidebar-text text-sm">Produk</span>
              </div>
              <i class="fas fa-chevron-right text-xs transition-transform duration-200 {{ $isProductOpen ? 'rotate-90' : '' }}"></i>
            </button>
          
            <div
              id="submenu-produk"
              class="ml-8 mt-1 space-y-1 overflow-hidden transition-all duration-300 {{ $isProductOpen ? 'max-h-32' : 'max-h-0' }}"
            >
              <a href="/backend/product"
                 class="sidebar-item flex items-center space-x-3 p-2.5 text-sm rounded-md font-medium {{ request()->is('backend/product*') ? 'bg-purple-900' : 'text-gray-300' }}">
                <i class="fas fa-plus-circle w-4 text-center flex-shrink-0"></i>
                <span class="sidebar-text">Kelola Produk</span>
              </a>
          
              <a href="/backend/categories"
                 class="sidebar-item flex items-center space-x-3 p-2.5 text-sm rounded-md font-medium {{ request()->is('categories*') ? 'bg-purple-900' : 'text-gray-300' }}">
                <i class="fas fa-tags w-4 text-center flex-shrink-0"></i>
                <span class="sidebar-text">Kategori</span>
              </a>
            </div>
          </div>
          
            <a href="/backend/order"
               class="sidebar-item flex items-center space-x-3 p-3 font-medium {{ request()->is('backend/order*') ? 'active' : 'text-gray-300' }}">
                <i class="fas fa-shopping-cart w-4 text-center flex-shrink-0 {{ request()->is('backend/order*') ? 'text-purple-300' : '' }}"></i>
                <span class="sidebar-text text-sm">Pesanan</span>
                <span class="ml-auto bg-yellow-500 text-yellow-900 text-xs font-bold px-1.5 py-0.5 rounded-full sidebar-text">Hehe</span>
            </a>
        
            <a href="/backend/customer"
               class="sidebar-item flex items-center space-x-3 p-3 font-medium {{ request()->is('customer*') ? 'active' : 'text-gray-300' }}">
                <i class="fas fa-users w-4 text-center flex-shrink-0 {{ request()->is('customer*') ? 'text-purple-300' : '' }}"></i>
                <span class="sidebar-text text-sm">Pelanggan</span>
            </a>
        
            <a href="/backend/analytics"
               class="sidebar-item flex items-center space-x-3 p-3 font-medium {{ request()->is('analytics*') ? 'active' : 'text-gray-300' }}">
                <i class="fas fa-chart-bar w-4 text-center flex-shrink-0 {{ request()->is('analytics*') ? 'text-purple-300' : '' }}"></i>
                <span class="sidebar-text text-sm">Analitik</span>
            </a>
        
            <a href="/backend/settings"
               class="sidebar-item flex items-center space-x-3 p-3 font-medium {{ request()->is('settings*') ? 'active' : 'text-gray-300' }}">
                <i class="fas fa-cog w-4 text-center flex-shrink-0 {{ request()->is('settings*') ? 'text-purple-300' : '' }}"></i>
                <span class="sidebar-text text-sm">Pengaturan</span>
            </a>
        </nav>
        
    <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-gray-700">
    <div class="flex items-center space-x-2">
        <div class="w-8 h-8 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-lg flex-shrink-0">
            AF
        </div>
        <div class="flex-1 min-w-0 sidebar-text">
            <p class="font-medium text-white text-sm truncate">Admin Fadea</p>
            <p class="text-gray-400 text-xs truncate">admin@fadeaapps.com</p>
        </div>

        <!-- Tombol Logout -->
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="text-gray-400 hover:text-white transition-colors sidebar-text text-sm">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </form>
    </div>
</div>

    </div>

    <!-- Main Content -->
    <div id="main-content" class="main-content">
        <header class="bg-white shadow-sm border-b px-4 lg:px-6 py-3 sticky top-0 z-30">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <button id="mobile-menu-btn" class="mobile-toggle p-2 text-gray-500 hover:text-purple-600 transition-colors lg:hidden"><i class="fas fa-bars text-lg"></i></button>
                    <div class="flex items-center space-x-4">
                        <h1 class="text-xl lg:text-2xl font-bold text-gray-800">Dashboard</h1>
                        <div class="hidden lg:flex items-center space-x-2 text-sm text-gray-500"><span class="w-2 h-2 bg-green-500 rounded-full"></span><span>Sistem berjalan normal</span></div>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="hidden lg:block relative"><input type="text" placeholder="Cari..." class="pl-9 pr-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 focus:border-transparent w-48 text-sm"><i class="fas fa-search absolute left-2.5 top-2.5 text-gray-400 text-sm"></i></div>
                    <div class="relative"><button class="p-1.5 text-gray-500 hover:text-purple-600 transition-colors relative"><i class="fas fa-bell text-lg"></i><span class="notification-badge absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-4 w-4 flex items-center justify-center font-bold">3</span></button></div>
                </div>
            </div>
        </header>

        <main class="p-4 lg:p-6">
           @yield('main')
        </main>
    </div>

    <script>
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const desktopToggleBtn = document.getElementById('desktop-toggle-btn');
        const sidebar = document.getElementById('sidebar');
        const mobileOverlay = document.getElementById('mobile-overlay');
        const mobileCloseBtn = document.getElementById('mobile-close-btn');

        function clearInlineTransform() { sidebar.style.removeProperty('transform'); }

        function toggleSidebar() {
            if (window.innerWidth < 1024) {
                sidebar.classList.toggle('active');
                mobileOverlay.classList.toggle('active');
                document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : 'auto';
                // IMPORTANT: avoid inline style overriding CSS classes on mobile
                clearInlineTransform();
            } else {
                sidebar.classList.toggle('collapsed');
                const icon = desktopToggleBtn.querySelector('i');
                icon.className = sidebar.classList.contains('collapsed') ? 'fas fa-chevron-right text-xs' : 'fas fa-chevron-left text-xs';
            }
        }

        mobileMenuBtn.addEventListener('click', toggleSidebar);
        desktopToggleBtn.addEventListener('click', toggleSidebar);
        mobileOverlay.addEventListener('click', toggleSidebar);

        if (mobileCloseBtn) mobileCloseBtn.addEventListener('click', toggleSidebar);

        const sidebarLinks = document.querySelectorAll('.sidebar-item');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) toggleSidebar();
            });
        });

        function handleResize() {
            if (window.innerWidth >= 1024) {
                // Desktop: ensure no mobile state lingers
                sidebar.classList.remove('active');
                mobileOverlay.classList.remove('active');
                document.body.style.overflow = 'auto';
                // Also ensure collapsed state is respected by CSS (no inline transforms!)
                clearInlineTransform();
            } else {
                // Mobile: start hidden, rely purely on CSS classes (no inline transforms)
                sidebar.classList.remove('collapsed');
                clearInlineTransform();
            }
        }

        window.addEventListener('resize', handleResize);
        document.addEventListener('DOMContentLoaded', function () { handleResize(); });

        // Revenue Chart (unchanged)
        // const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        // const revenueChart = new Chart(revenueCtx, {
        //     type: 'line',
        //     data: { labels: ['1', '5', '10', '15', '20', '25', '30'], datasets: [{ label: 'Pendapatan (Rp)', data: [2500000, 3200000, 2800000, 4500000, 3800000, 5200000, 4800000], borderColor: '#6366F1', backgroundColor: 'rgba(99, 102, 241, 0.1)', borderWidth: 2, fill: true, tension: 0.4 }] },
        //     options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: 'rgba(0, 0, 0, 0.1)' }, ticks: { callback: function(value) { return 'Rp ' + (value / 1000000) + 'JT'; } } }, x: { grid: { display: false } } } }
        // });

        // function updateDateTime() {
        //     const now = new Date();
        //     const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        //     const dateString = now.toLocaleDateString('id-ID', options);
        //     const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        //     document.getElementById('current-date').textContent = dateString;
        //     document.getElementById('current-time').textContent = timeString;
        // }
        // updateDateTime();
        // setInterval(updateDateTime, 1000);
        
    </script>

    {{-- produk js sidebar --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
          const toggle = document.getElementById('toggle-produk');
          const submenu = document.getElementById('submenu-produk');
          const chevron = toggle.querySelector('.fa-chevron-right');
        
          toggle.addEventListener('click', () => {
            submenu.classList.toggle('max-h-32');
            submenu.classList.toggle('max-h-0');
            chevron.classList.toggle('rotate-90');
          });
        });
        </script>
</body>
</html>
