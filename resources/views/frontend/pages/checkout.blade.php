@extends('frontend.layouts.app')

@section('title', 'Health Code - Herbal Wellness Store')
@section('header_variant', 'default')
@section('footer_variant', 'type_2')

@section('content')
    <!-- Start Breadcamp -->
    <div class="cs_height_40 cs_height_lg_30"></div>
    <div class="container">
      <div class="cs_breadcamp_wrap cs_style_1 cs_accent_light_bg cs_bg_filed cs_radius_8" data-src="{{ asset('template/frontend/assets/images/breadcamp_bg_11.jpg') }}">
        <div>
          <h1 class="cs_breadcamp_title cs_fs_54 cs_semibold">Complete Your Beauty Order</h1>
          <ol class="breadcrumb cs_fs_18 mb-0">
            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
            <li class="breadcrumb-item active">Cart</li>
          </ol>
        </div>
      </div>
    </div>
    <!-- End Breadcamp -->
    <div class="cs_height_120 cs_height_lg_70"></div>
    <div class="container">
      <div class="row cs_gap_y_40">
        <div class="col-lg-7">
          <h2 class="cs_fs_36 cs_secondary_font cs_medium mb-0">BILLING DETAILS</h2>
          <div class="cs_height_16 cs_height_lg_16"></div>
          <p class="cs_light cs_primary_color mb-0">Please enter your billing details:</p>
          <div class="cs_height_35 cs_height_lg_30"></div>
          <div class="row">
            <div class="col-lg-6">
              <label class="cs_semibold">First Name<span>*</span></label>
              <input type="text" class="cs_form_field">
              <div class="cs_height_30 cs_height_lg_20"></div>
            </div>
            <div class="col-lg-6">
              <label class="cs_semibold">Last Name<span>*</span></label>
              <input type="text" class="cs_form_field">
              <div class="cs_height_30 cs_height_lg_20"></div>
            </div>
            <div class="col-lg-6">
              <label class="cs_semibold">Email Address<span>*</span></label>
              <input type="email" class="cs_form_field">
              <div class="cs_height_30 cs_height_lg_20"></div>
            </div>
            <div class="col-lg-6">
              <label class="cs_semibold">Phone<span>*</span></label>
              <input type="text" class="cs_form_field">
              <div class="cs_height_30 cs_height_lg_20"></div>
            </div>
            <div class="col-lg-12">
              <label class="cs_semibold">Address<span>*</span></label>
              <textarea cols="30" rows="3" class="cs_form_field"></textarea>
              <div class="cs_height_30 cs_height_lg_20"></div>
            </div>
            <div class="col-lg-6">
              <label class="cs_semibold">City<span>*</span></label>
              <input type="text" class="cs_form_field">
              <div class="cs_height_30 cs_height_lg_20"></div>
            </div>
            <div class="col-lg-6">
              <label class="cs_semibold">State/Province<span>*</span></label>
              <input type="text" class="cs_form_field">
              <div class="cs_height_30 cs_height_lg_20"></div>
            </div>
            <div class="col-lg-6">
              <label class="cs_semibold">ZIP/Postal Code<span>*</span></label>
              <input type="text" class="cs_form_field">
              <div class="cs_height_30 cs_height_lg_20"></div>
            </div>
            <div class="col-lg-6">
              <label class="cs_semibold">Country<span>*</span></label>
              <select class="cs_form_field">
                <option value="1">United States</option>
                <option value="2">Germany</option>
                <option value="3">Greece</option>
              </select>
              <div class="cs_height_30 cs_height_lg_20"></div>
            </div>
          </div>
          <div class="cs_height_60 cs_height_lg_20"></div>
          <h2 class="cs_fs_24 cs_medium cs_secondary_font mb-0">SHIPPING ADDRESS</h2>
          <div class="cs_height_25 cs_height_lg_25"></div>
          <hr>
          <div class="cs_height_30 cs_height_lg_30"></div>
          <div class="cs_custom_checkbox cs_style_1 cs_light">
            <input type="checkbox">
            <span>Ship to a different address?</span>
          </div>
        </div>
        <div class="col-xxl-4 col-lg-5 offset-xxl-1">
          <div class="cs_order_card cs_accent_light_bg cs_radius_10">
            <h3 class="cs_fs_24 cs_medium cs_secondary_font mb-0">ORDER SUMMARY</h3>
            <div class="cs_height_8 cs_height_lg_8"></div>
            <ul class="cs_mp_0 cs_order_summary">
              <li>
                <div class="cs_order_summary_list_title">
                  <h3 class="mb-0 cs_secondary_font cs_semibold cs_fs_16">Silk Lash Extensions</h3>
                  <h3 class="mb-0 cs_secondary_font cs_semibold cs_fs_16 cs_accent_color">$24.99</h3>
                </div>
                <p>Size: <span class="cs_primary_color">One Size</span></p>
                <p>Quantity: 1</p>
              </li>
              <li>
                <div class="cs_order_summary_list_title">
                  <h3 class="mb-0 cs_secondary_font cs_semibold cs_fs_16">Vitamin C Serum</h3>
                  <h3 class="mb-0 cs_secondary_font cs_semibold cs_fs_16 cs_accent_color">$29.99</h3>
                </div>
                <p>Size: <span class="cs_primary_color">30ml</span></p>
                <p>Quantity: 2</p>
              </li>
              <li>
                <div class="cs_order_summary_list_title">
                  <h3 class="mb-0 cs_secondary_font cs_semibold cs_fs_16">Hyaluronic Acid Serum</h3>
                  <h3 class="mb-0 cs_secondary_font cs_semibold cs_fs_16 cs_accent_color">$19.99</h3>
                </div>
                <p>Size: <span class="cs_primary_color">50ml</span></p>
                <p>Quantity: 1</p>
              </li>
              <li>
                <div class="cs_order_summary_list_title">
                  <h3 class="mb-0 cs_secondary_font cs_semibold cs_fs_16">Dewy Finish Foundation</h3>
                  <h3 class="mb-0 cs_secondary_font cs_semibold cs_fs_16 cs_accent_color">$39.99</h3>
                </div>
                <p>Size: <span class="cs_primary_color">30ml</span></p>
                <p>Quantity: 3</p>
              </li>
              <li>
                <div class="cs_order_summary_list_title">
                  <h3 class="mb-0 cs_secondary_font cs_semibold cs_fs_16">Curl Defining Cream</h3>
                  <h3 class="mb-0 cs_secondary_font cs_semibold cs_fs_16 cs_accent_color">$32.99</h3>
                </div>
                <p>Size: <span class="cs_primary_color">50ml</span></p>
                <p>Quantity: 1</p>
              </li>
            </ul>
            <div class="cs_height_40 cs_height_lg_30"></div>
            <ul class="cs_card_price_list cs_type_1 cs_mp_0">
              <li>
                <span class="cs_light">Subtotal</span>
                <span class="cs_semibold cs_primary_color cs_semibold">$236.92</span>
              </li>
              <li>
                <span class="cs_light">Shipping Fee</span>
                <span class="cs_semibold cs_primary_color cs_semibold">$4.99</span>
              </li>
              <li class="cs_total_price">
                <span class="cs_fs_18 cs_primary_color">Total</span>
                <span class="cs_fs_18 cs_primary_color">$241.91</span>
              </li>
            </ul>
            <div class="cs_height_50 cs_height_lg_40"></div>
            <h3 class="cs_secondary_font cs_fs_24 cs_medium mb-0">PAYMENT METHOD</h3>
            <div class="cs_height_8 cs_height_lg_8"></div>
            <p class="mb-0 cs_light">Choose your preferred payment method:</p>
            <div class="cs_height_20 cs_height_lg_20"></div>
            <ul class="cs_payment_method_list cs_mp_0">
              <li>
                <div class="cs_custom_checkbox cs_style_1 cs_light">
                  <input name="paymentMethod" type="radio">
                  <span>Credit Card</span>
                </div>
              </li>
              <li>
                <div class="cs_custom_checkbox cs_style_1 cs_light">
                  <input name="paymentMethod" type="radio">
                  <span>PayPal</span>
                </div>
              </li>
              <li>
                <div class="cs_custom_checkbox cs_style_1 cs_light">
                  <input name="paymentMethod" type="radio">
                  <span>Google Pay</span>
                </div>
              </li>
              <li>
                <div class="cs_custom_checkbox cs_style_1 cs_light">
                  <input name="paymentMethod" type="radio">
                  <span>Cash on Delevery</span>
                </div>
              </li>
            </ul>
            <div class="cs_height_40 cs_height_lg_30"></div>
            <button class="cs_btn cs_style_1 cs_fs_18 w-100"><span>PLACE ORDER</span></button>
          </div>
        </div>
      </div>
    </div>
    <div class="cs_height_120 cs_height_lg_70"></div>
@endsection
