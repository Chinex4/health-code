@extends('frontend.layouts.app')

@section('title', 'Health Code - Herbal Wellness Store')
@section('header_variant', 'default')
@section('footer_variant', 'type_2')

@section('content')
    <!-- Start Error Section -->
    <div class="cs_height_100 cs_height_lg_70"></div>
    <div class="container">
      <div class="cs_error text-center">
        <img src="{{ asset('template/frontend/assets/images/404.svg') }}" alt="Error">
        <h1 class="cs_fs_54">Opps! Something Went Wrong</h1>
        <a href="{{ route('frontend.home') }}" class="cs_btn cs_style_1 cs_fs_18 cs_medium">Back to Home</a>
      </div>
    </div>
    <div class="cs_height_100 cs_height_lg_70"></div>
    <!-- End Error Section -->
@endsection
