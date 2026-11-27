<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>History Reservasi — Seratus Padel</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('client/assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('client/assets/css/responsive.css') }}">
    <style>
        body { background: #fff; }
        .page-header { padding: 2rem 20px; }
        .page-header h2 { color: #272727; margin: 0 0 .5rem; }
        .page-header p { color: #5b6360; margin: 0; }
        .history-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; padding: 0 20px 3rem; }
        .history-card {
            border: 1px solid #eef0f3; border-radius: 12px; padding: 1.25rem;
            background: #fff; display: flex; flex-direction: column; gap: .75rem;
        }
        .invoice-code { font-family: 'JetBrains Mono', monospace; font-weight: 700; color: #1D442E; font-size: 1.1rem; }
        .invoice-total { font-weight: 700; color: #272727; font-size: 1.1rem; }
        .badge { display: inline-block; padding: .25rem .6rem; border-radius: 99px; font-size: .75rem; font-weight: 600; text-transform: uppercase; }
        .badge-pending { background: #FFF4D6; color: #8a5a00; }
        .badge-approved { background: #EAF3ED; color: #1D442E; }
        .badge-cancelled { background: #F2F2F2; color: #8C8C8C; }
        .item-row { display: flex; justify-content: space-between; font-size: .875rem; color: #3e4954; border-bottom: 1px solid #f0f0f0; padding: .35rem 0; }
        .item-row:last-child { border-bottom: none; }
        .btn-invoice { display: inline-flex; align-items: center; gap: .5rem; background: #1D442E; color: #fff; text-decoration: none; border-radius: 8px; padding: .6rem 1rem; font-size: .9rem; font-weight: 600; margin-top: auto; }
        .btn-invoice:hover { background: #163523; }
        .empty { text-align: center; padding: 3rem; color: #8C8C8C; }
        .empty i { font-size: 3rem; margin-bottom: 1rem; color: #C6EF2E; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('client/assets/images/seratus-logo-wide.png') }}" alt="Seratus Padel" style="max-height:44px">
            </a>
            <a href="/" class="btn btn-accent" style="margin-left:1rem">
                <span class="btn-title">Kembali ke Beranda</span>
                <span class="icon-circle"><i class="fa-solid fa-arrow-right"></i></span>
            </a>
        </div>
    </nav>

    <div class="page-header">
        <h2>History Reservasi</h2>
        <p>Riwayat pemesanan lapangan dan fasilitas Anda.</p>
    </div>

    <div class="history-grid">
        @if ($transactions->isEmpty())
            <div class="empty">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <p>Belum ada reservasi.</p>
            </div>
        @else
            @foreach ($transactions as $tx)
                <div class="history-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <span class="invoice-code">{{ $tx->invoice_code }}</span>
                        <span class="badge badge-{{ $tx->status }}">{{ ucfirst($tx->status) }}</span>
                    </div>
                    <div class="item-row"><span>Tanggal</span><span>{{ \Carbon\Carbon::parse($tx->created_at)->locale('id')->translatedFormat('d F Y') }}</span></div>
                    <div class="item-row"><span>Total</span><span class="invoice-total">Rp {{ number_format($tx->total_amount, 0, ',', '.') }}</span></div>
                    <div class="item-row"><span>Status Pembayaran</span><span>Belum dibayar (bayar di kasir)</span></div>
                    <div class="mt-2">
                        <strong>Detail Item:</strong>
                        <ul class="list-unstyled" style="padding-left:0; font-size:.85rem;">
                            @foreach ($tx->items as $item)
                                <li>{{ $item->item_name }} × {{ $item->qty }} — Rp {{ number_format($item->subtotal, 0, ',', '.') }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <a href="{{ route('guest.invoice', $tx->invoice_code) }}" class="btn-invoice">
                        <i class="fa-solid fa-file-invoice"></i> Lihat Invoice
                    </a>
                </div>
            @endforeach
        @endif
    </div>
</body>
</html>
