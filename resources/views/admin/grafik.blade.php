 @extends('layouts.admin')

@section('title', 'Grafik Penjualan - Admin Angkringan SK')
@section('page-title', 'Grafik Penjualan')

@section('content')
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mt-2">
    <div class="px-5 md:px-8 py-5 md:py-6 border-b border-slate-100 flex flex-col gap-5 bg-slate-50/50">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Ringkasan Penjualan</h2>
                <p class="text-sm text-slate-500 mt-1">Total Penjualan: <span class="font-bold text-blue-600">Rp {{ number_format($totalSales, 0, ',', '.') }}</span></p>
            </div>
            <form action="{{ route('admin.grafik') }}" method="GET" class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 w-full md:w-auto mt-2 md:mt-0">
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
                    <a href="{{ route('admin.grafik') }}" class="flex-1 sm:flex-none justify-center flex items-center gap-2 px-4 py-2 border border-slate-200 rounded-lg text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium transition bg-white shadow-sm">
                        Reset
                    </a>
                    @endif
                </div>
                <button type="submit" formaction="{{ route('admin.grafik.print') }}" formtarget="_blank" class="flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg font-extrabold text-sm md:text-base shadow-lg shadow-blue-500/20 hover:bg-blue-700 transition active:scale-95 w-full sm:w-auto whitespace-nowrap">
                    <i data-lucide="printer" class="w-5 h-5"></i> Cetak
                </button>
                <button type="submit" formaction="{{ route('admin.grafik.export') }}" class="flex items-center justify-center gap-2 px-6 py-3 bg-emerald-600 text-white rounded-lg font-extrabold text-sm md:text-base shadow-lg shadow-emerald-500/20 hover:bg-emerald-700 transition active:scale-95 w-full sm:w-auto whitespace-nowrap">
                    <i data-lucide="file-spreadsheet" class="w-5 h-5"></i> Excel
                </button>
            </form>
        </div>
        
        <div class="flex flex-col gap-8 w-full mt-4">
            <!-- Bagian Chart Harian (full width) -->
            <div class="w-full bg-white border border-slate-100 rounded-2xl p-6 shadow-sm flex flex-col justify-center items-center">
                <h3 class="font-bold text-slate-800 mb-4 self-start text-sm flex items-center gap-2">
                    <i data-lucide="bar-chart-2" class="w-4 h-4 text-blue-600"></i>
                    Grafik Penjualan Harian
                </h3>
                <div class="w-full relative h-[350px]">
                    <canvas id="salesChart" class="w-full h-full"></canvas>
                </div>
            </div>

            <!-- Baris bawah: Chart Bulanan + Produk Terpopuler -->
            <div class="flex flex-col lg:flex-row gap-6 items-start">
                <!-- Bagian Chart Bulanan -->
                <div class="w-full lg:w-2/3 bg-white border border-slate-100 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-slate-800 text-lg flex items-center gap-2 mb-1">
                            Jumlah penghasilan Anda <i data-lucide="info" class="w-4 h-4 text-slate-400"></i>
                        </h3>
                        <p class="text-slate-500 text-sm mb-8">Perkiraan &middot; 6 bulan terakhir</p>
                        
                        <div class="w-full flex flex-col gap-6">
                            @php
                                $maxTotal = $monthlyData->max('total') ?: 1;
                                $currentMonthStr = \Carbon\Carbon::now()->format('Y-m');
                                $descendingData = $monthlyData->reverse();
                            @endphp
                            @foreach($descendingData as $data)
                                @php
                                    $isCurrent = $data->month === $currentMonthStr;
                                    $monthName = \Carbon\Carbon::createFromFormat('Y-m', $data->month)->translatedFormat('F');
                                    $percentage = ($data->total / $maxTotal) * 100;
                                @endphp
                                <div class="flex items-center justify-between text-sm">
                                    <div class="w-1/3 lg:w-[40%] text-slate-700 font-medium truncate pr-2">
                                        {{ $monthName }} @if($isCurrent)<span class="text-slate-400 font-normal">(sedang berlangsung)</span>@endif
                                    </div>
                                    <div class="flex-1 flex justify-end items-center pr-4">
                                        @if($data->total > 0)
                                            <div class="h-2.5 rounded-full bg-emerald-400" style="width: {{ $percentage }}%; min-width: 4px;"></div>
                                        @endif
                                    </div>
                                    <div class="w-1/4 lg:w-[20%] text-right text-slate-800 font-bold whitespace-nowrap">
                                        Rp{{ number_format($data->total, 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="mt-8">
                        <button class="bg-slate-100 text-slate-700 px-5 py-2 rounded-full text-sm font-medium hover:bg-slate-200 transition border border-slate-200">Lihat lainnya</button>
                    </div>
                </div>

                <!-- Bagian Produk Terpopuler -->
                <div class="w-full lg:w-1/3 bg-white border border-slate-100 rounded-xl p-5 shadow-sm sticky top-6">
                    <h3 class="font-bold text-slate-800 mb-4 text-sm flex items-center gap-2 justify-center">
                        <i data-lucide="trending-up" class="w-4 h-4 text-blue-600"></i>
                        Produk Terpopuler
                    </h3>
                    <div class="space-y-3 pb-2">
                        @forelse($popularProducts as $index => $product)
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-full bg-slate-100 text-slate-500 text-xs font-bold flex items-center justify-center shrink-0">{{ $index + 1 }}</span>
                                    <span class="text-sm font-medium text-slate-700">{{ $product->menu_name }}</span>
                                </div>
                                <span class="text-sm font-bold text-blue-600 whitespace-nowrap">{{ $product->total_qty }} porsi</span>
                            </div>
                        @empty
                            <div class="text-center text-sm text-slate-500 py-4">Belum ada data penjualan</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart').getContext('2d');
        const chartDates = {!! $chartDates !!};
        const chartTotals = {!! $chartTotals !!};

        let gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.5)'); // blue-500
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0.05)'); // near transparent

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartDates,
                datasets: [{
                    label: 'Total Penjualan',
                    data: chartTotals,
                    backgroundColor: gradient,
                    borderColor: '#3b82f6', // blue-500
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4, // creates the smooth wave
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#3b82f6',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) { label += ': '; }
                                if (context.parsed.y !== null) {
                                    label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9', drawBorder: false },
                        ticks: {
                            callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); },
                            color: '#64748b' // text-slate-500
                        },
                        border: { display: false }
                    },
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: { color: '#64748b' },
                        border: { display: false }
                    }
                },
                interaction: {
                    mode: 'nearest',
                    axis: 'x',
                    intersect: false
                }
            }
        });


    });
</script>
@endsection
