@extends('admin.layouts.app')

@section('title', 'Health Code Admin Dashboard')

@section('content')
    <div id="wrapper">
        <div id="page">
            <div class="layout-wrap">
                <div class="overplay-menu d-lg-none"></div>

                <div class="section-menu-left">
                    <div class="box-logo">
                        <a href="{{ route('admin.dashboard') }}" id="site-logo-inner">
                            <img id="logo_header" alt="Health Code Logo" src="{{ asset('logoo.png') }}" style="max-height: 44px;">
                        </a>
                        <div class="button-show-hide">
                            <i class="icon-chevron-left"></i>
                        </div>
                    </div>
                    <div class="section-menu-left-wrap">
                        <div class="center">
                            <div class="center-item">
                                <ul>
                                    <li class="menu-item active">
                                        <a href="{{ route('admin.dashboard') }}" class="menu-item-button">
                                            <div class="icon"><i class="icon-home"></i></div>
                                            <div class="text">Dashboard</div>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <a href="{{ route('frontend.home') }}" class="menu-item-button">
                                            <div class="icon"><i class="icon-globe"></i></div>
                                            <div class="text">View Store</div>
                                        </a>
                                    </li>
                                    <li class="menu-item">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="menu-item-button" style="width: 100%; border: none; background: transparent; text-align: left;">
                                                <div class="icon"><i class="icon-log-out"></i></div>
                                                <div class="text">Logout</div>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="section-content-right">
                    <div class="header-dashboard">
                        <div class="wrap">
                            <div class="header-left">
                                <h5 class="mb-0">Health Code Admin</h5>
                            </div>
                            <div class="header-grid">
                                <div class="header-item">
                                    <span class="body-text">Welcome, {{ auth()->user()->name }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="main-content">
                        <div class="main-content-inner">
                            <div class="main-content-wrap">
                                <div class="row">
                                    <div class="col-xl-3 col-md-6">
                                        <div class="wg-box mb-30">
                                            <div class="body-text mb-8">Total Orders</div>
                                            <h4>0</h4>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-md-6">
                                        <div class="wg-box mb-30">
                                            <div class="body-text mb-8">Products</div>
                                            <h4>0</h4>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-md-6">
                                        <div class="wg-box mb-30">
                                            <div class="body-text mb-8">Customers</div>
                                            <h4>0</h4>
                                        </div>
                                    </div>
                                    <div class="col-xl-3 col-md-6">
                                        <div class="wg-box mb-30">
                                            <div class="body-text mb-8">Revenue</div>
                                            <h4>₦0.00</h4>
                                        </div>
                                    </div>
                                </div>

                                <div class="wg-box">
                                    <h5 class="mb-12">Getting Started</h5>
                                    <p class="mb-8">This dashboard is now connected to Laravel Blade and role-based admin access.</p>
                                    <p class="mb-0">Next step: map each admin HTML page from <code>public/template/admin-dashboard</code> into Blade routes.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bottom-page">
                            <div class="body-text">
                                Copyright © {{ now()->year }} <a href="{{ route('admin.dashboard') }}">Health Code</a>. All rights reserved.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
