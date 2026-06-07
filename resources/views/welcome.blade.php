@extends('layouts.app')

@section('title', 'Warung Angkringan SK | Menu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 mb-8 overflow-x-auto pb-4 scrollbar-hide">
    <div class="flex gap-4 min-w-max category-slider">
        <div class="px-6 py-2.5 rounded-full bg-blue-600 text-white font-medium cursor-pointer shadow-md shadow-blue-500/20 category-item active" data-filter="semua">Semua</div>
        <div class="px-6 py-2.5 rounded-full bg-white border border-gray-200 text-gray-600 font-medium cursor-pointer hover:bg-gray-50 hover:text-blue-600 hover:border-blue-200 transition category-item" data-filter="makanan">Makanan</div>
        <div class="px-6 py-2.5 rounded-full bg-white border border-gray-200 text-gray-600 font-medium cursor-pointer hover:bg-gray-50 hover:text-blue-600 hover:border-blue-200 transition category-item" data-filter="minuman">Minuman</div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-10 flex flex-col md:flex-row justify-between items-start md:items-end gap-4 page-title-area">
    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 tracking-tight">Our Menu</h1>
    <div class="text-sm font-medium text-gray-400 flex items-center gap-2">
        <span>Home</span> <i data-lucide="chevron-right" class="w-4 h-4"></i> <span class="text-blue-600">Menu</span>
    </div>
</div>

@if(session('success_checkout'))
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-8">
    <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl font-medium flex items-center gap-3">
        <i data-lucide="check-circle" class="w-6 h-6"></i> {!! session('success_checkout') !!}
    </div>
    <script>
        localStorage.removeItem('warung_cart');
    </script>
</div>
@endif

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-24 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 menu-container">
    @foreach($menus as $menu)
    <article class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-xl hover:shadow-blue-900/5 hover:-translate-y-1.5 transition-all duration-300 flex flex-col group menu-card" data-category="{{ strtolower($menu->category) }}">
        <div class="w-full h-56 relative overflow-hidden">
            <span class="absolute top-4 right-4 bg-white/90 backdrop-blur px-3 py-1 text-[11px] uppercase tracking-wider font-bold text-blue-600 rounded-full shadow-sm border border-gray-100 z-10">{{ ucfirst($menu->category) }}</span>
            <img src="{{ $menu->image ?? '/images/nasi_goreng.png' }}" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
        </div>
        <div class="p-6 flex flex-col flex-grow">
            <h3 class="text-xl font-bold text-gray-900 mb-2 item-title">{{ $menu->name }}</h3>
            <p class="text-gray-500 text-sm mb-4 flex-grow line-clamp-2">{{ $menu->description }}</p>
            <div class="font-extrabold text-2xl text-blue-600 mb-5 item-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
            <button class="w-full flex items-center justify-center gap-2 py-2.5 border border-slate-200 rounded-xl text-slate-700 hover:bg-slate-50 hover:border-slate-300 font-medium transition active:scale-95" onclick="addToCart(this)">
                <i data-lucide="shopping-cart" class="w-4 h-4 text-slate-500"></i> Keranjang
            </button>
        </div>
    </article>
    @endforeach
</main>
@endsection
