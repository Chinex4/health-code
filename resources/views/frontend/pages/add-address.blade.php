@extends('frontend.layouts.app')

@section('title', 'Health Code - Herbal Wellness Store')
@section('header_variant', 'default')
@section('footer_variant', 'type_2')

@section('content')
    <!-- End Breadcamp -->
    <div class="container">
      <div class="cs_height_45 cs_height_lg_45"></div>
      <ol class="breadcrumb cs_fs_18 mb-0">
        <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('frontend.my-account') }}">My Account</a></li>
        <li class="breadcrumb-item active">Address</li>
      </ol>
      <div class="cs_height_30 cs_height_lg_30"></div>
    </div>
    <div class="container">
      <div class="cs_account_wrap">
        <div class="cs_account_nav cs_radius_10">
          <div class="cs_account_avatar">
            <img src="{{ auth()->user()?->profile_photo_url }}"
                 alt="Profile photo"
                 style="width:60px;height:60px;object-fit:cover;"
                 onerror="this.onerror=null;this.src='{{ asset('template/frontend/assets/images/avatar_1.jpg') }}';">
            <h3 class=""><span>Hello,</span> <br>{{ auth()->user()?->name ?? 'User' }}</h3>
          </div>
          <ul class="cs_account_nav_list cs_mp_0">
            <li>
              <a href="{{ route('frontend.my-account') }}"><span>Dashboard</span></a>
            </li>
            <li>
              <a href="{{ route('frontend.orders') }}"><span>Orders</span></a>
            </li>
            <li class="active">
              <a href="{{ route('frontend.address') }}"><span>Address</span></a>
            </li>
            <li>
              <a href="{{ route('frontend.account-details') }}"><span>Account Details</span></a>
            </li>
            <li>
              <form action="{{ route('logout') }}" method="POST" class="d-inline">@csrf<button type="submit" class="cs_text_btn" style="border:none;background:transparent;padding:0;"><span>Logout</span></button></form>
            </li>
          </ul>
        </div>
        <div class="cs_account_content">
          <div class="cs_account_card cs_radius_10">
            <div class="cs_account_card_head cs_type_1">
              <h3 class="cs_fs_18 mb-0">Shipping address</h3>
            </div>
            <div class="cs_plr_25">
              <hr>
              <div class="cs_height_25 cs_height_lg_25"></div>
              <div class="row cs_gap_y_20">
                <div class="col-lg-6">
                  <label class="cs_medium">First Name <span>*</span></label>
                  <input type="text" class="cs_form_field">
                </div>
                <div class="col-lg-6">
                  <label class="cs_medium">Last Name <span>*</span></label>
                  <input type="text" class="cs_form_field">
                </div>
              </div>
              <div class="cs_height_20 cs_height_lg_20"></div>
              <div class="row cs_gap_y_20">
                <div class="col-lg-6">
                  <label class="cs_medium">Phone <span>*</span></label>
                  <input type="text" class="cs_form_field">
                </div>
                <div class="col-lg-6">
                  <label class="cs_medium">Email address <span>*</span></label>
                  <input type="text" class="cs_form_field">
                </div>
              </div>
              <div class="cs_height_20 cs_height_lg_20"></div>
              <div>
                <label class="cs_medium">Company name (optional)</label>
                <input type="text" class="cs_form_field">
                <div class="cs_height_20 cs_height_lg_20"></div>
              </div>
              <div>
                <label class="cs_medium">Country / Region <span>*</span></label>
                <input type="text" class="cs_form_field">
                <div class="cs_height_20 cs_height_lg_20"></div>
              </div>
              <div>
                <label class="cs_medium">Street address <span>*</span></label>
                <input type="text" class="cs_form_field">
                <div class="cs_height_20 cs_height_lg_20"></div>
              </div>
              <div>
                <label class="cs_medium">Town / City <span>*</span></label>
                <input type="text" class="cs_form_field">
                <div class="cs_height_20 cs_height_lg_20"></div>
              </div>
              <div>
                <label class="cs_medium">State <span>*</span></label>
                <input type="text" class="cs_form_field">
                <div class="cs_height_20 cs_height_lg_20"></div>
              </div>
              <div>
                <label class="cs_medium">ZIP Code <span>*</span></label>
                <input type="text" class="cs_form_field">
                <div class="cs_height_20 cs_height_lg_20"></div>
              </div>
              <div>
                <div class="cs_height_10 cs_height_lg_10"></div>
                <button class="cs_btn cs_style_1 cs_type_1"><span>Save Address</span></button>
              </div>
              <div class="cs_height_30 cs_height_lg_30"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="cs_height_120 cs_height_lg_70"></div>
@endsection
