@extends('frontend.layouts.app')

@section('title', 'Forgot Password - Health Code')
@section('header_variant', 'default')
@section('footer_variant', 'type_2')

@section('content')
    <div class="cs_height_40 cs_height_lg_30"></div>
    <div class="container">
      <div class="cs_breadcamp_wrap cs_style_1 cs_accent_light_bg cs_bg_filed cs_radius_8" data-src="{{ asset('template/frontend/assets/images/login_banner.jpg') }}">
        <div>
          <h1 class="cs_breadcamp_title cs_fs_54 cs_semibold">Forgot Password</h1>
          <p class="mb-0 cs_fs_18">Enter your email and we will send a password reset link.</p>
        </div>
      </div>
    </div>

    <div class="cs_height_80 cs_height_lg_80"></div>
    <div class="container">
      <div class="cs_login_card cs_gray_bg_4 cs_radius_10">
        <div class="row align-items-center cs_gap_y_40">
          <div class="col-xxl-5 col-xl-6 col-lg-7">
            <img src="{{ asset('template/frontend/assets/images/login_img.jpg') }}" alt="">
          </div>
          <div class="col-lg-5 offset-xl-1">
            <h2 class="cs_fs_36 cs_medium">RESET LINK</h2>
            <p class="cs_light mb-0">We will email you a reset link</p>
            <div class="cs_height_30 cs_height_lg_20"></div>

            <form method="POST" action="{{ route('password.email') }}">
              @csrf

              @if (session('status'))
                <p class="cs_accent_color cs_semibold">{{ session('status') }}</p>
                <div class="cs_height_15 cs_height_lg_15"></div>
              @endif

              <label class="cs_semibold">Email Address<span>*</span></label>
              <input type="email" name="email" value="{{ old('email') }}" class="cs_form_field" required autocomplete="username">
              @error('email')
                <p class="cs_accent_color cs_fs_14 mt-1">{{ $message }}</p>
              @enderror

              <div class="cs_height_35 cs_height_lg_35"></div>
              <button type="submit" class="cs_btn cs_style_1 cs_fs_18 cs_medium w-100">SEND RESET LINK</button>
            </form>

            <div class="cs_height_30 cs_height_lg_30"></div>
            <p class="mb-0 cs_light cs_primary_color">Remembered your password? <a href="{{ route('login') }}" class="cs_accent_color cs_semibold">Back to Login</a></p>
          </div>
        </div>
      </div>
    </div>
    <div class="cs_height_150 cs_height_lg_80"></div>
@endsection
