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
        <li class="breadcrumb-item active">Order Details</li>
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
            <li class="active">
              <a href="{{ route('frontend.orders') }}"><span>Orders</span></a>
            </li>
            <li>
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
              <h3 class="cs_fs_18 mb-0">Order ID: #129818276</h3>
              <span class="cs_accent_color">Pending</span>
            </div>
            <div class="cs_plr_25">
              <ul class="cs_card_price_list cs_mp_0">
                <li class="cs_card_price_list_seperator_head cs_primary_color">
                  <span class="cs_medium">Items</span>
                  <span class="cs_medium">Price</span>
                </li>
                <li>
                  <span class="cs_light">Rosewater Hydrating Mist</span>
                  <span class="cs_light">$19.99</span>
                </li>
                <li>
                  <span class="cs_light">Silk Lash Extensions</span>
                  <span class="cs_light">$24.99</span>
                </li>
                <li>
                  <span class="cs_light">Charcoal Detoxifying Mask</span>
                  <span class="cs_light">$14.99</span>
                </li>
                <li>
                  <span class="cs_light">Vitamin C Serum</span>
                  <span class="cs_light">$12.99</span>
                </li>
                <li class="cs_card_price_list_seperator_up">
                  <span class="cs_light">Subtotal</span>
                  <span class="cs_semibold cs_primary_color cs_semibold">$72.96</span>
                </li>
                <li>
                  <span class="cs_light">Total Discount</span>
                  <span class="cs_semibold cs_primary_color cs_semibold">-$5.00</span>
                </li>
                <li>
                  <span class="cs_light">Shipping Fee</span>
                  <span class="cs_semibold cs_primary_color cs_semibold">$10.00</span>
                </li>
                <li class="cs_total_price">
                  <span class="cs_medium cs_fs_24 cs_primary_color">Total</span>
                  <span class="cs_medium cs_fs_24 cs_primary_color">$77.96</span>
                </li>
              </ul>
              <div class="cs_delivery_address">
                <div>
                  <b>Delivery Address:</b>
                  Name: Alfonso Sawin <br>
                  Number: +088123098123 <br>
                  Address: 772 Grand Avenue Orlando, FL 32809
                </div>
                <div class="text-end">
                  <b>Paid by</b>
                  Cash on Delivery
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="cs_height_120 cs_height_lg_70"></div>
@endsection
