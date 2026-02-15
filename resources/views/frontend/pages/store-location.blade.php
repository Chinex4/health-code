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
          <h1 class="cs_breadcamp_title cs_fs_54 cs_semibold">Our Local Store</h1>
          <ol class="breadcrumb cs_fs_18 mb-0">
            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
            <li class="breadcrumb-item active">Store Location</li>
          </ol>
        </div>
      </div>
    </div>
    <!-- End Breadcamp -->

    <div class="cs_height_120 cs_height_lg_70"></div>
    <div class="container">
      <!-- Start Google Map -->
      <div class="cs_map">
        <iframe id="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d96652.27317354927!2d-74.33557928194516!3d40.79756494697628!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c3a82f1352d0dd%3A0x81d4f72c4435aab5!2sTroy+Meadows+Wetlands!5e0!3m2!1sen!2sbd!4v1563075599994!5m2!1sen!2sbd" allowfullscreen></iframe>
      </div>
      <!-- End Google Map -->
      <div class="cs_height_70 cs_height_lg_70"></div>
      <div class="cs_store_locations">
        <div class="cs_store_location_col">
          <div class="cs_store_location cs_radius_8">
            <h3 class="cs_fs_24">Denver</h3>
            <p>
              2487 Clearview Drive <br>
              Denver, CO 80216
            </p>
            <p>
              <b>Telephone:</b> <a href="tel:303-669-7565">303-669-7565</a> <br>
              <b>E-mail:</b> <a href="mailto:mamapjoy17@gmail.com">mamapjoy17@gmail.com</a>
            </p>
          </div>
        </div>
        <div class="cs_store_location_col">
          <div class="cs_store_location cs_radius_8">
            <h3 class="cs_fs_24">Marietta</h3>
            <p>
              3033 Fowler Avenue<br> 
              Marietta, GA 30067
            </p>
            <p>
              <b>Telephone:</b> <a href="tel:770-303-8066">770-303-8066</a> <br>
              <b>E-mail:</b> <a href="mailto:mamapjoy17@gmail.com">mamapjoy17@gmail.com</a>
            </p>
          </div>
        </div>
        <div class="cs_store_location_col">
          <div class="cs_store_location cs_radius_8">
            <h3 class="cs_fs_24">Hanover</h3>
            <p>
              1018 Columbia Boulevard <br>
              Hanover, MD 21076
            </p>
            <p>
              <b>Telephone:</b> <a href="tel:410-419-4641">410-419-4641</a> <br>
              <b>E-mail:</b> <a href="mailto:mamapjoy17@gmail.com">mamapjoy17@gmail.com</a>
            </p>
          </div>
        </div>
        <div class="cs_store_location_col">
          <div class="cs_store_location cs_radius_8">
            <h3 class="cs_fs_24">Bells Savoy</h3>
            <p>
              3450 Alpha Avenue <br>
              Bells Savoy, TX 75414
            </p>
            <p>
              <b>Telephone:</b> <a href="tel:903-965-5795">903-965-5795</a> <br>
              <b>E-mail:</b> <a href="mailto:mamapjoy17@gmail.com">mamapjoy17@gmail.com</a>
            </p>
          </div>
        </div>
      </div>
    </div>
    <!-- Start CTA Section -->
    <div class="cs_height_120 cs_height_lg_70"></div>
    <div class="container">
      <div class="cs_cta cs_style_3 cs_accent_bg cs_radius_16 position-relative overflow-hidden">
        <div class="cs_cta_text">
          <h2 class="cs_cta_title cs_white_color cs_fs_54 cs_semibold">Your beauty journey is our journey</h2>
          <p class="cs_cta_subtitle cs_fs_18">Join us, explore our handpicked selection of products, and let's embark on a radiant experience together.</p>
          <a href="{{ route('frontend.contact') }}" class="cs_btn cs_style_1 cs_medium"><span>JOIN THE GLOWIFY COMUNITY</span></a>
        </div>
        <img src="{{ asset('template/frontend/assets/images/cta_img_1.png') }}" alt="" class="cs_cta_img">
        <div class="cs_star_shape_1">
          <svg width="51" height="51" viewBox="0 0 51 51" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.975597 24.1509L8.29239 22.0555C11.5873 21.1246 14.5888 19.3618 17.0095 16.9358C19.4302 14.5099 21.1891 11.502 22.1181 8.1999L24.209 0.867266C24.3141 0.610722 24.493 0.391297 24.7229 0.236873C24.9528 0.0824499 25.2233 0 25.5 0C25.7767 0 26.0472 0.0824499 26.2771 0.236873C26.507 0.391297 26.6859 0.610722 26.791 0.867266L28.8819 8.1999C29.8109 11.502 31.5698 14.5099 33.9905 16.9358C36.4112 19.3618 39.4127 21.1246 42.7076 22.0555L50.0244 24.1509C50.3053 24.2309 50.5526 24.4004 50.7287 24.6339C50.9047 24.8674 51 25.1521 51 25.4448C51 25.7374 50.9047 26.0221 50.7287 26.2556C50.5526 26.4891 50.3053 26.6587 50.0244 26.7386L42.7076 28.834C39.4127 29.765 36.4112 31.5278 33.9905 33.9537C31.5698 36.3797 29.8109 39.3876 28.8819 42.6897L26.791 50.0223C26.7113 50.3038 26.5421 50.5516 26.3091 50.7281C26.0761 50.9045 25.792 51 25.5 51C25.208 51 24.9239 50.9045 24.6909 50.7281C24.4579 50.5516 24.2887 50.3038 24.209 50.0223L22.1181 42.6897C21.1891 39.3876 19.4302 36.3797 17.0095 33.9537C14.5888 31.5278 11.5873 29.765 8.29239 28.834L0.975597 26.7386C0.694656 26.6587 0.447395 26.4891 0.271328 26.2556C0.0952606 26.0221 0 25.7374 0 25.4448C0 25.1521 0.0952606 24.8674 0.271328 24.6339C0.447395 24.4004 0.694656 24.2309 0.975597 24.1509Z" fill="#FFF1E5"/>
          </svg>            
        </div>
        <div class="cs_star_shape_2">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.459105 11.3651L3.9023 10.3791C5.45286 9.94098 6.8653 9.11143 8.00445 7.96981C9.1436 6.82819 9.97135 5.4127 10.4085 3.85878L11.3925 0.408125C11.4419 0.287398 11.5261 0.18414 11.6343 0.11147C11.7425 0.0388 11.8698 0 12 0C12.1302 0 12.2575 0.0388 12.3657 0.11147C12.4739 0.18414 12.5581 0.287398 12.6075 0.408125L13.5915 3.85878C14.0286 5.4127 14.8564 6.82819 15.9956 7.96981C17.1347 9.11143 18.5471 9.94098 20.0977 10.3791L23.5409 11.3651C23.6731 11.4028 23.7895 11.4826 23.8723 11.5924C23.9552 11.7023 24 11.8363 24 11.974C24 12.1117 23.9552 12.2457 23.8723 12.3556C23.7895 12.4655 23.6731 12.5453 23.5409 12.5829L20.0977 13.569C18.5471 14.0071 17.1347 14.8366 15.9956 15.9782C14.8564 17.1198 14.0286 18.5353 13.5915 20.0892L12.6075 23.5399C12.57 23.6724 12.4904 23.789 12.3808 23.872C12.2711 23.9551 12.1374 24 12 24C11.8626 24 11.7289 23.9551 11.6192 23.872C11.5096 23.789 11.43 23.6724 11.3925 23.5399L10.4085 20.0892C9.97135 18.5353 9.1436 17.1198 8.00445 15.9782C6.8653 14.8366 5.45286 14.0071 3.9023 13.569L0.459105 12.5829C0.326897 12.5453 0.210537 12.4655 0.127682 12.3556C0.0448284 12.2457 0 12.1117 0 11.974C0 11.8363 0.0448284 11.7023 0.127682 11.5924C0.210537 11.4826 0.326897 11.4028 0.459105 11.3651Z" fill="#FFF1E5"/>
          </svg>            
        </div>
      </div>
    </div>
    <div class="cs_height_120 cs_height_lg_70"></div>
    <!-- End CTA Section -->
@endsection
