@extends('layouts.default')

@section('content')
    <style>
        .bk-tabs {
            display: inline-flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .375rem;
            list-style: none;
            padding: .375rem;
            margin: 0 0 1.25rem;
            background: #f1f3f7;
            border: 1px solid #e3e7ee;
            border-radius: 999px;
            max-width: 100%;
        }
        .bk-tabs li {
            display: flex;
        }
        .bk-tab {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            border: 1px solid transparent;
            border-radius: 999px;
            background: transparent;
            padding: .625rem 1.25rem;
            font-size: .9375rem;
            font-weight: 600;
            color: #5c6670;
            cursor: pointer;
            transition: all .15s ease-in-out;
        }
        .bk-tab i {
            font-size: 1.0625rem;
        }
        .bk-tab:hover {
            background: #fff;
            color: #1D442E;
            border-color: #B9D6C4;
        }
        .bk-tab.active {
            background: #1D442E;
            border-color: #1D442E;
            color: #fff;
            box-shadow: 0 4px 14px rgba(29, 68, 46, .35);
        }
        .bk-tab.active:hover {
            background: #163523;
            color: #fff;
        }
        .bk-tabs.busy {
            pointer-events: none;
        }
        .bk-tab.loading {
            opacity: .9;
            cursor: progress;
        }
        .bk-tab.loading::after {
            content: "";
            width: .75rem;
            height: .75rem;
            border: 2px solid currentColor;
            border-right-color: transparent;
            border-radius: 50%;
            margin-left: .125rem;
            animation: bk-spin .7s linear infinite;
        }
        .bk-loading {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .8125rem;
            color: #828690;
            margin-bottom: .75rem;
        }
        .bk-loading[hidden] {
            display: none;
        }
        .bk-spinner {
            width: .875rem;
            height: .875rem;
            border: 2px solid #e6e9ee;
            border-top-color: #1D442E;
            border-radius: 50%;
            animation: bk-spin .7s linear infinite;
        }
        .bk-mini-btn:disabled {
            opacity: .6;
            cursor: progress;
        }
        @keyframes bk-spin {
            to {
                transform: rotate(360deg);
            }
        }
        .bk-tabs-empty {
            background: #eef2f7;
            border: 1px dashed #cbd5e1;
            color: #475569;
            border-radius: 6px;
            padding: .625rem .875rem;
            font-size: .8125rem;
            margin-bottom: 1rem;
        }
        .bk-active-court {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: #EAF3ED;
            border: 1px solid #B9D6C4;
            color: #1D442E;
            border-radius: 999px;
            padding: .375rem .875rem;
            font-size: .8125rem;
            margin-bottom: .875rem;
        }
        .bk-active-court i {
            font-size: .9375rem;
        }
        .bk-active-court strong {
            font-weight: 700;
        }
        .bk-head {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-bottom: 1rem;
        }
        .bk-head h4 {
            margin: 0;
            flex: 1;
            text-align: center;
            font-weight: 600;
        }
        .bk-nav {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            color: #3e4954;
            font-size: 1.25rem;
            line-height: 1;
            text-decoration: none;
        }
        .bk-nav:hover {
            background: #1D442E;
            border-color: #1D442E;
            color: #fff;
        }
        .bk-today-link {
            font-size: .8125rem;
            color: #1D442E;
            text-decoration: none;
            white-space: nowrap;
        }
        .bk-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: .375rem;
        }
        .bk-dow {
            margin-bottom: .375rem;
        }
        .bk-dow div {
            text-align: center;
            font-size: .75rem;
            font-weight: 600;
            color: #828690;
            padding: .25rem 0;
        }
        .bk-day {
            border: 1px solid #eef0f3;
            background: #fff;
            border-radius: 6px;
            padding: .625rem 0;
            text-align: center;
            font-size: .875rem;
            color: #3e4954;
            cursor: pointer;
            transition: all .15s ease-in-out;
        }
        .bk-day:hover {
            border-color: #1D442E;
            color: #1D442E;
        }
        .bk-day.muted {
            color: #c8cdd4;
            background: #fafbfc;
        }
        .bk-day.today {
            border-color: #1D442E;
            color: #1D442E;
            font-weight: 700;
        }
        .bk-day.holiday {
            position: relative;
            background: #fff8e6;
            border-color: #ffe0a3;
            color: #8a5a00;
        }
        .bk-day.holiday.muted {
            background: #fffdf7;
        }
        .bk-day.holiday.selected {
            background: #1D442E;
            border-color: #1D442E;
            color: #fff;
        }
        .bk-holiday-mark {
            position: absolute;
            top: .1875rem;
            right: .25rem;
            font-size: .5rem;
            line-height: 1;
            color: #d97706;
        }
        .bk-day.holiday.selected .bk-holiday-mark {
            color: #fff;
        }
        .bk-day.closed {
            background: #eef2f7;
            border-color: #cbd5e1;
            color: #64748b;
        }
        .bk-day.closed.muted {
            background: #f8fafc;
        }
        .bk-day.closed.selected {
            background: #1D442E;
            border-color: #1D442E;
            color: #fff;
        }
        .bk-legend {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .375rem 1rem;
            font-size: .75rem;
            color: #6b7280;
            margin: .75rem 0 0;
        }
        .bk-legend > span {
            display: inline-flex;
            align-items: center;
            gap: .375rem;
        }
        .bk-legend .flaticon-star {
            font-size: .625rem;
            color: #d97706;
        }
        .bk-legend-closed {
            display: inline-block;
            width: .75rem;
            height: .75rem;
            border-radius: 3px;
            border: 1px solid #cbd5e1;
            background: #eef2f7;
        }
        .bk-day.selected {
            background: #1D442E;
            border-color: #1D442E;
            color: #fff;
            font-weight: 700;
        }
        .bk-selected-title {
            font-weight: 600;
            margin-bottom: .25rem;
        }
        .bk-selected-sub {
            font-size: .8125rem;
            color: #828690;
            margin-bottom: 1rem;
        }
        .bk-hours {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: .5rem;
        }
        .bk-hours-empty {
            grid-column: 1 / -1;
            border: 1px dashed #B9D6C4;
            background: #EAF3ED;
            color: #1D442E;
            border-radius: 6px;
            padding: .75rem;
            font-size: .8125rem;
            margin: 0;
        }
        .bk-hours-empty.holiday {
            border-color: #ffe0a3;
            background: #fff8e6;
            color: #8a5a00;
        }
        .bk-hours-empty.holiday .flaticon-star {
            font-size: .625rem;
            color: #d97706;
            margin-right: .375rem;
        }
        .bk-hours-empty.closed {
            border-color: #cbd5e1;
            background: #eef2f7;
            color: #475569;
        }
        .bk-closed-mark {
            display: inline-block;
            position: relative;
            width: .875rem;
            height: .875rem;
            border: 1.5px solid #64748b;
            border-radius: 50%;
            margin-right: .375rem;
            vertical-align: -2px;
        }
        .bk-closed-mark::after {
            content: "";
            position: absolute;
            top: 50%;
            left: -1.5px;
            right: -1.5px;
            height: 1.5px;
            margin-top: -.75px;
            background: #64748b;
            transform: rotate(-45deg);
        }
        .bk-hour {
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: .5rem 0;
            text-align: center;
            font-size: .875rem;
            color: #3e4954;
            background: #fff;
            cursor: pointer;
            width: 100%;
            transition: all .15s ease-in-out;
        }
        .bk-hour:hover {
            border-color: #1D442E;
            color: #1D442E;
        }
        .bk-hour.booked {
            background: #EAF3ED;
            border-color: #B9D6C4;
        }
        .bk-booked-label {
            display: block;
            font-size: .625rem;
            color: #1D442E;
            line-height: 1.2;
            margin-top: .125rem;
        }
        .bk-booking-list {
            font-size: .8125rem;
        }
        .bk-booking-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            border: 1px solid #eef0f3;
            border-radius: 6px;
            padding: .5rem .75rem;
            margin-bottom: .5rem;
            cursor: pointer;
            transition: border-color .15s ease-in-out;
        }
        .bk-booking-item:hover {
            border-color: #1D442E;
        }
        .bk-detail-value {
            font-size: .9375rem;
            color: #3e4954;
        }
        .bk-booking-item strong {
            color: #1D442E;
        }
        .bk-booking-item .bk-booking-desc {
            color: #828690;
        }
        .bk-field {
            margin-bottom: .75rem;
        }
        .bk-field label {
            display: block;
            font-size: .8125rem;
            font-weight: 600;
            margin-bottom: .25rem;
        }
        .bk-input {
            width: 100%;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: .5rem .75rem;
            font-size: .875rem;
            color: #3e4954;
            background: #fff;
        }
        .bk-input:focus {
            outline: none;
            border-color: #1D442E;
        }
        .bk-form-error {
            background: #EAF3ED;
            border: 1px solid #B9D6C4;
            color: #1D442E;
            border-radius: 6px;
            padding: .5rem .75rem;
            font-size: .8125rem;
            margin-bottom: .75rem;
        }
        .bk-form-actions {
            display: flex;
            gap: .5rem;
            justify-content: flex-end;
        }
        .bk-btn-primary {
            border: 1px solid #1D442E;
            background: #1D442E;
            color: #fff;
            border-radius: 6px;
            padding: .5rem 1.25rem;
            font-size: .875rem;
            cursor: pointer;
        }
        .bk-btn-primary:hover {
            background: #163523;
        }
        .bk-btn-secondary {
            border: 1px solid #e0e0e0;
            background: #fff;
            color: #3e4954;
            border-radius: 6px;
            padding: .5rem 1.25rem;
            font-size: .875rem;
            cursor: pointer;
        }
        .bk-btn-primary:disabled,
        .bk-btn-secondary:disabled {
            opacity: .5;
            cursor: not-allowed;
        }
        .bk-toast {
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
        .bk-toast[hidden] {
            display: none;
        }
        .bk-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            padding: 1rem;
        }
        .bk-modal-overlay[hidden] {
            display: none;
        }
        .bk-modal {
            background: #fff;
            border-radius: 8px;
            width: 100%;
            max-width: 22rem;
            padding: 1.25rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, .2);
        }
        .bk-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: .25rem;
        }
        .bk-modal-head h5 {
            margin: 0;
            font-weight: 600;
        }
        .bk-modal-close {
            border: 0;
            background: none;
            font-size: 1.5rem;
            line-height: 1;
            color: #828690;
            cursor: pointer;
        }
        .bk-related-item.editing {
            border-color: #1D442E;
            background: #EAF3ED;
        }
        .bk-editing-banner {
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
        .bk-editing-banner[hidden] {
            display: none;
        }
        .bk-editing-banner button {
            border: 1px solid #ffd591;
            background: #fff;
            border-radius: 4px;
            font-size: .75rem;
            padding: .25rem .5rem;
            cursor: pointer;
            color: #874d00;
            white-space: nowrap;
        }
        .bk-related-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            border: 1px solid #eef0f3;
            border-radius: 6px;
            padding: .5rem .75rem;
            margin-bottom: .5rem;
            font-size: .8125rem;
        }
        .bk-related-item strong {
            color: #1D442E;
        }
        .bk-related-desc {
            color: #828690;
            font-size: .75rem;
        }
        .bk-related-actions {
            display: flex;
            gap: .375rem;
            flex-shrink: 0;
        }
        .bk-mini-btn {
            border: 1px solid #e0e0e0;
            background: #fff;
            border-radius: 4px;
            font-size: .75rem;
            padding: .25rem .625rem;
            color: #3e4954;
            cursor: pointer;
        }
        .bk-mini-btn:hover {
            border-color: #1D442E;
            color: #1D442E;
        }
        .bk-mini-btn.danger {
            color: #1D442E;
            border-color: #B9D6C4;
        }
        .bk-mini-btn.danger:hover {
            background: #EAF3ED;
        }
        .bk-modal-wide {
            max-width: 46rem;
        }
        .bk-modal-detail {
            max-width: 60rem;
            max-height: 88vh;
            overflow-y: auto;
        }
        .bk-detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: .75rem 1rem;
            margin-top: .5rem;
        }
        .bk-detail-full {
            grid-column: 1 / -1;
        }
        .bk-detail-section {
            margin-top: .75rem;
            padding-top: .75rem;
            border-top: 1px solid #eef0f3;
        }
        .bk-detail-section h6 {
            font-size: .875rem;
            font-weight: 700;
            color: #1D442E;
            margin-bottom: .5rem;
        }
        .bk-detail-section table {
            font-size: .8125rem;
            margin-bottom: 0;
        }
        .bk-detail-status {
            font-size: .75rem;
            font-weight: 600;
            padding: .25rem .625rem;
            border-radius: 99px;
            background: #fff7e6;
            color: #874d00;
            margin-left: auto;
            margin-right: .5rem;
        }
        .bk-detail-status.approved {
            background: #EAF3ED;
            color: #1D442E;
        }
        .bk-detail-status.cancelled {
            background: #f2f3f5;
            color: #828690;
        }
        .bk-detail-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
            justify-content: flex-end;
            margin-top: 1rem;
        }
        @media (max-width: 640px) {
            .bk-modal-detail { max-height: 92vh; }
            .bk-detail-grid { grid-template-columns: 1fr; }
            .bk-detail-actions { justify-content: stretch; }
            .bk-detail-actions button { flex: 1 1 auto; }
        }
        .bk-customer-pick {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: .125rem;
            text-align: left;
            border: 1px solid #e0e0e0;
            background: #fff;
            border-radius: 6px;
            padding: .5rem .75rem;
            cursor: pointer;
            transition: border-color .15s ease-in-out;
        }
        .bk-customer-pick:hover {
            border-color: #1D442E;
        }
        .bk-customer-value {
            font-size: .875rem;
            color: #3e4954;
            font-weight: 600;
        }
        .bk-customer-value.empty {
            color: #828690;
            font-weight: 400;
        }
        .bk-customer-hint {
            font-size: .6875rem;
            color: #a1a9b3;
        }
        .bk-customer-clear {
            border: 0;
            background: none;
            color: #1D442E;
            font-size: .75rem;
            padding: 0;
            margin-top: .25rem;
            cursor: pointer;
        }
        .bk-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .75rem;
        }
        .bk-customer-pager {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: .5rem;
            font-size: .8125rem;
            color: #828690;
        }
        .bk-customer-pager button {
            border: 1px solid #e0e0e0;
            background: #fff;
            border-radius: 4px;
            font-size: .75rem;
            padding: .25rem .625rem;
            color: #3e4954;
            cursor: pointer;
        }
        .bk-customer-pager button:hover:not(:disabled) {
            border-color: #1D442E;
            color: #1D442E;
        }
        .bk-customer-pager button:disabled {
            opacity: .5;
            cursor: default;
        }
        .bk-cust-code {
            display: inline-block;
            background: #eef2f7;
            border: 1px solid #dbe3ec;
            border-radius: 4px;
            padding: .0625rem .5rem;
            font-size: .75rem;
            font-weight: 600;
            color: #475569;
            white-space: nowrap;
        }
        @media (max-width: 575px) {
            .bk-2col {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 575px) {
            .bk-tabs {
                display: flex;
                width: 100%;
                border-radius: 14px;
            }
            .bk-tab {
                flex: 1 1 auto;
                justify-content: center;
                padding: .5rem .875rem;
            }
            .bk-hours {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>

    <div class="container-fluid">
        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Bookingan</h4>
                    <p class="mb-0">Pilih tanggal, lalu lihat daftar jam yang tersedia.</p>
                </div>
            </div>
            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="javascript:void(0)">Bookingan</a></li>
                    <li class="breadcrumb-item active"><a href="javascript:void(0)">Kalender</a></li>
                </ol>
            </div>
        </div>

        @if ($courtTypes->isEmpty())
            <p class="bk-tabs-empty">Belum ada jenis lapangan. Tambahkan dulu di Master Data → Jenis Lapangan.</p>
        @else
            <ul class="bk-tabs" id="bk-tabs">
                @foreach ($courtTypes as $court)
                    <li>
                        <button type="button"
                                class="bk-tab{{ $loop->first ? ' active' : '' }}"
                                data-id="{{ $court->id }}">
                            <i class="la la-table-tennis"></i>
                            {{ $court->name }}
                        </button>
                    </li>
                @endforeach
            </ul>
        @endif

        <div class="row">
            <div class="col-xl-8">
                <div class="card">
                    <div class="card-body">
                        <div class="bk-head">
                            <a class="bk-nav" href="{{ route('dashboard', ['bulan' => $prev]) }}" aria-label="Bulan sebelumnya">&#8249;</a>
                            <h4>{{ $current->locale('id')->translatedFormat('F Y') }}</h4>
                            <a class="bk-nav" href="{{ route('dashboard', ['bulan' => $next]) }}" aria-label="Bulan berikutnya">&#8250;</a>
                            <a class="bk-today-link" href="{{ route('dashboard') }}">Hari ini</a>
                        </div>

                        <div class="bk-grid bk-dow">
                            <div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div><div>Min</div>
                        </div>

                        <div class="bk-grid" id="bk-grid">
                            @foreach ($weeks as $week)
                                @foreach ($week as $day)
                                    @php
                                        $dateKey = $day->format('Y-m-d');
                                        $holidayName = $holidayDates[$dateKey] ?? null;
                                        $isClosed = isset($closedDates[$dateKey]);
                                    @endphp
                                    <button type="button"
                                            class="bk-day{{ $day->month === $current->month && $day->year === $current->year ? '' : ' muted' }}{{ $day->isSameDay($today) ? ' today' : '' }}{{ $holidayName ? ' holiday' : '' }}{{ $isClosed ? ' closed' : '' }}"
                                            data-date="{{ $dateKey }}"
                                            @if ($holidayName) title="Libur: {{ $holidayName }}" @elseif ($isClosed) title="Lapangan tutup" @endif>
                                        @if ($holidayName)
                                            <span class="bk-holiday-mark"><i class="flaticon-star"></i></span>
                                        @endif
                                        {{ $day->day }}
                                    </button>
                                @endforeach
                            @endforeach
                        </div>

                        <p class="bk-legend">
                            <span><i class="flaticon-star"></i> Bintang = hari libur</span>
                            <span><span class="bk-legend-closed"></span> Biru-abu = lapangan tutup</span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card">
                    <div class="card-body">
                        <div class="bk-active-court">
                            <i class="la la-table-tennis"></i>
                            Lapangan aktif: <strong id="bk-active-court">{{ $courtTypes->first()->name ?? '-' }}</strong>
                        </div>
                        <h5 class="bk-selected-title" id="bk-selected-title">Pilih tanggal</h5>
                        <p class="bk-selected-sub">Klik tanggal, lalu klik jam untuk membuat booking.</p>
                        <div class="bk-loading" id="bk-loading" hidden>
                            <span class="bk-spinner"></span> Memuat jadwal...
                        </div>
                        <div class="bk-hours" id="bk-hours"></div>

                        <hr>

                        <h6 class="bk-selected-title" style="font-size: .9375rem;">Booking tanggal ini</h6>
                        <div class="bk-booking-list" id="bk-booking-list">
                            <p class="bk-selected-sub mb-0">Belum ada booking.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal: form booking (dari jam - sampai jam) + booking terkait di jam ini --}}
    <div class="bk-modal-overlay" id="bk-modal" hidden>
        <div class="bk-modal bk-modal-wide">
            <div class="bk-modal-head">
                <h5 id="bk-modal-title">Buat Booking</h5>
                <button type="button" class="bk-modal-close" id="bk-modal-close" aria-label="Tutup">&times;</button>
            </div>

            <div id="bk-related" hidden>
                <p class="bk-selected-sub" style="margin-bottom: .5rem;"><strong>Booking di jam ini:</strong></p>
                <div id="bk-related-list"></div>
                <hr>
            </div>

            <div class="bk-editing-banner" id="bk-edit-banner" hidden>
                <span>Sedang mengedit booking <strong id="bk-edit-range"></strong></span>
                <button type="button" id="bk-edit-cancel">Batal edit</button>
            </div>

            <p class="bk-selected-sub">Tanggal: <strong id="bk-form-date"></strong><br>Lapangan: <strong id="bk-form-court"></strong></p>
            <div class="bk-2col">
                <div class="bk-field">
                    <label for="bk-start">Dari jam</label>
                    <input type="time" id="bk-start" class="bk-input">
                </div>
                <div class="bk-field">
                    <label for="bk-end">Sampai jam</label>
                    <input type="time" id="bk-end" class="bk-input">
                </div>
            </div>
            <div class="bk-2col">
                <div class="bk-field">
                    <label for="bk-desc">Deskripsi (opsional)</label>
                    <textarea id="bk-desc" rows="2" class="bk-input" placeholder="Contoh: Booking lapangan 1"></textarea>
                </div>
                <div class="bk-field">
                    <label>Customer (opsional)</label>
                    <button type="button" class="bk-customer-pick" id="bk-customer-pick">
                        <span class="bk-customer-value empty" id="bk-customer-label">Pilih customer</span>
                        <span class="bk-customer-hint">Klik untuk mencari nama / kode / no. HP</span>
                    </button>
                    <button type="button" class="bk-customer-clear" id="bk-customer-clear" hidden>Hapus pilihan customer</button>
                </div>
            </div>
            <div class="bk-form-error" id="bk-form-error" hidden></div>
            <div class="bk-form-actions">
                <button type="button" class="bk-btn-secondary" id="bk-cancel">Tutup</button>
                <button type="button" class="bk-btn-primary" id="bk-save">Simpan</button>
            </div>
        </div>
    </div>

    {{-- Modal detail booking (muncul saat item list diklik) --}}
    <div class="bk-modal-overlay" id="bk-detail-modal" hidden>
        <div class="bk-modal bk-modal-detail">
            <div class="bk-modal-head">
                <h5>Detail Booking</h5>
                <span class="bk-detail-status" id="bk-detail-status">Pending</span>
                <button type="button" class="bk-modal-close" id="bk-detail-close" aria-label="Tutup">&times;</button>
            </div>

            <div class="bk-detail-grid">
                <div class="bk-field">
                    <label>Tanggal</label>
                    <div class="bk-detail-value" id="bk-detail-date"></div>
                </div>
                <div class="bk-field">
                    <label>Jam</label>
                    <div class="bk-detail-value" id="bk-detail-time"></div>
                </div>
                <div class="bk-field">
                    <label>Lapangan</label>
                    <div class="bk-detail-value" id="bk-detail-court"></div>
                </div>
                <div class="bk-field">
                    <label>Invoice / Transaksi</label>
                    <div class="bk-detail-value" id="bk-detail-invoice"></div>
                </div>
                <div class="bk-field">
                    <label>Customer</label>
                    <button type="button" class="bk-customer-pick" id="bk-detail-customer-pick">
                        <span class="bk-customer-value empty" id="bk-detail-customer">Pilih customer</span>
                        <span class="bk-customer-hint">Klik untuk mencari nama / kode / no. HP</span>
                    </button>
                    <button type="button" class="bk-customer-clear" id="bk-detail-customer-clear" hidden>Hapus pilihan customer</button>
                </div>
                <div class="bk-field">
                    <label>Total transaksi</label>
                    <div class="bk-detail-value" id="bk-detail-total"></div>
                </div>
                <div class="bk-field bk-detail-full">
                    <label for="bk-detail-desc">Deskripsi</label>
                    <textarea id="bk-detail-desc" rows="3" class="bk-input" placeholder="Catatan booking..."></textarea>
                </div>
            </div>

            <div class="bk-detail-section">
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
                        <tbody id="bk-detail-items"></tbody>
                    </table>
                </div>
            </div>

            <div class="bk-form-error" id="bk-detail-error" hidden></div>
            <div class="bk-detail-actions">
                <button type="button" class="bk-btn-secondary" id="bk-detail-tutup">Tutup</button>
                <button type="button" class="bk-btn-secondary" id="bk-detail-delete">Hapus</button>
                <button type="button" class="bk-btn-secondary" id="bk-detail-cancel">Batalkan</button>
                <button type="button" class="bk-btn-primary" id="bk-detail-save">Simpan Perubahan</button>
                <button type="button" class="bk-btn-primary" id="bk-detail-complete">Selesaikan</button>
            </div>
        </div>
    </div>

    {{-- Modal pilih customer (cari + paginate + tambah baru) --}}
    <div class="bk-modal-overlay" id="bk-customer-modal" hidden style="z-index: 10002;">
        <div class="bk-modal bk-modal-wide">
            <div class="bk-modal-head">
                <h5>Pilih Customer</h5>
                <button type="button" class="bk-modal-close" id="bk-customer-close" aria-label="Tutup">&times;</button>
            </div>

            <div class="bk-field">
                <input type="search" id="bk-customer-search" class="bk-input" placeholder="Cari nama, kode, atau no. HP...">
            </div>

            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>No. HP</th>
                            <th style="width: 1%;"></th>
                        </tr>
                    </thead>
                    <tbody id="bk-customer-rows">
                        <tr><td colspan="4" class="text-muted">Memuat...</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="bk-customer-pager">
                <button type="button" id="bk-customer-prev">&lsaquo; Sebelumnya</button>
                <span id="bk-customer-page">-</span>
                <button type="button" id="bk-customer-next">Berikutnya &rsaquo;</button>
            </div>

            <hr>

            <p class="bk-selected-title" style="font-size: .9375rem; margin-bottom: .5rem;">Tambah customer baru</p>
            <div class="bk-2col">
                <div class="bk-field">
                    <label for="bk-new-customer-name">Nama</label>
                    <input type="text" id="bk-new-customer-name" class="bk-input" maxlength="100" placeholder="Nama customer">
                </div>
                <div class="bk-field">
                    <label for="bk-new-customer-phone">No. HP (opsional)</label>
                    <input type="tel" id="bk-new-customer-phone" class="bk-input" maxlength="30" placeholder="08xxxxxxxxxx">
                </div>
            </div>
            <div class="bk-form-error" id="bk-new-customer-error" hidden></div>
            <div class="bk-form-actions">
                <button type="button" class="bk-btn-primary" id="bk-new-customer-save">Tambah &amp; Pilih</button>
            </div>
        </div>
    </div>

    {{-- Notifikasi sukses (tanpa reload) --}}
    <div class="bk-toast" id="bk-toast" hidden></div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var grid = document.getElementById('bk-grid');
            var title = document.getElementById('bk-selected-title');
            var list = document.getElementById('bk-hours');
            var bookingList = document.getElementById('bk-booking-list');
            var tabs = document.getElementById('bk-tabs');
            var loadingBar = document.getElementById('bk-loading');

            var modal = document.getElementById('bk-modal');
            var modalTitle = document.getElementById('bk-modal-title');
            var related = document.getElementById('bk-related');
            var relatedList = document.getElementById('bk-related-list');
            var formDate = document.getElementById('bk-form-date');
            var formCourt = document.getElementById('bk-form-court');
            var activeCourt = document.getElementById('bk-active-court');
            var startInput = document.getElementById('bk-start');
            var endInput = document.getElementById('bk-end');
            var descInput = document.getElementById('bk-desc');
            var formError = document.getElementById('bk-form-error');
            var saveBtn = document.getElementById('bk-save');
            var toast = document.getElementById('bk-toast');

            var detailModal = document.getElementById('bk-detail-modal');
            var detailId = null;
            var detailBooking = null;
            var detailCustomer = null;
            var detailDate = document.getElementById('bk-detail-date');
            var detailTime = document.getElementById('bk-detail-time');
            var detailStatus = document.getElementById('bk-detail-status');
            var detailCourt = document.getElementById('bk-detail-court');
            var detailInvoice = document.getElementById('bk-detail-invoice');
            var detailTotal = document.getElementById('bk-detail-total');
            var detailCustomerEl = document.getElementById('bk-detail-customer');
            var detailCustomerPick = document.getElementById('bk-detail-customer-pick');
            var detailCustomerClear = document.getElementById('bk-detail-customer-clear');
            var detailDesc = document.getElementById('bk-detail-desc');
            var detailItems = document.getElementById('bk-detail-items');
            var detailError = document.getElementById('bk-detail-error');

            var customerModal = document.getElementById('bk-customer-modal');
            var customerTarget = 'form';
            var customerPick = document.getElementById('bk-customer-pick');
            var customerLabel = document.getElementById('bk-customer-label');
            var customerClear = document.getElementById('bk-customer-clear');
            var customerSearch = document.getElementById('bk-customer-search');
            var customerRows = document.getElementById('bk-customer-rows');
            var customerPageLabel = document.getElementById('bk-customer-page');
            var customerPrev = document.getElementById('bk-customer-prev');
            var customerNext = document.getElementById('bk-customer-next');
            var newCustomerName = document.getElementById('bk-new-customer-name');
            var newCustomerPhone = document.getElementById('bk-new-customer-phone');
            var newCustomerError = document.getElementById('bk-new-customer-error');
            var newCustomerSave = document.getElementById('bk-new-customer-save');

            var editBanner = document.getElementById('bk-edit-banner');
            var editRange = document.getElementById('bk-edit-range');

            var csrf = document.querySelector('meta[name="csrf-token"]').content;
            var jadwalUrl = '{{ route("booking.jadwal.admin") }}';
            var storeUrl = '{{ route("booking.store") }}';
            var bookingUrl = '{{ url("/booking") }}';
            var invoiceUrlBase = '{{ url("/invoice") }}';
            var customersSearchUrl = '{{ route("customers.search") }}';
            var customersStoreUrl = '{{ route("customers.store") }}';

            // Data master dari database.
            var operatingHours = @json($operatingHours);
            var holidayMap = @json($holidayDates);

            var state = { date: null, hour: null, range: null, courtId: null, customer: null, bookings: [], editingId: null };
            var toastTimer = null;
            var pendingTab = null;
            var loadSeq = 0;

            // Lapangan aktif (tab pertama).
            if (tabs) {
                var firstCourtTab = tabs.querySelector('.bk-tab.active');
                if (firstCourtTab) state.courtId = +firstCourtTab.dataset.id;
            }

            function activeCourtName() {
                var tab = tabs ? tabs.querySelector('.bk-tab.active') : null;
                return tab ? tab.textContent.trim() : '-';
            }

            var fmt = new Intl.DateTimeFormat('id-ID', {
                weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
            });

            function pad(n) { return (n < 10 ? '0' : '') + n; }
            function toMin(t) { var p = t.split(':'); return (+p[0]) * 60 + (+p[1]); }
            function fmtMin(m) { return pad(Math.floor(m / 60)) + ':' + pad(m % 60); }
            function dateLabel(iso) { var p = iso.split('-'); return fmt.format(new Date(p[0], p[1] - 1, p[2])); }

            // Hari: 1 = Senin ... 7 = Minggu.
            function dayOfWeek(iso) {
                var p = iso.split('-');
                var d = new Date(+p[0], p[1] - 1, +p[2]).getDay();
                return d === 0 ? 7 : d;
            }

            // Rentang jam operasional untuk tanggal tsb (dari master data).
            function hoursForDate(iso) {
                var dow = dayOfWeek(iso);
                var open = null;
                var close = null;
                operatingHours.forEach(function (r) {
                    if (dow >= r.day_from && dow <= r.day_to) {
                        var o = toMin(r.open_time);
                        var c = toMin(r.close_time);
                        if (open === null || o < open) open = o;
                        if (close === null || c > close) close = c;
                    }
                });
                return open === null ? null : { open: open, close: close };
            }

            function showToast(msg) {
                toast.textContent = msg;
                toast.hidden = false;
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function () { toast.hidden = true; }, 2500);
            }

            // ---- Pilih tanggal & daftar jam ----
            function select(btn) {
                grid.querySelectorAll('.bk-day.selected').forEach(function (el) {
                    el.classList.remove('selected');
                });
                btn.classList.add('selected');
                state.date = btn.dataset.date;
                title.textContent = dateLabel(state.date);
                renderHours();
                loadJadwal();
            }

            function renderHours() {
                state.range = null;
                list.innerHTML = '';

                var holidayName = holidayMap[state.date];
                if (holidayName) {
                    var info = document.createElement('p');
                    info.className = 'bk-hours-empty holiday';
                    var star = document.createElement('i');
                    star.className = 'flaticon-star';
                    info.appendChild(star);
                    info.appendChild(document.createTextNode('Hari libur: ' + holidayName + '. Tidak ada jadwal.'));
                    list.appendChild(info);
                    return;
                }

                var range = hoursForDate(state.date);
                if (!range) {
                    var tutup = document.createElement('p');
                    tutup.className = 'bk-hours-empty closed';
                    var closedMark = document.createElement('span');
                    closedMark.className = 'bk-closed-mark';
                    tutup.appendChild(closedMark);
                    tutup.appendChild(document.createTextNode('Lapangan tutup pada hari ini.'));
                    list.appendChild(tutup);
                    return;
                }

                state.range = range;
                var firstHour = Math.floor(range.open / 60);
                var lastHour = Math.ceil(range.close / 60) - 1;
                if (lastHour < firstHour) lastHour = firstHour;

                var chips = [];
                for (var h = firstHour; h <= lastHour; h++) {
                    chips.push('<button type="button" class="bk-hour" data-hour="' + h + '">' + pad(h) + ':00</button>');
                }
                list.innerHTML = chips.join('');
                applyBookings();
            }

            function bookingsAtHour(h) {
                return state.bookings.filter(function (b) {
                    return b.s < (h + 1) * 60 && b.e > h * 60;
                });
            }

            // Tandai jam yang sudah dibooking (beserta sampai jam berapa).
            function applyBookings() {
                list.querySelectorAll('.bk-hour').forEach(function (chip) {
                    var h = +chip.dataset.hour;
                    var overlapping = bookingsAtHour(h);
                    var label = chip.querySelector('.bk-booked-label');
                    if (label) label.remove();
                    if (overlapping.length) {
                        chip.classList.add('booked');
                        var span = document.createElement('span');
                        span.className = 'bk-booked-label';
                        span.textContent = overlapping.map(function (b) { return b.start + '–' + b.end; }).join(', ');
                        chip.appendChild(span);
                        chip.title = 'Sudah dibooking: ' + overlapping.map(function (b) {
                            return b.start + '–' + b.end + (b.description ? ' (' + b.description + ')' : '');
                        }).join('; ');
                    } else {
                        chip.classList.remove('booked');
                        chip.title = '';
                    }
                });
            }

            function renderBookingList() {
                bookingList.innerHTML = '';
                if (!state.bookings.length) {
                    var p = document.createElement('p');
                    p.className = 'bk-selected-sub mb-0';
                    p.textContent = 'Belum ada booking.';
                    bookingList.appendChild(p);
                    return;
                }
                state.bookings.forEach(function (b) {
                    var item = document.createElement('div');
                    item.className = 'bk-booking-item';
                    item.dataset.id = b.id;
                    item.title = 'Klik untuk melihat detail';

                    var info = document.createElement('div');
                    var strong = document.createElement('strong');
                    strong.textContent = b.start + ' – ' + b.end;
                    info.appendChild(strong);
                    if (b.description) {
                        var desc = document.createElement('div');
                        desc.className = 'bk-booking-desc';
                        desc.textContent = b.description;
                        info.appendChild(desc);
                    }
                    if (b.customer) {
                        var cust = document.createElement('div');
                        cust.className = 'bk-booking-desc';
                        cust.textContent = 'Customer: ' + b.customer.name + ' (' + b.customer.code + ')';
                        info.appendChild(cust);
                    }
                    item.appendChild(info);

                    var actions = document.createElement('div');
                    actions.className = 'bk-related-actions';
                    var edit = document.createElement('button');
                    edit.type = 'button';
                    edit.className = 'bk-mini-btn';
                    edit.dataset.id = b.id;
                    edit.dataset.act = 'edit';
                    edit.textContent = 'Edit';
                    var hapus = document.createElement('button');
                    hapus.type = 'button';
                    hapus.className = 'bk-mini-btn danger';
                    hapus.dataset.id = b.id;
                    hapus.dataset.act = 'hapus';
                    hapus.textContent = 'Hapus';
                    actions.appendChild(edit);
                    actions.appendChild(hapus);
                    item.appendChild(actions);

                    bookingList.appendChild(item);
                });
            }

            // Tampilkan / sembunyikan indikator loading (tab + panel jadwal).
            function setBusy(on) {
                if (loadingBar) loadingBar.hidden = !on;
                if (tabs) tabs.classList.toggle('busy', on);
                if (pendingTab) pendingTab.classList.toggle('loading', on);
                if (!on) pendingTab = null;
            }

            // Fetch jadwal booking tanggal terpilih (tanpa reload).
            function loadJadwal() {
                if (!state.date) return Promise.resolve();
                var seq = ++loadSeq;
                var url = jadwalUrl + '?tanggal=' + encodeURIComponent(state.date);
                if (state.courtId) url += '&court_type_id=' + state.courtId;

                setBusy(true);

                return fetch(url, {
                    headers: { 'Accept': 'application/json' }
                })
                .then(function (r) { return r.json(); })
                .then(function (json) {
                    if (seq !== loadSeq) return;
                    state.bookings = (json.bookings || []).map(function (b) {
                        return {
                            id: b.id,
                            court_type_id: b.court_type_id,
                            court: b.court || '-',
                            start: b.start,
                            end: b.end,
                            description: b.description,
                            status: b.status || 'pending',
                            invoice_code: b.invoice_code || null,
                            transaction_id: b.transaction_id || null,
                            total_amount: b.total_amount || null,
                            items: b.items || [],
                            customer: b.customer || null,
                            s: toMin(b.start), e: toMin(b.end)
                        };
                    });
                    applyBookings();
                    renderBookingList();
                })
                .catch(function () {
                    if (seq === loadSeq) showToast('Gagal memuat jadwal.');
                })
                .finally(function () {
                    if (seq === loadSeq) setBusy(false);
                });
            }

            grid.addEventListener('click', function (e) {
                var btn = e.target.closest('.bk-day');
                if (btn) select(btn);
            });

            // Ganti lapangan -> muat ulang booking tanggal terpilih.
            if (tabs) {
                tabs.addEventListener('click', function (e) {
                    var tab = e.target.closest('.bk-tab');
                    if (!tab) return;
                    tabs.querySelectorAll('.bk-tab').forEach(function (el) {
                        el.classList.remove('active');
                    });
                    tab.classList.add('active');
                    state.courtId = +tab.dataset.id;
                    if (activeCourt) activeCourt.textContent = activeCourtName();
                    closeModal();
                    closeCustomerModal();
                    closeDetail();
                    pendingTab = tab;
                    if (state.date) loadJadwal();
                });
            }

            // ---- Modal: klik jam -> langsung form dari jam / sampai jam ----
            function resetForm() {
                state.editingId = null;
                modalTitle.textContent = 'Buat Booking';
                saveBtn.textContent = 'Simpan';
                formCourt.textContent = activeCourtName();

                var range = state.range || { open: 0, close: 23 * 60 + 59 };
                var startMin = state.hour * 60;
                if (startMin < range.open) startMin = range.open;
                var endMin = Math.min(startMin + 60, range.close);
                if (endMin <= startMin) endMin = Math.min(startMin + 60, 23 * 60 + 59);

                startInput.min = fmtMin(range.open);
                startInput.max = fmtMin(range.close);
                endInput.min = fmtMin(range.open);
                endInput.max = fmtMin(range.close);
                startInput.value = fmtMin(startMin);
                endInput.value = fmtMin(endMin);
                descInput.value = '';
                state.customer = null;
                updateCustomerField();
                formError.hidden = true;
                editBanner.hidden = true;
            }

            // ---- Customer: tampilan field terpilih ----
            function updateCustomerField() {
                if (state.customer) {
                    customerLabel.textContent = state.customer.name + ' (' + state.customer.code + ')';
                    customerLabel.classList.remove('empty');
                    customerClear.hidden = false;
                } else {
                    customerLabel.textContent = 'Pilih customer';
                    customerLabel.classList.add('empty');
                    customerClear.hidden = true;
                }
            }

            function updateDetailCustomerField() {
                if (detailCustomer) {
                    detailCustomerEl.textContent = detailCustomer.name + ' (' + detailCustomer.code + ')';
                    detailCustomerEl.classList.remove('empty');
                    detailCustomerClear.hidden = false;
                } else {
                    detailCustomerEl.textContent = 'Pilih customer';
                    detailCustomerEl.classList.add('empty');
                    detailCustomerClear.hidden = true;
                }
            }

            // Tampilkan booking terkait di jam yang diklik (bisa edit & hapus).
            function renderRelated() {
                var items = bookingsAtHour(state.hour);
                relatedList.innerHTML = '';
                related.hidden = items.length === 0;
                items.forEach(function (b) {
                    var item = document.createElement('div');
                    item.className = 'bk-related-item' + (state.editingId === b.id ? ' editing' : '');
                    item.dataset.id = b.id;

                    var info = document.createElement('div');
                    var strong = document.createElement('strong');
                    strong.textContent = b.start + ' – ' + b.end;
                    info.appendChild(strong);
                    if (b.description) {
                        var desc = document.createElement('div');
                        desc.className = 'bk-related-desc';
                        desc.textContent = b.description;
                        info.appendChild(desc);
                    }
                    if (b.customer) {
                        var cust = document.createElement('div');
                        cust.className = 'bk-related-desc';
                        cust.textContent = 'Customer: ' + b.customer.name + ' (' + b.customer.code + ')';
                        info.appendChild(cust);
                    }
                    item.appendChild(info);

                    var actions = document.createElement('div');
                    actions.className = 'bk-related-actions';
                    var edit = document.createElement('button');
                    edit.type = 'button';
                    edit.className = 'bk-mini-btn';
                    edit.dataset.id = b.id;
                    edit.dataset.act = 'edit';
                    edit.textContent = 'Edit';
                    var hapus = document.createElement('button');
                    hapus.type = 'button';
                    hapus.className = 'bk-mini-btn danger';
                    hapus.dataset.id = b.id;
                    hapus.dataset.act = 'hapus';
                    hapus.textContent = 'Hapus';
                    actions.appendChild(edit);
                    actions.appendChild(hapus);
                    item.appendChild(actions);

                    relatedList.appendChild(item);
                });
            }

            function openModal(chip) {
                if (!state.courtId) {
                    showToast('Pilih lapangan dulu.');
                    return;
                }
                state.hour = +chip.dataset.hour;
                formDate.textContent = dateLabel(state.date);
                resetForm();
                renderRelated();
                modal.hidden = false;
            }

            function closeModal() {
                modal.hidden = true;
                closeCustomerModal();
                state.editingId = null;
            }

            list.addEventListener('click', function (e) {
                var chip = e.target.closest('.bk-hour');
                if (chip) openModal(chip);
            });

            // Isi form dengan data booking (mode edit).
            function fillEditForm(b) {
                state.editingId = b.id;
                modalTitle.textContent = 'Edit Booking';
                saveBtn.textContent = 'Update';
                formCourt.textContent = activeCourtName();
                startInput.value = b.start;
                endInput.value = b.end;
                descInput.value = b.description || '';
                state.customer = b.customer || null;
                updateCustomerField();
                formError.hidden = true;
                editRange.textContent = b.start + ' – ' + b.end;
                editBanner.hidden = false;
            }

            // Hapus booking (dipakai dari modal maupun list), tanpa reload.
            function deleteBooking(id, btn) {
                var b = state.bookings.find(function (x) { return x.id === id; });
                if (!b) return;
                if (!confirm('Hapus booking ' + b.start + '–' + b.end + '?')) return;

                if (btn) {
                    btn.disabled = true;
                    btn.textContent = 'Menghapus...';
                }

                fetch(bookingUrl + '/' + id, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
                })
                .then(function (r) { return r.json().then(function (json) { return { ok: r.ok, json: json }; }); })
                .then(function (res) {
                    if (!res.ok) { showToast(res.json.message || 'Gagal menghapus.'); return; }
                    showToast(res.json.message || 'Booking dihapus.');
                    if (state.editingId === id) resetForm();
                    if (!detailModal.hidden && detailId === id) closeDetail();
                    return loadJadwal().then(function () {
                        if (!modal.hidden) renderRelated();
                    });
                })
                .catch(function () { showToast('Terjadi kesalahan jaringan.'); })
                .finally(function () {
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = 'Hapus';
                    }
                });
            }

            // Edit / Hapus booking terkait di dalam modal.
            relatedList.addEventListener('click', function (e) {
                var btn = e.target.closest('button[data-id]');
                if (!btn) return;
                var id = +btn.dataset.id;
                var b = state.bookings.find(function (x) { return x.id === id; });
                if (!b) return;

                if (btn.dataset.act === 'edit') {
                    fillEditForm(b);
                    renderRelated();
                } else if (btn.dataset.act === 'hapus') {
                    deleteBooking(id, btn);
                }
            });

            // Modal detail booking (klik item pada list "Booking tanggal ini").
            function statusLabel(status) {
                return status === 'approved' ? 'Disetujui'
                    : (status === 'cancelled' ? 'Dibatalkan' : 'Pending');
            }

            function setDetailStatus(status) {
                detailStatus.textContent = statusLabel(status);
                detailStatus.className = 'bk-detail-status ' + (status === 'approved'
                    ? 'approved' : (status === 'cancelled' ? 'cancelled' : ''));
            }

            function rupiah(value) {
                if (!value) return '-';
                return 'Rp ' + Number(value).toLocaleString('id-ID');
            }

            function escapeHtml(value) {
                return String(value ?? '')
                    .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
            }

            // Booking yang sudah disetujui tidak bisa diubah/dihapus lagi dari modal.
            function applyDetailButtons(status) {
                var locked = status === 'approved';
                document.getElementById('bk-detail-save').disabled = locked;
                document.getElementById('bk-detail-complete').disabled = locked;
                document.getElementById('bk-detail-cancel').disabled = locked || status === 'cancelled';
                document.getElementById('bk-detail-delete').disabled = locked;
            }

            function formatSchedule(notes) {
                if (!notes) return '-';
                var parts = String(notes).split('|');
                if (parts.length !== 3) return notes;
                var tanggal = /^\d{4}-\d{2}-\d{2}$/.test(parts[0]) ? dateLabel(parts[0]) : parts[0];
                return tanggal + ' | ' + parts[1] + ' – ' + parts[2];
            }

            function renderDetailItems(b) {
                var labels = {
                    court: 'Lapangan',
                    rental: 'Perlengkapan',
                    menu: 'Menu / Cafe'
                };
                var rows = [];

                if (b.items && b.items.length) {
                    b.items.forEach(function (item) {
                        rows.push('<tr>'
                            + '<td>' + escapeHtml(labels[item.item_type] || item.item_type || '-') + '</td>'
                            + '<td><strong>' + escapeHtml(item.name || '-') + '</strong></td>'
                            + '<td>' + escapeHtml(item.qty) + '</td>'
                            + '<td>' + escapeHtml(rupiah(item.unit_price)) + '</td>'
                            + '<td>' + escapeHtml(rupiah(item.subtotal)) + '</td>'
                            + '<td>' + escapeHtml(formatSchedule(item.notes)) + '</td>'
                            + '</tr>');
                    });
                } else {
                    var jam = (b.e - b.s) / 60;
                    var durasi = Number.isInteger(jam) ? jam : jam.toFixed(1).replace('.0', '');
                    rows.push('<tr>'
                        + '<td>Lapangan</td>'
                        + '<td><strong>' + escapeHtml(b.court || '-') + '</strong></td>'
                        + '<td>' + durasi + ' jam</td>'
                        + '<td>-</td>'
                        + '<td>-</td>'
                        + '<td>' + escapeHtml(dateLabel(state.date)) + ' | ' + escapeHtml(b.start) + ' – ' + escapeHtml(b.end) + '</td>'
                        + '</tr>');
                }

                detailItems.innerHTML = rows.join('');
            }

            function openDetail(id) {
                var b = state.bookings.find(function (x) { return x.id === id; });
                if (!b) return;
                detailId = id;
                detailBooking = b;
                detailDate.textContent = dateLabel(state.date);
                detailTime.textContent = b.start + ' – ' + b.end;
                detailCourt.textContent = b.court || '-';
                detailInvoice.innerHTML = '';
                if (b.invoice_code) {
                    var link = document.createElement('a');
                    link.href = invoiceUrlBase + '/' + encodeURIComponent(b.invoice_code);
                    link.target = '_blank';
                    link.rel = 'noopener';
                    link.textContent = b.invoice_code;
                    detailInvoice.appendChild(link);
                } else {
                    detailInvoice.textContent = '-';
                }
                detailTotal.textContent = rupiah(b.total_amount);
                detailCustomer = b.customer ? {
                    id: b.customer.id,
                    code: b.customer.code,
                    name: b.customer.name,
                    phone: b.customer.phone || null
                } : null;
                updateDetailCustomerField();
                detailDesc.value = b.description || '';
                renderDetailItems(b);
                detailError.hidden = true;
                setDetailStatus(b.status);
                applyDetailButtons(b.status);
                detailModal.hidden = false;
            }

            function closeDetail() {
                detailModal.hidden = true;
                detailId = null;
                detailBooking = null;
                detailCustomer = null;
            }

            // Simpan perubahan customer/deskripsi dari modal detail.
            function saveDetail() {
                if (!detailBooking) return;
                var btn = document.getElementById('bk-detail-save');
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';

                fetch(bookingUrl + '/' + detailId, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        court_type_id: detailBooking.court_type_id,
                        customer_id: detailCustomer ? detailCustomer.id : null,
                        date: state.date,
                        start_time: detailBooking.start,
                        end_time: detailBooking.end,
                        description: detailDesc.value.trim() || null
                    })
                })
                .then(function (r) {
                    return r.json().then(function (json) { return { ok: r.ok, json: json }; });
                })
                .then(function (res) {
                    if (!res.ok) {
                        var msg = res.json.message || 'Gagal menyimpan perubahan.';
                        if (res.json.errors) {
                            var first = Object.keys(res.json.errors)[0];
                            msg = res.json.errors[first][0];
                        }
                        detailError.textContent = msg;
                        detailError.hidden = false;
                        return;
                    }
                    closeDetail();
                    showToast(res.json.message || 'Booking diperbarui.');
                    loadJadwal();
                })
                .catch(function () {
                    detailError.textContent = 'Terjadi kesalahan jaringan.';
                    detailError.hidden = false;
                })
                .finally(function () {
                    btn.disabled = false;
                    btn.textContent = 'Simpan Perubahan';
                });
            }

            // Selesaikan / batalkan booking (ikut mengubah status transaksi terkait).
            function changeDetailStatus(status) {
                if (!detailBooking) return;
                var btn = document.getElementById(status === 'approved' ? 'bk-detail-complete' : 'bk-detail-cancel');
                var label = statusLabel(status);
                btn.disabled = true;
                btn.textContent = 'Memproses...';

                fetch(bookingUrl + '/' + detailId + '/status', {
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
                    detailBooking.status = res.json.status || status;
                    setDetailStatus(detailBooking.status);
                    applyDetailButtons(detailBooking.status);
                    detailError.hidden = true;
                    showToast(res.json.message || 'Status: ' + label + '.');
                    loadJadwal();
                })
                .catch(function () {
                    detailError.textContent = 'Terjadi kesalahan jaringan.';
                    detailError.hidden = false;
                })
                .finally(function () {
                    btn.textContent = status === 'approved' ? 'Selesaikan' : 'Batalkan';
                    if (detailBooking) applyDetailButtons(detailBooking.status);
                });
            }

            // List "Booking tanggal ini": klik item -> detail, tombol -> edit / hapus.
            bookingList.addEventListener('click', function (e) {
                var btn = e.target.closest('button[data-id]');
                if (btn) {
                    var id = +btn.dataset.id;
                    var b = state.bookings.find(function (x) { return x.id === id; });
                    if (!b) return;
                    if (btn.dataset.act === 'edit') {
                        state.hour = Math.floor(b.s / 60);
                        formDate.textContent = dateLabel(state.date);
                        fillEditForm(b);
                        renderRelated();
                        modal.hidden = false;
                    } else if (btn.dataset.act === 'hapus') {
                        deleteBooking(id, btn);
                    }
                    return;
                }
                var item = e.target.closest('.bk-booking-item');
                if (item && item.dataset.id) openDetail(+item.dataset.id);
            });

            document.getElementById('bk-detail-close').addEventListener('click', closeDetail);
            document.getElementById('bk-detail-tutup').addEventListener('click', closeDetail);
            document.getElementById('bk-detail-save').addEventListener('click', saveDetail);
            document.getElementById('bk-detail-complete').addEventListener('click', function () {
                changeDetailStatus('approved');
            });
            document.getElementById('bk-detail-cancel').addEventListener('click', function () {
                changeDetailStatus('cancelled');
            });
            document.getElementById('bk-detail-delete').addEventListener('click', function () {
                if (detailId) deleteBooking(detailId, this);
            });
            detailCustomerPick.addEventListener('click', function () { openCustomerModal('detail'); });
            detailCustomerClear.addEventListener('click', function () {
                detailCustomer = null;
                updateDetailCustomerField();
            });
            detailModal.addEventListener('click', function (e) {
                if (e.target === detailModal) closeDetail();
            });

            // ---- Modal pilih customer: cari + paginate + tambah baru ----
            var customerState = { q: '', page: 1, lastPage: 1, seq: 0 };
            var customerTimer = null;

            function openCustomerModal(target) {
                customerTarget = target || 'form';
                customerSearch.value = '';
                customerState.q = '';
                customerState.page = 1;
                newCustomerName.value = '';
                newCustomerPhone.value = '';
                newCustomerError.hidden = true;
                customerModal.hidden = false;
                loadCustomers(1);
                customerSearch.focus();
            }

            function closeCustomerModal() {
                customerModal.hidden = true;
            }

            function renderCustomerRows(items) {
                customerRows.innerHTML = '';
                if (!items.length) {
                    var tr = document.createElement('tr');
                    var td = document.createElement('td');
                    td.colSpan = 4;
                    td.className = 'text-muted';
                    td.textContent = 'Customer tidak ditemukan.';
                    tr.appendChild(td);
                    customerRows.appendChild(tr);
                    return;
                }
                items.forEach(function (item) {
                    var tr = document.createElement('tr');

                    var kode = document.createElement('td');
                    var badge = document.createElement('span');
                    badge.className = 'bk-cust-code';
                    badge.textContent = item.code;
                    kode.appendChild(badge);
                    tr.appendChild(kode);

                    var nama = document.createElement('td');
                    nama.textContent = item.name;
                    tr.appendChild(nama);

                    var hp = document.createElement('td');
                    hp.textContent = item.phone || '-';
                    tr.appendChild(hp);

                    var aksi = document.createElement('td');
                    var pick = document.createElement('button');
                    pick.type = 'button';
                    pick.className = 'bk-mini-btn';
                    pick.dataset.id = item.id;
                    pick.textContent = 'Pilih';
                    aksi.appendChild(pick);
                    tr.appendChild(aksi);

                    tr.dataset.id = item.id;
                    tr.dataset.code = item.code;
                    tr.dataset.name = item.name;
                    tr.dataset.phone = item.phone || '';
                    customerRows.appendChild(tr);
                });
            }

            function loadCustomers(page) {
                var seq = ++customerState.seq;
                var url = customersSearchUrl + '?page=' + page + '&q=' + encodeURIComponent(customerState.q);
                customerRows.innerHTML = '<tr><td colspan="4" class="text-muted">Memuat...</td></tr>';
                customerPrev.disabled = true;
                customerNext.disabled = true;

                fetch(url, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (json) {
                        if (seq !== customerState.seq) return;
                        customerState.page = json.current_page || 1;
                        customerState.lastPage = json.last_page || 1;
                        renderCustomerRows(json.customers || []);
                        customerPageLabel.textContent = 'Halaman ' + customerState.page + ' / ' + customerState.lastPage
                            + ' (' + (json.total || 0) + ' customer)';
                        customerPrev.disabled = customerState.page <= 1;
                        customerNext.disabled = customerState.page >= customerState.lastPage;
                    })
                    .catch(function () {
                        if (seq !== customerState.seq) return;
                        customerRows.innerHTML = '<tr><td colspan="4" class="text-muted">Gagal memuat customer.</td></tr>';
                    });
            }

            function selectCustomer(item) {
                var chosen = {
                    id: item.id,
                    code: item.code,
                    name: item.name,
                    phone: item.phone || null
                };
                if (customerTarget === 'detail') {
                    detailCustomer = chosen;
                    updateDetailCustomerField();
                } else {
                    state.customer = chosen;
                    updateCustomerField();
                }
                closeCustomerModal();
                showToast('Customer dipilih: ' + item.name);
            }

            customerPick.addEventListener('click', function () { openCustomerModal('form'); });
            document.getElementById('bk-customer-close').addEventListener('click', closeCustomerModal);
            customerModal.addEventListener('click', function (e) {
                if (e.target === customerModal) closeCustomerModal();
            });
            customerClear.addEventListener('click', function () {
                state.customer = null;
                updateCustomerField();
            });

            customerSearch.addEventListener('input', function () {
                clearTimeout(customerTimer);
                var keyword = customerSearch.value.trim();
                customerTimer = setTimeout(function () {
                    customerState.q = keyword;
                    loadCustomers(1);
                }, 300);
            });

            customerPrev.addEventListener('click', function () {
                if (customerState.page > 1) loadCustomers(customerState.page - 1);
            });
            customerNext.addEventListener('click', function () {
                if (customerState.page < customerState.lastPage) loadCustomers(customerState.page + 1);
            });

            customerRows.addEventListener('click', function (e) {
                var btn = e.target.closest('button[data-id]');
                if (!btn) return;
                var tr = btn.closest('tr');
                if (!tr) return;
                selectCustomer({
                    id: +tr.dataset.id,
                    code: tr.dataset.code,
                    name: tr.dataset.name,
                    phone: tr.dataset.phone || null
                });
            });

            // Tambah customer baru langsung dari modal, lalu otomatis terpilih.
            newCustomerSave.addEventListener('click', function () {
                var name = newCustomerName.value.trim();
                var phone = newCustomerPhone.value.trim();
                if (!name) {
                    newCustomerError.textContent = 'Nama customer wajib diisi.';
                    newCustomerError.hidden = false;
                    return;
                }

                var btn = this;
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';

                fetch(customersStoreUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({ name: name, phone: phone || null })
                })
                .then(function (r) { return r.json().then(function (json) { return { ok: r.ok, json: json }; }); })
                .then(function (res) {
                    if (!res.ok) {
                        var msg = res.json.message || 'Gagal menyimpan customer.';
                        if (res.json.errors) {
                            var first = Object.keys(res.json.errors)[0];
                            msg = res.json.errors[first][0];
                        }
                        newCustomerError.textContent = msg;
                        newCustomerError.hidden = false;
                        return;
                    }
                    newCustomerError.hidden = true;
                    newCustomerName.value = '';
                    newCustomerPhone.value = '';
                    selectCustomer(res.json.customer);
                })
                .catch(function () {
                    newCustomerError.textContent = 'Terjadi kesalahan jaringan.';
                    newCustomerError.hidden = false;
                })
                .finally(function () {
                    btn.disabled = false;
                    btn.textContent = 'Tambah & Pilih';
                });
            });

            // ---- Simpan / Update booking (AJAX, tanpa reload) ----
            saveBtn.addEventListener('click', function () {
                var start = startInput.value;
                var end = endInput.value;
                if (!start || !end) {
                    formError.textContent = 'Isi dari jam dan sampai jam dulu.';
                    formError.hidden = false;
                    return;
                }
                if (toMin(end) <= toMin(start)) {
                    formError.textContent = 'Jam selesai harus setelah jam mulai.';
                    formError.hidden = false;
                    return;
                }
                if (state.range && (toMin(start) < state.range.open || toMin(end) > state.range.close)) {
                    formError.textContent = 'Di luar jam operasional ('
                        + fmtMin(state.range.open) + '–' + fmtMin(state.range.close) + ').';
                    formError.hidden = false;
                    return;
                }
                if (!state.courtId) {
                    formError.textContent = 'Pilih lapangan dulu.';
                    formError.hidden = false;
                    return;
                }

                var btn = this;
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';

                var editing = state.editingId !== null;
                fetch(editing ? bookingUrl + '/' + state.editingId : storeUrl, {
                    method: editing ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        court_type_id: state.courtId,
                        customer_id: state.customer ? state.customer.id : null,
                        date: state.date,
                        start_time: start,
                        end_time: end,
                        description: descInput.value.trim() || null
                    })
                })
                .then(function (r) {
                    return r.json().then(function (json) { return { ok: r.ok, json: json }; });
                })
                .then(function (res) {
                    if (res.ok) {
                        closeModal();
                        showToast(res.json.message || 'Booking tersimpan.');
                        loadJadwal();
                    } else {
                        var msg = res.json.message || 'Gagal menyimpan booking.';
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

            // Batal edit -> kembali ke mode buat booking baru.
            document.getElementById('bk-edit-cancel').addEventListener('click', function () {
                resetForm();
                renderRelated();
            });

            document.getElementById('bk-cancel').addEventListener('click', closeModal);
            document.getElementById('bk-modal-close').addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key !== 'Escape') return;
                if (!customerModal.hidden) { closeCustomerModal(); return; }
                if (!detailModal.hidden) closeDetail();
                if (!modal.hidden) closeModal();
            });

            // Default: hari ini (kalau ada di bulan yang tampil), jika tidak ada pilih tanggal 1.
            var initial = grid.querySelector('.bk-day.today') || grid.querySelector('.bk-day:not(.muted)');
            if (initial) select(initial);
        });
    </script>
@endpush
