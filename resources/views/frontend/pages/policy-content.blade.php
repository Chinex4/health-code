@extends('frontend.layouts.app')

@section('title', ($policyPage->title ?? 'Policy') . ' - ' . ($siteSettings->site_name ?? config('app.name')))
@section('header_variant', 'default')
@section('footer_variant', 'default')

@section('content')
    <div class="cs_height_40 cs_height_lg_30"></div>
    <div class="container">
        <div class="cs_breadcamp_wrap cs_style_1 cs_accent_light_bg cs_bg_filed cs_radius_8" data-src="{{ asset('template/frontend/assets/images/breadcamp_bg_8.jpg') }}">
            <div>
                <h1 class="cs_breadcamp_title cs_fs_54 cs_semibold">{{ $policyPage->title }}</h1>
                <ol class="breadcrumb cs_fs_18 mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
                    <li class="breadcrumb-item active">{{ $policyPage->title }}</li>
                </ol>
            </div>
        </div>
    </div>

    <section>
        <div class="cs_height_100 cs_height_lg_60"></div>
        <div class="container">
            <div class="cs_card cs_style_1 cs_white_bg cs_radius_16" style="padding: 40px 32px; border: 1px solid #ececec;">
                <div class="cs_secondary_color" style="line-height: 1.9; font-size: 17px;">
                    {!! nl2br(e($policyPage->content ?: 'No content has been added yet.')) !!}
                </div>
            </div>
        </div>
        <div class="cs_height_100 cs_height_lg_60"></div>
    </section>
@endsection
