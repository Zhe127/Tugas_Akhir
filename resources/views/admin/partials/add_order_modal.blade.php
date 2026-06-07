<!-- Modal Background -->
<div id="addOrderModal" class="fixed inset-0 z-[100] hidden overflow-y-auto bg-slate-900/40 backdrop-blur-sm p-4 md:p-10 flex justify-center items-start">
    <!-- Overlay (now handles close but doesn't block scroll) -->
    <div class="fixed inset-0 transition-opacity duration-300 opacity-0" id="modalOverlay" onclick="closeOrderModal()"></div>
    
    <!-- Modal Content -->
    <div class="relative w-full max-w-3xl h-auto bg-slate-50 shadow-2xl flex flex-col rounded-2xl overflow-hidden transform transition-all duration-300 opacity-0 scale-95 z-10" id="modalContent">
        <!-- Modal Header -->
        <div class="p-4 md:p-5 bg-white border-b border-slate-200 flex justify-between items-center sticky top-0 z-20">
            <div>
                <h2 class="text-2xl font-bold text-slate-800">Buat Pesanan Baru</h2>
                <p class="text-sm text-slate-500">Pilih menu dan lengkapi data pemesan</p>
            </div>
            <button class="w-12 h-12 rounded-full hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-red-500 transition-all font-bold" onclick="closeOrderModal()">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <div class="flex flex-col flex-grow">
            <!-- Left: Menu List -->
            <div class="p-4 md:p-6 relative">
                <!-- Categories -->
                <div class="flex gap-2 mb-6 overflow-x-auto pb-2 scrollbar-hide sticky top-0 bg-slate-50 z-10 py-1">
                    <button class="modal-category-item px-4 py-1.5 rounded-full bg-blue-600 text-white text-sm font-semibold shadow-md shadow-blue-500/20 active" data-filter="semua">Semua</button>
                    <button class="modal-category-item px-4 py-1.5 rounded-full bg-white border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition" data-filter="makanan">Makanan</button>
                    <button class="modal-category-item px-4 py-1.5 rounded-full bg-white border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition" data-filter="minuman">Minuman</button>
                </div>

                <!-- Grid Menu (No Container) -->
                <div class="grid gap-4 md:gap-3 mb-8" style="display: grid; grid-template-columns: repeat(4, 1fr);">
                    @foreach($menus as $menu)
                    <div class="modal-menu-card bg-white rounded-xl border border-slate-200 overflow-hidden hover:shadow-lg transition-all group" data-category="{{ strtolower($menu->category) }}">
                        <div class="w-full relative" style="height: 120px;">
                            <img src="{{ $menu->image ?? '/images/nasi_goreng.png' }}" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-black/5 group-hover:bg-transparent transition-colors"></div>
                        </div>
                        <div class="p-3">
                            <h3 class="font-bold text-slate-800 text-xs modal-item-title truncate leading-tight">{{ $menu->name }}</h3>
                            <div class="text-blue-600 font-extrabold mt-1 text-xs modal-item-price">Rp {{ number_format($menu->price, 0, ',', '.') }}</div>
                            <button class="mt-2 w-full py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-slate-600 font-semibold text-[10px] md:text-xs hover:bg-blue-600 hover:text-white hover:border-blue-600 transition-all active:scale-95 flex items-center justify-center gap-1.5" onclick="addFromModal(this)">
                                <i data-lucide="plus" class="w-3 h-3"></i> Tambah
                            </button>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Bottom: Cart Summary -->
            <div class="w-full bg-white border-t border-slate-200 flex flex-col shrink-0">
                <div class="p-4 border-b border-slate-100 font-bold text-slate-800 flex items-center gap-2">
                    <i data-lucide="shopping-cart" class="w-4 h-4"></i> Detail Pesanan
                </div>
                
                <div class="p-4" id="modal-cart-items">
                    <div class="text-center text-slate-400 mt-5 mb-5 text-sm">Pesanan belum dibuat</div>
                </div>

                <div class="p-4 bg-slate-50 border-t border-slate-200">
                    <div class="flex justify-between font-bold text-slate-800 mb-4">
                        <span>Total</span>
                        <span id="modal-cart-total">Rp 0</span>
                    </div>

                    <form action="{{ route('checkout') }}" method="POST" id="modal-checkout-form">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nama Pelanggan</label>
                                <input type="text" name="customer_name" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none text-sm" required placeholder="Nama...">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nomor Meja</label>
                                <input type="text" name="table_number" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-blue-500 outline-none text-sm" required placeholder="Meja/Bungkus...">
                            </div>
                        </div>
                        <input type="hidden" name="cart_data" id="modal_cart_data_input">
                        <button type="submit" class="w-full py-3 bg-blue-600 text-white rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-500/20 active:scale-95">
                            Buat Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #cbd5e1;
    }
</style>

<script>
    let modalCart = [];

    function openOrderModal() {
        const modal = document.getElementById('addOrderModal');
        const content = document.getElementById('modalContent');
        const overlay = document.getElementById('modalOverlay');
        
        modal.classList.remove('hidden');
        setTimeout(() => {
            overlay.classList.remove('opacity-0');
            overlay.classList.add('opacity-100');
            content.classList.remove('opacity-0', 'scale-95');
            content.classList.add('opacity-100', 'scale-100');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function closeOrderModal() {
        const modal = document.getElementById('addOrderModal');
        const content = document.getElementById('modalContent');
        const overlay = document.getElementById('modalOverlay');
        
        content.classList.remove('opacity-100', 'scale-100');
        content.classList.add('opacity-0', 'scale-95');
        overlay.classList.remove('opacity-100');
        overlay.classList.add('opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
        document.body.style.overflow = '';
    }

    // Modal Category Logic
    document.querySelectorAll('.modal-category-item').forEach(item => {
        item.addEventListener('click', () => {
            document.querySelectorAll('.modal-category-item').forEach(cat => {
                cat.classList.remove('bg-blue-600', 'text-white', 'shadow-md', 'shadow-blue-500/20', 'active');
                cat.classList.add('bg-white', 'border', 'border-slate-200', 'text-slate-600');
            });
            item.classList.remove('bg-white', 'border', 'border-slate-200', 'text-slate-600');
            item.classList.add('bg-blue-600', 'text-white', 'shadow-md', 'shadow-blue-500/20', 'active');

            const filterValue = item.getAttribute('data-filter');
            document.querySelectorAll('.modal-menu-card').forEach(card => {
                if (filterValue === 'semua' || card.getAttribute('data-category') === filterValue) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    function addFromModal(button) {
        const card = button.closest('.modal-menu-card');
        const name = card.querySelector('.modal-item-title').innerText;
        const priceText = card.querySelector('.modal-item-price').innerText.replace(/Rp/i, '').replace(/\./g, '').trim();
        const price = parseFloat(priceText);
        const id = name.toLowerCase().replace(/\s+/g, '-');

        const existingItem = modalCart.find(item => item.id === id);
        if (existingItem) {
            existingItem.qty += 1;
        } else {
            modalCart.push({ id, name, price, qty: 1 });
        }
        
        updateModalUI();

        // Feedback
        const originalHtml = button.innerHTML;
        button.innerHTML = '<i data-lucide="check" class="w-4 h-4"></i> Ditambah';
        button.classList.add('bg-blue-600', 'text-white', 'border-blue-600');
        setTimeout(() => {
            button.innerHTML = originalHtml;
            button.classList.remove('bg-blue-600', 'text-white', 'border-blue-600');
            lucide.createIcons();
        }, 800);
        lucide.createIcons();
    }

    function updateModalQty(id, change) {
        const itemIndex = modalCart.findIndex(item => item.id === id);
        if (itemIndex > -1) {
            modalCart[itemIndex].qty += change;
            if (modalCart[itemIndex].qty <= 0) {
                modalCart.splice(itemIndex, 1);
            }
            updateModalUI();
        }
    }

    function updateModalUI() {
        const container = document.getElementById('modal-cart-items');
        const totalEl = document.getElementById('modal-cart-total');
        const inputEl = document.getElementById('modal_cart_data_input');

        if (modalCart.length === 0) {
            container.innerHTML = '<div class="text-center text-slate-400 mt-10 text-sm">Pesanan belum dibuat</div>';
            totalEl.innerText = 'Rp 0';
            inputEl.value = '';
            return;
        }

        container.innerHTML = '';
        let total = 0;
        modalCart.forEach(item => {
            total += item.price * item.qty;
            const div = document.createElement('div');
            div.className = 'mb-4 pb-4 border-b border-slate-100 last:border-0';
            div.innerHTML = `
                <div class="flex justify-between items-start mb-2">
                    <span class="text-xs font-bold text-slate-700">${item.name}</span>
                    <span class="text-xs font-bold text-blue-600">Rp ${(item.price * item.qty).toLocaleString('id-ID')}</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" class="w-6 h-6 flex items-center justify-center bg-slate-100 rounded text-slate-600" onclick="updateModalQty('${item.id}', -1)">-</button>
                    <span class="text-xs font-bold text-slate-700 w-4 text-center">${item.qty}</span>
                    <button type="button" class="w-6 h-6 flex items-center justify-center bg-slate-100 rounded text-slate-600" onclick="updateModalQty('${item.id}', 1)">+</button>
                </div>
            `;
            container.appendChild(div);
        });

        totalEl.innerText = 'Rp ' + total.toLocaleString('id-ID');
        inputEl.value = JSON.stringify(modalCart.map(i => ({ name: i.name, price: i.price, qty: i.qty })));
    }
</script>
