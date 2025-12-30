<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>{{ !empty($header_title) ? $header_title : ''}} - School </title>
@php
    $getHeaderSetting = App\Models\SettingModel::getSingle();
@endphp

<link href="{{ $getHeaderSetting->getFevicon() }}" rel="icon" type="image/jpg" />

{{-- Favicon --}}
@if(!empty($setting->fevicon_icon))
<link rel="icon" type="image/png" href="{{ url('upload/setting/'.$setting->fevicon_icon) }}">
@endif

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<!-- Swiper -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css">

<!-- Frontend CSS -->
<link rel="stylesheet" href="{{ url('public/dist/css/edulaunch.css') }}">

@yield('style')
</head>

<body>

@include('layouts.navbar')

@yield('content')

@include('layouts.footer')

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

@yield('script')
</body>
</html>
