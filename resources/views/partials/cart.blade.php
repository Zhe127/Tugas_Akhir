<div class="fixed bottom-8 right-8 w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center shadow-lg shadow-blue-600/30 cursor-pointer hover:bg-blue-700 hover:scale-105 transition z-[90] active:scale-95" onclick="toggleCart()">
    <i data-lucide="shopping-bag" class="w-6 h-6"></i>
    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center border-2 border-white shadow-sm" id="cart-count">0</span>
</div>

<div class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-[98] opacity-0 invisible transition-all duration-300" id="cart-overlay" onclick="toggleCart()"></div>

<div class="fixed top-0 -right-full w-full max-w-md h-screen bg-white shadow-2xl z-[100] flex flex-col transition-all duration-300" id="cart-panel">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
        <h2 class="text-xl font-bold text-gray-800">Keranjang Belanja</h2>
        <button class="w-10 h-10 rounded-full hover:bg-gray-200 flex items-center justify-center text-gray-500 hover:text-red-500 transition" onclick="toggleCart()">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <div class="flex-grow p-6 overflow-y-auto" id="cart-items">
        <div class="text-center text-gray-400 mt-10">Keranjang masih kosong</div>
    </div>

    <div class="p-6 bg-gray-50 border-t border-gray-100">
        <div class="flex justify-between font-bold text-xl text-gray-800 mb-6">
            <span>Total</span>
            <span id="cart-total">Rp 0</span>
        </div>
        <form action="{{ route('checkout') }}" method="POST" id="checkout-form" onsubmit="return handleCheckout(event)">
            @csrf
            <div class="space-y-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemesan</label>
                    <input type="text" name="customer_name" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" required placeholder="Contoh: Budi">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Meja</label>
                    @if(request('table'))
                        <input type="text" name="table_number" value="{{ request('table') }}" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-100 text-gray-600 font-bold focus:outline-none cursor-not-allowed" readonly required>
                        <p class="text-xs text-blue-600 mt-1"><i data-lucide="info" class="w-3 h-3 inline"></i> Terisi otomatis dari pantauan QR Code.</p>
                    @else
                        <input type="text" name="table_number" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none" required placeholder="Contoh: Meja 04 atau Bungkus">
                        <p class="text-xs text-gray-500 mt-1">Silakan masukkan nomor meja Anda jika tidak menggunakan QR Code.</p>
                    @endif
                </div>
            </div>
            <input type="hidden" name="cart_data" id="cart_data_input">
            <button type="submit" class="w-full py-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white rounded-xl font-bold text-lg shadow-lg shadow-blue-500/30 hover:from-blue-700 hover:to-indigo-700 transition active:scale-[0.98]">
                Checkout Sekarang
            </button>
        </form>
    </div>
</div>
