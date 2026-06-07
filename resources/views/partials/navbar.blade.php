<header class="bg-white/80 backdrop-blur-md border-b border-gray-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
        <a href="/" class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-indigo-600">
            Angkringan SK
        </a>
        <nav class="hidden md:block">
            <ul class="flex space-x-8">
                <li><a href="#" class="text-blue-600 font-bold border-b-2 border-blue-600 pb-1">Menu</a></li>
                <li><a href="#" class="text-gray-600 hover:text-blue-600 font-medium transition">Promo</a></li>
                <li><a href="#" class="text-gray-600 hover:text-blue-600 font-medium transition">Tentang Kami</a></li>
                <li><a href="{{ route('cek-pesanan') }}" class="text-gray-600 hover:text-blue-600 font-medium transition">Cek Pesanan</a></li>
                @auth
                    <li><a href="{{ route('admin.orders') }}" class="text-gray-600 hover:text-blue-600 font-medium transition flex items-center gap-1"><i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard Admin</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="text-gray-600 hover:text-blue-600 font-medium transition flex items-center gap-1"><i data-lucide="log-in" class="w-4 h-4"></i> Login</a></li>
                @endauth
            </ul>
        </nav>
    </div>
</header>
