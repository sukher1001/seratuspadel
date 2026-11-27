@extends('layouts.default')

@section('content')
    <style>
        .trx-badge {
            display: inline-block;
            border-radius: 99px;
            padding: .2rem .55rem;
            font-size: .75rem;
            font-weight: 600;
            background: #fff7e6;
            color: #874d00;
            white-space: nowrap;
        }
        .trx-badge.approved { background: #EAF3ED; color: #1D442E; }
        .trx-badge.cancelled { background: #f2f3f5; color: #828690; }
        .trx-mini-btn {
            border: 1px solid #e0e0e0; background: #fff; border-radius: 4px;
            font-size: .75rem; padding: .25rem .625rem; color: #3e4954;
            cursor: pointer; margin-right: .25rem;
        }
        .trx-mini-btn:hover { border-color: #1D442E; color: #1D442E; }
        .trx-mini-btn.danger { color: #8a3535; border-color: #e6c4c4; }
        .trx-mini-btn:disabled { opacity: .5; cursor: default; }
        .trx-pager {
            display: flex; align-items: center; justify-content: space-between;
            gap: .5rem; font-size: .8125rem; color: #828690; margin-top: .75rem;
        }
        .trx-pager button {
            border: 1px solid #e0e0e0; background: #fff; border-radius: 4px;
            font-size: .75rem; padding: .25rem .625rem; color: #3e4954; cursor: pointer;
        }
        .trx-pager button:disabled { opacity: .5; cursor: default; }
        .trx-summary { font-size: .8125rem; color: #828690; margin-bottom: .5rem; }
        .trx-modal-overlay {
            position: fixed; inset: 0; background: rgba(0, 0, 0, .5);
            display: flex; align-items: center; justify-content: center;
            z-index: 10000; padding: 1rem;
        }
        .trx-modal-overlay[hidden] { display: none; }
        .trx-modal {
            background: #fff; border-radius: 8px; width: 100%; max-width: 64rem;
            max-height: 90vh; overflow-y: auto; padding: 1.25rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .2);
        }
        .trx-modal-head {
            display: flex; align-items: center; gap: .75rem;
            margin-bottom: .75rem; border-bottom: 1px solid #eef0f3; padding-bottom: .5rem;
        }
        .trx-modal-head h5 { margin: 0; font-weight: 600; }
        .trx-modal-head .trx-badge { margin-left: auto; }
        .trx-modal-close {
            border: 0; background: none; font-size: 1.5rem; line-height: 1;
            color: #828690; cursor: pointer;
        }
        .trx-detail-grid {
            display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .75rem 1rem; margin-bottom: .75rem;
        }
        .trx-field label { font-size: .75rem; color: #828690; margin-bottom: .2rem; display: block; }
        .trx-field-value { font-weight: 600; color: #3e4954; }
        .trx-total { font-size: 1.25rem; font-weight: 700; color: #1D442E; }
        .trx-section { margin-top: .75rem; }
        .trx-section h6 { font-size: .875rem; font-weight: 700; color: #1D442E; margin-bottom: .5rem; }
        .trx-section table { font-size: .8125rem; margin-bottom: 0; }
        .trx-detail-actions {
            display: flex; flex-wrap: wrap; gap: .5rem; justify-content: flex-end;
            margin-top: 1rem; padding-top: .75rem; border-top: 1px solid #eef0f3;
        }
        .trx-form-error {
            background: #EAF3ED; border: 1px solid #B9D6C4; color: #1D442E;
            border-radius: 6px; padding: .5rem .75rem; font-size: .8125rem; margin-top: .75rem;
        }
        .trx-form-error[hidden] { display: none; }
        .trx-toast {
            position: fixed; bottom: 1.5rem; left: 50%; transform: translateX(-50%);
            background: #3e4954; color: #fff; border-radius: 6px;
            padding: .625rem 1.25rem; font-size: .875rem; z-index: 10001;
            box-shadow: 0 6px 24px rgba(0, 0, 0, .2);
        }
        .trx-toast[hidden] { display: none; }
        @media (max-width: 640px) {
            .trx-detail-grid { grid-template-columns: 1fr; }
            .trx-detail-actions { justify-content: stretch; }
            .trx-detail-actions button { flex: 1 1 auto; }
        }
    </style>

    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Riwayat Transaksi</h4>
                    <p class="mb-0">Laporan transaksi: filter tanggal, cari invoice, cetak PDF, dan kelola status.</p>
                </div>
            </div>
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Laporan</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Riwayat Transaksi</a></li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row g-2 align-items-end mb-3">
                            <div class="col-md-4">
                                <label class="form-label" for="trx-search">Cari invoice / customer</label>
                                <input type="search" id="trx-search" class="form-control" placeholder="INV-... / nama / kode / no. HP">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label" for="trx-from">Dari tanggal</label>
                                <input type="date" id="trx-from" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label" for="trx-to">Sampai tanggal</label>
                                <input type="date" id="trx-to" class="form-control">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label" for="trx-status">Status</label>
                                <select id="trx-status" class="form-control">
                                    <option value="">Semua</option>
                                    <option value="pending">Pending</option>
                                    <option value="approved">Disetujui</option>
                                    <option value="cancelled">Dibatalkan</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex gap-2">
                                <button type="button" class="btn btn-light" id="trx-reset">Reset</button>
                                <button type="button" class="btn btn-primary" id="trx-pdf">Cetak PDF</button>
                            </div>
                        </div>

                        <div class="trx-summary" id="trx-summary">Memuat...</div>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 3rem;">No</th>
                                        <th>Invoice</th>
                                        <th>Tanggal</th>
                                        <th>Customer</th>
                                        <th>Status</th>
                                        <th>Item</th>
                                        <th>Total</th>
                                        <th style="width: 1%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="trx-tbody">
                                    <tr><td colspan="8" class="text-muted">Memuat...</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="trx-pager">
                            <button type="button" id="trx-prev">&lsaquo; Sebelumnya</button>
                            <span id="trx-page">-</span>
                            <button type="button" id="trx-next">Berikutnya &rsaquo;</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal detail transaksi lengkap --}}
    <div class="trx-modal-overlay" id="trx-detail-modal" hidden>
        <div class="trx-modal">
            <div class="trx-modal-head">
                <h5>Detail Transaksi <span id="trx-detail-head-code"></span></h5>
                <span class="trx-badge" id="trx-detail-status">Pending</span>
                <button type="button" class="trx-modal-close" id="trx-detail-close" aria-label="Tutup">&times;</button>
            </div>

            <div class="trx-detail-grid">
                <div class="trx-field">
                    <label>Invoice / Transaksi</label>
                    <div class="trx-field-value" id="trx-detail-invoice"></div>
                </div>
                <div class="trx-field">
                    <label>Tanggal Pesan</label>
                    <div class="trx-field-value" id="trx-detail-date"></div>
                </div>
                <div class="trx-field">
                    <label>Customer</label>
                    <div class="trx-field-value" id="trx-detail-customer"></div>
                </div>
                <div class="trx-field">
                    <label>Total Transaksi</label>
                    <div class="trx-total" id="trx-detail-total"></div>
                </div>
            </div>

            <div class="trx-section">
                <h6>Item yang Dipesan</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Jenis</th>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
                                <th>Keterangan / Jadwal</th>
                            </tr>
                        </thead>
                        <tbody id="trx-detail-items"></tbody>
                    </table>
                </div>
            </div>

            <div class="trx-section">
                <h6>Jadwal Booking</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Lapangan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="trx-detail-bookings"></tbody>
                    </table>
                </div>
            </div>

            <div class="trx-section" id="trx-detail-notes-wrap" hidden>
                <h6>Catatan</h6>
                <p class="mb-0" id="trx-detail-notes"></p>
            </div>

            <div class="trx-form-error" id="trx-detail-error" hidden></div>
            <div class="trx-detail-actions">
                <button type="button" class="btn btn-light" id="trx-detail-tutup">Tutup</button>
                <button type="button" class="btn btn-light" id="trx-detail-pdf">Print PDF</button>
                <button type="button" class="btn btn-light" id="trx-detail-cancel">Batalkan</button>
                <button type="button" class="btn btn-primary" id="trx-detail-complete">Selesaikan</button>
            </div>
        </div>
    </div>

    <div class="trx-toast" id="trx-toast" hidden></div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tbody = document.getElementById('trx-tbody');
            var summary = document.getElementById('trx-summary');
            var pageLabel = document.getElementById('trx-page');
            var prevBtn = document.getElementById('trx-prev');
            var nextBtn = document.getElementById('trx-next');
            var searchInput = document.getElementById('trx-search');
            var fromInput = document.getElementById('trx-from');
            var toInput = document.getElementById('trx-to');
            var statusInput = document.getElementById('trx-status');
            var resetBtn = document.getElementById('trx-reset');
            var pdfBtn = document.getElementById('trx-pdf');
            var toast = document.getElementById('trx-toast');

            var detailModal = document.getElementById('trx-detail-modal');
            var detailId = null;
            var detailInvoice = null;
            var detailHeadCode = document.getElementById('trx-detail-head-code');
            var detailStatus = document.getElementById('trx-detail-status');
            var detailInvoiceEl = document.getElementById('trx-detail-invoice');
            var detailDate = document.getElementById('trx-detail-date');
            var detailCustomer = document.getElementById('trx-detail-customer');
            var detailTotal = document.getElementById('trx-detail-total');
            var detailItems = document.getElementById('trx-detail-items');
            var detailBookings = document.getElementById('trx-detail-bookings');
            var detailNotesWrap = document.getElementById('trx-detail-notes-wrap');
            var detailNotes = document.getElementById('trx-detail-notes');
            var detailError = document.getElementById('trx-detail-error');
            var completeBtn = document.getElementById('trx-detail-complete');
            var cancelBtn = document.getElementById('trx-detail-cancel');

            var csrf = document.querySelector('meta[name="csrf-token"]').content;
            var dataUrl = '{{ route("transactions.data") }}';
            var showUrl = '{{ url("/transactions") }}';
            var statusUrlBase = '{{ url("/transactions") }}';
            var reportUrl = '{{ route("transactions.pdf") }}';
            var invoiceUrlBase = '{{ url("/invoice") }}';

            var state = { page: 1, lastPage: 1, searchTimer: null };

            function esc(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
            }

            function filterQuery() {
                var p = new URLSearchParams();
                var q = searchInput.value.trim();
                if (q) p.set('q', q);
                if (fromInput.value) p.set('from', fromInput.value);
                if (toInput.value) p.set('to', toInput.value);
                if (statusInput.value) p.set('status', statusInput.value);
                return p.toString();
            }

            function badge(status, label) {
                return '<span class="trx-badge ' + esc(status) + '">' + esc(label) + '</span>';
            }

            function showToast(message) {
                toast.textContent = message;
                toast.hidden = false;
                clearTimeout(showToast.timer);
                showToast.timer = setTimeout(function () { toast.hidden = true; }, 2500);
            }

            function loadData(page) {
                state.page = page || 1;
                var query = filterQuery();
                if (query) query += '&';
                query += 'page=' + state.page;

                tbody.innerHTML = '<tr><td colspan="8" class="text-muted">Memuat...</td></tr>';

                fetch(dataUrl + '?' + query, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (json) {
                        var rows = json.transactions || [];
                        state.lastPage = json.last_page || 1;
                        summary.textContent = 'Total ' + (json.total || 0) + ' transaksi.';
                        pageLabel.textContent = 'Halaman ' + (json.current_page || 1) + ' / ' + state.lastPage;
                        prevBtn.disabled = (json.current_page || 1) <= 1;
                        nextBtn.disabled = (json.current_page || 1) >= state.lastPage;

                        if (!rows.length) {
                            tbody.innerHTML = '<tr><td colspan="8" class="text-muted">Tidak ada transaksi sesuai filter.</td></tr>';
                            return;
                        }

                        tbody.innerHTML = rows.map(function (t, i) {
                            var no = ((json.current_page || 1) - 1) * 10 + i + 1;
                            var disabledComplete = t.status === 'approved' ? ' disabled' : '';
                            var disabledCancel = t.status === 'cancelled' ? ' disabled' : '';
                            return '<tr>'
                                + '<td>' + no + '</td>'
                                + '<td><strong>' + esc(t.invoice_code) + '</strong></td>'
                                + '<td>' + esc(t.created_at) + '</td>'
                                + '<td>' + esc(t.customer_name) + '<br><small class="text-muted">' + esc(t.customer_code) + '</small></td>'
                                + '<td>' + badge(t.status, t.status_label) + '</td>'
                                + '<td>' + t.items_count + ' item / ' + t.bookings_count + ' booking</td>'
                                + '<td>' + esc(t.total_amount) + '</td>'
                                + '<td>'
                                + '<button type="button" class="trx-mini-btn" data-id="' + t.id + '" data-act="detail">Detail</button>'
                                + '<button type="button" class="trx-mini-btn" data-id="' + t.id + '" data-act="pdf" data-code="' + esc(t.invoice_code) + '">PDF</button>'
                                + '<button type="button" class="trx-mini-btn" data-id="' + t.id + '" data-act="complete"' + disabledComplete + '>Selesaikan</button>'
                                + '<button type="button" class="trx-mini-btn danger" data-id="' + t.id + '" data-act="cancel"' + disabledCancel + '>Batalkan</button>'
                                + '</td>'
                                + '</tr>';
                        }).join('');
                    })
                    .catch(function () {
                        tbody.innerHTML = '<tr><td colspan="8" class="text-muted">Gagal memuat data.</td></tr>';
                    });
            }

            function renderDetail(t) {
                detailId = t.id;
                detailInvoice = t.invoice_code;
                detailHeadCode.textContent = t.invoice_code;
                detailStatus.textContent = t.status_label;
                detailStatus.className = 'trx-badge ' + t.status;

                detailInvoiceEl.innerHTML = '<a href="' + esc(invoiceUrlBase + '/' + t.invoice_code) + '" target="_blank" rel="noopener">'
                    + esc(t.invoice_code) + '</a>';
                detailDate.textContent = t.created_at;
                detailCustomer.textContent = t.customer.name + ' (' + t.customer.code + ') / ' + t.customer.phone;
                detailTotal.textContent = t.total_amount;
                detailError.hidden = true;

                detailItems.innerHTML = t.items.length
                    ? t.items.map(function (item) {
                        return '<tr>'
                            + '<td>' + esc(item.type_label) + '</td>'
                            + '<td><strong>' + esc(item.name) + '</strong></td>'
                            + '<td>' + item.qty + '</td>'
                            + '<td>' + esc(item.unit_price) + '</td>'
                            + '<td>' + esc(item.subtotal) + '</td>'
                            + '<td>' + esc(item.schedule || '-') + '</td>'
                            + '</tr>';
                    }).join('')
                    : '<tr><td colspan="6" class="text-muted">Tidak ada item.</td></tr>';

                detailBookings.innerHTML = t.bookings.length
                    ? t.bookings.map(function (b) {
                        return '<tr>'
                            + '<td>' + esc(b.date) + '</td>'
                            + '<td><strong>' + esc(b.time) + '</strong></td>'
                            + '<td>' + esc(b.court) + '</td>'
                            + '<td>' + badge(t.status, b.status_label) + '</td>'
                            + '</tr>';
                    }).join('')
                    : '<tr><td colspan="4" class="text-muted">Tidak ada booking terkait.</td></tr>';

                if (t.notes && t.notes !== '-') {
                    detailNotesWrap.hidden = false;
                    detailNotes.textContent = t.notes;
                } else {
                    detailNotesWrap.hidden = true;
                    detailNotes.textContent = '';
                }

                completeBtn.disabled = t.status === 'approved';
                cancelBtn.disabled = t.status === 'cancelled';
                detailModal.hidden = false;
            }

            function openDetail(id) {
                fetch(showUrl + '/' + id, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (json) { renderDetail(json.transaction); })
                    .catch(function () { showToast('Gagal memuat detail transaksi.'); });
            }

            function closeDetail() {
                detailModal.hidden = true;
                detailId = null;
                detailInvoice = null;
            }

            function changeStatus(status) {
                if (!detailId) return;
                var btn = status === 'approved' ? completeBtn : cancelBtn;
                btn.disabled = true;
                btn.textContent = 'Memproses...';

                fetch(statusUrlBase + '/' + detailId + '/status', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({ status: status })
                })
                .then(function (r) {
                    return r.json().then(function (json) { return { ok: r.ok, json: json }; });
                })
                .then(function (res) {
                    if (!res.ok) {
                        detailError.textContent = res.json.message || 'Gagal mengubah status.';
                        detailError.hidden = false;
                        return;
                    }
                    detailStatus.textContent = res.json.status_label;
                    detailStatus.className = 'trx-badge ' + res.json.status;
                    completeBtn.disabled = res.json.status === 'approved';
                    cancelBtn.disabled = res.json.status === 'cancelled';
                    showToast(res.json.message);
                    loadData(state.page);
                })
                .catch(function () {
                    detailError.textContent = 'Terjadi kesalahan jaringan.';
                    detailError.hidden = false;
                })
                .finally(function () {
                    btn.textContent = status === 'approved' ? 'Selesaikan' : 'Batalkan';
                    btn.disabled = (status === 'approved' && detailStatus.textContent === 'Disetujui')
                        || (status === 'cancelled' && detailStatus.textContent === 'Dibatalkan');
                });
            }

            tbody.addEventListener('click', function (e) {
                var btn = e.target.closest('button[data-id]');
                if (!btn) return;
                var id = +btn.dataset.id;
                var act = btn.dataset.act;
                if (act === 'detail') openDetail(id);
                if (act === 'pdf') {
                    if (btn.dataset.code) window.open(invoiceUrlBase + '/' + btn.dataset.code + '/pdf', '_blank');
                    return;
                }
                if (act === 'complete' || act === 'cancel') {
                    var status = act === 'complete' ? 'approved' : 'cancelled';
                    btn.disabled = true;
                    fetch(statusUrlBase + '/' + id + '/status', {
                        method: 'PUT',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({ status: status })
                    })
                    .then(function (r) { return r.json().then(function (json) { return { ok: r.ok, json: json }; }); })
                    .then(function (res) {
                        if (!res.ok) { showToast(res.json.message || 'Gagal mengubah status.'); return; }
                        showToast(res.json.message);
                        loadData(state.page);
                    })
                    .catch(function () { showToast('Terjadi kesalahan jaringan.'); })
                    .finally(function () { btn.disabled = false; });
                }
            });

            searchInput.addEventListener('input', function () {
                clearTimeout(state.searchTimer);
                state.searchTimer = setTimeout(function () { loadData(1); }, 300);
            });
            [fromInput, toInput, statusInput].forEach(function (el) {
                el.addEventListener('change', function () { loadData(1); });
            });
            resetBtn.addEventListener('click', function () {
                searchInput.value = '';
                fromInput.value = '';
                toInput.value = '';
                statusInput.value = '';
                loadData(1);
            });
            pdfBtn.addEventListener('click', function () {
                var query = filterQuery();
                window.open(reportUrl + (query ? '?' + query : ''), '_blank');
            });
            prevBtn.addEventListener('click', function () { if (state.page > 1) loadData(state.page - 1); });
            nextBtn.addEventListener('click', function () { if (state.page < state.lastPage) loadData(state.page + 1); });

            document.getElementById('trx-detail-close').addEventListener('click', closeDetail);
            document.getElementById('trx-detail-tutup').addEventListener('click', closeDetail);
            document.getElementById('trx-detail-pdf').addEventListener('click', function () {
                if (detailInvoice) window.open(invoiceUrlBase + '/' + detailInvoice + '/pdf', '_blank');
            });
            completeBtn.addEventListener('click', function () { changeStatus('approved'); });
            cancelBtn.addEventListener('click', function () { changeStatus('cancelled'); });
            detailModal.addEventListener('click', function (e) {
                if (e.target === detailModal) closeDetail();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !detailModal.hidden) closeDetail();
            });

            loadData(1);
        });
    </script>
@endpush
