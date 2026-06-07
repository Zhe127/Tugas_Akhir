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

            <form action="{{ route('payment.store', $order->id) }}" method="POST" class="space-y-5" id="payment-form" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="border-2 rounded-2xl p-5 cursor-pointer hover:border-blue-200 hover:bg-blue-50/30 transition flex gap-4 items-start has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50/50" id="label-cash">
                        <input type="radio" name="payment_method" value="cash" class="mt-1" required onchange="toggleReceiptForm(this)">
                        <div>
                            <div class="font-bold text-gray-900 flex items-center gap-2">
                                <i data-lucide="banknote" class="w-4 h-4 text-emerald-600"></i> Cash
                            </div>
                            <div class="text-sm text-gray-500 mt-1">Bayar tunai ke kasir.</div>
                        </div>
                    </label>

                    <label class="border-2 rounded-2xl p-5 cursor-pointer hover:border-blue-200 hover:bg-blue-50/30 transition flex gap-4 items-start has-[:checked]:border-blue-500 has-[:checked]:bg-blue-50/50" id="label-qris">
                        <input type="radio" name="payment_method" value="qris" class="mt-1" required onchange="toggleReceiptForm(this)">
                        <div>
                            <div class="font-bold text-gray-900 flex items-center gap-2">
                                <i data-lucide="qr-code" class="w-4 h-4 text-blue-600"></i> QRIS
                            </div>
                            <div class="text-sm text-gray-500 mt-1">Scan QRIS, lalu upload bukti bayar.</div>
                        </div>
                    </label>
                </div>

                @error('payment_method')
                    <div class="bg-red-50 border border-red-100 text-red-700 px-4 py-3 rounded-xl text-sm font-medium">{{ $message }}</div>
                @enderror

                {{-- QRIS Receipt Upload Form (hidden by default) --}}
                <div id="qris-receipt-section" class="hidden">
                    <div class="bg-blue-50 border-2 border-blue-200 border-dashed rounded-2xl p-6 space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center shrink-0">
                                <i data-lucide="upload" class="w-5 h-5 text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-blue-900">Upload Bukti Pembayaran QRIS</h3>
                                <p class="text-sm text-blue-600">Unggah screenshot atau foto struk transfer QRIS Anda.</p>
                            </div>
                        </div>
                        <div>
                            <input type="file" name="payment_receipt" id="payment_receipt" accept="image/*"
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-blue-600 file:text-white hover:file:bg-blue-700 file:cursor-pointer cursor-pointer"
                                onchange="previewReceipt(this)">
                        </div>
                        {{-- Preview Area --}}
                        <div id="receipt-preview" class="hidden mt-3">
                            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Preview:</p>
                            <img id="receipt-preview-img" src="" alt="Preview Bukti Bayar" class="max-h-48 rounded-xl border border-blue-200 shadow-sm object-contain">
                        </div>
                        @error('payment_receipt')
                            <div class="bg-red-50 border border-red-100 text-red-700 px-4 py-3 rounded-xl text-sm font-medium">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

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
    document.getElementById('payment-form')?.addEventListener('submit', () => {
        localStorage.removeItem('warung_cart');
    });

    function toggleReceiptForm(radio) {
        const section = document.getElementById('qris-receipt-section');
        const receiptInput = document.getElementById('payment_receipt');
        if (radio.value === 'qris') {
            section.classList.remove('hidden');
            receiptInput.setAttribute('required', 'required');
        } else {
            section.classList.add('hidden');
            receiptInput.removeAttribute('required');
            receiptInput.value = '';
            document.getElementById('receipt-preview').classList.add('hidden');
        }
        lucide.createIcons();
    }

    function previewReceipt(input) {
        const previewContainer = document.getElementById('receipt-preview');
        const previewImg = document.getElementById('receipt-preview-img');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewContainer.classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection

