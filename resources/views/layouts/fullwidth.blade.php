@php
    $controller = DzHelper::controller();
    $action = DzHelper::action();
    $action = $controller.'_'.$action;
@endphp

<!DOCTYPE html>
<html lang="en" class="h-100">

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
    <link href="{{ asset('css/style.css')}}" rel="stylesheet">

</head>

<body class="h-100">
    <div class="authincation h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                @yield('content')
            </div>
        </div>
    </div>
    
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

    @stack('scripts')
    
</body>

</html>