<!DOCTYPE html>
<html class="no-js" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @php
        $siteName = $siteSettings->site_name ?? config('app.name');
    @endphp
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Laralink">
    <link rel="icon" href="{{ $siteSettings->logo_url ?? asset('template/frontend/assets/images/favicon.png') }}">
    <title>@yield('title', $siteName)</title>
    <link rel="stylesheet" href="{{ asset('template/frontend/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/frontend/assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/frontend/assets/css/slick.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/frontend/assets/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template/frontend/assets/css/style.css') }}">
    <style>
        :root {
            --accent: {{ $siteSettings->primary_color }};
            --accent-strong: {{ $siteSettings->primary_color_dark }};
            --accent-light: {{ $siteSettings->primary_color_light }};
        }
    </style>
    @stack('styles')
</head>
<body>
@php
    $headerVariant = trim($__env->yieldContent('header_variant', 'default'));
    $footerVariant = trim($__env->yieldContent('footer_variant', 'default'));
@endphp

@includeIf('frontend.partials.headers.' . $headerVariant)

@yield('content')

@includeIf('frontend.partials.footers.' . $footerVariant)

<script src="{{ asset('template/frontend/assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('template/frontend/assets/js/jquery.slick.min.js') }}"></script>
<script src="{{ asset('template/frontend/assets/js/select2.min.js') }}"></script>
<script src="{{ asset('template/frontend/assets/js/main.js') }}"></script>
@stack('scripts')
</body>
</html>
