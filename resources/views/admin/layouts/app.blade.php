<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @php
        $siteName = $siteSettings->site_name ?? config('app.name');
    @endphp
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $siteName . ' Admin')</title>

    <link rel="stylesheet" type="text/css" href="{{ asset('template/admin-dashboard/css/animate.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/admin-dashboard/css/animation.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/admin-dashboard/css/bootstrap.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/admin-dashboard/css/bootstrap-select.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('template/admin-dashboard/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('template/admin-dashboard/font/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('template/admin-dashboard/icon/style.css') }}">

    <link rel="shortcut icon" href="{{ $siteSettings->logo_url ?? asset('template/admin-dashboard/images/favicon.png') }}">
    <style>
        :root {
            --Main: {{ $siteSettings->primary_color }};
            --Style: {{ $siteSettings->primary_color }};
            --Secondary: {{ $siteSettings->primary_color }};
            --hv-item: {{ $siteSettings->primary_color_light }};
        }
    </style>
    @stack('styles')
</head>
<body class="body">
    @yield('content')

    <script src="{{ asset('template/admin-dashboard/js/default-theme.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/jquery.min.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/bootstrap-select.min.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/zoom.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/morris.min.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/raphael.min.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/morris.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/jvectormap.min.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/jvectormap-us-lcc.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/jvectormap-data.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/jvectormap.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/apexcharts/apexcharts.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/apexcharts/line-chart-1.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/apexcharts/line-chart-2.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/apexcharts/line-chart-3.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/apexcharts/line-chart-4.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/apexcharts/line-chart-7.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/switcher.js') }}"></script>
    <script defer src="{{ asset('template/admin-dashboard/js/theme-settings.js') }}"></script>
    <script src="{{ asset('template/admin-dashboard/js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
