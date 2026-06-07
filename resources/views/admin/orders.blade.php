@extends('layouts.admin')

@section('title', 'Kelola Pesanan - Admin Angkringan SK')
@section('page-title', 'Pesanan Masuk')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mt-2">
    <div class="px-5 md:px-8 py-5 md:py-6 border-b border-slate-100 flex flex-col gap-5 bg-slate-50/50">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Daftar Pesanan</h2>
                <p class="text-sm text-slate-500 mt-1">Seluruh pesanan masuk</p>
            </div>
            <form action="{{ route('admin.orders') }}" method="GET" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 w-full md:w-auto mt-2 md:mt-0">
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <label for="start_date" class="text-xs md:text-sm font-medium text-slate-600 w-12 sm:w-auto">Dari:</label>
                    <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="flex-1 min-w-0 sm:w-auto px-3 py-2 border border-slate-200 rounded-lg text-sm text-slate-600 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white shadow-sm">
                </div>
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <label for="end_date" class="text-xs md:text-sm font-medium text-slate-600 w-12 sm:w-auto">S/d:</label>
                    <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="flex-1 min-w-0 sm:w-auto px-3 py-2 border border-slate-200 rounded-lg text-sm text-slate-600 focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 bg-white shadow-sm">
                </div>
                <div class="flex items-center gap-2 w-full sm:w-auto pt-1 sm:pt-0">
                    <button type="submit" class="flex-1 sm:flex-none justify-center flex items-center gap-2 px-4 py-2 border border-transparent rounded-lg text-white font-medium transition bg-blue-600 hover:bg-blue-700 shadow-sm shadow-blue-500/20 active:scale-95">
                        <i data-lucide="filter" class="w-4 h-4"></i> Filter
                    </button>
                    @if(request('start_date') || request('end_date'))
                    <a href="{{ route('admin.orders') }}" class="flex-1 sm:flex-none justify-center flex items-center gap-2 px-4 py-2 border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium transition bg-white shadow-sm">
                        Reset
                    </a>
                    @endif
                </div>
                <button type="button" onclick="openOrderModal()" class="flex items-center justify-center gap-2 px-6 py-3 bg-emerald-500 text-white rounded-xl font-extrabold text-sm md:text-base shadow-lg shadow-emerald-500/20 hover:bg-emerald-600 transition active:scale-95 w-full sm:w-auto whitespace-nowrap">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i> Tambah Pesanan
                </button>
            </form>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[900px]">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 text-xs uppercase tracking-widest font-semibold">
                    <th class="px-4 md:px-8 py-4 md:py-5 whitespace-nowrap">ID Pesanan</th>
                    <th class="px-4 md:px-8 py-4 md:py-5 whitespace-nowrap">Pelanggan</th>
                    <th class="px-4 md:px-8 py-4 md:py-5">Detail</th>
                    <th class="px-4 md:px-8 py-4 md:py-5 whitespace-nowrap">Total</th>
                    <th class="px-4 md:px-8 py-4 md:py-5 whitespace-nowrap">Status</th>
                    <th class="px-4 md:px-8 py-4 md:py-5 whitespace-nowrap">Bukti Pembayaran</th>
                    <th class="px-4 md:px-8 py-4 md:py-5 whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                <tr class="hover:bg-slate-50/80 transition group">
                    <td class="px-4 md:px-8 py-4 md:py-5 font-bold text-slate-800 font-mono whitespace-nowrap">#ORD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-4 md:px-8 py-4 md:py-5 whitespace-nowrap">
                        <div class="font-medium text-slate-900">{{ $order->customer_name }}</div>
                        <div class="text-sm text-slate-500 mt-1 flex items-center gap-1"><i data-lucide="map-pin" class="w-3 h-3"></i> {{ $order->table_number }}</div>
                    </td>
                    <td class="px-4 md:px-8 py-4 md:py-5 text-slate-600 text-sm leading-relaxed min-w-[200px]">
                        @foreach($order->items as $item)
                        <span class="font-medium text-slate-800">{{ $item->quantity }}x</span> {{ $item->menu_name }}<br>
                        @endforeach
                    </td>
                    <td class="px-4 md:px-8 py-4 md:py-5 font-bold text-blue-600 text-lg whitespace-nowrap">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    <td class="px-4 md:px-8 py-4 md:py-5 whitespace-nowrap">
                        @if($order->status == 'Menunggu')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200 shadow-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span> {{ $order->status }}
                        </span>
                        @elseif($order->status == 'Diproses')
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-200 shadow-sm">
                            <i data-lucide="loader" class="w-3 h-3 mr-1.5 animate-spin"></i> {{ $order->status }}
                        </span>
                        @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200 shadow-sm">
                            <i data-lucide="check" class="w-3 h-3 mr-1.5"></i> {{ $order->status }}
                        </span>
                        @endif
                    </td>
                    <td class="px-4 md:px-8 py-4 md:py-5 whitespace-nowrap">
                        @if($order->payment_receipt)
                            <a href="{{ $order->payment_receipt }}" target="_blank" title="Lihat Bukti Pembayaran">
                                <img src="{{ $order->payment_receipt }}" alt="Bukti QRIS" class="w-16 h-14 object-cover rounded-lg border border-slate-200 shadow-sm hover:opacity-80 hover:shadow-md transition">
                            </a>
                        @else
                            <span class="text-slate-400 text-sm">—</span>
                        @endif
                    </td>
                    <td class="px-4 md:px-8 py-4 md:py-5 whitespace-nowrap">
                        <div class="flex gap-2">
                            @if($order->status == 'Menunggu')
                                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="Diproses">
                                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-xl hover:bg-blue-700 shadow-md shadow-blue-500/20 active:scale-95 transition">Proses</button>
                                </form>
                            @elseif($order->status == 'Diproses')
                                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="Selesai">
                                    <button type="submit" class="px-4 py-2 bg-emerald-500 text-white text-sm font-medium rounded-xl hover:bg-emerald-600 shadow-md shadow-emerald-500/20 active:scale-95 transition">Selesai</button>
                                </form>
                            @endif
                            <a href="{{ route('admin.orders.print', $order->id) }}" target="_blank" class="flex items-center justify-center p-2 text-slate-400 border border-slate-200 hover:text-blue-600 hover:bg-blue-50 hover:border-blue-200 rounded-xl transition active:scale-95" title="Print Nota">
                                <i data-lucide="printer" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 md:px-8 py-10 text-center text-slate-500">Belum ada pesanan masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>


@include('admin.partials.add_order_modal')
@endsection
