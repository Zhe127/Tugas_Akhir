<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Angkringan SK')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Manual CSS to fallback if Tailwind Watcher is not running */
        /* Base desktop style */
        .main-content-wrapper {
            margin-left: 256px; /* 64 * 4px */
        }
        @media (max-width: 1023px) {
            body, html {
                overflow-x: hidden;
            }
            #sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease-in-out;
            }
            #sidebar.open-sidebar {
                transform: translateX(0);
            }
            .main-content-wrapper {
                margin-left: 0 !important;
            }
            .mobile-hide {
                display: none !important;
            }
        }
        #sidebar-overlay.show-overlay {
            display: block !important;
            opacity: 1;
        }
        @media (min-width: 1024px) {
            .mobile-btn {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex">

    <!-- Overlay for mobile -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/50 z-40 backdrop-blur-sm transition-opacity" style="display: none;" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="w-64 bg-white border-r border-slate-200 fixed h-screen z-50 flex flex-col shadow-sm transition-transform duration-300 lg:translate-x-0">
        <div class="p-6 border-b border-slate-100">
            <a href="/" class="flex items-center gap-3 text-xl font-bold text-blue-600">
                <i data-lucide="store" class="w-6 h-6"></i>
                Angkringan SK
            </a>
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('admin.orders') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.orders') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                Pesanan Masuk
            </a>
            <a href="{{ route('admin.grafik') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.grafik') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                Grafik Penjualan
            </a>
            <a href="{{ route('admin.menus') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg font-medium transition-colors {{ request()->routeIs('admin.menus') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <i data-lucide="book-open" class="w-5 h-5"></i>
                Kelola Menu
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 min-w-0 lg:ml-64 flex flex-col min-h-screen transition-all duration-300 main-content-wrapper">
        <header class="h-16 md:h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-4 md:px-8 sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="p-2 text-slate-500 hover:text-slate-700 hover:bg-slate-100 rounded-lg transition-colors lg:hidden mobile-btn">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <h1 class="text-xl md:text-2xl font-bold text-slate-800 truncate">@yield('page-title', 'Dashboard')</h1>
            </div>
            <div class="flex items-center gap-4 md:gap-6">
                <a href="{{ url('/') }}" class="hidden sm:flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600 transition">
                    <i data-lucide="external-link" class="w-4 h-4"></i> Lihat Website
                </a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700 transition flex items-center gap-1">
                        <i data-lucide="log-out" class="w-4 h-4"></i> Logout
                    </button>
                </form>
                <div class="w-10 h-10 rounded-full bg-gradient-to-tr from-blue-600 to-indigo-500 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20">
                    {{ substr(Auth::user()->name ?? 'AD', 0, 2) }}
                </div>
            </div>
        </header>

        <div class="p-4 md:p-8 flex-1 w-full max-w-full overflow-hidden">
            @yield('content')
        </div>
    </main>

    <script>
        lucide.createIcons();
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('open-sidebar');
            overlay.classList.toggle('show-overlay');
        }
    </script>
</body>
</html>
