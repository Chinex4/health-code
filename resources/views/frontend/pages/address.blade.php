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
            <img src="{{ asset('template/frontend/assets/images/avatar_1.jpg') }}" alt="">
            <h3 class=""><span>Hello,</span> <br>Jhon Bironi</h3>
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
              <h3 class="cs_fs_18 mb-0 cs_semibold">The following addresses will be used on the checkout page by default.</h3>
            </div>
            <div class="cs_plr_25">
              <!-- <div class="cs_height_30 cs_height_lg_30"></div> -->
              <div class="row cs_gap_y_20">
                <div class="col-md-6">
                  <div class="cs_address_card cs_radius_5">
                    <h3 class="cs_fs_24 cs_semibold">Billing address</h3>
                    <p>
                      <span class="cs_primary_color">Name:</span> Jhon Bironi<br>
                      <span class="cs_primary_color">Phone:</span> +088123098123<br>
                      <span class="cs_primary_color">Email:</span> <a href="mailto:mamapjoy17@gmail.com">mamapjoy17@gmail.com</a><br>
                      <span class="cs_primary_color">Company name:</span> N/A<br>
                      <span class="cs_primary_color">Country/Region:</span> USA<br>
                      <span class="cs_primary_color">Address:</span> 772 Grand Avenue Orlando, FL 32809<br>
                      <span class="cs_primary_color">Town/City:</span> Orlando<br>
                      <span class="cs_primary_color">State:</span> Grand Avenue<br>
                      <span class="cs_primary_color">ZIP Code:</span> 203069<br>
                    </p>
                    <a href="{{ route('frontend.update-address') }}" class="cs_btn cs_style_2 cs_medium cs_size_md">                                               
                      <span>Update Address</span>
                    </a>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="cs_address_card cs_radius_5">
                    <h3 class="cs_fs_24 cs_semibold">Shipping address</h3>
                    <p>You have not set up this type of address yet.</p>
                    <a href="{{ route('frontend.add-address') }}" class="cs_btn cs_style_2 cs_medium cs_size_md">                                               
                      <span>Add Address</span>
                    </a>
                  </div>
                </div>
              </div>
              <div class="cs_height_30 cs_height_lg_30"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="cs_height_120 cs_height_lg_70"></div>
@endsection
