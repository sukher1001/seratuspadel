{{-- Navbar + sidebar guest, dipakai halaman landing dan invoice --}}
@php
    $homeUrl = $homeUrl ?? '/';
    $bookingUrl = $bookingUrl ?? '#booking';
    $historyUrl = $historyUrl ?? '#history';
    $kontakUrl = $kontakUrl ?? '#kontak';
    $ctaUrl = $ctaUrl ?? '#booking';
    $menuLinks = $menuLinks ?? [
        ['label' => 'Home', 'url' => $homeUrl],
        ['label' => 'Jadwal & Booking', 'url' => $bookingUrl],
        ['label' => 'History', 'url' => $historyUrl],
        ['label' => 'Kontak', 'url' => $kontakUrl],
    ];
@endphp

<style>
    /* Ukuran logo mengikuti landing supaya navbar tidak terlalu tinggi */
    .navbar .logo-container .sp-nav-logo {
        width: auto !important;
        height: 72px;
        max-width: 100%;
    }
    .sidebar-header .logo img {
        width: auto !important;
        height: 56px;
        max-width: 100%;
    }
    @media only screen and (max-width: 1025px) {
        .navbar .logo-container .sp-nav-logo { height: 54px; }
    }
</style>

<!-- Header Section -->
<header>
    <div class="navbar-container">
        <div class="hero-container">
            <nav class="navbar navbar-expand-lg">
                <div class="navbar-nav-container">
                    <div class="logo-container">
                        <a class="navbar-brand fw-bold" href="{{ $homeUrl }}">
                            <img src="{{ asset('images/logo.png') }}" alt="Seratus Padel" class="img-fluid sp-nav-logo">
                        </a>
                    </div>

                    <div class="nav-link-container">
                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav mx-auto">
                                @foreach ($menuLinks as $link)
                                    <li class="nav-item">
                                        <a class="nav-link {{ $loop->first ? 'active' : '' }}" href="{{ $link['url'] }}">{{ $link['label'] }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <button class="nav-btn" type="button" aria-label="Buka menu">
                        <i class="fa-solid fa-bars-staggered"></i>
                    </button>

                    <div class="navbar-cta-container">
                        <div>
                            <a href="{{ $ctaUrl }}" class="btn btn-accent">
                                <span class="btn-title">Booking Lapangan</span>
                                <span class="icon-circle">
                                    <i class="fa-solid fa-arrow-right"></i>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
</header>

<!-- Sidebar Section -->
<aside>
    <div>
        <div class="sidebar-overlay"></div>
        <div class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <img src="{{ asset('images/logo.png') }}" class="logo" alt="Seratus Padel">
                </div>
                <button class="close-btn" type="button" aria-label="Tutup menu"><span>X</span></button>
            </div>
            <ul class="menu">
                @foreach ($menuLinks as $link)
                    <li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
</aside>

<script>
    // Sidebar geser ala template Adelux
    (function () {
        var menuBtn = document.querySelector('.nav-btn');
        var closeBtn = document.querySelector('.close-btn');
        var overlay = document.querySelector('.sidebar-overlay');
        var sidebar = document.querySelector('.sidebar');
        if (!menuBtn || !closeBtn || !overlay || !sidebar) return;

        function closeSidebar() {
            sidebar.classList.remove('active');
            setTimeout(function () { overlay.classList.remove('active'); }, 200);
        }

        menuBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            overlay.classList.add('active');
            setTimeout(function () { sidebar.classList.add('active'); }, 200);
        });
        closeBtn.addEventListener('click', closeSidebar);
        overlay.addEventListener('click', closeSidebar);
        sidebar.querySelectorAll('.menu a').forEach(function (link) {
            link.addEventListener('click', closeSidebar);
        });
    })();
</script>
