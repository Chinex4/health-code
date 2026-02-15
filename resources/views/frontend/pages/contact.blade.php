@extends('frontend.layouts.app')

@section('title', 'Health Code - Herbal Wellness Store')
@section('header_variant', 'default')
@section('footer_variant', 'type_2')

@section('content')
    <!-- Start Breadcamp -->
    <div class="cs_height_40 cs_height_lg_30"></div>
    <div class="container">
      <div class="cs_breadcamp_wrap cs_style_1 cs_accent_light_bg cs_bg_filed cs_radius_8" data-src="{{ asset('template/frontend/assets/images/breadcamp_bg_7.jpg') }}">
        <div>
          <h1 class="cs_breadcamp_title cs_fs_54 cs_semibold">Contact Us</h1>
          <ol class="breadcrumb cs_fs_18 mb-0">
            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
            <li class="breadcrumb-item active">Contact</li>
          </ol>
        </div>
      </div>
    </div>
    <!-- End Breadcamp -->

    <div class="cs_height_120 cs_height_lg_70"></div>
    <div class="container">
      <div class="cs_contact_section cs_gray_bg_4 cs_radius_10">
        <div class="row align-items-center cs_gap_y_40">
          <div class="col-lg-6">
            <div class="cs_contact_form_wrap">
              <h2 class="cs_fs_36 cs_medium text-uppercase cs_secondary_font">Get In Touch</h2>
              <p class="cs_light">Wellness Starts From Within. Reach us for orders, product guidance, and support.</p>
              <form action="#" class="cs_contact_form">
                <div class="row">
                  <div class="col-lg-6">
                    <label class="cs_semibold">Name<span>*</span></label>
                    <input type="text" class="cs_form_field">
                    <div class="cs_height_15 cs_height_lg_15"></div>
                  </div>
                  <div class="col-lg-6">
                    <label class="cs_semibold">Email Address<span>*</span></label>
                    <input type="email" class="cs_form_field">
                    <div class="cs_height_15 cs_height_lg_15"></div>
                  </div>
                  <div class="col-lg-12">
                    <label class="cs_semibold">Subject<span>*</span></label>
                    <input type="text" class="cs_form_field">
                    <div class="cs_height_15 cs_height_lg_15"></div>
                  </div>
                  <div class="col-lg-12">
                    <label class="cs_semibold">Message<span>*</span></label>
                    <textarea cols="30" rows="10" class="cs_form_field"></textarea>
                    <div class="cs_height_30 cs_height_lg_30"></div>
                  </div>
                  <div class="col-lg-12">
                    <button class="cs_btn cs_style_1 cs_fs_18 w-100"><span>SEND MESSAGE</span></button>
                  </div>
                </div>
              </form>
            </div>
          </div>
          <div class="col-xl-5 col-lg-6 offset-xl-1">
            <div class="cs_contact_info cs_radius_8 cs_accent_bg">
              <img src="{{ asset('template/frontend/assets/images/contact_info_img.svg') }}" alt="" class="cs_contact_info_img">
              <h2 class="cs_normal cs_fs_36 cs_white_color cs_secondary_font">Health Code Contact</h2>
              <p class="cs_white_color cs_light">For immediate assistance, contact us directly:</p>
              <div class="cs_contact_info_item">
                <div class="cs_contact_info_icon"><img src="{{ asset('template/frontend/assets/images/icons/contact_icon_1.svg') }}" alt="Icon"></div>
                <div class="cs_contact_info_right">
                  <h4 class="cs_fs_16 cs_semibold cs_white_color cs_secondary_font">Customer Support</h4>
                  <a href="mailto:mamapjoy17@gmail.com" class="cs_light cs_white_color">mamapjoy17@gmail.com</a>
                </div>
              </div>
              <div class="cs_contact_info_item">
                <div class="cs_contact_info_icon"><img src="{{ asset('template/frontend/assets/images/icons/contact_icon_2.svg') }}" alt="Icon"></div>
                <div class="cs_contact_info_right">
                  <h4 class="cs_fs_16 cs_semibold cs_white_color cs_secondary_font">Sales Inquiries</h4>
                  <a href="mailto:mamapjoy17@gmail.com" class="cs_light cs_white_color">mamapjoy17@gmail.com</a>
                </div>
              </div>
              <div class="cs_contact_info_item">
                <div class="cs_contact_info_icon"><img src="{{ asset('template/frontend/assets/images/icons/contact_icon_3.svg') }}" alt="Icon"></div>
                <div class="cs_contact_info_right">
                  <h4 class="cs_fs_16 cs_semibold cs_white_color cs_secondary_font">Phone</h4>
                  <a href="tel:08085688523" class="cs_light cs_white_color">08085688523</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="cs_height_120 cs_height_lg_70"></div>
      <!-- Start Google Map -->
      <div class="cs_map">
        <iframe id="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d96652.27317354927!2d-74.33557928194516!3d40.79756494697628!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c3a82f1352d0dd%3A0x81d4f72c4435aab5!2sTroy+Meadows+Wetlands!5e0!3m2!1sen!2sbd!4v1563075599994!5m2!1sen!2sbd" allowfullscreen></iframe>
      </div>
      <!-- End Google Map -->
    </div>
    <div class="cs_height_120 cs_height_lg_70"></div>
@endsection
