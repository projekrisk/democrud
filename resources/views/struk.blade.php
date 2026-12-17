<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk {{ $transaction->invoice_number }} - KasirKu POS</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #111;
            background: #f3f4f6;
            margin: 0;
            padding: 20px;
        }
        .receipt {
            width: 80mm;
            max-width: 100%;
            margin: 0 auto;
            background: #fff;
            padding: 14px;
            border: 1px dashed #d1d5db;
        }
        .center {
            text-align: center;
        }
        .bold {
            font-weight: bold;
        }
        .divider {
            border-top: 1px dashed #555;
            margin: 8px 0;
        }
        .row {
            display: flex;
            justify-content: space-between;
            margin: 3px 0;
        }
        .item-name {
            font-weight: bold;
            margin-top: 5px;
        }
        .actions {
            width: 80mm;
            max-width: 100%;
            margin: 12px auto 0;
            display: flex;
            gap: 8px;
        }
        .btn {
            flex: 1;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-family: sans-serif;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
        }
        .btn-print {
            background: #10b981;
            color: #fff;
        }
        .btn-back {
            background: #e5e7eb;
            color: #111;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .receipt {
                border: none;
                width: 100%;
                padding: 0;
            }
            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="center bold" style="font-size: 15px;">KASIRKU POS</div>
        <div class="center">Jl. Merdeka No. 123, Indonesia</div>
        <div class="center">Telp: 0812-3456-7890</div>

        <div class="divider"></div>

        <div class="row">
            <span>No. Inv</span>
            <span class="bold">{{ $transaction->invoice_number }}</span>
        </div>
        <div class="row">
            <span>Tanggal</span>
            <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="row">
            <span>Kasir</span>
            <span>{{ $transaction->user?->name ?? '-' }}</span>
        </div>
        <div class="row">
            <span>Pelanggan</span>
            <span>{{ $transaction->customer?->name ?? 'Pelanggan Umum' }}</span>
        </div>

        <div class="divider"></div>

        @foreach ($transaction->items as $item)
            <div class="item-name">{{ $item->product_name }}</div>
            <div class="row">
                <span>{{ $item->quantity }} x {{ \App\Support\Rupiah::format($item->unit_price) }}</span>
                <span>{{ \App\Support\Rupiah::format($item->subtotal) }}</span>
            </div>
        @endforeach

        <div class="divider"></div>

        <div class="row">
            <span>Subtotal</span>
            <span>{{ \App\Support\Rupiah::format($transaction->subtotal) }}</span>
        </div>
        @if ($transaction->discount > 0)
            <div class="row">
                <span>Diskon</span>
                <span>-{{ \App\Support\Rupiah::format($transaction->discount) }}</span>
            </div>
        @endif
        @if ($transaction->tax > 0)
            <div class="row">
                <span>PPN (11%)</span>
                <span>{{ \App\Support\Rupiah::format($transaction->tax) }}</span>
            </div>
        @endif
        <div class="row bold" style="font-size: 14px; margin-top: 4px;">
            <span>TOTAL</span>
            <span>{{ \App\Support\Rupiah::format($transaction->total) }}</span>
        </div>
        <div class="row">
            <span>Bayar ({{ \App\Models\Transaction::PAYMENT_METHODS[$transaction->payment_method] ?? $transaction->payment_method }})</span>
            <span>{{ \App\Support\Rupiah::format($transaction->paid_amount) }}</span>
        </div>
        <div class="row">
            <span>Kembali</span>
            <span>{{ \App\Support\Rupiah::format($transaction->change_amount) }}</span>
        </div>

        @if ($transaction->status === 'batal')
            <div class="divider"></div>
            <div class="center bold" style="color: #dc2626;">*** TRANSAKSI DIBATALKAN ***</div>
        @endif

        <div class="divider"></div>
        <div class="center">Terima kasih atas kunjungan Anda!</div>
        <div class="center">Barang yang sudah dibeli tidak dapat ditukar.</div>
    </div>

    <div class="actions">
        <button type="button" onclick="window.print()" class="btn btn-print">Cetak Struk</button>
        <a href="{{ url('/admin/kasir-pos') }}" class="btn btn-back">Kembali ke Kasir</a>
    </div>
</body>
</html>
