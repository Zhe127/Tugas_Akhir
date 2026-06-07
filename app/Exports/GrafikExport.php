<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class GrafikExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    protected $orders;
    protected $tanggalAwal;
    protected $tanggalAkhir;

    public function __construct($orders, $tanggalAwal, $tanggalAkhir)
    {
        $this->orders = $orders;
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
    }

    public function collection()
    {
        return $this->orders;
    }

    public function headings(): array
    {
        $periode = 'Semua Waktu';
        if ($this->tanggalAwal && $this->tanggalAkhir) {
            $periode = $this->tanggalAwal . ' s/d ' . $this->tanggalAkhir;
        }

        return [
            ['LAPORAN PENJUALAN ANGKRINGAN SK'],
            ['Periode: ' . $periode],
            [],
            ['ID Pesanan', 'Tanggal', 'Pelanggan', 'Meja', 'Menu yang Dipesan', 'Total Harga', 'Status', 'Metode Bayar']
        ];
    }

    public function map($order): array
    {
        $itemStrings = [];
        foreach ($order->items as $item) {
            $itemStrings[] = $item->quantity . 'x ' . $item->menu_name;
        }
        $detailMenu = implode(', ', $itemStrings);

        return [
            '#ORD-' . str_pad($order->id, 3, '0', STR_PAD_LEFT),
            \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i'),
            $order->customer_name,
            $order->table_number,
            $detailMenu,
            'Rp ' . number_format($order->total_price, 0, ',', '.'),
            $order->status,
            ucfirst($order->payment_method ?? '-')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Merge cells for title
        $sheet->mergeCells('A1:H1');
        $sheet->mergeCells('A2:H2');
        
        // Center alignment for title
        $sheet->getStyle('A1:H2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            2 => ['font' => ['italic' => true, 'color' => ['argb' => 'FF555555']]],
            4 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']], 
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF3B82F6']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
            ],
        ];
    }

    public function title(): string
    {
        return 'Data Penjualan';
    }
}
