@extends('layouts.default')

@section('content')
    <style>
        .ct-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            margin-bottom: 1rem;
        }
        .ct-toolbar h5 {
            margin: 0;
            font-weight: 600;
        }
        .ct-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            padding: 1rem;
        }
        .ct-modal-overlay[hidden] {
            display: none;
        }
        .ct-modal {
            background: #fff;
            border-radius: 8px;
            width: 100%;
            max-width: 26rem;
            padding: 1.25rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .2);
        }
        .ct-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: .75rem;
        }
        .ct-modal-head h5 {
            margin: 0;
            font-weight: 600;
        }
        .ct-modal-close {
            border: 0;
            background: none;
            font-size: 1.5rem;
            line-height: 1;
            color: #828690;
            cursor: pointer;
        }
        .ct-field {
            margin-bottom: .75rem;
        }
        .ct-field label {
            display: block;
            font-size: .8125rem;
            font-weight: 600;
            margin-bottom: .25rem;
        }
        .ct-input {
            width: 100%;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: .5rem .75rem;
            font-size: .875rem;
            color: #3e4954;
            background: #fff;
        }
        .ct-input:focus {
            outline: none;
            border-color: #1D442E;
        }
        .ct-editing-banner {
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
        .ct-editing-banner[hidden] {
            display: none;
        }
        .ct-editing-banner button {
            border: 1px solid #ffd591;
            background: #fff;
            border-radius: 4px;
            font-size: .75rem;
            padding: .25rem .5rem;
            cursor: pointer;
            color: #874d00;
            white-space: nowrap;
        }
        .ct-form-error {
            background: #EAF3ED;
            border: 1px solid #B9D6C4;
            color: #1D442E;
            border-radius: 6px;
            padding: .5rem .75rem;
            font-size: .8125rem;
            margin-bottom: .75rem;
        }
        .ct-form-error[hidden] {
            display: none;
        }
        .ct-form-actions {
            display: flex;
            gap: .5rem;
            justify-content: flex-end;
        }
        .ct-btn-primary {
            border: 1px solid #1D442E;
            background: #1D442E;
            color: #fff;
            border-radius: 6px;
            padding: .5rem 1.25rem;
            font-size: .875rem;
            cursor: pointer;
        }
        .ct-btn-primary:hover {
            background: #163523;
        }
        .ct-btn-secondary {
            border: 1px solid #e0e0e0;
            background: #fff;
            color: #3e4954;
            border-radius: 6px;
            padding: .5rem 1.25rem;
            font-size: .875rem;
            cursor: pointer;
        }
        .ct-mini-btn {
            border: 1px solid #e0e0e0;
            background: #fff;
            border-radius: 4px;
            font-size: .75rem;
            padding: .25rem .625rem;
            color: #3e4954;
            cursor: pointer;
            margin-right: .25rem;
        }
        .ct-mini-btn:hover {
            border-color: #1D442E;
            color: #1D442E;
        }
        .ct-mini-btn.danger {
            color: #1D442E;
            border-color: #B9D6C4;
        }
        .ct-mini-btn.danger:hover {
            background: #EAF3ED;
        }
        .ct-toast {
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
        .ct-toast[hidden] {
            display: none;
        }
    </style>

    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Jenis Lapangan</h4>
                    <p class="mb-0">Master data jenis lapangan.</p>
                </div>
            </div>
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Master Data</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Jenis Lapangan</a></li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="ct-toolbar">
                            <h5>Daftar Jenis Lapangan</h5>
                            <button type="button" class="ct-btn-primary" id="ct-add">+ Tambah</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 3rem;">No</th>
                                        <th>Nama</th>
                                        <th>Deskripsi</th>
                                        <th style="width: 12rem;">Biaya per Jam</th>
                                        <th style="width: 1%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="ct-tbody">
                                    <tr><td colspan="4" class="text-muted">Memuat...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal tambah / edit jenis lapangan --}}
    <div class="ct-modal-overlay" id="ct-modal" hidden>
        <div class="ct-modal">
            <div class="ct-modal-head">
                <h5 id="ct-modal-title">Tambah Jenis Lapangan</h5>
                <button type="button" class="ct-modal-close" id="ct-modal-close" aria-label="Tutup">&times;</button>
            </div>

            <div class="ct-editing-banner" id="ct-edit-banner" hidden>
                <span>Sedang mengedit <strong id="ct-edit-name"></strong></span>
                <button type="button" id="ct-edit-cancel">Batal edit</button>
            </div>

            <div class="ct-field">
                <label for="ct-name">Nama</label>
                <input type="text" id="ct-name" class="ct-input" maxlength="100" placeholder="Contoh: Lapangan Indoor">
            </div>
            <div class="ct-field">
                <label for="ct-desc">Deskripsi (opsional)</label>
                <textarea id="ct-desc" rows="3" class="ct-input" placeholder="Keterangan jenis lapangan"></textarea>
            </div>
            <div class="ct-field">
                <label for="ct-price">Biaya per Jam (Rp)</label>
                <input type="number" id="ct-price" class="ct-input" min="0" step="1000" placeholder="Contoh: 150000">
            </div>
            <div class="ct-form-error" id="ct-form-error" hidden></div>
            <div class="ct-form-actions">
                <button type="button" class="ct-btn-secondary" id="ct-cancel">Tutup</button>
                <button type="button" class="ct-btn-primary" id="ct-save">Simpan</button>
            </div>
        </div>
    </div>

    {{-- Notifikasi (tanpa reload) --}}
    <div class="ct-toast" id="ct-toast" hidden></div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tbody = document.getElementById('ct-tbody');
            var modal = document.getElementById('ct-modal');
            var modalTitle = document.getElementById('ct-modal-title');
            var editBanner = document.getElementById('ct-edit-banner');
            var editName = document.getElementById('ct-edit-name');
            var nameInput = document.getElementById('ct-name');
            var descInput = document.getElementById('ct-desc');
            var priceInput = document.getElementById('ct-price');
            var formError = document.getElementById('ct-form-error');
            var saveBtn = document.getElementById('ct-save');
            var toast = document.getElementById('ct-toast');

            var csrf = document.querySelector('meta[name="csrf-token"]').content;
            var dataUrl = '{{ route("court-types.data") }}';
            var storeUrl = '{{ route("court-types.store") }}';
            var baseUrl = '{{ url("/court-types") }}';

            var state = { items: [], editingId: null };
            var toastTimer = null;

            function showToast(msg) {
                toast.textContent = msg;
                toast.hidden = false;
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function () { toast.hidden = true; }, 2500);
            }

            // ---- Daftar jenis lapangan ----
            function render() {
                tbody.innerHTML = '';
                if (!state.items.length) {
                    var tr = document.createElement('tr');
                    var td = document.createElement('td');
                    td.colSpan = 5;
                    td.className = 'text-muted';
                    td.textContent = 'Belum ada jenis lapangan.';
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
                    nama.textContent = item.name;
                    tr.appendChild(nama);

                    var desc = document.createElement('td');
                    desc.textContent = item.description || '-';
                    tr.appendChild(desc);

                    var price = document.createElement('td');
                    price.textContent = item.price_per_hour != null
                        ? 'Rp ' + item.price_per_hour.toLocaleString('id-ID')
                        : '-';
                    tr.appendChild(price);

                    var aksi = document.createElement('td');
                    aksi.style.whiteSpace = 'nowrap';
                    var edit = document.createElement('button');
                    edit.type = 'button';
                    edit.className = 'ct-mini-btn';
                    edit.dataset.id = item.id;
                    edit.dataset.act = 'edit';
                    edit.textContent = 'Edit';
                    var hapus = document.createElement('button');
                    hapus.type = 'button';
                    hapus.className = 'ct-mini-btn danger';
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
                        state.items = json.courtTypes || [];
                        render();
                    })
                    .catch(function () { showToast('Gagal memuat data.'); });
            }

            // ---- Modal tambah / edit ----
            function openModal(item) {
                state.editingId = item ? item.id : null;
                modalTitle.textContent = item ? 'Edit Jenis Lapangan' : 'Tambah Jenis Lapangan';
                saveBtn.textContent = item ? 'Update' : 'Simpan';
                nameInput.value = item ? item.name : '';
                descInput.value = item ? (item.description || '') : '';
                priceInput.value = item && item.price_per_hour != null ? item.price_per_hour : '';
                formError.hidden = true;
                if (item) {
                    editName.textContent = item.name;
                    editBanner.hidden = false;
                } else {
                    editBanner.hidden = true;
                }
                modal.hidden = false;
                nameInput.focus();
            }

            function closeModal() {
                modal.hidden = true;
                state.editingId = null;
            }

            document.getElementById('ct-add').addEventListener('click', function () {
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
                    if (!confirm('Hapus jenis lapangan "' + item.name + '"?')) return;
                    fetch(baseUrl + '/' + id, {
                        method: 'DELETE',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
                    })
                    .then(function (r) { return r.json().then(function (json) { return { ok: r.ok, json: json }; }); })
                    .then(function (res) {
                        if (!res.ok) { showToast(res.json.message || 'Gagal menghapus.'); return; }
                        showToast(res.json.message || 'Jenis lapangan dihapus.');
                        load();
                    })
                    .catch(function () { showToast('Terjadi kesalahan jaringan.'); });
                }
            });

            // Batal edit -> kembali ke mode tambah.
            document.getElementById('ct-edit-cancel').addEventListener('click', function () {
                openModal(null);
            });

            // ---- Simpan / Update ----
            saveBtn.addEventListener('click', function () {
                var name = nameInput.value.trim();
                if (!name) {
                    formError.textContent = 'Nama jenis lapangan wajib diisi.';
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
                        name: name,
                        description: descInput.value.trim() || null,
                        price_per_hour: priceInput.value.trim() !== '' ? +priceInput.value : null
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

            document.getElementById('ct-cancel').addEventListener('click', closeModal);
            document.getElementById('ct-modal-close').addEventListener('click', closeModal);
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
