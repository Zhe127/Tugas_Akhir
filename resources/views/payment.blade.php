@extends('layouts.app')

@section('title', 'Pilih Pembayaran')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 mb-24">
    <div class="mb-8">
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 tracking-tight">Pilih Metode Pembayaran</h1>
        <p class="text-gray-500 mt-2">Order <span class="font-mono font-semibold">#ORD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</span> untuk <span class="font-semibold">{{ $order->customer_name }}</span> ({{ $order->table_number }}).</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-6 md:p-8 border-b border-gray-100 bg-gray-50/50">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-sm text-gray-500">Total</div>
                    <div class="text-3xl font-extrabold text-blue-600 mt-1">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-500">Status</div>
                    <div class="mt-1 inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">
                        Menunggu pembayaran
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 md:p-8">
            <div class="mb-5">
                <h2 class="text-lg font-bold text-gray-800">Ringkasan Pesanan</h2>
                <div class="mt-3 space-y-2 text-sm text-gray-600">
                    @foreach($order->items as $item)
                        <div class="flex items-start justify-between gap-4">
                            <div class="font-medium text-gray-800">{{ $item->quantity }}x {{ $item->menu_name }}</div>
                            <div class="text-gray-700 font-semibold whitespace-nowrap">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <form action="{{ route('payment.store', $order->id) }}" method="POST" class="space-y-5" id="payment-form">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="border rounded-2xl p-5 cursor-pointer hover:border-blue-200 hover:bg-blue-50/30 transition flex gap-4 items-start">
                        <input type="radio" name="payment_method" value="cash" class="mt-1" required>
                        <div>
                            <div class="font-bold text-gray-900">Cash</div>
                            <div class="text-sm text-gray-500 mt-1">Bayar tunai ke kasir.</div>
                        </div>
                    </label>

                    <label class="border rounded-2xl p-5 cursor-pointer hover:border-blue-200 hover:bg-blue-50/30 transition flex gap-4 items-start">
                        <input type="radio" name="payment_method" value="qris" class="mt-1" required>
                        <div>
                            <div class="font-bold text-gray-900">QRIS</div>
                            <div class="text-sm text-gray-500 mt-1">Scan QRIS di kasir / meja.</div>
                        </div>
                    </label>
                </div>

                @error('payment_method')
                    <div class="bg-red-50 border border-red-100 text-red-700 px-4 py-3 rounded-xl text-sm font-medium">{{ $message }}</div>
                @enderror

                <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-end pt-2">
                    <a href="{{ url('/') }}" class="px-5 py-3 rounded-xl border border-gray-200 text-gray-700 font-bold hover:bg-gray-50 transition text-center">
                        Kembali
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-bold shadow-lg shadow-blue-500/20 hover:from-blue-700 hover:to-indigo-700 transition active:scale-[0.98]">
                        Konfirmasi Pembayaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // order sudah dibuat, aman kosongkan keranjang setelah user konfirmasi pembayaran
    document.getElementById('payment-form')?.addEventListener('submit', () => {
        localStorage.removeItem('warung_cart');
    });
</script>
@endsection

