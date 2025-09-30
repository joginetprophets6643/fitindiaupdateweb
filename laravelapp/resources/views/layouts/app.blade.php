<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Google Fonts local CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/google-fonts.css') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!-- Your custom style -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/namo.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/sunday-on-cycling.css') }}">

</head>

<body>
    <!-- Header -->
    @include('layouts.header')
    <!-- Header end -->

    <!-- Content section -->
    @yield('content')
    <!-- Content section end-->

    <!-- Footer -->
    @include('layouts.footer')
    <!-- Footer end-->
</body>

</html>