<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan - {{ now()->format('d/m/Y') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        @media print {
            .no-print { display: none; }
            body { background: white; }
            .print-border { border: 1px solid #e2e8f0; }
        }
    </style>
</head>
<body class="bg-slate-50 p-0 md:p-10">
    <div class="max-w-4xl mx-auto bg-white p-8 md:rounded-2xl shadow-sm print:shadow-none print:p-0">
        <!-- Header -->
        <div class="flex justify-between items-start border-b-2 border-slate-100 pb-8 mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-800 tracking-tight">LAPORAN PENJUALAN</h1>
                <p class="text-slate-500 mt-1 font-medium">Angkringan SK - Sistem Manajemen Pesanan</p>
            </div>
            <div class="text-right">
                <div class="text-sm text-slate-400 uppercase tracking-widest font-bold">Tanggal Cetak</div>
                <div class="text-lg font-bold text-slate-700">{{ now()->format('d F Y') }}</div>
            </div>
        </div>

        <!-- Info Periode -->
        <div class="grid grid-cols-2 gap-6 mb-10">
            <div class="bg-slate-50 p-5 rounded-xl border border-slate-100">
                <div class="text-xs text-slate-400 uppercase tracking-wider font-bold mb-2">Periode Laporan</div>
                <div class="text-slate-700 font-bold">
                    @if($startDate && $endDate)
                        {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                    @elseif($startDate)
                        Mulai {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
                    @elseif($endDate)
                        Hingga {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
                    @else
                        Semua Waktu
                    @endif
                </div>
            </div>
            <div class="bg-blue-50 p-5 rounded-xl border border-blue-100">
                <div class="text-xs text-blue-400 uppercase tracking-wider font-bold mb-2">Total Pendapatan</div>
                <div class="text-blue-600 text-2xl font-black">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
            </div>
        </div>

        <!-- Table Data -->
        <div class="mb-10">
            <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                <span class="w-2 h-6 bg-blue-600 rounded-full"></span>
                Rincian Penjualan Harian
            </h3>
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-slate-600 text-xs uppercase tracking-widest font-bold text-left">
                        <th class="p-4 border-b border-slate-200">Tanggal</th>
                        <th class="p-4 border-b border-slate-200 text-center">Jumlah Pesanan</th>
                        <th class="p-4 border-b border-slate-200 text-right">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($salesData as $data)
                    <tr class="text-sm">
                        <td class="p-4 font-semibold text-slate-700">{{ \Carbon\Carbon::parse($data->date)->translatedFormat('d F Y') }}</td>
                        <td class="p-4 text-center text-slate-600">{{ $data->count }} Pesanan</td>
                        <td class="p-4 text-right font-bold text-slate-900">Rp {{ number_format($data->total, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Popular Products -->
        <div class="mb-10 page-break-before">
            <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                <span class="w-2 h-6 bg-emerald-500 rounded-full"></span>
                15 Produk Terpopuler
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($popularProducts as $index => $product)
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg border border-slate-100">
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-full bg-white text-slate-400 text-[10px] font-black flex items-center justify-center border border-slate-200">{{ $index + 1 }}</span>
                        <span class="font-bold text-slate-700">{{ $product->menu_name }}</span>
                    </div>
                    <span class="text-blue-600 font-extrabold text-sm">{{ $product->total_qty }} <span class="text-[10px] text-slate-400 uppercase">Porsi</span></span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Footer Print -->
        <div class="mt-20 flex justify-between items-end border-t border-slate-100 pt-8">
            <div class="text-xs text-slate-400 italic">
                Dicetak secara otomatis oleh Sistem Admin Angkringan SK.<br>
                Validitas data sesuai dengan rekaman database pada waktu cetak.
            </div>
            <div class="text-center w-48">
                <div class="text-sm text-slate-600 mb-16 italic">Manajer / Admin,</div>
                <div class="border-b-2 border-slate-800 mb-1"></div>
                <div class="text-xs font-bold text-slate-400 uppercase tracking-widest">Tanda Tangan</div>
            </div>
        </div>
    </div>

    <!-- Floating Print Button -->
    <button onclick="window.print()" class="no-print fixed bottom-10 right-10 bg-blue-600 text-white px-8 py-4 rounded-2xl font-black shadow-2xl hover:bg-blue-700 transition active:scale-95 flex items-center gap-3">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
        CETAK LAPORAN
    </button>

    <script>
        // Auto trigger print on load after a small delay
        window.onload = function() {
            // Uncomment to auto-trigger
            // setTimeout(() => window.print(), 500);
        }
    </script>
</body>
</html>
