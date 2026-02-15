@extends('admin.layouts.app')

@section('content')
    <div id="wrapper">
        <div id="page">
            <div class="layout-wrap">
                @include('admin.partials.sidebar')

                <div class="section-content-right">
                    @include('admin.partials.topbar')

                    <div class="main-content">
                        @yield('panel_content')
                        @include('admin.partials.footer')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
