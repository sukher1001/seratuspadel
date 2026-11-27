<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Invoice {{ $transaction->invoice_code }} — Seratus Padel</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('client/assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('client/assets/css/responsive.css') }}">
    <style>
        body { background: #fff; }

        /* Hero invoice memakai gambar lapangan yang sama dengan halaman home */
        .section-banner-inner.banner-inner-booking {
            background-image: url("{{ asset('client/assets/images/seratus-court.jpg') }}");
        }

        /* Kartu invoice mengikuti card-booking-form dari booking.html */
        .inv-card.card-booking-form { width: 100%; }
        .inv-meta { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1.5rem; }
        .inv-label {
            color: var(--accent-color-2); font-size: .75rem; text-transform: uppercase;
            font-weight: 600; letter-spacing: .05em;
        }
        .inv-value { color: #fff; font-weight: 700; }
        .inv-code {
            font-family: 'JetBrains Mono', monospace; font-size: 1.6rem;
            color: var(--accent-color-2); font-weight: 700; margin-top: .25rem;
        }
        .inv-status {
            display: inline-block; padding: .3rem .75rem; border-radius: 99px;
            font-size: .75rem; font-weight: 600; text-transform: uppercase; margin-top: .3rem;
        }
        .inv-table { width: 100%; border-collapse: collapse; }
        .inv-table th {
            color: var(--accent-color-2); font-size: .75rem; text-transform: uppercase;
            text-align: left; padding: .75rem .25rem; border-bottom: 1px solid rgba(255,255,255,.2);
        }
        .inv-table td {
            color: #fff; padding: .85rem .25rem; font-size: .9rem;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }
        .inv-table th:last-child, .inv-table td:last-child { text-align: right; }
        .inv-total {
            display: flex; justify-content: space-between; color: #fff;
            font-size: 1.15rem; font-weight: 700; padding-top: 1rem; margin-top: .5rem;
        }
        .inv-total span:last-child { color: var(--accent-color-2); }
        .inv-side { padding: 2rem; background: #f7f8f4; border-radius: 20px; }
        .inv-side p, .inv-side li { color: #3e4954; font-size: .9375rem; }
        .inv-side ul { list-style: none; padding: 0; margin: 0; }
        .inv-side li { display: flex; gap: .625rem; align-items: flex-start; margin-bottom: .75rem; }
        .inv-side li i { color: #1D442E; margin-top: .15rem; }
        .inv-note { color: #fff; opacity: .85; font-size: .9rem; }
    </style>
</head>
<body>

    @include('components.guest-navbar', [
        'bookingUrl' => '/#booking',
        'historyUrl' => '/#history',
        'kontakUrl' => '/#kontak',
        'ctaUrl' => '/#booking',
    ])

    <main>
        <!-- Banner Inner Section (template Adelux) -->
        <div class="section-wrapper pb-0">
            <div class="section-banner-inner banner-inner-booking">
                <div class="hero-container">
                    <div class="d-flex flex-column gspace-2 text-center justify-content-center">
                        <h1 class="secondary-accent">Invoice Pemesanan</h1>
                        <nav class="breadcrumb">
                            <a href="/" class="breadcrumb-item">Home</a>
                            <span class="breadcrumb-icon">/</span>
                            <span class="breadcrumb-item recent">Invoice</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Invoice Section -->
        <div class="section">
            <div class="hero-container">
                <div class="booking-form-wrapper">
                    <div class="card card-booking-form inv-card">
                        <div class="sub-heading">
                            <i class="fa-solid fa-circle accent-color-2"></i>
                            <span class="sub-heading-title">Detail Pesanan</span>
                        </div>
                        <h3 class="secondary-accent">Terima kasih, {{ $transaction->customer->name ?? 'Pelanggan' }}</h3>
                        <p class="accent-color-8">Tunjukkan kode pemesanan ini kepada kasir untuk konfirmasi reservasi.</p>
                        <div class="underline-primary-accent"></div>

                        <div class="inv-meta">
                            <div>
                                <span class="inv-label">Kode Pemesanan</span>
                                <div class="inv-code">{{ $transaction->invoice_code }}</div>
                            </div>
                            <div>
                                <span class="inv-label">Tanggal Pesan</span>
                                <div class="inv-value">{{ \Carbon\Carbon::parse($transaction->created_at)->locale('id')->translatedFormat('d F Y') }}</div>
                            </div>
                            <div>
                                <span class="inv-label">Status</span>
                                <div>
                                    @php
                                        $statusColor = [
                                            'pending' => ['background' => '#fff4d6', 'color' => '#8a5a00'],
                                            'approved' => ['background' => '#d9f2e3', 'color' => '#1D442E'],
                                            'cancelled' => ['background' => '#e9ecef', 'color' => '#495057'],
                                        ];
                                        $warna = $statusColor[$transaction->status] ?? $statusColor['pending'];
                                    @endphp
                                    <span class="inv-status" style="background:{{ $warna['background'] }}; color:{{ $warna['color'] }};">
                                        {{ ucfirst($transaction->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <table class="inv-table">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th style="text-align:center;">Qty</th>
                                    <th style="text-align:right;">Harga</th>
                                    <th style="text-align:right;">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaction->items as $item)
                                    <tr>
                                        <td>{{ $item->item_name }}</td>
                                        <td style="text-align:center;">{{ $item->qty }}</td>
                                        <td style="text-align:right;">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                        <td style="text-align:right;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="inv-total">
                            <span>Total</span>
                            <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
                        </div>

                        <p class="inv-note mt-3 mb-0">Simpan kode pemesanan ini dan tunjukkan kepada kasir saat datang ke lapangan.</p>

                        <div class="d-flex flex-row align-items-center gap-3 mt-4">
                            <a href="/#history" class="btn btn-secondary">
                                <span class="btn-title">Kembali ke History</span>
                            </a>
                            <a href="{{ route('guest.invoice.pdf', $transaction->invoice_code) }}" class="btn btn-accent" target="_blank" rel="noopener">
                                <span class="btn-title">Cetak PDF</span>
                                <span class="icon-circle"><i class="fa-solid fa-file-pdf"></i></span>
                            </a>
                            @if ($transaction->status === 'pending')
                                <a href="#" class="btn btn-secondary" id="inv-cancel-btn" style="margin-left:auto;"
                                   data-url="{{ route('guest.invoice.cancel', $transaction->invoice_code) }}"
                                   data-code="{{ $transaction->invoice_code }}">
                                    <span class="btn-title">Batalkan Pesanan</span>
                                </a>
                            @endif
                        </div>
                        <div id="inv-cancel-error" class="mt-2" style="color:#ffb4b4; font-size:.875rem;"></div>
                    </div>

                    <div class="booking-form-detail inv-side">
                        <h4 class="secondary-accent">Jadwal Main</h4>
                        <div class="underline-primary-accent"></div>
                        <ul>
                            @forelse ($transaction->items->where('item_type', 'court') as $courtItem)
                                @php $parts = explode('|', $courtItem->notes ?? ''); @endphp
                                @if (count($parts) === 3)
                                    <li>
                                        <i class="fa-solid fa-calendar-days"></i>
                                        <span>
                                            <strong>{{ \Carbon\Carbon::parse($parts[0])->locale('id')->translatedFormat('d F Y') }}</strong><br>
                                            {{ $parts[1] }} – {{ $parts[2] }}
                                        </span>
                                    </li>
                                @endif
                            @empty
                                <li><i class="fa-solid fa-circle-info"></i><span>Tidak ada jadwal lapangan.</span></li>
                            @endforelse
                        </ul>
                        <p class="mt-3 mb-0">Simpan kode <strong>{{ $transaction->invoice_code }}</strong> untuk melihat pesanan ini kembali lewat menu History Pemesanan.</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="section pb-0 bg-accent-color">
            <div class="hero-container">
                <div class="sp-footer">
                    <img src="{{ asset('client/assets/images/seratus-logo-wide.png') }}" alt="Seratus Padel" class="img-fluid">
                    <p class="secondary-accent mb-0">Copyright © Seratus Padel 2026</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('client/assets/js/vendor/jquery.min.js') }}"></script>
    <script src="{{ asset('client/assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script>
        (function () {
            var btn = document.getElementById('inv-cancel-btn');
            if (!btn) return;
            var err = document.getElementById('inv-cancel-error');

            btn.addEventListener('click', function (e) {
                e.preventDefault();
                if (!window.confirm('Batalkan pesanan ini? Data pesanan akan dihapus.')) return;

                btn.style.pointerEvents = 'none';
                fetch(btn.dataset.url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                })
                .then(function (r) { return r.json().then(function (json) { return { ok: r.ok, json: json }; }); })
                .then(function (res) {
                    if (!res.ok) {
                        if (err) err.textContent = res.json.message || 'Pembatalan gagal.';
                        btn.style.pointerEvents = '';
                        return;
                    }
                    // Hapus kode dari history browser
                    try {
                        var history = JSON.parse(localStorage.getItem('sp_history') || '[]');
                        history = history.filter(function (code) { return code !== btn.dataset.code; });
                        localStorage.setItem('sp_history', JSON.stringify(history));
                    } catch (e) {}
                    window.location.href = '/#history';
                })
                .catch(function () {
                    if (err) err.textContent = 'Pembatalan gagal. Silakan coba lagi.';
                    btn.style.pointerEvents = '';
                });
            });
        })();
    </script>
</body>
</html>
