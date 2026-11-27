<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Booking 2 lapangan padel secara real-time di Seratus Padel. Lihat jadwal dan pesan lapangan tanpa login.">
    <title>Seratus Padel — Booking Lapangan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('client/assets/css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('client/assets/css/responsive.css') }}">
    <style>
        body { background: #fff; }

        /* Section booking: tidak full width, mengikuti section-chooseus */
        .section-wrapper.py-0 > .section.section-chooseus { padding: 4rem 20px; }

        /* Navbar & sidebar ada di komponen: resources/views/components/guest-navbar.blade.php */

        /* Banner home: struktur asli template Adelux */
        .banner-home-container .slide {
            background-image: url("{{ asset('client/assets/images/seratus-court.jpg') }}");
        }
        .banner-home-title h1 { max-width: 720px; }
        .sp-community-logo {
            width: 170px;
            height: auto;
            object-fit: contain;
        }

        /* Kalender ringkas (mirip dashboard admin) */
        .sp-booking-grid {
            display: grid;
            grid-template-columns: minmax(0, 400px) minmax(0, 1fr);
            gap: 1.25rem;
            align-items: start;
        }
        @media only screen and (max-width: 991px) {
            .sp-booking-grid { grid-template-columns: 1fr; }
        }
        .sp-calendar, .sp-panel {
            padding: 1.25rem;
            border-radius: 10px;
        }
        .sp-cal-head {
            display: flex; align-items: center; gap: .5rem;
            margin-bottom: .875rem;
        }
        .sp-cal-head h4 {
            flex: 1; text-align: center; text-transform: capitalize;
            font-size: 1.05rem; font-weight: 600; margin: 0;
            white-space: nowrap;
        }
        .sp-cal-nav {
            display: inline-flex; align-items: center; justify-content: center;
            width: 2.25rem; height: 2.25rem; flex: 0 0 2.25rem;
            border: 1px solid #e0e0e0; border-radius: 6px;
            color: #272727; font-size: 1.15rem; line-height: 1;
            text-decoration: none;
        }
        .sp-cal-nav:hover { background: #272727; border-color: #272727; color: #C6EF2E; }
        .sp-cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: .375rem; }
        .sp-cal-weekdays { margin-bottom: .375rem; }
        .sp-cal-weekdays span {
            text-align: center; font-size: .75rem; font-weight: 600;
            color: #828690; padding: .25rem 0;
        }
        .sp-cal-day {
            position: relative;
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
        .sp-cal-day:hover:not(:disabled) { border-color: #272727; color: #272727; }
        .sp-cal-day.outside { color: #c8cdd4; background: #fafbfc; }
        .sp-cal-day.today { border-color: #272727; color: #272727; font-weight: 700; }
        .sp-cal-day.holiday { background: #fff8e6; border-color: #ffe0a3; color: #8a5a00; }
        .sp-cal-day.closed { background: #eef2f7; border-color: #cbd5e1; color: #64748b; }
        .sp-cal-day.past { opacity: .45; cursor: not-allowed; }
        .sp-cal-day.selected,
        .sp-cal-day.holiday.selected,
        .sp-cal-day.closed.selected {
            background: #272727; border-color: #272727; color: #C6EF2E; font-weight: 700;
        }
        .sp-star { position: absolute; top: .1875rem; right: .25rem; font-size: .5rem; color: #d97706; }
        .sp-legend {
            display: flex; flex-wrap: wrap; align-items: center;
            gap: .375rem 1rem; margin: .75rem 0 0;
            font-size: .75rem; color: #6b7280;
        }
        .sp-legend > span { display: inline-flex; align-items: center; gap: .375rem; }
        .sp-dot {
            display: inline-block; width: .75rem; height: .75rem;
            border-radius: 3px; border: 1px solid #e0e0e0;
        }
        .sp-dot.holiday { background: #fff8e6; border-color: #ffe0a3; }
        .sp-dot.closed { background: #eef2f7; border-color: #cbd5e1; }
        .sp-dot.today { background: #fff; border-color: #272727; }

        /* Section informasi singkat */
        .sp-info-section { padding: 4rem 20px; }
        .sp-info-section.bg { background: #F7F8F4; }
        .sp-info-row { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center; }
        .sp-info-row.reverse .sp-info-img { order: 2; }
        @media only screen and (max-width: 767px) {
            .sp-info-section { padding: 3rem 20px; }
            .sp-info-row { grid-template-columns: 1fr; gap: 1.5rem; }
            .sp-info-row.reverse .sp-info-img { order: 0; }
        }
        .sp-info-img img { width: 100%; border-radius: 12px; display: block; }
        .sp-info-copy h2 { margin: .5rem 0 1rem; }
        .sp-info-copy p { color: #5b6360; line-height: 1.8; }
        .sp-info-list { list-style: none; padding: 0; margin: 1.25rem 0 0; display: grid; gap: .625rem; }
        .sp-info-list li { display: flex; align-items: center; gap: .625rem; font-size: .9375rem; }
        .sp-info-list i { color: #272727; }
        .sp-badge { width: 110px; margin: 0 auto 1.5rem; display: block; }

        /* History Pemesanan: kartu bergaya card-service dari template */
        .sp-pdf-preview {
            position: relative;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center; gap: .75rem;
            background: #f7f8f4;
            border-bottom: 6px solid #1D442E;
            color: #1D442E;
            overflow: hidden;
        }
        .sp-pdf-preview-link { display: block; color: inherit; }
        .sp-history-actions { display: flex; flex-direction: row; gap: .5rem; }
        .sp-history-code { font-size: .9rem; font-weight: 600; letter-spacing: .01em; }
        .sp-status-badge {
            display: inline-block; padding: .15rem .5rem; border-radius: 99px;
            background: rgba(255,255,255,.18); color: #fff;
            font-size: .75rem; font-weight: 600; letter-spacing: .02em;
        }
        .sp-pdf-preview::before {
            content: '';
            position: absolute; inset: 12% 18% 32%;
            background: repeating-linear-gradient(#fff 0 12px, #e7ebe6 12px 14px);
            border-radius: 8px;
            opacity: .85;
        }
        .sp-pdf-badge {
            position: relative;
            width: 92px; height: 92px;
            border-radius: 18px;
            background: #1D442E; color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.25rem;
            box-shadow: 0 12px 24px rgba(29,68,46,.25);
        }
        .sp-pdf-code {
            position: relative;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 700; font-size: .95rem;
            color: #1D442E;
            background: #fff;
            padding: .35rem .75rem;
            border-radius: 99px;
        }
        .sp-history-empty { text-align: center; padding: 2rem; color: #8C8C8C; }

        /* Panel booking: mengikuti card-booking-form dari booking.html */
        .sp-panel.card-booking-form {
            width: 100%; padding: 2rem; color: #fff; margin: 0;
        }
        .sp-panel.card-booking-form h3,
        .sp-panel.card-booking-form h5 { color: #fff; }
        .sp-panel.card-booking-form .accent-color-8 { color: #c9c1c1; }
        .sp-panel.card-booking-form .form label { color: var(--accent-color-2); }
        .sp-panel.card-booking-form .underline-primary-accent { border-color: rgba(255,255,255,.2); }
        .sp-panel.card-booking-form .sp-info {
            background: #1c1c1c; color: #e5e5e5; border-radius: 8px;
            padding: .75rem 1rem; font-size: .875rem;
        }
        .sp-panel.card-booking-form .sp-info.holiday {
            background: #FFF4D6; border: 1px solid #FFD591; color: #874D00;
        }
        .sp-panel.card-booking-form .sp-info.closed {
            background: #E7EDF0; border: 1px solid #CFD9DE; color: #5B6B73;
        }
        .sp-panel.card-booking-form .sp-list { display: flex; flex-direction: column; gap: .5rem; }
        .sp-panel.card-booking-form .sp-list-item {
            background: var(--primary); border-radius: 8px; padding: .75rem 1rem;
            font-size: .875rem; display: flex; flex-wrap: wrap; gap: .5rem 1rem;
        }
        .sp-panel.card-booking-form .sp-list-item strong { color: #fff; }
        .sp-panel.card-booking-form .sp-list-item span { color: #c9c1c1; }
        .sp-panel.card-booking-form .dropdown-option.disabled {
            opacity: .45; text-decoration: line-through; cursor: not-allowed;
        }
        .sp-panel.card-booking-form .sp-selected {
            background: var(--primary); color: #fff; border: 1px solid var(--accent-color-2);
            border-radius: 8px; padding: .75rem 1rem; font-size: .875rem;
        }
        .sp-panel.card-booking-form .alert p { margin: 0; }
        .sp-muted { color: #8C8C8C; font-size: .875rem; }

        /* Progress bar step-by-step — bisa discroll di layar sempit */
        .sp-progress {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: 1.5rem;
            overflow-x: auto;
            padding-bottom: .5rem;
            scrollbar-width: thin;
        }
        .sp-progress::-webkit-scrollbar {
            height: 6px;
        }
        .sp-progress::-webkit-scrollbar-thumb {
            background: #1D442E;
            border-radius: 3px;
        }
        .sp-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: .35rem;
            flex: 0 0 auto;
            min-width: 90px;
        }
        .sp-step-num {
            width: 28px; height: 28px;
            border-radius: 50%;
            border: 2px solid #eef0f3;
            background: #fff;
            color: #8C8C8C;
            font-weight: 700;
            font-size: .875rem;
            display: flex; align-items: center; justify-content: center;
        }
        .sp-step-label {
            font-size: .7rem;
            color: #8C8C8C;
            text-align: center;
            line-height: 1.2;
        }
        .sp-step-active .sp-step-num {
            background: #1D442E;
            border-color: #1D442E;
            color: #fff;
        }
        .sp-step-active .sp-step-label {
            color: #1D442E;
            font-weight: 600;
        }
        .sp-step-connector {
            flex: 1;
            height: 2px;
            background: #eef0f3;
            min-width: 40px;
        }
        .sp-step-active ~ .sp-step-connector,
        .sp-step-connector + .sp-step-active ~ .sp-step-connector { background: #1D442E; }

        /* Step panels */
        .sp-step-panel {
            display: none;
            animation: sp-fade .3s ease-in-out;
        }
        .sp-step-panel.sp-step-active {
            display: block;
        }
        @keyframes sp-fade {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        #sp-submit:disabled { opacity: .5; cursor: not-allowed; }
        .sp-footer { display: flex; flex-direction: column; align-items: center; gap: 1rem; padding: 2.5rem 0; }
        .sp-footer img { max-height: 48px; }

        /* Modal checkout (guest) */
        .ct-modal-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,.5);
            display: flex; align-items: center; justify-content: center;
            z-index: 10000; padding: 1rem;
        }
        .ct-modal-overlay[hidden] { display: none; }
        .ct-modal {
            background: #fff; border-radius: 8px; width: 100%; max-width: 26rem;
            padding: 1.25rem; box-shadow: 0 10px 40px rgba(0,0,0,.2);
        }
        .ct-modal-head {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: .75rem;
        }
        .ct-modal-head h5 { margin: 0; font-weight: 600; }
        .ct-modal-close {
            border: 0; background: none; font-size: 1.5rem; line-height: 1;
            color: #828690; cursor: pointer;
        }
        .ct-field { margin-bottom: .75rem; }
        .ct-field label {
            display: block; font-size: .8125rem; font-weight: 600;
            margin-bottom: .25rem;
        }
        .ct-input {
            width: 100%; border: 1px solid #e0e0e0; border-radius: 6px;
            padding: .5rem .75rem; font-size: .875rem; color: #3e4954; background: #fff;
        }
        .ct-input:focus { outline: none; border-color: #1D442E; }
        .ct-form-error {
            background: #EAF3ED; border: 1px solid #B9D6C4; color: #1D442E;
            border-radius: 6px; padding: .5rem .75rem; font-size: .8125rem;
            margin-bottom: .75rem;
        }
        .ct-form-error[hidden] { display: none; }
        .ct-form-actions {
            display: flex; gap: .5rem; justify-content: flex-end;
        }
        .ct-btn-primary {
            border: 1px solid #1D442E; background: #1D442E; color: #fff;
            border-radius: 6px; padding: .5rem 1.25rem; font-size: .875rem;
            cursor: pointer;
        }
        .ct-btn-primary:hover { background: #163523; }
        .ct-btn-secondary {
            border: 1px solid #e0e0e0; background: #fff; color: #3e4954;
            border-radius: 6px; padding: .5rem 1.25rem; font-size: .875rem;
            cursor: pointer;
        }
        .ct-btn-secondary:hover { background: #fafbfc; }

        /* Input putih, teks hitam — hanya di form booking guest */
        .card-booking-form .form input,
        .card-booking-form .form textarea,
        .card-booking-form .dropdown-select {
            background-color: #fff !important;
            color: #000 !important;
        }

        /* Input tanggal supaya tampil sama rapi dengan dropdown jam */
        .card-booking-form #sp-date {
            border: 1px solid #e0e0e0 !important;
            border-radius: 10px !important;
            padding: 17px 17px !important;
            width: 100% !important;
            box-sizing: border-box !important;
            font-size: 16px !important;
            line-height: 1.3em !important;
        }

        /* Tombol disabled: teks putih biar tetap terbaca di bg gelap */
        .card-booking-form #sp-submit:disabled {
            opacity: 1;
        }
        .card-booking-form #sp-submit:disabled .btn-title,
        .card-booking-form #sp-submit:disabled .icon-circle i {
            color: #fff !important;
        }

        /* Qty buttons di rental & menu */
        .sp-qty-btn {
            border: 1px solid #1D442E; background: #fff; color: #1D442E;
            border-radius: 4px; width: 28px; height: 28px;
            display: flex; align-items: center; justify-content: center;
            font-size: .875rem; font-weight: 700; cursor: pointer;
        }
        .sp-qty-btn:hover { background: #1D442E; color: #fff; }
        .sp-qty-btn.danger { border-color: #dc3545; color: #dc3545; }
        .sp-qty-btn.danger:hover { background: #dc3545; color: #fff; border-color: #dc3545; }
        .sp-qty { min-width: 24px; text-align: center; font-weight: 700; color: #fff; }
        /* Harga di ringkasan pesanan harus terlihat di panel gelap */
        .sp-cart-items .text-muted { color: #fff !important; opacity: .9; }

        /* Slot waktu yang sudah dibooking: abu-abu + ikon kunci */
        .sp-panel.card-booking-form .dropdown-option.disabled {
            opacity: .55;
            text-decoration: line-through;
            cursor: not-allowed;
            position: relative;
        }
        .sp-panel.card-booking-form .dropdown-option.disabled::after {
            content: "\f023";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            float: right;
            margin-left: auto;
            opacity: .7;
        }

    </style>
</head>
<body>

    @include('components.guest-navbar', [
        'menuLinks' => [
            ['label' => 'Home', 'url' => '/'],
            ['label' => 'Jadwal & Booking', 'url' => '#booking'],
            ['label' => 'History', 'url' => '#history'],
            ['label' => 'Kontak', 'url' => '#kontak'],
        ],
    ])

    <main>
        <!-- Banner Home Section (template Adelux) -->
        <div class="section-wrapper pb-0">
            <div class="banner-home-container" id="banner-slideshow">
                <div class="slideshow-container">
                    <div class="slide active"></div>
                </div>
                <div class="hero-container">
                    <div class="banner-content-container">
                        <div class="banner-home-top">
                            <div class="banner-home-title animate-box animate__animated animated" data-animate="animate__fadeInLeft">
                                <div>
                                    <div class="sub-heading sub-heading-banner">
                                        <span class="sub-heading-title">Padel Club &amp; Community</span>
                                    </div>
                                </div>
                                <h1 class="secondary-accent">Booking Lapangan Seratus Padel</h1>
                            </div>
                        </div>

                        <div class="banner-home-bottom">
                            <div class="banner-home-community-container animate-box animate__animated animated" data-animate="animate__fadeInLeft">
                                <div class="card banner-home-community">
                                    <div class="home-community-img">
                                        <img src="{{ asset('client/assets/images/seratus-court.jpg') }}" alt="Seratus Padel Community">
                                    </div>
                                    <div class="home-community-content">
                                        <div class="d-flex flex-row align-items-center gspace-1">
                                            <div class="banner-reviewer-container">
                                                <img src="{{ asset('client/assets/images/seratus-logo-wide.png') }}" alt="Seratus Padel" class="sp-community-logo">
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <h5 class="secondary-accent mb-0">Padel &amp; Lifestyle in Tangsel</h5>
                                            <p class="secondary-accent mb-0">Tempat bermain padel dan hangout dengan fasilitas premium untuk pengalaman yang lebih seru.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="banner-home-cta-container animate-box animate__animated animated-delay-slow" data-animate="animate__fadeInRight">
                                <div class="banner-home-cta">
                                    <h3 class="secondary-accent">Siap Main Sekarang?</h3>
                                    <p class="secondary-accent">Pilih tanggal, lapangan, dan jam yang tersedia. Booking langsung tanpa membership.</p>
                                    <div>
                                        <a href="#booking" class="btn btn-accent">
                                            <span class="btn-title">Book a Court</span>
                                            <span class="icon-circle">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking: kalender -->
        <div class="section-wrapper py-0">
            <div class="section section-chooseus" id="booking">
                <div class="hero-container">
                    <div class="d-flex flex-column gspace-2 mb-4 animate-box animate__animated animated" data-animate="animate__fadeInLeft">
                        <div>
                            <div class="sub-heading">
                                <i class="fa-solid fa-circle accent-color-2"></i>
                                <span class="sub-heading-title">Booking Court</span>
                            </div>
                        </div>
                        <h2 class="mb-0">Jadwal Lapangan</h2>
                        <p class="mb-0 sp-muted">Pilih tanggal, lapangan, dan jam yang tersedia.</p>
                    </div>

                <div class="sp-booking-grid">
                <div class="card sp-calendar">
                    <div class="sp-cal-head">
                        <a class="sp-cal-nav" href="{{ url('/?bulan='.$prev) }}#booking" aria-label="Bulan sebelumnya">
                            <i class="fa-solid fa-chevron-left"></i>
                        </a>
                        <h4 class="mb-0">{{ $current->locale('id')->translatedFormat('F Y') }}</h4>
                        <a class="sp-cal-nav" href="{{ url('/?bulan='.$next) }}#booking" aria-label="Bulan berikutnya">
                            <i class="fa-solid fa-chevron-right"></i>
                        </a>
                    </div>

                    <div class="sp-cal-grid sp-cal-weekdays">
                        <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span>
                        <span>Jum</span><span>Sab</span><span>Min</span>
                    </div>

                    <div class="sp-cal-grid" id="sp-days">
                        @foreach ($weeks as $week)
                            @foreach ($week as $day)
                                @php
                                    $key = $day->format('Y-m-d');
                                    $isToday = $key === $today->format('Y-m-d');
                                    $isHoliday = isset($holidayDates[$key]);
                                    $isClosed = isset($closedDates[$key]);
                                    $isPast = $day->lt($today);
                                @endphp
                                <button type="button"
                                        class="sp-cal-day
                                            @if ($day->month !== $current->month) outside @endif
                                            @if ($isToday) today @endif
                                            @if ($isHoliday) holiday @endif
                                            @if ($isClosed) closed @endif
                                            @if ($isPast) past @endif"
                                        data-date="{{ $key }}"
                                        @if ($isHoliday) title="{{ $holidayDates[$key] }}" @endif
                                        @if ($isPast) disabled @endif>
                                    <span>{{ $day->day }}</span>
                                    @if ($isHoliday)<i class="fa-solid fa-star sp-star"></i>@endif
                                </button>
                            @endforeach
                        @endforeach
                    </div>

                    <div class="sp-legend">
                        <span><i class="sp-dot holiday"></i> Libur</span>
                        <span><i class="sp-dot closed"></i> Tutup</span>
                        <span><i class="sp-dot today"></i> Hari ini</span>
                    </div>
                </div>

                <div class="card sp-panel card-booking-form">
                    <!-- Progress bar -->
                    <div class="sp-progress" id="sp-progress">
                        <div class="sp-step sp-step-active" data-step="1">
                            <span class="sp-step-num">1</span>
                            <span class="sp-step-label">Tanggal &amp; Jam</span>
                        </div>
                        <div class="sp-step-connector"></div>
                        <div class="sp-step" data-step="2">
                            <span class="sp-step-num">2</span>
                            <span class="sp-step-label">Sewa Fasilitas</span>
                        </div>
                        <div class="sp-step-connector"></div>
                        <div class="sp-step" data-step="3">
                            <span class="sp-step-num">3</span>
                            <span class="sp-step-label">Makanan &amp; Minuman</span>
                        </div>
                        <div class="sp-step-connector"></div>
                        <div class="sp-step" data-step="4">
                            <span class="sp-step-num">4</span>
                            <span class="sp-step-label">Data Pemesan</span>
                        </div>
                        <div class="sp-step-connector"></div>
                        <div class="sp-step" data-step="5">
                            <span class="sp-step-num">5</span>
                            <span class="sp-step-label">Konfirmasi</span>
                        </div>
                    </div>

                    <div id="sp-alert-success" class="alert success hidden">
                        <span class="check-icon"><i class="fa-solid fa-2xl fa-check"></i></span>
                        <p></p>
                    </div>
                    <div id="sp-alert-error" class="alert error hidden">
                        <span class="cross-icon"><i class="fa-solid fa-2xl fa-xmark"></i></span>
                        <p></p>
                    </div>

                    <div id="sp-info" class="sp-info"></div>

                    <!-- Step 1: Tanggal & Jam -->
                    <div class="sp-step-panel sp-step-active" id="sp-step-1">
                        <h4 class="mb-3">Pilih Tanggal &amp; Jam Main</h4>
                        <div class="row row-cols-md-3 row-cols-1 grid-spacer-2">
                            <div class="col">
                                <div class="d-flex flex-column gspace-1">
                                    <label for="sp-date">Tanggal Main</label>
                                    <input type="text" id="sp-date" name="date" placeholder="Pilih tanggal di kalender" readonly>
                                </div>
                            </div>
                            <div class="col">
                                <div class="d-flex flex-column gspace-1">
                                    <label>Jam Mulai</label>
                                    <div class="dropdown-container" id="sp-start-dropdown">
                                        <div class="dropdown-select">
                                            <div class="d-flex flex-row align-items-center gap-3">
                                                <span class="selected-text">Pilih jam mulai</span>
                                            </div>
                                            <i class="fa-solid fa-caret-down"></i>
                                        </div>
                                        <div class="dropdown-list" id="sp-starts">
                                            <div class="dropdown-option disabled">Pilih tanggal dulu</div>
                                        </div>
                                        <input type="hidden" id="sp-start" name="start_time" class="dropdown-value">
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="d-flex flex-column gspace-1">
                                    <label>Jam Selesai</label>
                                    <div class="dropdown-container" id="sp-end-dropdown">
                                        <div class="dropdown-select">
                                            <div class="d-flex flex-row align-items-center gap-3">
                                                <span class="selected-text">Pilih jam selesai</span>
                                            </div>
                                            <i class="fa-solid fa-caret-down"></i>
                                        </div>
                                        <div class="dropdown-list" id="sp-ends">
                                            <div class="dropdown-option disabled">Pilih jam mulai dulu</div>
                                        </div>
                                        <input type="hidden" id="sp-end" name="end_time" class="dropdown-value">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row row-cols-md-2 row-cols-1 grid-spacer-2 mt-3">
                            <div class="col">
                                <div class="d-flex flex-column gspace-1">
                                    <label>Lapangan</label>
                                    <div class="dropdown-container" id="sp-court-dropdown">
                                        <div class="dropdown-select">
                                            <div class="d-flex flex-row align-items-center gap-3">
                                                <span class="selected-text">{{ $courtTypes->first()->name ?? 'Pilih lapangan' }} - Rp {{ number_format($courtTypes->first()->price_per_hour ?? 0, 0, ',', '.') }}/jam</span>
                                            </div>
                                            <i class="fa-solid fa-caret-down"></i>
                                        </div>
                                        <div class="dropdown-list">
                                            @foreach ($courtTypes as $court)
                                                <div class="dropdown-option @if ($loop->first) selected @endif"
                                                     data-value="{{ $court->id }}"
                                                     data-price="{{ $court->price_per_hour ?? 0 }}">{{ $court->name }} - Rp {{ number_format($court->price_per_hour ?? 0, 0, ',', '.') }}/jam</div>
                                            @endforeach
                                        </div>
                                        <input type="hidden" id="sp-court" name="court" class="dropdown-value"
                                               value="{{ $courtTypes->first()->id ?? '' }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="d-flex flex-column gspace-1">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn btn-accent w-100" id="sp-next-step-1">
                                        <span class="btn-title">Lanjutkan</span>
                                        <span class="icon-circle"><i class="fa-solid fa-arrow-right"></i></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Sewa Fasilitas -->
                    <div class="sp-step-panel" id="sp-step-2">
                        <h4 class="mb-3">Sewa Fasilitas Tambahan</h4>
                        <p class="sp-muted mb-3">Pilih perlengkapan yang ingin Anda sewa.</p>
                        <div class="sp-sub-heading mb-2">
                            <span class="sub-heading-title" style="font-size:1rem;">Daftar Fasilitas</span>
                        </div>
                        <div id="sp-rental-list" class="sp-rental-list">
                            <p class="sp-muted">Memuat fasilitas...</p>
                        </div>
                        <div class="mt-3 d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" id="sp-prev-step-2">
                                <span class="btn-title">Kembali</span>
                            </button>
                            <button type="button" class="btn btn-accent" id="sp-next-step-2">
                                <span class="btn-title">Lanjutkan</span>
                                <span class="icon-circle"><i class="fa-solid fa-arrow-right"></i></span>
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Makanan & Minuman -->
                    <div class="sp-step-panel" id="sp-step-3">
                        <h4 class="mb-3">Makanan &amp; Minuman</h4>
                        <p class="sp-muted mb-3">Pilih menu dari Nuri's Nest Cafe.</p>
                        <div class="sp-sub-heading mb-2">
                            <span class="sub-heading-title" style="font-size:1rem;">Daftar Menu</span>
                        </div>
                        <div id="sp-menu-list" class="sp-menu-list">
                            <p class="sp-muted">Memuat menu...</p>
                        </div>
                        <div class="mt-3 d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" id="sp-prev-step-3">
                                <span class="btn-title">Kembali</span>
                            </button>
                            <button type="button" class="btn btn-accent" id="sp-next-step-3">
                                <span class="btn-title">Lanjutkan</span>
                                <span class="icon-circle"><i class="fa-solid fa-arrow-right"></i></span>
                            </button>
                        </div>
                    </div>

                    <!-- Step 4: Data Pemesan -->
                    <div class="sp-step-panel" id="sp-step-4">
                        <h4 class="mb-3">Data Pemesan</h4>
                        <p class="sp-muted mb-3">Isi nama dan nomor HP Anda.</p>
                        <form id="sp-co-form" class="form">
                            <div class="row row-cols-md-2 row-cols-1 grid-spacer-2">
                                <div class="col">
                                    <div class="d-flex flex-column gspace-1">
                                        <label for="sp-co-name">Nama Lengkap</label>
                                        <input type="text" id="sp-co-name" name="name" required maxlength="100" placeholder="Nama pemesan">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="d-flex flex-column gspace-1">
                                        <label for="sp-co-phone">No. HP (opsional)</label>
                                        <input type="tel" id="sp-co-phone" name="phone" maxlength="30" placeholder="08...">
                                    </div>
                                </div>
                            </div>
                            <div class="ct-form-error" id="sp-co-error" hidden></div>
                        </form>
                        <div class="mt-3 d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" id="sp-prev-step-4">
                                <span class="btn-title">Kembali</span>
                            </button>
                            <button type="button" class="btn btn-accent" id="sp-next-step-4">
                                <span class="btn-title">Lanjutkan</span>
                                <span class="icon-circle"><i class="fa-solid fa-arrow-right"></i></span>
                            </button>
                        </div>
                    </div>

                    <!-- Step 5: Konfirmasi -->
                    <div class="sp-step-panel" id="sp-step-5">
                        <h4 class="mb-3">Konfirmasi Pemesanan</h4>
                        <p class="sp-muted mb-3">Periksa kembali detail pemesanan sebelum konfirmasi.</p>
                        <div class="sp-cart-summary mt-3">
                            <div class="d-flex justify-content-between mb-1">
                                <strong>Total</strong>
                                <span id="sp-cart-total-5" class="invoice-total">Rp 0</span>
                            </div>
                            <div id="sp-cart-items-5" class="sp-cart-items">
                                <p class="sp-muted">Belum ada item.</p>
                            </div>
                        </div>
                        <div class="mt-3 d-flex justify-content-between">
                            <button type="button" class="btn btn-secondary" id="sp-prev-step-5">
                                <span class="btn-title">Kembali</span>
                            </button>
                            <button type="button" class="btn btn-accent" id="sp-confirm-final">
                                <span class="btn-title">Konfirmasi Booking</span>
                                <span class="icon-circle"><i class="fa-solid fa-arrow-right"></i></span>
                            </button>
                        </div>
                    </div>
                </div>
                </div>
                </div>
            </div>
        </div>

        <!-- Fasilitas: kartu bergaya How to Book dari template Adelux -->
        <div class="section" id="fasilitas">
            <div class="hero-container">
                <div class="d-flex flex-column gspace-5">
                    <div class="booking-process-heading">
                        <div>
                            <div class="sub-heading">
                                <i class="fa-solid fa-circle accent-color-2"></i>
                                <span class="sub-heading-title">Fasilitas</span>
                            </div>
                        </div>
                        <h2>Lebih dari sekadar lapangan.</h2>
                        <p>Seratus Padel menyiapkan tempat bermain, tempat istirahat, dan tempat berkumpul untuk semua level pemain.</p>
                    </div>

                    <div class="row row-cols-xl-3 row-cols-md-2 row-cols-1 grid-spacer-2">
                        <div class="col">
                            <div class="card card-process">
                                <div class="icon"><h4 class="accent-color mb-0">01</h4></div>
                                <div>
                                    <h4>Premium Lapangan Padel</h4>
                                    <p>Lapangan indoor dan outdoor dengan jadwal yang bisa dilihat langsung.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card card-process">
                                <div class="icon"><h4 class="accent-color mb-0">02</h4></div>
                                <div>
                                    <h4>Nuri's Nest Cafe</h4>
                                    <p>Tempat makan dan ngopi sebelum atau sesudah main.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card card-process">
                                <div class="icon"><h4 class="accent-color mb-0">03</h4></div>
                                <div>
                                    <h4>VIP Room Full AC</h4>
                                    <p>Ruang privat yang sejuk untuk istirahat atau berkumpul tim.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card card-process">
                                <div class="icon"><h4 class="accent-color mb-0">04</h4></div>
                                <div>
                                    <h4>Mahjong Area</h4>
                                    <p>Area untuk komunitas Mahjong Club dan pertemuan anggota.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card card-process">
                                <div class="icon"><h4 class="accent-color mb-0">05</h4></div>
                                <div>
                                    <h4>Mushola</h4>
                                    <p>Tempat ibadah yang bersih dan nyaman untuk pengunjung.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card card-process">
                                <div class="icon"><h4 class="accent-color mb-0">06</h4></div>
                                <div>
                                    <h4>Toilet Full AC</h4>
                                    <p>Toilet berpendingin yang selalu dijaga kebersihannya.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Galeri: kartu bergaya Our Service dari template Adelux -->
        <div class="section" id="galeri">
            <div class="hero-container">
                <div class="d-flex flex-column gspace-5">
                    <div class="service-title-container">
                        <div class="row row-cols-1 grid-spacer-2">
                            <div class="col">
                                <div class="d-flex flex-column gspace-2 justify-content-center text-md-start text-center animate-box animate__animated animated" data-animate="animate__fadeInLeft">
                                    <div>
                                        <div class="sub-heading">
                                            <i class="fa-solid fa-circle accent-color-2"></i>
                                            <span class="sub-heading-title">Galeri</span>
                                        </div>
                                    </div>
                                    <h2>Galeri Seratus Padel</h2>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row row-cols-xl-4 row-cols-md-2 row-cols-1 grid-spacer-2 w-100">
                        @foreach ([
                            ['icon' => 'Icon-5.png', 'image' => 'service-court.jpg', 'title' => 'Padel Court Rental', 'delay' => 'animated-delay-fast'],
                            ['icon' => 'Icon-6.png', 'image' => 'service-academy.jpg', 'title' => 'Padel Academy & Coaching', 'delay' => 'animated'],
                            ['icon' => 'Icon-7.png', 'image' => 'service-tournament.jpg', 'title' => 'Padel Tournaments', 'delay' => 'animated'],
                            ['icon' => 'Icon-8.png', 'image' => 'service-membership.jpg', 'title' => 'Padel Club Membership', 'delay' => 'animated-delay-slow'],
                        ] as $service)
                            <div class="col">
                                <div class="card card-service animate-box animate__animated {{ $service['delay'] }}" data-animate="animate__fadeInRight">
                                    <div class="image-container">
                                        <div class="service-icon-container">
                                            <div class="service-icon">
                                                <img src="{{ asset('client/assets/images/'.$service['icon']) }}" alt="Service Image" class="img-fluid">
                                            </div>
                                        </div>
                                        <img src="{{ asset('client/assets/images/gallery/'.$service['image']) }}" alt="Service Image" class="service-img" style="object-fit:cover;">
                                        <div class="service-detail-container">
                                            <div class="service-detail">
                                                <h4 class="secondary-accent">{{ $service['title'] }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Riwayat Pemesanan: kartu bergaya service.html dari template Adelux -->
        <div class="section pt-0" id="history">
            <div class="hero-container">
                <div class="d-flex flex-column gspace-5">
                    <div class="service-title-container">
                        <div class="row row-cols-md-2 row-cols-1 grid-spacer-2">
                            <div class="col">
                                <div class="d-flex flex-column gspace-2 justify-content-center text-md-start text-center animate-box animate__animated animated" data-animate="animate__fadeInLeft">
                                    <div>
                                        <div class="sub-heading">
                                            <i class="fa-solid fa-circle accent-color-2"></i>
                                            <span class="sub-heading-title">Riwayat Pemesanan</span>
                                        </div>
                                    </div>
                                    <h2>Pesanan Anda, Siap Ditunjukkan</h2>
                                </div>
                            </div>
                            <div class="col">
                                <div class="d-flex flex-column h-100 align-items-center align-items-md-end justify-content-center justify-content-md-end animate-box animate__animated animated" data-animate="animate__fadeInRight">
                                    <a href="#booking" class="btn btn-accent">
                                        <span class="btn-title">Pilih Jadwal</span>
                                        <span class="icon-circle"><i class="fa-solid fa-arrow-right"></i></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="history-list" class="row row-cols-xl-4 row-cols-md-2 row-cols-1 grid-spacer-2 w-100">
                        @forelse ($histories as $trx)
                            <div class="col">
                                <div class="card card-service animate-box animate__animated animated" data-animate="animate__fadeInRight">
                                    <div class="image-container">
                                        <div class="service-icon-container">
                                            <div class="service-icon">
                                                <div class="sp-pdf-badge" style="width:48px;height:48px;border-radius:12px;font-size:1.25rem;"><i class="fa-solid fa-file-pdf"></i></div>
                                            </div>
                                        </div>
                                        <a href="{{ $trx['pdf_url'] }}" target="_blank" rel="noopener" class="sp-pdf-preview-link" aria-label="Preview PDF {{ $trx['invoice_code'] }}">
                                            <div class="service-img sp-pdf-preview">
                                                <div class="sp-pdf-badge"><i class="fa-solid fa-file-pdf"></i></div>
                                                <span class="sp-pdf-code">{{ $trx['invoice_code'] }}</span>
                                            </div>
                                        </a>
                                        <div class="service-detail-container"><div class="service-detail">
                                            <p class="text-white mb-2 sp-history-code">{{ $trx['invoice_code'] }}</p>
                                            <span class="sp-status-badge">{{ $trx['status_label'] }}</span>
                                            <div class="sp-history-actions mt-2">
                                                <a href="{{ $trx['pdf_url'] }}" target="_blank" rel="noopener" class="service-btn" aria-label="Preview PDF {{ $trx['invoice_code'] }}">
                                                    <span class="icon-circle"><i class="fa-solid fa-file-pdf"></i></span>
                                                </a>
                                                <a href="{{ $trx['invoice_url'] }}" class="service-btn" aria-label="Lihat invoice {{ $trx['invoice_code'] }}">
                                                    <span class="icon-circle"><i class="fa-solid fa-arrow-right"></i></span>
                                                </a>
                                            </div>
                                        </div></div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12"><p class="sp-muted sp-history-empty">Belum ada riwayat pemesanan.</p></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Kontak: desain dari contact.html, form diganti maps -->
        <div class="section" id="kontak">
            <div class="hero-container overflow-hidden">
                <div class="row row-cols-xl-2 row-cols-1 grid-spacer-5 grid-spacer-xl-100">
                    <div class="col">
                        <div class="d-flex flex-column gspace-5">
                            <div class="d-flex flex-column gspace-2">
                                <div>
                                    <div class="sub-heading">
                                        <i class="fa-solid fa-circle accent-color-2"></i>
                                        <span class="sub-heading-title">We're Here to Help!</span>
                                    </div>
                                </div>
                                <h2>Get in Touch with Seratus Padel</h2>
                                <p>Siap booking lapangan, gabung komunitas, atau sekadar bertanya? Tim Seratus Padel siap membantu Anda.</p>
                            </div>
                            <div class="d-flex flex-column gspace-2">
                                <div class="d-flex flex-row gspace-2 align-items-start">
                                    <div>
                                        <div class="contact-icon"><i class="fa-solid fa-phone-volume"></i></div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <h6 class="contact-info-heading">Phone Number</h6>
                                        <h4>0812-0000-0000</h4>
                                    </div>
                                </div>
                                <div class="d-flex flex-row gspace-1 align-items-start">
                                    <div>
                                        <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <h6 class="contact-info-heading">Email Address</h6>
                                        <h4>hello@seratuspadel.test</h4>
                                    </div>
                                </div>
                                <div class="d-flex flex-row gspace-1 align-items-start">
                                    <div>
                                        <div class="contact-icon"><i class="fa-solid fa-clock"></i></div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <h6 class="contact-info-heading">Opening Hours</h6>
                                        <h4>Senin - Jumat: 08.00 - 20.00</h4>
                                        <h4>Sabtu: 06.00 - 22.00</h4>
                                        <h4>Minggu: Tutup</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card card-contact-form h-100 justify-content-center">
                            <h3 class="secondary-accent">Lokasi Kami</h3>
                            <p class="accent-color-8">Klik peta untuk membuka rute di Google Maps.</p>
                            <iframe loading="lazy" class="maps" style="border:0;"
                                src="https://maps.google.com/maps?q=Seratus%20Padel&amp;t=m&amp;z=14&amp;output=embed&amp;iwloc=near"
                                title="Lokasi Seratus Padel" aria-label="Lokasi Seratus Padel">
                            </iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Checkout -->
        <div class="ct-modal-overlay" id="sp-checkout-modal" hidden>
            <div class="ct-modal">
                <div class="ct-modal-head">
                    <h5>Konfirmasi Pemesanan</h5>
                    <button type="button" class="ct-modal-close" id="sp-checkout-close" aria-label="Tutup">&times;</button>
                </div>

                <div class="ct-field">
                    <label for="sp-co-name">Nama Lengkap</label>
                    <input type="text" id="sp-co-name" class="ct-input" maxlength="100" placeholder="Nama pemesan">
                </div>
                <div class="ct-field">
                    <label for="sp-co-phone">No. HP (opsional)</label>
                    <input type="tel" id="sp-co-phone" class="ct-input" maxlength="30" placeholder="08...">
                </div>
                <div class="ct-form-error" id="sp-co-error" hidden></div>

                <div class="ct-form-actions">
                    <button type="button" class="ct-btn-secondary" id="sp-co-cancel">Batal</button>
                    <button type="button" class="ct-btn-primary" id="sp-co-confirm">Konfirmasi Booking</button>
                </div>
            </div>
        </div>

    </main>

    <!-- Footer: versi ringkas dari contact.html -->
    <footer>
        <div class="section pb-0 bg-accent-color">
            <div class="hero-container">
                <div class="footer-content-container" style="gap:48px 0;">
                    <div class="row row-cols-xl-2 row-cols-1 grid-spacer-2">
                        <div class="col">
                            <div class="d-flex flex-column gspace-2">
                                <div class="footer-logo-container">
                                    <img src="{{ asset('client/assets/images/seratus-logo-wide.png') }}" alt="Seratus Padel" class="img-fluid">
                                </div>
                                <h4 class="secondary-accent mb-0">seratuspadel.com</h4>
                                <p class="secondary-accent mb-0">Sport, Social &amp; Culinary Destination</p>
                            </div>
                        </div>
                        <div class="col">
                            <div class="d-flex flex-column gspace-2">
                                <h4 class="secondary-accent">Seratus Padel</h4>
                                <div class="underline-primary-accent"></div>
                                <p class="secondary-accent mb-0">Buka setiap hari pukul 06:00 – 22:00 WIB. Dilengkapi 2 lapangan padel standar turnamen, ruangan Mahjong 8 table exclusive di lantai 2, serta Nuri's Nest Cafe &amp; Coffee Bar.</p>
                            </div>
                        </div>
                    </div>
                    <div class="footer-copyright-container">
                        <h6 class="secondary-accent mb-0">Copyright © Seratus Padel 2026</h6>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('client/assets/js/vendor/jquery.min.js') }}"></script>
    <script src="{{ asset('client/assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Animasi bawaan template Adelux untuk elemen .animate-box
        (function () {
            var boxes = document.querySelectorAll('[data-animate]');
            if (!('IntersectionObserver' in window)) {
                boxes.forEach(function (el) {
                    el.classList.add(el.dataset.animate);
                    el.style.opacity = 1;
                });
                return;
            }
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        var el = entry.target;
                        el.classList.add(el.dataset.animate);
                        el.style.opacity = 1;
                        observer.unobserve(el);
                    }
                });
            }, { threshold: 0.1 });
            boxes.forEach(function (el) { observer.observe(el); });
        })();

        (function () {
            var csrf = document.querySelector('meta[name="csrf-token"]').content;
            var jadwalUrl = '{{ route("guest.jadwal") }}';
            var checkoutUrl = '{{ route("guest.checkout") }}';
            var operatingHours = @json($operatingHours);
            var holidayMap = @json($holidayDates);

            /* ---------- Elemen DOM ---------- */
            var days = document.getElementById('sp-days');
            var dateInput = document.getElementById('sp-date');
            var info = document.getElementById('sp-info');
            var startInput = document.getElementById('sp-start');
            var endInput = document.getElementById('sp-end');
            var startDropdown = document.getElementById('sp-start-dropdown');
            var endDropdown = document.getElementById('sp-end-dropdown');
            var startsList = document.getElementById('sp-starts');
            var endsList = document.getElementById('sp-ends');
            var courtDropdown = document.getElementById('sp-court-dropdown');
            var courtInput = document.getElementById('sp-court');

            var successBox = document.getElementById('sp-alert-success');
            var errorBox = document.getElementById('sp-alert-error');

            /* Step elements */
            var stepPanels = document.querySelectorAll('.sp-step-panel');
            var stepButtons = document.querySelectorAll('.sp-step');
            var currentStep = 1;

            var totalEl = document.getElementById('sp-cart-total');
            var totalEl5 = document.getElementById('sp-cart-total-5');
            var cartItemsEl = document.getElementById('sp-cart-items-5');

            var rentalList = document.getElementById('sp-rental-list');
            var menuList = document.getElementById('sp-menu-list');

            var checkoutModal = document.getElementById('sp-checkout-modal');
            var coName = document.getElementById('sp-co-name');
            var coPhone = document.getElementById('sp-co-phone');
            var coError = document.getElementById('sp-co-error');

            /* ---------- State ---------- */
            var state = {
                date: null,
                courtId: courtInput.value ? +courtInput.value : null,
                start: null,
                end: null,
                bookings: [],
                seq: 0
            };
            var fmt = new Intl.DateTimeFormat('id-ID', {
                weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
            });
            var shortFmt = new Intl.DateTimeFormat('id-ID', {
                day: '2-digit', month: 'short', year: 'numeric'
            });

            /* ---------- Util ---------- */
            function pad(n) { return (n < 10 ? '0' : '') + n; }
            function toMin(t) { var p = t.split(':'); return (+p[0]) * 60 + (+p[1]); }
            function fmtMin(m) { return pad(Math.floor(m / 60)) + ':' + pad(m % 60); }
            function dateLabel(iso) {
                var p = iso.split('-');
                return fmt.format(new Date(p[0], p[1] - 1, p[2]));
            }
            function dayOfWeek(iso) {
                var p = iso.split('-');
                var d = new Date(p[0], p[1] - 1, p[2]).getDay();
                return d === 0 ? 7 : d;
            }
            function hoursForDate(iso) {
                var dow = dayOfWeek(iso);
                var open = null, close = null;
                operatingHours.forEach(function (r) {
                    if (dow >= r.day_from && dow <= r.day_to) {
                        var o = toMin(r.open_time), c = toMin(r.close_time);
                        if (open === null || o < open) open = o;
                        if (close === null || c > close) close = c;
                    }
                });
                return open === null ? null : { open: open, close: close };
            }
            function isBlocked(min) {
                return state.bookings.some(function (b) {
                    return b.s <= min && min < b.e;
                });
            }
            function hasConflict(startMin, endMin) {
                return state.bookings.some(function (b) {
                    return startMin < b.e && endMin > b.s;
                });
            }
            function generateSlots(openMin, closeMin, afterMin) {
                var slots = [];
                for (var m = openMin; m < closeMin; m += 30) {
                    if (afterMin !== null && m <= afterMin) continue;
                    slots.push({ value: fmtMin(m), label: fmtMin(m), blocked: isBlocked(m) });
                }
                return slots;
            }
            function showAlert(msg, ok) {
                clearAlert();
                var box = ok ? successBox : errorBox;
                if (!box) return;
                var p = box.querySelector('p');
                if (p) p.textContent = msg;
                box.classList.remove('hidden');
            }
            function clearAlert() {
                if (successBox) {
                    successBox.classList.add('hidden');
                    var p1 = successBox.querySelector('p');
                    if (p1) p1.textContent = '';
                }
                if (errorBox) {
                    errorBox.classList.add('hidden');
                    var p2 = errorBox.querySelector('p');
                    if (p2) p2.textContent = '';
                }
            }
            function setDropdown(container, value, text) {
                if (!container) return;
                if (value !== null) {
                    container.querySelectorAll('.dropdown-option').forEach(function (opt) {
                        opt.classList.toggle('selected', opt.dataset.value === String(value));
                    });
                    var input = container.querySelector('.dropdown-value');
                    if (input) input.value = value;
                }
                if (text !== null) {
                    var sel = container.querySelector('.selected-text');
                    if (sel) sel.textContent = text;
                }
                container.classList.remove('active');
            }
            function formatRp(n) {
                return 'Rp ' + Number(n).toLocaleString('id-ID');
            }

            /* ---------- Step navigation ---------- */
            function goStep(n) {
                stepPanels.forEach(function (p) { p.classList.remove('sp-step-active'); });
                stepButtons.forEach(function (b) { b.classList.remove('sp-step-active'); });
                document.getElementById('sp-step-' + n).classList.add('sp-step-active');
                document.querySelector('.sp-step[data-step="' + n + '"]').classList.add('sp-step-active');
                currentStep = n;
                clearAlert();
                if (n === 5) renderCartSummary();
                // Auto-load rental data when entering step 2
                if (n === 2 && !rentalLoaded) {
                    rentalLoading = true;
                    rentalList.innerHTML = '<p class="sp-muted">Memuat fasilitas...</p>';
                    loadRentals(function () {
                        rentalLoaded = true;
                        rentalLoading = false;
                    });
                }
                // Auto-load menu data when entering step 3
                if (n === 3 && !menuLoaded) {
                    menuLoading = true;
                    menuList.innerHTML = '<p class="sp-muted">Memuat menu...</p>';
                    loadMenus(function () {
                        menuLoaded = true;
                        menuLoading = false;
                    });
                }
            }

            document.querySelectorAll('#sp-next-step-1, #sp-next-step-2, #sp-next-step-3, #sp-next-step-4, #sp-prev-step-2, #sp-prev-step-3, #sp-prev-step-4, #sp-prev-step-5').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var id = this.id;
                    if (id === 'sp-next-step-1') {
                        if (!state.start || !state.end || !state.date) { showAlert('Pilih tanggal dan jam terlebih dahulu.', false); return; }
                        var startMin = toMin(state.start);
                        var endMin = toMin(state.end);
                        if (endMin <= startMin) { showAlert('Jam selesai harus setelah jam mulai.', false); return; }
                        if (hasConflict(startMin, endMin)) {
                            var bentrok = state.bookings.find(function (b) { return startMin < b.e && endMin > b.s; });
                            showAlert('Jam ' + state.start + '–' + state.end + ' bentrok dengan booking ' +
                                fmtMin(bentrok.s) + '–' + fmtMin(bentrok.e) + '.', false);
                            return;
                        }
                        goStep(2);
                    } else if (id === 'sp-next-step-2') { goStep(3); }
                    else if (id === 'sp-next-step-3') { goStep(4); }
                    else if (id === 'sp-next-step-4') {
                        if (!coName.value.trim()) { showAlert('Nama pemesan wajib diisi.', false); return; }
                        goStep(5);
                    } else if (id === 'sp-prev-step-2') { goStep(1); }
                    else if (id === 'sp-prev-step-3') { goStep(2); }
                    else if (id === 'sp-prev-step-4') { goStep(3); }
                    else if (id === 'sp-prev-step-5') { goStep(4); }
                });
            });

            /* ---------- Calendar & time ---------- */
            function resetTimes() {
                state.start = null;
                state.end = null;
                startInput.value = '';
                endInput.value = '';
                setDropdown(startDropdown, null, 'Pilih jam mulai');
                setDropdown(endDropdown, null, 'Pilih jam selesai');
                endsList.innerHTML = '<div class="dropdown-option disabled">Pilih jam mulai dulu</div>';
            }
            function renderStarts() {
                startsList.innerHTML = '';
                if (!state.date) {
                    startsList.innerHTML = '<div class="dropdown-option disabled">Pilih tanggal dulu</div>';
                    return;
                }
                var holidayName = holidayMap[state.date];
                if (holidayName) {
                    info.className = 'sp-info holiday';
                    info.textContent = 'Hari libur: ' + holidayName + '. Tidak ada jadwal booking.';
                    startsList.innerHTML = '<div class="dropdown-option disabled">Tidak ada jadwal pada hari libur</div>';
                    return;
                }
                var range = hoursForDate(state.date);
                if (!range) {
                    info.className = 'sp-info closed';
                    info.textContent = 'Lapangan tutup pada hari ini.';
                    startsList.innerHTML = '<div class="dropdown-option disabled">Tidak ada jadwal pada hari ini</div>';
                    return;
                }
                info.textContent = 'Jam operasional: ' + fmtMin(range.open) + ' – ' + fmtMin(range.close);
                var slots = generateSlots(range.open, range.close, null);
                var html = '';
                slots.forEach(function (s) {
                    var cls = 'dropdown-option' + (s.blocked ? ' disabled' : '');
                    html += '<div class="' + cls + '" data-value="' + s.value + '">' + s.label + '</div>';
                });
                startsList.innerHTML = html;
            }
            function renderEnds() {
                endsList.innerHTML = '';
                if (!state.date || state.start === null) {
                    endsList.innerHTML = '<div class="dropdown-option disabled">Pilih jam mulai dulu</div>';
                    return;
                }
                var holidayName = holidayMap[state.date];
                if (holidayName) {
                    endsList.innerHTML = '<div class="dropdown-option disabled">Tidak ada jadwal pada hari libur</div>';
                    return;
                }
                var range = hoursForDate(state.date);
                if (!range) {
                    endsList.innerHTML = '<div class="dropdown-option disabled">Tidak ada jadwal pada hari ini</div>';
                    return;
                }
                var startMin = toMin(state.start);
                var slots = generateSlots(range.open, range.close, startMin);
                var html = '';
                slots.forEach(function (s) {
                    var cls = 'dropdown-option' + (s.blocked ? ' disabled' : '');
                    html += '<div class="' + cls + '" data-value="' + s.value + '">' + s.label + '</div>';
                });
                endsList.innerHTML = html;
            }
            function loadJadwal() {
                if (!state.date || !state.courtId) return;
                var seq = ++state.seq;
                var url = jadwalUrl + '?tanggal=' + encodeURIComponent(state.date)
                    + '&court_type_id=' + state.courtId;
                fetch(url, { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (json) {
                        if (seq !== state.seq) return;
                        state.bookings = (json.bookings || []).map(function (b) {
                            return {
                                start: b.start, end: b.end, customer: b.customer,
                                description: b.description,
                                s: toMin(b.start), e: toMin(b.end)
                            };
                        });
                        renderStarts();
                        renderEnds();
                    })
                    .catch(function () {
                        if (seq === state.seq) showAlert('Gagal memuat jadwal.', false);
                    });
            }
            function selectDay(btn) {
                days.querySelectorAll('.sp-cal-day.selected').forEach(function (el) {
                    el.classList.remove('selected');
                });
                btn.classList.add('selected');
                state.date = btn.dataset.date;
                var p = state.date.split('-');
                dateInput.value = shortFmt.format(new Date(p[0], p[1] - 1, p[2]));
                resetTimes();
                clearAlert();
                renderStarts();
                loadJadwal();
            }

            days.addEventListener('click', function (e) {
                var btn = e.target.closest('.sp-cal-day');
                if (btn && !btn.disabled) selectDay(btn);
            });

            // Dropdown click toggle
            document.querySelectorAll('.dropdown-container').forEach(function (container) {
                container.querySelector('.dropdown-select').addEventListener('click', function (e) {
                    e.stopPropagation();
                    var wasActive = container.classList.contains('active');
                    document.querySelectorAll('.dropdown-container').forEach(function (el) {
                        el.classList.remove('active');
                    });
                    container.classList.toggle('active', !wasActive);
                });
            });
            document.addEventListener('click', function () {
                document.querySelectorAll('.dropdown-container').forEach(function (el) {
                    el.classList.remove('active');
                });
            });

            courtDropdown.addEventListener('click', function (e) {
                var opt = e.target.closest('.dropdown-option');
                if (!opt || !opt.dataset.value) return;
                setDropdown(courtDropdown, opt.dataset.value, opt.textContent.trim());
                state.courtId = +opt.dataset.value;
                clearAlert();
                loadJadwal();
            });

            startDropdown.addEventListener('click', function (e) {
                var opt = e.target.closest('.dropdown-option');
                if (!opt || !opt.dataset.value || opt.classList.contains('disabled')) return;
                setDropdown(startDropdown, opt.dataset.value, opt.textContent.trim());
                state.start = opt.dataset.value;
                state.end = null;
                endInput.value = '';
                setDropdown(endDropdown, null, 'Pilih jam selesai');
                clearAlert();
                renderEnds();
            });

            endDropdown.addEventListener('click', function (e) {
                var opt = e.target.closest('.dropdown-option');
                if (!opt || !opt.dataset.value || opt.classList.contains('disabled')) return;
                setDropdown(endDropdown, opt.dataset.value, opt.textContent.trim());
                state.end = opt.dataset.value;
                clearAlert();
            });

            /* ---------- Item lokal (tidak ada session cart) ---------- */
            var cartItems = [];

            function addCartItem(itemType, itemId, itemName, unitPrice, qty, notes) {
                // Jika sama tipe & id & notes, gabungkan qty
                var found = cartItems.find(function (i) {
                    return i.item_type === itemType && i.item_id === itemId && (i.notes || '') === (notes || '');
                });
                if (found) {
                    found.qty += qty;
                    found.subtotal = found.unit_price * found.qty;
                } else {
                    cartItems.push({
                        item_type: itemType,
                        item_id: itemId,
                        item_name: itemName,
                        unit_price: unitPrice,
                        qty: qty,
                        subtotal: unitPrice * qty,
                        notes: notes
                    });
                }
            }

            // Dipakai untuk rental & menu: qty di list adalah jumlah akhir, bukan penambahan
            function syncCartItem(itemType, itemId, name, price, qty) {
                var idx = cartItems.findIndex(function (i) {
                    return i.item_type === itemType && i.item_id === itemId && !(i.notes || '');
                });
                if (qty <= 0) {
                    if (idx >= 0) cartItems.splice(idx, 1);
                } else if (idx >= 0) {
                    cartItems[idx].item_name = name;
                    cartItems[idx].unit_price = price;
                    cartItems[idx].qty = qty;
                    cartItems[idx].subtotal = price * qty;
                } else {
                    cartItems.push({
                        item_type: itemType,
                        item_id: itemId,
                        item_name: name,
                        unit_price: price,
                        qty: qty,
                        subtotal: price * qty,
                        notes: null
                    });
                }
                renderCartSummary();
            }

            function removeCartItem(index) {
                cartItems.splice(index, 1);
                renderCartSummary();
            }

            function updateCartQty(index, newQty) {
                if (newQty < 1) {
                    removeCartItem(index);
                    return;
                }
                cartItems[index].qty = newQty;
                cartItems[index].subtotal = cartItems[index].unit_price * newQty;
                renderCartSummary();
            }

            function getCartTotal() {
                return cartItems.reduce(function (sum, i) { return sum + i.subtotal; }, 0);
            }

            function renderCartSummary() {
                var total = getCartTotal();
                if (totalEl) totalEl.textContent = formatRp(total);
                if (totalEl5) totalEl5.textContent = formatRp(total);
                if (!cartItemsEl) return;
                cartItemsEl.innerHTML = '';
                if (cartItems.length === 0) {
                    cartItemsEl.innerHTML = '<p class="sp-muted">Belum ada item.</p>';
                    return;
                }
                cartItems.forEach(function (item, idx) {
                    var row = document.createElement('div');
                    row.className = 'd-flex justify-content-between align-items-center mb-2 p-2 border rounded';
                    row.innerHTML =
                        '<div>' +
                        '<span class="d-block">' + item.item_name + '</span>' +
                        '<span class="text-muted small">' + item.qty + ' × ' + formatRp(item.unit_price) + ' = ' + formatRp(item.subtotal) + '</span>' +
                        '</div>' +
                        '<div class="d-flex align-items-center gap-1">' +
                        '<button type="button" class="sp-qty-btn" data-idx="' + idx + '" data-dir="-">−</button>' +
                        '<span class="sp-qty">' + item.qty + '</span>' +
                        '<button type="button" class="sp-qty-btn" data-idx="' + idx + '" data-dir="+">+</button>' +
                        '<button type="button" class="sp-qty-btn danger" data-idx="' + idx + '" style="margin-left:4px;">×</button>' +
                        '</div>';
                    cartItemsEl.appendChild(row);
                });
                // bind semua tombol: +, −, dan hapus (×)
                cartItemsEl.querySelectorAll('.sp-qty-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        var idx = +this.dataset.idx;
                        if (this.classList.contains('danger')) {
                            if (window.confirm('Hapus item ini dari pesanan?')) {
                                removeCartItem(idx);
                            }
                            return;
                        }
                        var dir = this.dataset.dir;
                        var newQty = cartItems[idx].qty + (dir === '+' ? 1 : -1);
                        updateCartQty(idx, newQty);
                    });
                });
            }

            /* ---------- Rental facilities ---------- */
            function loadRentals(onDone) {
                if (!rentalList) { if (onDone) onDone(); return; }
                fetch('{{ route("guest.rental-facilities.data") }}', { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (json) {
                        var items = json.facilities || [];
                        var html = '';
                        if (items.length === 0) {
                            html = '<p class="sp-muted">Tidak ada fasilitas sewa.</p>';
                        } else {
                            items.forEach(function (f) {
                                html +=
                                    '<div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded" style="border-color:#eef0f3;">' +
                                    '<span>' + f.item + ' — ' + formatRp(f.price) + '/pcs</span>' +
                                    '<div class="d-flex align-items-center gap-1">' +
                                    '<button type="button" class="sp-qty-btn" data-type="rental" data-id="' + f.id + '" data-name="' + f.item + '" data-price="' + f.price + '" data-dir="-">−</button>' +
                                    '<span class="sp-qty" data-id="' + f.id + '">0</span>' +
                                    '<button type="button" class="sp-qty-btn" data-type="rental" data-id="' + f.id + '" data-name="' + f.item + '" data-price="' + f.price + '" data-dir="+">+</button>' +
                                    '</div>' +
                                    '</div>';
                            });
                        }
                        rentalList.innerHTML = html;
                        rentalList.querySelectorAll('.sp-qty-btn').forEach(function (btn) {
                            btn.addEventListener('click', function () {
                                var dir = this.dataset.dir;
                                var id = +this.dataset.id;
                                var name = this.dataset.name;
                                var price = +this.dataset.price;
                                var qtyEl = rentalList.querySelector('.sp-qty[data-id="' + id + '"]');
                                if (!qtyEl) return;
                                var qty = +qtyEl.textContent;
                                qty = dir === '+' ? qty + 1 : Math.max(0, qty - 1);
                                qtyEl.textContent = qty;
                                syncCartItem('rental', id, name, price, qty);
                            });
                        });
                    })
                    .catch(function () {
                        if (rentalList) rentalList.innerHTML = '<p class="sp-muted">Gagal memuat fasilitas.</p>';
                    })
                    .finally(function () { if (onDone) onDone(); });
            }

            /* ---------- Menu ---------- */
            function loadMenus(onDone) {
                if (!menuList) { if (onDone) onDone(); return; }
                fetch('{{ route("guest.menus.data") }}', { headers: { 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (json) {
                        var items = json.menus || json.data || [];
                        var html = '';
                        if (items.length === 0) {
                            html = '<p class="sp-muted">Tidak ada menu tersedia.</p>';
                        } else {
                            items.forEach(function (m) {
                                html +=
                                    '<div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded" style="border-color:#eef0f3;">' +
                                    '<span>' + m.name + ' — ' + formatRp(m.price) + '/' + (m.unit || 'porsi') + '</span>' +
                                    '<div class="d-flex align-items-center gap-1">' +
                                    '<button type="button" class="sp-qty-btn" data-type="menu" data-id="' + m.id + '" data-name="' + m.name + '" data-price="' + m.price + '" data-dir="-">−</button>' +
                                    '<span class="sp-qty" data-id="' + m.id + '">0</span>' +
                                    '<button type="button" class="sp-qty-btn" data-type="menu" data-id="' + m.id + '" data-name="' + m.name + '" data-price="' + m.price + '" data-dir="+">+</button>' +
                                    '</div>' +
                                    '</div>';
                            });
                        }
                        menuList.innerHTML = html;
                        menuList.querySelectorAll('.sp-qty-btn').forEach(function (btn) {
                            btn.addEventListener('click', function () {
                                var dir = this.dataset.dir;
                                var id = +this.dataset.id;
                                var name = this.dataset.name;
                                var price = +this.dataset.price;
                                var qtyEl = menuList.querySelector('.sp-qty[data-id="' + id + '"]');
                                if (!qtyEl) return;
                                var qty = +qtyEl.textContent;
                                qty = dir === '+' ? qty + 1 : Math.max(0, qty - 1);
                                qtyEl.textContent = qty;
                                syncCartItem('menu', id, name, price, qty);
                            });
                        });
                    })
                    .catch(function () {
                        if (menuList) menuList.innerHTML = '<p class="sp-muted">Gagal memuat menu.</p>';
                    })
                    .finally(function () { if (onDone) onDone(); });
            }

            /* ---------- Court add to local items ---------- */
            document.getElementById('sp-next-step-1').addEventListener('click', function (e) {
                e.preventDefault();
                if (!state.start || !state.end || !state.date) { showAlert('Pilih tanggal dan jam terlebih dahulu.', false); return; }
                var startMin = toMin(state.start);
                var endMin = toMin(state.end);
                if (endMin <= startMin) { showAlert('Jam selesai harus setelah jam mulai.', false); return; }
                if (hasConflict(startMin, endMin)) {
                    var bentrok = state.bookings.find(function (b) { return startMin < b.e && endMin > b.s; });
                    showAlert('Jam ' + state.start + '–' + state.end + ' bentrok dengan booking ' +
                        fmtMin(bentrok.s) + '–' + fmtMin(bentrok.e) + '.', false);
                    return;
                }
                var notes = state.date + '|' + state.start + '|' + state.end;
                var courtOpt = courtDropdown.querySelector('.dropdown-option.selected');
                var courtPrice = courtOpt ? parseFloat(courtOpt.dataset.price || 0) : 0;
                var courtName = courtOpt ? courtOpt.textContent.replace(/ - Rp .*\/jam$/, '').trim() : 'Lapangan';
                var hours = (endMin - startMin) / 60;
                var courtTotal = Math.round(courtPrice * hours);
                addCartItem('court', state.courtId, courtName, courtTotal, 1, notes);
                renderCartSummary();
                goStep(2);
            });

            /* ---------- Load rental & menu when entering steps (auto via goStep) ---------- */
            var rentalLoaded = false, menuLoaded = false;
            var rentalLoading = false, menuLoading = false;
            document.getElementById('sp-next-step-2').addEventListener('click', function () {
                if (rentalLoading) return;
                goStep(3);
            });
            document.getElementById('sp-next-step-3').addEventListener('click', function () {
                if (menuLoading) return;
                goStep(4);
            });

            /* ---------- Customer info (step 4) ---------- */
            document.getElementById('sp-next-step-4').addEventListener('click', function () {
                if (!coName.value.trim()) { showAlert('Nama pemesan wajib diisi.', false); return; }
                goStep(5);
            });

            /* ---------- Render cart summary on step 5 ---------- */
            function renderCartSummaryStep5() {
                renderCartSummary();
            }

            /* ---------- Checkout (final) ---------- */
            document.getElementById('sp-confirm-final').addEventListener('click', function () {
                if (!coName.value.trim()) { showAlert('Nama pemesan wajib diisi.', false); return; }
                if (cartItems.length === 0) { showAlert('Silakan tambahkan item ke pesanan.', false); return; }
                fetch(checkoutUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        nama: coName.value.trim(),
                        telepon: coPhone.value.trim(),
                        items: cartItems
                    })
                })
                .then(function (r) { return r.json(); })
                .then(function (json) {
                    if (json.invoice_code) {
                        // Simpan kode pemesanan ke localStorage untuk history
                        var invCode = json.invoice_code;
                        var history = JSON.parse(localStorage.getItem('sp_history') || '[]');
                        if (!history.includes(invCode)) {
                            history.unshift(invCode);
                            localStorage.setItem('sp_history', JSON.stringify(history));
                        }
                        showAlert('Pesanan berhasil! Kode: ' + invCode, true);
                        window.location.href = '{{ route("guest.invoice", "INVCODE") }}'.replace('INVCODE', invCode);
                    } else {
                        showAlert(json.message || 'Checkout gagal.', false);
                    }
                })
                .catch(function () { showAlert('Checkout gagal. Silakan coba lagi.', false); });
            });

            /* ---------- Init ---------- */
            var todayBtn = days.querySelector('.sp-cal-day.today:not(:disabled)');
            var firstOpen = days.querySelector('.sp-cal-day:not(:disabled):not(.holiday):not(.closed):not(.outside)');
            var initial = todayBtn || firstOpen;
            if (initial) selectDay(initial);
        })();
    </script>

</body>
</html>
