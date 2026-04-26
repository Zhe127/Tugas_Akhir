let cart = JSON.parse(localStorage.getItem('warung_cart')) || [];

// Category Logic
document.addEventListener('DOMContentLoaded', () => {
    const categoryItems = document.querySelectorAll('.category-item');
    const menuCards = document.querySelectorAll('.menu-card');

    categoryItems.forEach(item => {
        item.addEventListener('click', () => {
            // Remove active class
            categoryItems.forEach(cat => cat.classList.remove('active'));
            // Add to clicked
            item.classList.add('active');

            const filterValue = item.getAttribute('data-filter');

            menuCards.forEach(card => {
                if (filterValue === 'semua' || card.getAttribute('data-category') === filterValue) {
                    card.style.display = 'flex';
                    // Animation when filter triggers
                    card.style.animation = 'fadeIn 0.5s ease forwards';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    updateCartUI();
});

// Keyframes for fade-in (could be mapped to CSS directly too)
const styleObj = document.createElement('style');
styleObj.innerHTML = `
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}`;
document.head.appendChild(styleObj);

// Cart Logic
function addToCart(button) {
    const card = button.closest('.menu-card');
    const name = card.querySelector('.item-title').innerText;
    const priceText = card.querySelector('.item-price').innerText.replace(/Rp/i, '').replace(/\./g, '').trim();
    const price = parseFloat(priceText);
    
    const id = name.toLowerCase().replace(/\s+/g, '-');

    const existingItem = cart.find(item => item.id === id);
    if (existingItem) {
        existingItem.qty += 1;
    } else {
        cart.push({ id, name, price, qty: 1 });
    }
    saveCart();
    updateCartUI();
    
    // Animation for Floating Cart
    const cartIcon = document.querySelector('.floating-cart');
    cartIcon.style.transform = 'scale(1.3)';
    setTimeout(() => cartIcon.style.transform = 'scale(1)', 200);
    
    // Button Feedback
    const originalText = button.innerText;
    button.innerText = "✓ Masuk";
    button.style.background = "linear-gradient(135deg, #0ea5e9 0%, #3b82f6 100%)";
    button.style.color = "#fff";
    setTimeout(() => {
        button.innerText = originalText;
        button.style.background = ""; // Reset to CSS default
        button.style.color = "";
    }, 1000);
}

function updateQty(id, change) {
    const itemIndex = cart.findIndex(item => item.id === id);
    if (itemIndex > -1) {
        cart[itemIndex].qty += change;
        if (cart[itemIndex].qty <= 0) {
            cart.splice(itemIndex, 1);
        }
        saveCart();
        updateCartUI();
    }
}

function saveCart() {
    localStorage.setItem('warung_cart', JSON.stringify(cart));
}

function updateCartUI() {
    const countEl = document.getElementById('cart-count');
    const containerEl = document.getElementById('cart-items');
    const totalEl = document.getElementById('cart-total');
    
    if(!countEl || !containerEl || !totalEl) return;

    const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
    countEl.textContent = totalItems;
    
    if(totalItems === 0) {
        countEl.style.display = 'none';
        containerEl.innerHTML = '<div class="text-center text-slate-400 mt-10">Keranjang masih kosong</div>';
        totalEl.innerHTML = 'Rp 0';
        return;
    } else {
        countEl.style.display = 'flex';
    }

    containerEl.innerHTML = '';
    let totalPrice = 0;

    cart.forEach(item => {
        totalPrice += item.price * item.qty;
        const itemDiv = document.createElement('div');
        itemDiv.className = 'flex items-center justify-between mb-4 pb-4 border-b border-slate-100 last:border-0 last:pb-0 last:mb-0';
        itemDiv.innerHTML = `
            <div class="flex-1">
                <div class="font-bold text-slate-800 text-sm mb-1">${item.name}</div>
                <div class="text-blue-600 font-semibold mb-2">Rp ${(item.price * item.qty).toLocaleString('id-ID')}</div>
            </div>
            <div class="flex items-center gap-3 bg-slate-50 border border-slate-200 rounded-lg p-1 shadow-sm">
                <button class="w-7 h-7 flex items-center justify-center bg-white border border-slate-200 rounded text-slate-600 hover:text-blue-600 hover:border-blue-200 hover:bg-blue-50 transition active:scale-95" onclick="updateQty('${item.id}', -1)">-</button>
                <span class="font-bold text-slate-700 w-4 text-center text-sm">${item.qty}</span>
                <button class="w-7 h-7 flex items-center justify-center bg-white border border-slate-200 rounded text-slate-600 hover:text-blue-600 hover:border-blue-200 hover:bg-blue-50 transition active:scale-95" onclick="updateQty('${item.id}', 1)">+</button>
            </div>
        `;
        containerEl.appendChild(itemDiv);
    });

    totalEl.innerHTML = `Rp ${totalPrice.toLocaleString('id-ID')}`;
    
    // Sync cart to hidden input
    const cartInputEl = document.getElementById('cart_data_input');
    if(cartInputEl) {
        cartInputEl.value = JSON.stringify(cart);
    }
}

function toggleCart() {
    const panel = document.getElementById('cart-panel');
    const overlay = document.getElementById('cart-overlay');
    
    // Toggle Form Panel
    if (panel.classList.contains('-right-full')) {
        panel.classList.remove('-right-full');
        panel.classList.add('right-0');
    } else {
        panel.classList.remove('right-0');
        panel.classList.add('-right-full');
    }
    
    // Toggle Overlay
    if (overlay.classList.contains('opacity-0')) {
        overlay.classList.remove('opacity-0', 'invisible');
        overlay.classList.add('opacity-100', 'visible');
    } else {
        overlay.classList.remove('opacity-100', 'visible');
        overlay.classList.add('opacity-0', 'invisible');
    }
    
    document.body.style.overflow = panel.classList.contains('right-0') ? 'hidden' : '';
}

function handleCheckout(e) {
    if(cart.length === 0) {
        e.preventDefault();
        alert("Keranjang Anda masih kosong!");
        return false;
    }
    // Form will naturally submit if cart isn't empty
    // Clean cart upon successful submit by destroying it temporarily or relying on backend
    return true;
}
