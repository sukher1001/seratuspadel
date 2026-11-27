@extends('layouts.default')

@section('content')
    <style>
        .mst-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            margin-bottom: 1rem;
        }
        .mst-toolbar h5 {
            margin: 0;
            font-weight: 600;
        }
        .mst-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            padding: 1rem;
        }
        .mst-modal-overlay[hidden] {
            display: none;
        }
        .mst-modal {
            background: #fff;
            border-radius: 8px;
            width: 100%;
            max-width: 26rem;
            padding: 1.25rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .2);
        }
        .mst-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: .75rem;
        }
        .mst-modal-head h5 {
            margin: 0;
            font-weight: 600;
        }
        .mst-modal-close {
            border: 0;
            background: none;
            font-size: 1.5rem;
            line-height: 1;
            color: #828690;
            cursor: pointer;
        }
        .mst-field {
            margin-bottom: .75rem;
        }
        .mst-field label {
            display: block;
            font-size: .8125rem;
            font-weight: 600;
            margin-bottom: .25rem;
        }
        .mst-field .mst-hint {
            display: block;
            font-size: .75rem;
            color: #828690;
            margin-top: .25rem;
        }
        .mst-input {
            width: 100%;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: .5rem .75rem;
            font-size: .875rem;
            color: #3e4954;
            background: #fff;
        }
        .mst-input:focus {
            outline: none;
            border-color: #1D442E;
        }
        .mst-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .75rem;
        }
        .mst-editing-banner {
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
        .mst-editing-banner[hidden] {
            display: none;
        }
        .mst-editing-banner button {
            border: 1px solid #ffd591;
            background: #fff;
            border-radius: 4px;
            font-size: .75rem;
            padding: .25rem .5rem;
            cursor: pointer;
            color: #874d00;
            white-space: nowrap;
        }
        .mst-form-error {
            background: #EAF3ED;
            border: 1px solid #B9D6C4;
            color: #1D442E;
            border-radius: 6px;
            padding: .5rem .75rem;
            font-size: .8125rem;
            margin-bottom: .75rem;
        }
        .mst-form-error[hidden] {
            display: none;
        }
        .mst-form-actions {
            display: flex;
            gap: .5rem;
            justify-content: flex-end;
        }
        .mst-btn-primary {
            border: 1px solid #1D442E;
            background: #1D442E;
            color: #fff;
            border-radius: 6px;
            padding: .5rem 1.25rem;
            font-size: .875rem;
            cursor: pointer;
            white-space: nowrap;
        }
        .mst-btn-primary:hover {
            background: #163523;
        }
        .mst-btn-secondary {
            border: 1px solid #e0e0e0;
            background: #fff;
            color: #3e4954;
            border-radius: 6px;
            padding: .5rem 1.25rem;
            font-size: .875rem;
            cursor: pointer;
        }
        .mst-mini-btn {
            border: 1px solid #e0e0e0;
            background: #fff;
            border-radius: 4px;
            font-size: .75rem;
            padding: .25rem .625rem;
            color: #3e4954;
            cursor: pointer;
            margin-right: .25rem;
        }
        .mst-mini-btn:hover {
            border-color: #1D442E;
            color: #1D442E;
        }
        .mst-mini-btn.danger {
            color: #1D442E;
            border-color: #B9D6C4;
        }
        .mst-mini-btn.danger:hover {
            background: #EAF3ED;
        }
        .mst-toast {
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
        .mst-toast[hidden] {
            display: none;
        }
        .mst-time-nowrap {
            white-space: nowrap;
        }
    </style>

    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Jam Operasional</h4>
                    <p class="mb-0">Master data jam operasional dan hari libur.</p>
                </div>
            </div>
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Master Data</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Jam Operasional</a></li>
                </ol>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div class="mst-toolbar">
                            <h5>Jam Operasional</h5>
                            <button type="button" class="mst-btn-primary" id="oh-add">+ Tambah Jam</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 3rem;">No</th>
                                        <th>Hari</th>
                                        <th>Jam Buka</th>
                                        <th>Jam Tutup</th>
                                        <th style="width: 1%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="oh-tbody">
                                    <tr><td colspan="5" class="text-muted">Memuat...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div class="mst-toolbar">
                            <h5>Hari Libur</h5>
                            <button type="button" class="mst-btn-primary" id="hl-add">+ Tambah Hari Libur</button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th style="width: 3rem;">No</th>
                                        <th>Tanggal</th>
                                        <th>Nama</th>
                                        <th style="width: 1%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="hl-tbody">
                                    <tr><td colspan="4" class="text-muted">Memuat...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal jam operasional --}}
    <div class="mst-modal-overlay" id="oh-modal" hidden>
        <div class="mst-modal">
            <div class="mst-modal-head">
                <h5 id="oh-modal-title">Tambah Jam Operasional</h5>
                <button type="button" class="mst-modal-close" id="oh-modal-close" aria-label="Tutup">&times;</button>
            </div>

            <div class="mst-editing-banner" id="oh-edit-banner" hidden>
                <span>Sedang mengedit <strong id="oh-edit-range"></strong></span>
                <button type="button" id="oh-edit-cancel">Batal edit</button>
            </div>

            <div class="mst-grid-2">
                <div class="mst-field">
                    <label for="oh-day-from">Dari hari</label>
                    <select id="oh-day-from" class="mst-input">
                        @foreach ($days as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mst-field">
                    <label for="oh-day-to">Sampai hari</label>
                    <select id="oh-day-to" class="mst-input">
                        @foreach ($days as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mst-grid-2">
                <div class="mst-field">
                    <label for="oh-open">Jam buka</label>
                    <input type="time" id="oh-open" class="mst-input">
                </div>
                <div class="mst-field">
                    <label for="oh-close">Jam tutup</label>
                    <input type="time" id="oh-close" class="mst-input">
                </div>
            </div>
            <div class="mst-form-error" id="oh-form-error" hidden></div>
            <div class="mst-form-actions">
                <button type="button" class="mst-btn-secondary" id="oh-cancel">Tutup</button>
                <button type="button" class="mst-btn-primary" id="oh-save">Simpan</button>
            </div>
        </div>
    </div>

    {{-- Modal hari libur --}}
    <div class="mst-modal-overlay" id="hl-modal" hidden>
        <div class="mst-modal">
            <div class="mst-modal-head">
                <h5 id="hl-modal-title">Tambah Hari Libur</h5>
                <button type="button" class="mst-modal-close" id="hl-modal-close" aria-label="Tutup">&times;</button>
            </div>

            <div class="mst-editing-banner" id="hl-edit-banner" hidden>
                <span>Sedang mengedit <strong id="hl-edit-name"></strong></span>
                <button type="button" id="hl-edit-cancel">Batal edit</button>
            </div>

            <div class="mst-grid-2">
                <div class="mst-field">
                    <label for="hl-start">Dari tanggal</label>
                    <input type="date" id="hl-start" class="mst-input">
                </div>
                <div class="mst-field">
                    <label for="hl-end">Sampai tanggal</label>
                    <input type="date" id="hl-end" class="mst-input">
                    <span class="mst-hint">Kosongkan jika hanya 1 hari.</span>
                </div>
            </div>
            <div class="mst-field">
                <label for="hl-name">Nama hari libur</label>
                <input type="text" id="hl-name" class="mst-input" maxlength="100" placeholder="Contoh: Tahun Baru">
            </div>
            <div class="mst-form-error" id="hl-form-error" hidden></div>
            <div class="mst-form-actions">
                <button type="button" class="mst-btn-secondary" id="hl-cancel">Tutup</button>
                <button type="button" class="mst-btn-primary" id="hl-save">Simpan</button>
            </div>
        </div>
    </div>

    {{-- Notifikasi (tanpa reload) --}}
    <div class="mst-toast" id="mst-toast" hidden></div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var csrf = document.querySelector('meta[name="csrf-token"]').content;

            var toast = document.getElementById('mst-toast');
            var toastTimer = null;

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

            // ================= Jam Operasional =================
            var hoursBody = document.getElementById('oh-tbody');
            var ohModal = document.getElementById('oh-modal');
            var ohModalTitle = document.getElementById('oh-modal-title');
            var ohEditBanner = document.getElementById('oh-edit-banner');
            var ohEditRange = document.getElementById('oh-edit-range');
            var ohDayFrom = document.getElementById('oh-day-from');
            var ohDayTo = document.getElementById('oh-day-to');
            var ohOpen = document.getElementById('oh-open');
            var ohClose = document.getElementById('oh-close');
            var ohFormError = document.getElementById('oh-form-error');
            var ohSave = document.getElementById('oh-save');

            var hoursDataUrl = '{{ route("operating-hours.data") }}';
            var hoursStoreUrl = '{{ route("operating-hours.store") }}';
            var hoursBaseUrl = '{{ url("/operating-hours") }}';

            var hours = { items: [], editingId: null };

            function renderHours() {
                hoursBody.innerHTML = '';
                if (!hours.items.length) {
                    var tr = document.createElement('tr');
                    var td = document.createElement('td');
                    td.colSpan = 5;
                    td.className = 'text-muted';
                    td.textContent = 'Belum ada jam operasional.';
                    tr.appendChild(td);
                    hoursBody.appendChild(tr);
                    return;
                }
                hours.items.forEach(function (item, i) {
                    var tr = document.createElement('tr');

                    var no = document.createElement('td');
                    no.textContent = i + 1;
                    tr.appendChild(no);

                    var hari = document.createElement('td');
                    hari.textContent = item.day_label;
                    tr.appendChild(hari);

                    var buka = document.createElement('td');
                    buka.className = 'mst-time-nowrap';
                    buka.textContent = item.open_time;
                    tr.appendChild(buka);

                    var tutup = document.createElement('td');
                    tutup.className = 'mst-time-nowrap';
                    tutup.textContent = item.close_time;
                    tr.appendChild(tutup);

                    var aksi = document.createElement('td');
                    aksi.style.whiteSpace = 'nowrap';
                    var edit = document.createElement('button');
                    edit.type = 'button';
                    edit.className = 'mst-mini-btn';
                    edit.dataset.id = item.id;
                    edit.dataset.act = 'edit';
                    edit.textContent = 'Edit';
                    var hapus = document.createElement('button');
                    hapus.type = 'button';
                    hapus.className = 'mst-mini-btn danger';
                    hapus.dataset.id = item.id;
                    hapus.dataset.act = 'hapus';
                    hapus.textContent = 'Hapus';
                    aksi.appendChild(edit);
                    aksi.appendChild(hapus);
                    tr.appendChild(aksi);

                    hoursBody.appendChild(tr);
                });
            }

            function loadHours() {
                return fetch(hoursDataUrl, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (json) {
                        hours.items = json.operatingHours || [];
                        renderHours();
                    })
                    .catch(function () { showToast('Gagal memuat jam operasional.'); });
            }

            function openHourModal(item) {
                hours.editingId = item ? item.id : null;
                ohModalTitle.textContent = item ? 'Edit Jam Operasional' : 'Tambah Jam Operasional';
                ohSave.textContent = item ? 'Update' : 'Simpan';
                ohDayFrom.value = String(item ? item.day_from : 1);
                ohDayTo.value = String(item ? item.day_to : 1);
                ohOpen.value = item ? item.open_time : '06:00';
                ohClose.value = item ? item.close_time : '22:00';
                ohFormError.hidden = true;
                if (item) {
                    ohEditRange.textContent = item.day_label + ' (' + item.open_time + ' – ' + item.close_time + ')';
                    ohEditBanner.hidden = false;
                } else {
                    ohEditBanner.hidden = true;
                }
                ohModal.hidden = false;
                ohDayFrom.focus();
            }

            function closeHourModal() {
                ohModal.hidden = true;
                hours.editingId = null;
            }

            document.getElementById('oh-add').addEventListener('click', function () {
                openHourModal(null);
            });

            document.getElementById('oh-edit-cancel').addEventListener('click', function () {
                openHourModal(null);
            });

            hoursBody.addEventListener('click', function (e) {
                var btn = e.target.closest('button[data-id]');
                if (!btn) return;
                var id = +btn.dataset.id;
                var item = hours.items.find(function (x) { return x.id === id; });
                if (!item) return;

                if (btn.dataset.act === 'edit') {
                    openHourModal(item);
                    return;
                }

                if (btn.dataset.act === 'hapus') {
                    if (!confirm('Hapus jam operasional ' + item.day_label + ' (' + item.open_time + ' – ' + item.close_time + ')?')) return;
                    request(hoursBaseUrl + '/' + id, 'DELETE')
                        .then(function (res) {
                            if (!res.ok) { showToast(firstError(res.json, 'Gagal menghapus.')); return; }
                            showToast(res.json.message || 'Jam operasional dihapus.');
                            loadHours();
                        })
                        .catch(function () { showToast('Terjadi kesalahan jaringan.'); });
                }
            });

            ohSave.addEventListener('click', function () {
                var dayFrom = +ohDayFrom.value;
                var dayTo = +ohDayTo.value;
                var open = ohOpen.value;
                var close = ohClose.value;

                if (dayTo < dayFrom) {
                    ohFormError.textContent = 'Hari selesai tidak boleh sebelum hari mulai.';
                    ohFormError.hidden = false;
                    return;
                }
                if (!open || !close) {
                    ohFormError.textContent = 'Jam buka dan jam tutup wajib diisi.';
                    ohFormError.hidden = false;
                    return;
                }
                if (close <= open) {
                    ohFormError.textContent = 'Jam tutup harus lebih besar dari jam buka.';
                    ohFormError.hidden = false;
                    return;
                }

                var btn = this;
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';

                var editing = hours.editingId !== null;
                request(editing ? hoursBaseUrl + '/' + hours.editingId : hoursStoreUrl, editing ? 'PUT' : 'POST', {
                    day_from: dayFrom,
                    day_to: dayTo,
                    open_time: open,
                    close_time: close
                })
                .then(function (res) {
                    if (res.ok) {
                        closeHourModal();
                        showToast(res.json.message || 'Tersimpan.');
                        loadHours();
                    } else {
                        ohFormError.textContent = firstError(res.json, 'Gagal menyimpan.');
                        ohFormError.hidden = false;
                    }
                })
                .catch(function () {
                    ohFormError.textContent = 'Terjadi kesalahan jaringan.';
                    ohFormError.hidden = false;
                })
                .finally(function () {
                    btn.disabled = false;
                    btn.textContent = hours.editingId !== null ? 'Update' : 'Simpan';
                });
            });

            document.getElementById('oh-cancel').addEventListener('click', closeHourModal);
            document.getElementById('oh-modal-close').addEventListener('click', closeHourModal);
            ohModal.addEventListener('click', function (e) {
                if (e.target === ohModal) closeHourModal();
            });

            // ================= Hari Libur =================
            var holidaysBody = document.getElementById('hl-tbody');
            var hlModal = document.getElementById('hl-modal');
            var hlModalTitle = document.getElementById('hl-modal-title');
            var hlEditBanner = document.getElementById('hl-edit-banner');
            var hlEditName = document.getElementById('hl-edit-name');
            var hlStart = document.getElementById('hl-start');
            var hlEnd = document.getElementById('hl-end');
            var hlName = document.getElementById('hl-name');
            var hlFormError = document.getElementById('hl-form-error');
            var hlSave = document.getElementById('hl-save');

            var holidaysDataUrl = '{{ route("holidays.data") }}';
            var holidaysStoreUrl = '{{ route("holidays.store") }}';
            var holidaysBaseUrl = '{{ url("/holidays") }}';

            var holidays = { items: [], editingId: null };

            function renderHolidays() {
                holidaysBody.innerHTML = '';
                if (!holidays.items.length) {
                    var tr = document.createElement('tr');
                    var td = document.createElement('td');
                    td.colSpan = 4;
                    td.className = 'text-muted';
                    td.textContent = 'Belum ada hari libur.';
                    tr.appendChild(td);
                    holidaysBody.appendChild(tr);
                    return;
                }
                holidays.items.forEach(function (item, i) {
                    var tr = document.createElement('tr');

                    var no = document.createElement('td');
                    no.textContent = i + 1;
                    tr.appendChild(no);

                    var tanggal = document.createElement('td');
                    tanggal.textContent = item.date_label;
                    tr.appendChild(tanggal);

                    var nama = document.createElement('td');
                    nama.textContent = item.name;
                    tr.appendChild(nama);

                    var aksi = document.createElement('td');
                    aksi.style.whiteSpace = 'nowrap';
                    var edit = document.createElement('button');
                    edit.type = 'button';
                    edit.className = 'mst-mini-btn';
                    edit.dataset.id = item.id;
                    edit.dataset.act = 'edit';
                    edit.textContent = 'Edit';
                    var hapus = document.createElement('button');
                    hapus.type = 'button';
                    hapus.className = 'mst-mini-btn danger';
                    hapus.dataset.id = item.id;
                    hapus.dataset.act = 'hapus';
                    hapus.textContent = 'Hapus';
                    aksi.appendChild(edit);
                    aksi.appendChild(hapus);
                    tr.appendChild(aksi);

                    holidaysBody.appendChild(tr);
                });
            }

            function loadHolidays() {
                return fetch(holidaysDataUrl, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (json) {
                        holidays.items = json.holidays || [];
                        renderHolidays();
                    })
                    .catch(function () { showToast('Gagal memuat hari libur.'); });
            }

            function openHolidayModal(item) {
                holidays.editingId = item ? item.id : null;
                hlModalTitle.textContent = item ? 'Edit Hari Libur' : 'Tambah Hari Libur';
                hlSave.textContent = item ? 'Update' : 'Simpan';
                hlStart.value = item ? item.start_date : '';
                hlEnd.value = item ? (item.end_date || '') : '';
                hlName.value = item ? item.name : '';
                hlFormError.hidden = true;
                if (item) {
                    hlEditName.textContent = item.name + ' (' + item.date_label + ')';
                    hlEditBanner.hidden = false;
                } else {
                    hlEditBanner.hidden = true;
                }
                hlModal.hidden = false;
                hlStart.focus();
            }

            function closeHolidayModal() {
                hlModal.hidden = true;
                holidays.editingId = null;
            }

            document.getElementById('hl-add').addEventListener('click', function () {
                openHolidayModal(null);
            });

            document.getElementById('hl-edit-cancel').addEventListener('click', function () {
                openHolidayModal(null);
            });

            holidaysBody.addEventListener('click', function (e) {
                var btn = e.target.closest('button[data-id]');
                if (!btn) return;
                var id = +btn.dataset.id;
                var item = holidays.items.find(function (x) { return x.id === id; });
                if (!item) return;

                if (btn.dataset.act === 'edit') {
                    openHolidayModal(item);
                    return;
                }

                if (btn.dataset.act === 'hapus') {
                    if (!confirm('Hapus hari libur "' + item.name + '"?')) return;
                    request(holidaysBaseUrl + '/' + id, 'DELETE')
                        .then(function (res) {
                            if (!res.ok) { showToast(firstError(res.json, 'Gagal menghapus.')); return; }
                            showToast(res.json.message || 'Hari libur dihapus.');
                            loadHolidays();
                        })
                        .catch(function () { showToast('Terjadi kesalahan jaringan.'); });
                }
            });

            hlSave.addEventListener('click', function () {
                var start = hlStart.value;
                var end = hlEnd.value;
                var name = hlName.value.trim();

                if (!start) {
                    hlFormError.textContent = 'Tanggal mulai wajib diisi.';
                    hlFormError.hidden = false;
                    return;
                }
                if (end && end < start) {
                    hlFormError.textContent = 'Tanggal selesai tidak boleh sebelum tanggal mulai.';
                    hlFormError.hidden = false;
                    return;
                }
                if (!name) {
                    hlFormError.textContent = 'Nama hari libur wajib diisi.';
                    hlFormError.hidden = false;
                    return;
                }

                var btn = this;
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';

                var editing = holidays.editingId !== null;
                request(editing ? holidaysBaseUrl + '/' + holidays.editingId : holidaysStoreUrl, editing ? 'PUT' : 'POST', {
                    start_date: start,
                    end_date: end || null,
                    name: name
                })
                .then(function (res) {
                    if (res.ok) {
                        closeHolidayModal();
                        showToast(res.json.message || 'Tersimpan.');
                        loadHolidays();
                    } else {
                        hlFormError.textContent = firstError(res.json, 'Gagal menyimpan.');
                        hlFormError.hidden = false;
                    }
                })
                .catch(function () {
                    hlFormError.textContent = 'Terjadi kesalahan jaringan.';
                    hlFormError.hidden = false;
                })
                .finally(function () {
                    btn.disabled = false;
                    btn.textContent = holidays.editingId !== null ? 'Update' : 'Simpan';
                });
            });

            document.getElementById('hl-cancel').addEventListener('click', closeHolidayModal);
            document.getElementById('hl-modal-close').addEventListener('click', closeHolidayModal);
            hlModal.addEventListener('click', function (e) {
                if (e.target === hlModal) closeHolidayModal();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key !== 'Escape') return;
                if (!hlModal.hidden) closeHolidayModal();
                if (!ohModal.hidden) closeHourModal();
            });

            loadHours();
            loadHolidays();
        });
    </script>
@endpush
