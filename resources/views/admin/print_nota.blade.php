<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Pesanan #{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            color: #000;
            background: #fff;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        .receipt {
            width: 300px;
            border: 1px dashed #ccc;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px dashed #000;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 1.2rem;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 0.8rem;
        }
        .info {
            font-size: 0.9rem;
            margin-bottom: 20px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }
        .info div {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        .items {
            font-size: 0.9rem;
            margin-bottom: 15px;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
        }
        .item {
            margin-bottom: 8px;
        }
        .item-name {
            font-weight: bold;
        }
        .item-details {
            display: flex;
            justify-content: space-between;
        }
        .total {
            font-size: 1rem;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .footer {
            text-align: center;
            font-size: 0.8rem;
            border-top: 2px dashed #000;
            padding-top: 10px;
        }
        @media print {
            body { padding: 0; }
            .receipt { border: none; width: 100%; max-width: 300px; margin: 0 auto; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt">
        <div class="header">
            <h1>Angkringan SK</h1>
            <p>Struk Pembayaran / Pesanan</p>
        </div>

        <div class="info">
            <div>
                <span>ID Nota:</span>
                <span>#ORD-{{ str_pad($order->id, 3, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div>
                <span>Tanggal:</span>
                <span>{{ $order->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <div>
                <span>Pelanggan:</span>
                <span>{{ $order->customer_name }}</span>
            </div>
            <div>
                <span>Meja / Tipe:</span>
                <span>{{ $order->table_number }}</span>
            </div>
        </div>

        <div class="items">
            @foreach($order->items as $item)
            <div class="item">
                <div class="item-name">{{ $item->menu_name }}</div>
                <div class="item-details">
                    <span>{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                    <span>Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="total">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>

        <div class="footer">
            <p>Terima Kasih Atas Kunjungan Anda!</p>
            <p>~ Harap simpan struk ini ~</p>
        </div>
    </div>
</body>
</html>
