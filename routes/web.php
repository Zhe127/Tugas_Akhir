<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/', function () {
    $menus = App\Models\Menu::all();
    return view('welcome', compact('menus'));
});

Route::post('/checkout', function (Illuminate\Http\Request $request) {
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'table_number' => 'required|string|max:50',
        'cart_data' => 'required|string'
    ]);
    
    $cart = json_decode($request->cart_data, true);
    if(empty($cart)) return back()->with('error', 'Keranjang kosong!');
    
    $total_price = array_reduce($cart, function($carry, $item) {
        return $carry + ($item['price'] * $item['qty']);
    }, 0);
    
    $order = \App\Models\Order::create([
        'customer_name' => $request->customer_name,
        'table_number' => $request->table_number,
        'total_price' => $total_price,
        'status' => 'Menunggu',
        'payment_method' => null
    ]);
    
    foreach($cart as $item) {
        \App\Models\OrderItem::create([
            'order_id' => $order->id,
            'menu_name' => $item['name'],
            'price' => $item['price'],
            'quantity' => $item['qty']
        ]);
    }
    
    return redirect()->route('payment.show', $order->id);
})->name('checkout');

Route::get('/payment/{order}', function (\App\Models\Order $order) {
    $order->load('items');
    return view('payment', compact('order'));
})->name('payment.show');

Route::post('/payment/{order}', function (Illuminate\Http\Request $request, \App\Models\Order $order) {
    $data = $request->validate([
        'payment_method' => 'required|in:cash,qris',
    ]);

    $order->update([
        'payment_method' => $data['payment_method'],
    ]);

    $label = $data['payment_method'] === 'cash' ? 'Cash' : 'QRIS';

    return redirect('/')
        ->with('success_checkout', "Pesanan berhasil dibuat! Metode pembayaran: {$label}. Menunggu koki...");
})->name('payment.store');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/orders', [App\Http\Controllers\AdminController::class, 'orders'])->name('orders');
    Route::patch('/orders/{id}/status', [App\Http\Controllers\AdminController::class, 'updateOrderStatus'])->name('orders.status');
    Route::get('/orders/{id}/print', [App\Http\Controllers\AdminController::class, 'printOrder'])->name('orders.print');
    
    Route::get('/grafik', [App\Http\Controllers\AdminController::class, 'grafik'])->name('grafik');
    Route::get('/menus', [App\Http\Controllers\AdminController::class, 'menus'])->name('menus');
    Route::post('/menus', [App\Http\Controllers\AdminController::class, 'storeMenu'])->name('menus.store');
    Route::put('/menus/{id}', [App\Http\Controllers\AdminController::class, 'updateMenu'])->name('menus.update');
    Route::delete('/menus/{id}', [App\Http\Controllers\AdminController::class, 'destroyMenu'])->name('menus.destroy');
});
