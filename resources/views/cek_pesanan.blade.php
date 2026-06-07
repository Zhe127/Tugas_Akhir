@extends('layouts.app')

@section('title', 'Cek Status Pesanan - Warung Angkringan SK')

@section('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-12 mb-24">
        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 tracking-tight">Cek Status Pesanan</h1>
            <p class="text-gray-500 mt-3 text-lg">Masukkan kode pesanan Anda untuk melacak status pesanan saat ini.</p>
        </div>

        <!-- Search Form -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8 mb-8">
            <form action="{{ route('cek-pesanan') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
                <div
                    class="flex-grow flex items-center bg-white border border-gray-200 rounded-xl focus-within:ring-2 focus-within:ring-blue-500 focus-within:border-blue-500 shadow-sm px-4">
                    <i data-lucide="search" class="w-5 h-5 text-gray-400 shrink-0"></i>
                    <input type="text" name="kode" value="{{ $orderCode }}" placeholder="Contoh: ORD-001"
                        class="w-full pl-3 pr-2 py-4 bg-transparent border-none outline-none font-bold text-gray-800 uppercase text-lg focus:ring-0"
                        required>
                </div>
                <button type="submit"
                    class="px-8 py-4 bg-blue-600 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 hover:bg-blue-700 transition active:scale-95 whitespace-nowrap">
                    Cek Pesanan
                </button>
            </form>

            @if($error)
                <div
                    class="mt-4 bg-red-50 border border-red-100 text-red-700 px-5 py-3 rounded-xl text-sm font-medium flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                    {{ $error }}
                </div>
            @endif
        </div>

        <!-- Search Result -->
        @if($order)
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden animate-[fadeIn_0.5s_ease-out]">
                <div
                    class="p-6 md:p-8 border-b border-gray-100 bg-gray-50/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-2xl font-bold text-gray-900">#ORD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}
                            </h2>
                            <span
                                class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($order->created_at)->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                        <p class="text-gray-600 mt-1 font-medium">Atas Nama: <span
                                class="text-blue-600">{{ $order->customer_name }}</span> ({{ $order->table_number }})</p>
                    </div>

                    <div
                        class="w-full md:w-auto flex items-center justify-between md:justify-end gap-3 mt-4 md:mt-0 p-3 md:p-0 bg-white md:bg-transparent rounded-xl border border-gray-100 md:border-none shadow-sm md:shadow-none">
                        <span class="text-sm font-medium text-gray-500">Status Pesanan:</span>
                        @if($order->status == 'Menunggu')
                            <span class="inline-flex items-center px-4 py-2 bg-amber-50 rounded-full border border-amber-200">
                                <span class="w-2 h-2 rounded-full bg-amber-500 mr-2 animate-pulse"></span>
                                <span class="text-sm font-bold text-amber-600">{{ $order->status }}</span>
                            </span>
                        @elseif($order->status == 'Diproses')
                            <span class="inline-flex items-center px-4 py-2 bg-blue-50 rounded-full border border-blue-200">
                                <i data-lucide="loader" class="w-4 h-4 text-blue-600 mr-2 animate-spin"></i>
                                <span class="text-sm font-bold text-blue-600">{{ $order->status }}</span>
                            </span>
                        @else
                            <span class="inline-flex items-center px-4 py-2 bg-emerald-50 rounded-full border border-emerald-200">
                                <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 mr-2"></i>
                                <span class="text-sm font-bold text-emerald-600">{{ $order->status }}</span>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="p-6 md:p-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Detail Pesanan</h3>
                    <div class="space-y-3">
                        @foreach($order->items as $item)
                            <div class="flex items-start justify-between border-b border-gray-50 pb-3 last:border-0 last:pb-0">
                                <div class="flex gap-3">
                                    <span
                                        class="font-bold text-gray-900 bg-gray-100 w-8 h-8 flex items-center justify-center rounded-lg text-sm">{{ $item->quantity }}x</span>
                                    <div>
                                        <div class="font-bold text-gray-800">{{ $item->menu_name }}</div>
                                        <div class="text-sm text-gray-500">Rp {{ number_format($item->price, 0, ',', '.') }} per
                                            porsi</div>
                                    </div>
                                </div>
                                <div class="font-bold text-gray-900">
                                    Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-100 flex justify-between items-center">
                        <span class="text-gray-500 font-bold text-lg">Total Pembayaran</span>
                        <span class="text-2xl font-bold text-blue-600">Rp
                            {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection