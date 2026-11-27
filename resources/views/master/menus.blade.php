@extends('layouts.default')

@section('content')
    <style>
        .mn-code {
            display: inline-block;
            background: #eef2f7;
            border: 1px solid #dbe3ec;
            border-radius: 4px;
            padding: .125rem .5rem;
            font-size: .75rem;
            font-weight: 600;
            color: #475569;
            white-space: nowrap;
        }
        .mn-mini-btn {
            border: 1px solid #e0e0e0;
            background: #fff;
            border-radius: 4px;
            font-size: .75rem;
            padding: .25rem .625rem;
            color: #3e4954;
            cursor: pointer;
            margin-right: .25rem;
        }
        .mn-mini-btn:hover {
            border-color: #1D442E;
            color: #1D442E;
        }
        .mn-mini-btn.danger {
            color: #1D442E;
            border-color: #B9D6C4;
        }
        .mn-mini-btn.danger:hover {
            background: #EAF3ED;
        }
        .mn-mini-btn:disabled {
            opacity: .6;
            cursor: progress;
        }
        .mn-badge {
            display: inline-block;
            border-radius: 999px;
            padding: .125rem .5rem;
            font-size: .6875rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .mn-badge.makanan {
            background: #e8f7ee;
            color: #1c7a44;
        }
        .mn-badge.minuman {
            background: #e8f1fd;
            color: #1d5fa8;
        }
        .mn-badge.aktif {
            background: #e8f7ee;
            color: #1c7a44;
        }
        .mn-badge.nonaktif {
            background: #eef0f3;
            color: #6c757d;
        }
        .mn-name {
            font-weight: 600;
            color: #3e4954;
        }
        .mn-desc {
            font-size: .75rem;
            color: #828690;
        }
        .mn-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .75rem;
        }
        .mn-form-error {
            background: #EAF3ED;
            border: 1px solid #B9D6C4;
            color: #1D442E;
            border-radius: 6px;
            padding: .5rem .75rem;
            font-size: .8125rem;
            margin-bottom: .75rem;
        }
        .mn-form-error[hidden] {
            display: none;
        }
        .mn-toast {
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
        .mn-toast[hidden] {
            display: none;
        }
        .mn-pager {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            font-size: .8125rem;
            color: #828690;
            margin-top: .75rem;
        }
        .mn-pager button {
            border: 1px solid #e0e0e0;
            background: #fff;
            border-radius: 4px;
            font-size: .75rem;
            padding: .25rem .625rem;
            color: #3e4954;
            cursor: pointer;
        }
        .mn-pager button:hover:not(:disabled) {
            border-color: #1D442E;
            color: #1D442E;
        }
        .mn-pager button:disabled {
            opacity: .5;
            cursor: default;
        }
        .mn-search {
            max-width: 18rem;
        }
        .mn-desc-input {
            min-height: 9.5rem;
            resize: vertical;
        }
        @media (max-width: 575px) {
            .mn-2col {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Menu</h4>
                    <p class="mb-0">Master data makanan &amp; minuman.</p>
                </div>
            </div>
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Master Data</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Menu</a></li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3" id="mn-form-title">Tambah Menu</h5>

                        <div class="mb-3">
                            <label class="form-label" for="mn-code">Kode</label>
                            <input type="text" id="mn-code" class="form-control" value="Otomatis" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="mn-name">Nama</label>
                            <input type="text" id="mn-name" class="form-control" maxlength="100" placeholder="Nama menu">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="mn-type">Jenis</label>
                            <select id="mn-type" class="form-control">
                                <option value="makanan">Makanan</option>
                                <option value="minuman">Minuman</option>
                            </select>
                        </div>

                        <div class="mn-2col mb-3">
                            <div>
                                <label class="form-label" for="mn-price">Harga</label>
                                <input type="number" id="mn-price" class="form-control" min="0" step="any" placeholder="15000">
                            </div>
                            <div>
                                <label class="form-label" for="mn-unit">Satuan</label>
                                <input type="text" id="mn-unit" class="form-control" maxlength="20" placeholder="porsi / gelas / botol">
                            </div>
                        </div>

                        <div class="mn-2col mb-3">
                            <div>
                                <label class="form-label" for="mn-stock">Stok</label>
                                <input type="number" id="mn-stock" class="form-control" min="0" step="1" placeholder="Kosong = tanpa batas">
                            </div>
                            <div>
                                <label class="form-label" for="mn-active">Status</label>
                                <select id="mn-active" class="form-control">
                                    <option value="1">Aktif</option>
                                    <option value="0">Nonaktif</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="mn-desc">Deskripsi (opsional)</label>
                            <textarea id="mn-desc" class="form-control mn-desc-input" rows="6" maxlength="1000" placeholder="Keterangan tambahan"></textarea>
                        </div>

                        <div class="mn-form-error" id="mn-form-error" hidden></div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light" id="mn-cancel" hidden>Batal</button>
                            <button type="button" class="btn btn-primary" id="mn-save">Simpan</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <h5 class="mb-0">Daftar Menu</h5>
                            <input type="search" id="mn-search" class="form-control mn-search" placeholder="Cari nama, kode, deskripsi...">
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 3rem;">No</th>
                                        <th>Kode</th>
                                        <th>Menu</th>
                                        <th>Jenis</th>
                                        <th>Harga</th>
                                        <th>Stok</th>
                                        <th>Status</th>
                                        <th style="width: 1%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="mn-tbody">
                                    <tr><td colspan="8" class="text-muted">Memuat...</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mn-pager">
                            <button type="button" id="mn-prev">&lsaquo; Sebelumnya</button>
                            <span id="mn-page">-</span>
                            <button type="button" id="mn-next">Berikutnya &rsaquo;</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Notifikasi (tanpa reload) --}}
    <div class="mn-toast" id="mn-toast" hidden></div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tbody = document.getElementById('mn-tbody');
            var formTitle = document.getElementById('mn-form-title');
            var codeInput = document.getElementById('mn-code');
            var nameInput = document.getElementById('mn-name');
            var typeInput = document.getElementById('mn-type');
            var priceInput = document.getElementById('mn-price');
            var unitInput = document.getElementById('mn-unit');
            var stockInput = document.getElementById('mn-stock');
            var activeInput = document.getElementById('mn-active');
            var descInput = document.getElementById('mn-desc');
            var formError = document.getElementById('mn-form-error');
            var saveBtn = document.getElementById('mn-save');
            var cancelBtn = document.getElementById('mn-cancel');
            var toast = document.getElementById('mn-toast');
            var searchInput = document.getElementById('mn-search');
            var pageLabel = document.getElementById('mn-page');
            var prevBtn = document.getElementById('mn-prev');
            var nextBtn = document.getElementById('mn-next');

            var csrf = document.querySelector('meta[name="csrf-token"]').content;
            var dataUrl = '{{ route("menus.data") }}';
            var storeUrl = '{{ route("menus.store") }}';
            var baseUrl = '{{ url("/menus") }}';

            var state = { items: [], editingId: null, q: '', page: 1, lastPage: 1, seq: 0 };
            var toastTimer = null;
            var searchTimer = null;
            var perPage = 10;

            function showToast(msg) {
                toast.textContent = msg;
                toast.hidden = false;
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function () { toast.hidden = true; }, 2500);
            }

            function firstError(json, fallback) {
                if (json && json.errors) {
                    var first = Object.keys(json.errors)[0];
                    if (first) return json.errors[first][0];
                }
                return (json && json.message) || fallback;
            }

            function request(url, method, payload) {
                return fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: payload === undefined ? undefined : JSON.stringify(payload)
                }).then(function (r) {
                    return r.json().then(function (json) { return { ok: r.ok, json: json }; });
                });
            }

            function rupiah(value) {
                return 'Rp ' + Number(value).toLocaleString('id-ID', { maximumFractionDigits: 2 });
            }

            function typeLabel(type) {
                return type === 'minuman' ? 'Minuman' : 'Makanan';
            }

            // ---- Daftar menu ----
            function render() {
                tbody.innerHTML = '';
                if (!state.items.length) {
                    var tr = document.createElement('tr');
                    var td = document.createElement('td');
                    td.colSpan = 8;
                    td.className = 'text-muted';
                    td.textContent = state.q ? 'Menu tidak ditemukan.' : 'Belum ada menu.';
                    tr.appendChild(td);
                    tbody.appendChild(tr);
                    return;
                }
                var offset = (state.page - 1) * perPage;
                state.items.forEach(function (item, i) {
                    var tr = document.createElement('tr');

                    var no = document.createElement('td');
                    no.textContent = offset + i + 1;
                    tr.appendChild(no);

                    var kode = document.createElement('td');
                    var kodeBadge = document.createElement('span');
                    kodeBadge.className = 'mn-code';
                    kodeBadge.textContent = item.code;
                    kode.appendChild(kodeBadge);
                    tr.appendChild(kode);

                    var menu = document.createElement('td');
                    var nama = document.createElement('div');
                    nama.className = 'mn-name';
                    nama.textContent = item.name;
                    menu.appendChild(nama);
                    if (item.description) {
                        var ket = document.createElement('div');
                        ket.className = 'mn-desc';
                        ket.textContent = item.description;
                        menu.appendChild(ket);
                    }
                    tr.appendChild(menu);

                    var jenis = document.createElement('td');
                    var jenisBadge = document.createElement('span');
                    jenisBadge.className = 'mn-badge ' + item.type;
                    jenisBadge.textContent = typeLabel(item.type);
                    jenis.appendChild(jenisBadge);
                    tr.appendChild(jenis);

                    var harga = document.createElement('td');
                    harga.textContent = rupiah(item.price) + ' / ' + item.unit;
                    tr.appendChild(harga);

                    var stok = document.createElement('td');
                    stok.textContent = item.stock === null ? 'Tanpa batas' : item.stock;
                    tr.appendChild(stok);

                    var status = document.createElement('td');
                    var statusBadge = document.createElement('span');
                    statusBadge.className = 'mn-badge ' + (item.is_active ? 'aktif' : 'nonaktif');
                    statusBadge.textContent = item.is_active ? 'Aktif' : 'Nonaktif';
                    status.appendChild(statusBadge);
                    tr.appendChild(status);

                    var aksi = document.createElement('td');
                    aksi.style.whiteSpace = 'nowrap';
                    var edit = document.createElement('button');
                    edit.type = 'button';
                    edit.className = 'mn-mini-btn';
                    edit.dataset.id = item.id;
                    edit.dataset.act = 'edit';
                    edit.textContent = 'Edit';
                    var hapus = document.createElement('button');
                    hapus.type = 'button';
                    hapus.className = 'mn-mini-btn danger';
                    hapus.dataset.id = item.id;
                    hapus.dataset.act = 'hapus';
                    hapus.textContent = 'Hapus';
                    aksi.appendChild(edit);
                    aksi.appendChild(hapus);
                    tr.appendChild(aksi);

                    tbody.appendChild(tr);
                });
            }

            function load(page) {
                page = page || 1;
                var seq = ++state.seq;
                state.q = searchInput.value.trim();

                tbody.innerHTML = '<tr><td colspan="8" class="text-muted">Memuat...</td></tr>';
                prevBtn.disabled = true;
                nextBtn.disabled = true;

                return fetch(dataUrl + '?page=' + page + '&q=' + encodeURIComponent(state.q), {
                    headers: { 'Accept': 'application/json' }
                })
                    .then(function (r) { return r.json(); })
                    .then(function (json) {
                        if (seq !== state.seq) return;
                        state.page = json.current_page || 1;
                        state.lastPage = json.last_page || 1;
                        state.items = json.menus || [];

                        if (state.page > state.lastPage) {
                            load(state.lastPage);
                            return;
                        }

                        render();
                        pageLabel.textContent = 'Halaman ' + state.page + ' / ' + state.lastPage
                            + ' (' + (json.total || 0) + ' menu)';
                        prevBtn.disabled = state.page <= 1;
                        nextBtn.disabled = state.page >= state.lastPage;
                    })
                    .catch(function () {
                        if (seq !== state.seq) return;
                        tbody.innerHTML = '<tr><td colspan="8" class="text-muted">Gagal memuat data.</td></tr>';
                        showToast('Gagal memuat data.');
                    });
            }

            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimer);
                searchTimer = setTimeout(function () { load(1); }, 300);
            });

            prevBtn.addEventListener('click', function () {
                if (state.page > 1) load(state.page - 1);
            });

            nextBtn.addEventListener('click', function () {
                if (state.page < state.lastPage) load(state.page + 1);
            });

            // ---- Form tambah / edit (tanpa modal) ----
            function resetForm() {
                state.editingId = null;
                formTitle.textContent = 'Tambah Menu';
                codeInput.value = 'Otomatis';
                nameInput.value = '';
                typeInput.value = 'makanan';
                priceInput.value = '';
                unitInput.value = 'porsi';
                stockInput.value = '';
                activeInput.value = '1';
                descInput.value = '';
                formError.hidden = true;
                saveBtn.textContent = 'Simpan';
                cancelBtn.hidden = true;
                nameInput.focus();
            }

            function fillForm(item) {
                state.editingId = item.id;
                formTitle.textContent = 'Edit Menu';
                codeInput.value = item.code;
                nameInput.value = item.name;
                typeInput.value = item.type;
                priceInput.value = item.price;
                unitInput.value = item.unit;
                stockInput.value = item.stock === null ? '' : item.stock;
                activeInput.value = item.is_active ? '1' : '0';
                descInput.value = item.description || '';
                formError.hidden = true;
                saveBtn.textContent = 'Update';
                cancelBtn.hidden = false;
                nameInput.focus();
            }

            tbody.addEventListener('click', function (e) {
                var btn = e.target.closest('button[data-id]');
                if (!btn) return;
                var id = +btn.dataset.id;
                var item = state.items.find(function (x) { return x.id === id; });
                if (!item) return;

                if (btn.dataset.act === 'edit') {
                    fillForm(item);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    return;
                }

                if (btn.dataset.act === 'hapus') {
                    if (!confirm('Hapus menu "' + item.name + '" (' + item.code + ')?')) return;
                    btn.disabled = true;
                    btn.textContent = 'Menghapus...';
                    request(baseUrl + '/' + id, 'DELETE')
                        .then(function (res) {
                            if (!res.ok) { showToast(firstError(res.json, 'Gagal menghapus.')); return; }
                            showToast(res.json.message || 'Menu dihapus.');
                            if (state.editingId === id) resetForm();
                            load(state.page);
                        })
                        .catch(function () { showToast('Terjadi kesalahan jaringan.'); })
                        .finally(function () {
                            btn.disabled = false;
                            btn.textContent = 'Hapus';
                        });
                }
            });

            cancelBtn.addEventListener('click', resetForm);

            // ---- Simpan / Update ----
            saveBtn.addEventListener('click', function () {
                var name = nameInput.value.trim();
                var price = priceInput.value;
                var unit = unitInput.value.trim();
                var stock = stockInput.value;

                if (!name) {
                    formError.textContent = 'Nama menu wajib diisi.';
                    formError.hidden = false;
                    return;
                }
                if (price === '' || isNaN(Number(price)) || Number(price) < 0) {
                    formError.textContent = 'Harga wajib diisi dan tidak boleh negatif.';
                    formError.hidden = false;
                    return;
                }
                if (!unit) {
                    formError.textContent = 'Satuan wajib diisi.';
                    formError.hidden = false;
                    return;
                }
                if (stock !== '' && (!/^\d+$/.test(stock))) {
                    formError.textContent = 'Stok harus berupa angka bulat.';
                    formError.hidden = false;
                    return;
                }

                var btn = this;
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';

                var editing = state.editingId !== null;
                request(editing ? baseUrl + '/' + state.editingId : storeUrl, editing ? 'PUT' : 'POST', {
                    name: name,
                    type: typeInput.value,
                    price: Number(price),
                    unit: unit,
                    stock: stock === '' ? null : Number(stock),
                    is_active: activeInput.value === '1' ? 1 : 0,
                    description: descInput.value.trim() || null
                })
                .then(function (res) {
                    if (res.ok) {
                        resetForm();
                        showToast(res.json.message || 'Tersimpan.');
                        load(editing ? state.page : 1e9);
                    } else {
                        formError.textContent = firstError(res.json, 'Gagal menyimpan.');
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

            resetForm();
            load();
        });
    </script>
@endpush
