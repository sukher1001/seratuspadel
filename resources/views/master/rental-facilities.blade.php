@extends('layouts.default')

@section('content')
    <style>
        .rf-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            margin-bottom: 1rem;
        }
        .rf-toolbar h5 {
            margin: 0;
            font-weight: 600;
        }
        .rf-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            padding: 1rem;
        }
        .rf-modal-overlay[hidden] {
            display: none;
        }
        .rf-modal {
            background: #fff;
            border-radius: 8px;
            width: 100%;
            max-width: 28rem;
            padding: 1.25rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .2);
        }
        .rf-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: .75rem;
        }
        .rf-modal-head h5 {
            margin: 0;
            font-weight: 600;
        }
        .rf-modal-close {
            border: 0;
            background: none;
            font-size: 1.5rem;
            line-height: 1;
            color: #828690;
            cursor: pointer;
        }
        .rf-field {
            margin-bottom: .75rem;
        }
        .rf-field label {
            display: block;
            font-size: .8125rem;
            font-weight: 600;
            margin-bottom: .25rem;
        }
        .rf-input {
            width: 100%;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: .5rem .75rem;
            font-size: .875rem;
            color: #3e4954;
            background: #fff;
        }
        .rf-input:focus {
            outline: none;
            border-color: #1D442E;
        }
        .rf-editing-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            background: #fff7e6;
            border: 1px solid #ffd591;
            color: #874d00;
            border-radius: 6px;
            padding: .5rem .75rem;
            font-size: .8125rem;
            margin-bottom: .75rem;
        }
        .rf-editing-banner[hidden] {
            display: none;
        }
        .rf-editing-banner button {
            border: 1px solid #ffd591;
            background: #fff;
            border-radius: 4px;
            font-size: .75rem;
            padding: .25rem .5rem;
            cursor: pointer;
            color: #874d00;
            white-space: nowrap;
        }
        .rf-form-error {
            background: #EAF3ED;
            border: 1px solid #B9D6C4;
            color: #1D442E;
            border-radius: 6px;
            padding: .5rem .75rem;
            font-size: .8125rem;
            margin-bottom: .75rem;
        }
        .rf-form-error[hidden] {
            display: none;
        }
        .rf-form-actions {
            display: flex;
            gap: .5rem;
            justify-content: flex-end;
        }
        .rf-btn-primary {
            border: 1px solid #1D442E;
            background: #1D442E;
            color: #fff;
            border-radius: 6px;
            padding: .5rem 1.25rem;
            font-size: .875rem;
            cursor: pointer;
        }
        .rf-btn-primary:hover {
            background: #163523;
        }
        .rf-btn-secondary {
            border: 1px solid #e0e0e0;
            background: #fff;
            color: #3e4954;
            border-radius: 6px;
            padding: .5rem 1.25rem;
            font-size: .875rem;
            cursor: pointer;
        }
        .rf-mini-btn {
            border: 1px solid #e0e0e0;
            background: #fff;
            border-radius: 4px;
            font-size: .75rem;
            padding: .25rem .625rem;
            color: #3e4954;
            cursor: pointer;
            margin-right: .25rem;
        }
        .rf-mini-btn:hover {
            border-color: #1D442E;
            color: #1D442E;
        }
        .rf-mini-btn.danger {
            color: #1D442E;
            border-color: #B9D6C4;
        }
        .rf-mini-btn.danger:hover {
            background: #EAF3ED;
        }
        .rf-toast {
            position: fixed;
            bottom: 1.5rem;
            left: 50%;
            transform: translateX(-50%);
            background: #3e4954;
            color: #fff;
            border-radius: 6px;
            padding: .625rem 1.25rem;
            font-size: .875rem;
            z-index: 10001;
            box-shadow: 0 6px 24px rgba(0, 0, 0, .2);
        }
        .rf-toast[hidden] {
            display: none;
        }
    </style>

    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Perlengkapan Tambahan</h4>
                    <p class="mb-0">Master data perlengkapan sewa lapangan.</p>
                </div>
            </div>
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Master Data</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Perlengkapan Tambahan</a></li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="rf-toolbar">
                            <h5>Daftar Perlengkapan Tambahan</h5>
                            <button type="button" class="rf-btn-primary" id="rf-add">+ Tambah</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 3rem;">No</th>
                                        <th>Item</th>
                                        <th style="width: 12rem;">Harga</th>
                                        <th style="width: 10rem;">Stok</th>
                                        <th style="width: 1%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="rf-tbody">
                                    <tr><td colspan="5" class="text-muted">Memuat...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal tambah / edit perlengkapan --}}
    <div class="rf-modal-overlay" id="rf-modal" hidden>
        <div class="rf-modal">
            <div class="rf-modal-head">
                <h5 id="rf-modal-title">Tambah Perlengkapan</h5>
                <button type="button" class="rf-modal-close" id="rf-modal-close" aria-label="Tutup">&times;</button>
            </div>

            <div class="rf-editing-banner" id="rf-edit-banner" hidden>
                <span>Sedang mengedit <strong id="rf-edit-name"></strong></span>
                <button type="button" id="rf-edit-cancel">Batal edit</button>
            </div>

            <div class="rf-field">
                <label for="rf-item">Nama Item</label>
                <input type="text" id="rf-item" class="rf-input" maxlength="100" placeholder="Contoh: Raket Padel">
            </div>
            <div class="rf-field">
                <label for="rf-price">Harga (Rp)</label>
                <input type="number" id="rf-price" class="rf-input" min="0" step="1000" placeholder="Contoh: 50000">
            </div>
            <div class="rf-field">
                <label for="rf-qty">Stok / Qty</label>
                <input type="number" id="rf-qty" class="rf-input" min="0" step="1" placeholder="Contoh: 10">
            </div>
            <div class="rf-form-error" id="rf-form-error" hidden></div>
            <div class="rf-form-actions">
                <button type="button" class="rf-btn-secondary" id="rf-cancel">Tutup</button>
                <button type="button" class="rf-btn-primary" id="rf-save">Simpan</button>
            </div>
        </div>
    </div>

    {{-- Notifikasi (tanpa reload) --}}
    <div class="rf-toast" id="rf-toast" hidden></div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tbody = document.getElementById('rf-tbody');
            var modal = document.getElementById('rf-modal');
            var modalTitle = document.getElementById('rf-modal-title');
            var editBanner = document.getElementById('rf-edit-banner');
            var editName = document.getElementById('rf-edit-name');
            var itemInput = document.getElementById('rf-item');
            var priceInput = document.getElementById('rf-price');
            var qtyInput = document.getElementById('rf-qty');
            var formError = document.getElementById('rf-form-error');
            var saveBtn = document.getElementById('rf-save');
            var toast = document.getElementById('rf-toast');

            var csrf = document.querySelector('meta[name="csrf-token"]').content;
            var dataUrl = '{{ route("rental-facilities.data") }}';
            var storeUrl = '{{ route("rental-facilities.store") }}';
            var baseUrl = '{{ url("/rental-facilities") }}';

            var state = { items: [], editingId: null };
            var toastTimer = null;

            function showToast(msg) {
                toast.textContent = msg;
                toast.hidden = false;
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function () { toast.hidden = true; }, 2500);
            }

            // ---- Daftar perlengkapan ----
            function render() {
                tbody.innerHTML = '';
                if (!state.items.length) {
                    var tr = document.createElement('tr');
                    var td = document.createElement('td');
                    td.colSpan = 5;
                    td.className = 'text-muted';
                    td.textContent = 'Belum ada perlengkapan.';
                    tr.appendChild(td);
                    tbody.appendChild(tr);
                    return;
                }
                state.items.forEach(function (item, i) {
                    var tr = document.createElement('tr');

                    var no = document.createElement('td');
                    no.textContent = i + 1;
                    tr.appendChild(no);

                    var nama = document.createElement('td');
                    nama.textContent = item.item;
                    tr.appendChild(nama);

                    var price = document.createElement('td');
                    price.textContent = item.price != null
                        ? 'Rp ' + item.price.toLocaleString('id-ID')
                        : '-';
                    tr.appendChild(price);

                    var qty = document.createElement('td');
                    qty.textContent = item.qty != null ? item.qty : '-';
                    tr.appendChild(qty);

                    var aksi = document.createElement('td');
                    aksi.style.whiteSpace = 'nowrap';
                    var edit = document.createElement('button');
                    edit.type = 'button';
                    edit.className = 'rf-mini-btn';
                    edit.dataset.id = item.id;
                    edit.dataset.act = 'edit';
                    edit.textContent = 'Edit';
                    var hapus = document.createElement('button');
                    hapus.type = 'button';
                    hapus.className = 'rf-mini-btn danger';
                    hapus.dataset.id = item.id;
                    hapus.dataset.act = 'hapus';
                    hapus.textContent = 'Hapus';
                    aksi.appendChild(edit);
                    aksi.appendChild(hapus);
                    tr.appendChild(aksi);

                    tbody.appendChild(tr);
                });
            }

            function load() {
                return fetch(dataUrl, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (json) {
                        state.items = json.facilities || [];
                        render();
                    })
                    .catch(function () { showToast('Gagal memuat data.'); });
            }

            // ---- Modal tambah / edit ----
            function openModal(item) {
                state.editingId = item ? item.id : null;
                modalTitle.textContent = item ? 'Edit Perlengkapan' : 'Tambah Perlengkapan';
                saveBtn.textContent = item ? 'Update' : 'Simpan';
                itemInput.value = item ? item.item : '';
                priceInput.value = item && item.price != null ? item.price : '';
                qtyInput.value = item && item.qty != null ? item.qty : '';
                formError.hidden = true;
                if (item) {
                    editName.textContent = item.item;
                    editBanner.hidden = false;
                } else {
                    editBanner.hidden = true;
                }
                modal.hidden = false;
                itemInput.focus();
            }

            function closeModal() {
                modal.hidden = true;
                state.editingId = null;
            }

            document.getElementById('rf-add').addEventListener('click', function () {
                openModal(null);
            });

            tbody.addEventListener('click', function (e) {
                var btn = e.target.closest('button[data-id]');
                if (!btn) return;
                var id = +btn.dataset.id;
                var item = state.items.find(function (x) { return x.id === id; });
                if (!item) return;

                if (btn.dataset.act === 'edit') {
                    openModal(item);
                    return;
                }

                if (btn.dataset.act === 'hapus') {
                    if (!confirm('Hapus perlengkapan "' + item.item + '"?')) return;
                    fetch(baseUrl + '/' + id, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
                    })
                    .then(function (r) { return r.json().then(function (json) { return { ok: r.ok, json: json }; }); })
                    .then(function (res) {
                        if (!res.ok) { showToast(res.json.message || 'Gagal menghapus.'); return; }
                        showToast(res.json.message || 'Perlengkapan dihapus.');
                        load();
                    })
                    .catch(function () { showToast('Terjadi kesalahan jaringan.'); });
                }
            });

            // Batal edit -> kembali ke mode tambah.
            document.getElementById('rf-edit-cancel').addEventListener('click', function () {
                openModal(null);
            });

            // ---- Simpan / Update ----
            saveBtn.addEventListener('click', function () {
                var item = itemInput.value.trim();
                var price = priceInput.value.trim();
                var qty = qtyInput.value.trim();

                if (!item) {
                    formError.textContent = 'Nama item wajib diisi.';
                    formError.hidden = false;
                    return;
                }
                if (price === '') {
                    formError.textContent = 'Harga wajib diisi.';
                    formError.hidden = false;
                    return;
                }
                if (qty === '') {
                    formError.textContent = 'Stok wajib diisi.';
                    formError.hidden = false;
                    return;
                }

                var btn = this;
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';

                var editing = state.editingId !== null;
                fetch(editing ? baseUrl + '/' + state.editingId : storeUrl, {
                    method: editing ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        item: item,
                        price: +price,
                        qty: +qty
                    })
                })
                .then(function (r) { return r.json().then(function (json) { return { ok: r.ok, json: json }; }); })
                .then(function (res) {
                    if (res.ok) {
                        closeModal();
                        showToast(res.json.message || 'Tersimpan.');
                        load();
                    } else {
                        var msg = res.json.message || 'Gagal menyimpan.';
                        if (res.json.errors) {
                            var first = Object.keys(res.json.errors)[0];
                            msg = res.json.errors[first][0];
                        }
                        formError.textContent = msg;
                        formError.hidden = false;
                    }
                })
                .catch(function () {
                    formError.textContent = 'Terjadi kesalahan jaringan.';
                    formError.hidden = false;
                })
                .finally(function () {
                    btn.disabled = false;
                    btn.textContent = state.editingId !== null ? 'Update' : 'Simpan';
                });
            });

            document.getElementById('rf-cancel').addEventListener('click', closeModal);
            document.getElementById('rf-modal-close').addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.hidden) closeModal();
            });

            load();
        });
    </script>
@endpush
