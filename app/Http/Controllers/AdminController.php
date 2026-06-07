<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function orders(Request $request)
    {
        $query = \App\Models\Order::with('items')->orderBy('created_at', 'desc');

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $orders = $query->get();
        $menus = \App\Models\Menu::all();
        return view('admin.orders', compact('orders', 'startDate', 'endDate', 'menus'));
    }

    public function grafik(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Data for chart
        $chartData = \App\Models\Order::selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->whereIn('status', ['Diproses', 'Selesai'])
            ->when($startDate, function ($q) use ($startDate) {
                return $q->whereDate('created_at', '>=', $startDate);
            })
            ->when($endDate, function ($q) use ($endDate) {
                return $q->whereDate('created_at', '<=', $endDate);
            })
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $chartDates = $chartData->pluck('date')->toJson();
        $chartTotals = $chartData->pluck('total')->toJson();
        $totalSales = $chartData->sum('total');

        $popularProducts = \App\Models\OrderItem::selectRaw('order_items.menu_name, SUM(order_items.quantity) as total_qty')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.status', ['Diproses', 'Selesai'])
            ->when($startDate, function ($q) use ($startDate) {
                return $q->whereDate('orders.created_at', '>=', $startDate);
            })
            ->when($endDate, function ($q) use ($endDate) {
                return $q->whereDate('orders.created_at', '<=', $endDate);
            })
            ->groupBy('order_items.menu_name')
            ->orderBy('total_qty', 'desc')
            ->limit(10)
            ->get();

        $driver = \Illuminate\Support\Facades\DB::connection()->getDriverName();
        $dateExpression = $driver === 'sqlite' ? "strftime('%Y-%m', created_at)" : "DATE_FORMAT(created_at, '%Y-%m')";

        $rawMonthlyData = \App\Models\Order::selectRaw("{$dateExpression} as month, SUM(total_price) as total")
            ->whereIn('status', ['Diproses', 'Selesai'])
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(6)
            ->pluck('total', 'month');

        $monthlyData = collect();
        for ($i = 5; $i >= 0; $i--) {
            $monthKey = \Carbon\Carbon::now()->subMonths($i)->format('Y-m');
            $monthlyData->push((object)[
                'month' => $monthKey,
                'total' => $rawMonthlyData->has($monthKey) ? $rawMonthlyData[$monthKey] : 0
            ]);
        }

        $chartMonths = $monthlyData->pluck('month')->map(function($month) {
            return \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('M Y');
        })->toJson();
        $chartMonthlyTotals = $monthlyData->pluck('total')->toJson();

        return view('admin.grafik', compact('startDate', 'endDate', 'chartDates', 'chartTotals', 'popularProducts', 'totalSales', 'chartMonths', 'chartMonthlyTotals', 'monthlyData'));
    }

    public function printGrafik(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // Data for list
        $salesData = \App\Models\Order::selectRaw('DATE(created_at) as date, SUM(total_price) as total, COUNT(id) as count')
            ->whereIn('status', ['Diproses', 'Selesai'])
            ->when($startDate, function ($q) use ($startDate) {
                return $q->whereDate('created_at', '>=', $startDate);
            })
            ->when($endDate, function ($q) use ($endDate) {
                return $q->whereDate('created_at', '<=', $endDate);
            })
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get();

        $totalSales = $salesData->sum('total');

        $popularProducts = \App\Models\OrderItem::selectRaw('order_items.menu_name, SUM(order_items.quantity) as total_qty')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereIn('orders.status', ['Diproses', 'Selesai'])
            ->when($startDate, function ($q) use ($startDate) {
                return $q->whereDate('orders.created_at', '>=', $startDate);
            })
            ->when($endDate, function ($q) use ($endDate) {
                return $q->whereDate('orders.created_at', '<=', $endDate);
            })
            ->groupBy('order_items.menu_name')
            ->orderBy('total_qty', 'desc')
            ->limit(15)
            ->get();

        return view('admin.print_grafik', compact('startDate', 'endDate', 'salesData', 'popularProducts', 'totalSales'));
    }

    public function exportGrafik(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $orders = \App\Models\Order::with('items')
            ->whereIn('status', ['Diproses', 'Selesai'])
            ->when($startDate, function ($q) use ($startDate) {
                return $q->whereDate('created_at', '>=', $startDate);
            })
            ->when($endDate, function ($q) use ($endDate) {
                return $q->whereDate('created_at', '<=', $endDate);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $fileName = 'Laporan_Penjualan_' . now()->format('YmdHis') . '.xlsx';
        
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\GrafikExport($orders, $startDate, $endDate), $fileName);
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $order = \App\Models\Order::findOrFail($id);
        $order->update(['status' => $request->status]);
        return redirect()->route('admin.orders')->with('success', 'Status pesanan diperbarui');
    }

    public function destroyOrder($id)
    {
        \App\Models\Order::destroy($id);
        return redirect()->route('admin.orders')->with('success', 'Pesanan dihapus');
    }

    public function printOrder($id)
    {
        $order = \App\Models\Order::with('items')->findOrFail($id);
        return view('admin.print_nota', compact('order'));
    }

    public function menus()
    {
        $menus = \App\Models\Menu::all();
        return view('admin.menus', compact('menus'));
    }

    public function storeMenu(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = '/images/'.$imageName;
        }

        \App\Models\Menu::create($data);
        return redirect()->route('admin.menus')->with('success', 'Menu added successfully');
    }

    public function updateMenu(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'category' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]);

        $menu = \App\Models\Menu::findOrFail($id);
        
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();  
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = '/images/'.$imageName;
            
            // Optionally delete the old image if you want, but skipping for safety unless requested
        }

        $menu->update($data);
        return redirect()->route('admin.menus')->with('success', 'Menu updated successfully');
    }

    public function destroyMenu($id)
    {
        \App\Models\Menu::destroy($id);
        return redirect()->route('admin.menus')->with('success', 'Menu deleted successfully');
    }
}
