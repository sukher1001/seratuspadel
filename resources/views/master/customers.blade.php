@extends('layouts.default')

@section('content')
    <style>
        .cs-code {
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
        .cs-mini-btn {
            border: 1px solid #e0e0e0;
            background: #fff;
            border-radius: 4px;
            font-size: .75rem;
            padding: .25rem .625rem;
            color: #3e4954;
            cursor: pointer;
            margin-right: .25rem;
        }
        .cs-mini-btn:hover {
            border-color: #1D442E;
            color: #1D442E;
        }
        .cs-mini-btn.danger {
            color: #1D442E;
            border-color: #B9D6C4;
        }
        .cs-mini-btn.danger:hover {
            background: #EAF3ED;
        }
        .cs-mini-btn:disabled {
            opacity: .6;
            cursor: progress;
        }
        .cs-form-error {
            background: #EAF3ED;
            border: 1px solid #B9D6C4;
            color: #1D442E;
            border-radius: 6px;
            padding: .5rem .75rem;
            font-size: .8125rem;
            margin-bottom: .75rem;
        }
        .cs-form-error[hidden] {
            display: none;
        }
        .cs-toast {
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
        .cs-toast[hidden] {
            display: none;
        }
        .cs-pager {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            font-size: .8125rem;
            color: #828690;
            margin-top: .75rem;
        }
        .cs-pager button {
            border: 1px solid #e0e0e0;
            background: #fff;
            border-radius: 4px;
            font-size: .75rem;
            padding: .25rem .625rem;
            color: #3e4954;
            cursor: pointer;
        }
        .cs-pager button:hover:not(:disabled) {
            border-color: #1D442E;
            color: #1D442E;
        }
        .cs-pager button:disabled {
            opacity: .5;
            cursor: default;
        }
        .cs-search {
            max-width: 18rem;
        }
    </style>

    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Customer</h4>
                    <p class="mb-0">Master data customer.</p>
                </div>
            </div>
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Master Data</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Customer</a></li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3" id="cs-form-title">Tambah Customer</h5>

                        <div class="mb-3">
                            <label class="form-label" for="cs-code">Kode</label>
                            <input type="text" id="cs-code" class="form-control" value="Otomatis" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="cs-name">Nama</label>
                            <input type="text" id="cs-name" class="form-control" maxlength="100" placeholder="Nama customer">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="cs-phone">No. HP (opsional)</label>
                            <input type="tel" id="cs-phone" class="form-control" maxlength="30" placeholder="08xxxxxxxxxx">
                        </div>

                        <div class="cs-form-error" id="cs-form-error" hidden></div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light" id="cs-cancel" hidden>Batal</button>
                            <button type="button" class="btn btn-primary" id="cs-save">Simpan</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <h5 class="mb-0">Daftar Customer</h5>
                            <input type="search" id="cs-search" class="form-control cs-search" placeholder="Cari nama, kode, no. HP...">
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 3rem;">No</th>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>No. HP</th>
                                        <th style="width: 1%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="cs-tbody">
                                    <tr><td colspan="5" class="text-muted">Memuat...</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="cs-pager">
                            <button type="button" id="cs-prev">&lsaquo; Sebelumnya</button>
                            <span id="cs-page">-</span>
                            <button type="button" id="cs-next">Berikutnya &rsaquo;</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Notifikasi (tanpa reload) --}}
    <div class="cs-toast" id="cs-toast" hidden></div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var tbody = document.getElementById('cs-tbody');
            var formTitle = document.getElementById('cs-form-title');
            var codeInput = document.getElementById('cs-code');
            var nameInput = document.getElementById('cs-name');
            var phoneInput = document.getElementById('cs-phone');
            var formError = document.getElementById('cs-form-error');
            var saveBtn = document.getElementById('cs-save');
            var cancelBtn = document.getElementById('cs-cancel');
            var toast = document.getElementById('cs-toast');
            var searchInput = document.getElementById('cs-search');
            var pageLabel = document.getElementById('cs-page');
            var prevBtn = document.getElementById('cs-prev');
            var nextBtn = document.getElementById('cs-next');

            var csrf = document.querySelector('meta[name="csrf-token"]').content;
            var dataUrl = '{{ route("customers.data") }}';
            var storeUrl = '{{ route("customers.store") }}';
            var baseUrl = '{{ url("/customers") }}';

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

            // ---- Daftar customer ----
            function render() {
                tbody.innerHTML = '';
                if (!state.items.length) {
                    var tr = document.createElement('tr');
                    var td = document.createElement('td');
                    td.colSpan = 5;
                    td.className = 'text-muted';
                    td.textContent = state.q ? 'Customer tidak ditemukan.' : 'Belum ada customer.';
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
                    kodeBadge.className = 'cs-code';
                    kodeBadge.textContent = item.code;
                    kode.appendChild(kodeBadge);
                    tr.appendChild(kode);

                    var nama = document.createElement('td');
                    nama.textContent = item.name;
                    tr.appendChild(nama);

                    var hp = document.createElement('td');
                    hp.textContent = item.phone || '-';
                    tr.appendChild(hp);

                    var aksi = document.createElement('td');
                    aksi.style.whiteSpace = 'nowrap';
                    var edit = document.createElement('button');
                    edit.type = 'button';
                    edit.className = 'cs-mini-btn';
                    edit.dataset.id = item.id;
                    edit.dataset.act = 'edit';
                    edit.textContent = 'Edit';
                    var hapus = document.createElement('button');
                    hapus.type = 'button';
                    hapus.className = 'cs-mini-btn danger';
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

                tbody.innerHTML = '<tr><td colspan="5" class="text-muted">Memuat...</td></tr>';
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
                        state.items = json.customers || [];

                        if (state.page > state.lastPage) {
                            load(state.lastPage);
                            return;
                        }

                        render();
                        pageLabel.textContent = 'Halaman ' + state.page + ' / ' + state.lastPage
                            + ' (' + (json.total || 0) + ' customer)';
                        prevBtn.disabled = state.page <= 1;
                        nextBtn.disabled = state.page >= state.lastPage;
                    })
                    .catch(function () {
                        if (seq !== state.seq) return;
                        tbody.innerHTML = '<tr><td colspan="5" class="text-muted">Gagal memuat data.</td></tr>';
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
                formTitle.textContent = 'Tambah Customer';
                codeInput.value = 'Otomatis';
                nameInput.value = '';
                phoneInput.value = '';
                formError.hidden = true;
                saveBtn.textContent = 'Simpan';
                cancelBtn.hidden = true;
                nameInput.focus();
            }

            function fillForm(item) {
                state.editingId = item.id;
                formTitle.textContent = 'Edit Customer';
                codeInput.value = item.code;
                nameInput.value = item.name;
                phoneInput.value = item.phone;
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
                    if (!confirm('Hapus customer "' + item.name + '" (' + item.code + ')?')) return;
                    btn.disabled = true;
                    btn.textContent = 'Menghapus...';
                    request(baseUrl + '/' + id, 'DELETE')
                        .then(function (res) {
                            if (!res.ok) { showToast(firstError(res.json, 'Gagal menghapus.')); return; }
                            showToast(res.json.message || 'Customer dihapus.');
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
                var phone = phoneInput.value.trim();

                if (!name) {
                    formError.textContent = 'Nama customer wajib diisi.';
                    formError.hidden = false;
                    return;
                }

                var btn = this;
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';

                var editing = state.editingId !== null;
                request(editing ? baseUrl + '/' + state.editingId : storeUrl, editing ? 'PUT' : 'POST', {
                    name: name,
                    phone: phone || null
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

            load();
        });
    </script>
@endpush
