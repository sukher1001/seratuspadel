@php
    $controller = DzHelper::controller();
    $page = $action = DzHelper::action();
    $action = $controller.'_'.$action;
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Title -->
	<title>Seratus Padel | @yield('title', $page_title ?? '')</title>

	<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="author" content="Seratus Padel">
	<meta name="robots" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
	<meta name="keywords" content="padel, booking padel, lapangan padel, Mahjong Club, Nuri's Nest Cafe, kopi digital, seratuspadel.com">
	<meta name="description" content="seratuspadel.com — Destinasi padel 2 lapangan dengan kalender booking real-time, komunitas Mahjong Club, reservasi meja Nuri's Nest Cafe, dan menu kopi digital pre-order."/>
	<meta property="og:title" content="Seratus Padel — Padel Court, Mahjong Club & Nuri's Nest Cafe">
	<meta property="og:description" content="Booking 2 lapangan padel secara real-time, daftar turnamen & latihan rutin Mahjong Club, reservasi meja Nuri's Nest Cafe, dan pesan menu kopi digital sebelum tiba." />
	<meta property="og:image" content="{{ asset('images/logo-full.png') }}">
	<meta name="format-detection" content="telephone=no">

	<!-- Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- Favicon icon -->
	<link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
	
	@if(!empty(config('dz.public.pagelevel.css.'.$action))) 
        @foreach(config('dz.public.pagelevel.css.'.$action) as $style)
            <link href="{{ asset($style) }}" rel="stylesheet" type="text/css"/>
        @endforeach
    @endif

    {{-- Global Theme Styles (used by all pages) --}}
    @if(!empty(config('dz.public.global.css'))) 
        @foreach(config('dz.public.global.css') as $style)
            <link href="{{ asset($style) }}" rel="stylesheet" type="text/css"/>
        @endforeach
    @endif 

    {{-- Keep the sidebar toggle (hamburger) visible when the sidebar is mini/closed --}}
    <style>
        [data-sidebar-style="mini"] .nav-header .nav-control {
            display: block;
            z-index: 9999;
        }
        [data-sidebar-style="mini"] .nav-header .nav-control .hamburger {
            display: inline-block;
            left: 0 !important;
        }

        .nav-header .sp-brand-title {
            display: inline-block;
            margin-left: .75rem;
            color: #fff;
            font-weight: 700;
            font-size: 1.05rem;
            line-height: 1;
            white-space: nowrap;
        }
        [data-sidebar-style="mini"] .nav-header .sp-brand-title,
        [data-sidebar-style="compact"] .nav-header .sp-brand-title,
        [data-sidebar-style="icon-hover"] .nav-header .sp-brand-title,
        [data-layout="horizontal"] .nav-header .sp-brand-title {
            display: none;
        }
        @media only screen and (max-width: 1199px) {
            .nav-header .sp-brand-title {
                display: none;
            }
        }
    </style>

</head>
<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <!--*******************
        Preloader end
    ********************-->

    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->
         <div class="nav-header">
            <a href="{{ route('dashboard') }}" class="brand-logo">
                <img class="logo-abbr" src="{{ asset('images/logo.png') }}" alt="Seratus Padel">
                <span class="sp-brand-title">Seratus Padel</span>
            </a>

            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span><span class="line"></span><span class="line"></span>
                </div>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->
		
		<!--**********************************
            Chat box start
        ***********************************-->
		@include('elements.header')
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        @include('elements.sidebar')
        <!--**********************************
            Sidebar end
        ***********************************-->
        @php
            $body_class = '';
            if($page == 'ui_button') { $body_class = 'btn-page'; }  
            if($page == 'ui_badge') { $body_class = 'badge-demo'; }  
        @endphp
		<!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body {{ $body_class }}">
            <!-- row -->
			@yield('content')
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
		

        <!--**********************************
            Footer start
        ***********************************-->
        @include('elements.footer')
        <!--**********************************
            Footer end
        ***********************************-->

    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    @if(!empty(config('dz.public.global.js.top')))
        @foreach(config('dz.public.global.js.top') as $script)
            <script src="{{ asset($script) }}" type="text/javascript"></script>
        @endforeach
    @endif
    @if(!empty(config('dz.public.pagelevel.js.'.$action)))
        @foreach(config('dz.public.pagelevel.js.'.$action) as $script)
            <script src="{{ asset($script) }}" type="text/javascript"></script>
        @endforeach
    @endif
    @if(!empty(config('dz.public.global.js.bottom')))
        @foreach(config('dz.public.global.js.bottom') as $script)
            <script src="{{ asset($script) }}" type="text/javascript"></script>
        @endforeach
    @endif

    {{-- Sidebar toggle: closed (mini) by default, hamburger opens/closes it --}}
    <script>
        jQuery(function ($) {
            $('.nav-control').off('click').on('click', function () {
                if (window.innerWidth < 768) {
                    $('#main-wrapper').toggleClass('menu-toggle');
                    $('.hamburger').toggleClass('is-active');
                    return;
                }
                var mini = $('body').attr('data-sidebar-style') === 'mini';
                $('body').attr('data-sidebar-style', mini ? 'full' : 'mini');
                $('#main-wrapper').removeClass('menu-toggle');
                $('.hamburger').toggleClass('is-active', !mini);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>