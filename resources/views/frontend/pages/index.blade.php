@extends('frontend.layouts.app')

@section('title', 'Health Code - Herbal Wellness Store')
@section('header_variant', 'default')
@section('footer_variant', 'default')

@section('content')
    <!-- Start Hero Section -->
    <div class="cs_height_40 cs_height_lg_30"></div>
    <section>
      <div class="container">
        <div class="cs_hero cs_style_1 cs_bg_filed cs_radius_30" data-src="{{ asset('template/frontend/assets/images/hero_bg_1.jpg') }}">
          <div class="cs_hero_text">
            <h1 class="cs_hero_title cs_white_color cs_fs_100">Discover Your Beauty</h1>
            <p class="cs_hero_subtitle cs_fs_24">Shop the Best Beauty Products Online</p>
            <a href="{{ route('frontend.shop') }}" class="cs_btn cs_style_1 cs_fs_18 cs_medium">Shop Now</a>
          </div>
          <div class="cs_hero_mini_img"><img src="{{ asset('template/frontend/assets/images/hero_mini_img_1.png') }}" alt="Hero Mini"></div>
        </div>
        <div class="cs_height_60 cs_height_lg_40"></div>
        <div class="cs_moving_container cs_style_1 overflow-hidden">
          <div class="cs_moving_container_in cs_slide_left">
            <div class="cs_moving_content">
              <div class="cs_brand cs_style_1">
                <div class="cs_brand cs_center">
                  <img src="{{ asset('template/frontend/assets/images/brand_1.svg') }}" alt="brand-img">
                </div>
                <div class="cs_brand cs_center">
                  <img src="{{ asset('template/frontend/assets/images/brand_2.svg') }}" alt="brand-img">
                </div>
                <div class="cs_brand cs_center">
                  <img src="{{ asset('template/frontend/assets/images/brand_3.svg') }}" alt="brand-img">
                </div>
                <div class="cs_brand cs_center">
                  <img src="{{ asset('template/frontend/assets/images/brand_4.svg') }}" alt="brand-img">
                </div>
                <div class="cs_brand cs_center">
                  <img src="{{ asset('template/frontend/assets/images/brand_5.svg') }}" alt="brand-img">
                </div>
                <div class="cs_brand cs_center">
                  <img src="{{ asset('template/frontend/assets/images/brand_6.svg') }}" alt="brand-img">
                </div>
              </div>
            </div>
            <div class="cs_moving_content">
              <div class="cs_brand cs_style_1">
                <div class="cs_brand cs_center">
                  <img src="{{ asset('template/frontend/assets/images/brand_1.svg') }}" alt="brand-img">
                </div>
                <div class="cs_brand cs_center">
                  <img src="{{ asset('template/frontend/assets/images/brand_2.svg') }}" alt="brand-img">
                </div>
                <div class="cs_brand cs_center">
                  <img src="{{ asset('template/frontend/assets/images/brand_3.svg') }}" alt="brand-img">
                </div>
                <div class="cs_brand cs_center">
                  <img src="{{ asset('template/frontend/assets/images/brand_4.svg') }}" alt="brand-img">
                </div>
                <div class="cs_brand cs_center">
                  <img src="{{ asset('template/frontend/assets/images/brand_5.svg') }}" alt="brand-img">
                </div>
                <div class="cs_brand cs_center">
                  <img src="{{ asset('template/frontend/assets/images/brand_6.svg') }}" alt="brand-img">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- End Hero Section -->
    <!-- Start Category Section -->
    <section>
      <div class="cs_height_115 cs_height_lg_65"></div>
      <div class="container">
        <div class="row cs_gap_y_30">
          <div class="col-lg-4">
            <div class="cs_category cs_style_1 cs_bg_filed" data-src="{{ asset('template/frontend/assets/images/category_img_1.jpg') }}">
              <div class="cs_category_info text-center">
                <h2 class="cs_category_title cs_fs_54 cs_semibold">Get Radiant <br>Skin!</h2>
                <p class="cs_category_subtitle cs_light mb-0">Experience the ultimate skincare transformation with our breakthrough formula.</p>
                <div class="cs_category_btn">
                  <a href="{{ route('frontend.shop') }}" class="cs_btn cs_style_1 cs_fs_18 cs_medium">Shop Now</a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="cs_category cs_style_1 cs_bg_filed" data-src="{{ asset('template/frontend/assets/images/category_img_2.jpg') }}">
              <div class="cs_category_info text-center">
                <h2 class="cs_category_title cs_fs_54 cs_semibold">Enhance Your Natural Beauty</h2>
                <p class="cs_category_subtitle cs_light mb-0">Experience the ultimate skincare transformation with our breakthrough formula.</p>
                <div class="cs_category_btn">
                  <a href="{{ route('frontend.shop') }}" class="cs_btn cs_style_1 cs_fs_18 cs_medium">Shop Now</a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="cs_category cs_style_1 cs_bg_filed" data-src="{{ asset('template/frontend/assets/images/category_img_3.jpg') }}">
              <div class="cs_category_info text-center">
                <h2 class="cs_category_title cs_fs_54 cs_semibold">Discover Trending Makeup</h2>
                <p class="cs_category_subtitle cs_light mb-0">Experience the ultimate skincare transformation with our breakthrough formula.</p>
                <div class="cs_category_btn">
                  <a href="{{ route('frontend.shop') }}" class="cs_btn cs_style_1 cs_fs_18 cs_medium">Shop Now</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="cs_height_150 cs_height_lg_80"></div>
    </section>
    <!-- End Category Section -->
    <!-- Start Flash Sale Section -->
    <section class="cs_accent_bg_03p">
      <div class="cs_height_140 cs_height_lg_75"></div>
      <div class="container">
				<div class="cs_section_heading cs_style_1">
          <div class="cs_section_heading_in">
            <h3 class="cs_section_heading_title cs_fs_54 cs_semibold mb-0 d-flex align-items-center">Fla<svg width="31" height="52" viewBox="0 0 31 52" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.0632 51.8766C10.7511 52.1706 11.5509 51.9252 11.9527 51.2905L30.2339 22.2436C30.53 21.7735 30.5479 21.1798 30.28 20.6949C30.0122 20.2084 29.5004 19.9063 28.9455 19.9063H16.7446L21.2822 1.89838C21.4652 1.17089 21.0947 0.419528 20.4059 0.123473C19.7216 -0.171058 18.9167 0.0758405 18.5164 0.709591L0.235189 29.7565C-0.0608663 30.2266 -0.0787415 30.8202 0.189079 31.3052C0.456899 31.7917 0.968673 32.0937 1.52361 32.0937H13.7245L9.18691 50.1017C9.0039 50.8293 9.3743 51.5806 10.0632 51.8766Z" fill="currentColor"></path></svg>h sale
            </h3>
          </div>
          <div class="cs_section_heading_right">
            <h3 class="cs_fs_16 mb-0 cs_normal cs_secondary_font">Ends in</h3>
            <div class="cs_countdown cs_style_1 cs_fs_36" data-countdate="2024-04-02T03:45:26">
              <div class="cs_countdown_box cs_accent_bg cs_white_color cs_center" title="Hour">
                <p class="cs_count_hours mb-0 cs_countdown_number"></p>
              </div>
              <div class="cs_countdown_box cs_accent_bg cs_white_color cs_center" title="Minute">
                <p class="cs_count_minutes mb-0 cs_countdown_number"></p>
              </div>
              <div class="cs_countdown_box cs_accent_bg cs_white_color cs_center" title="Second">
                <p class="cs_count_seconds mb-0 cs_countdown_number"></p>
              </div>
            </div>
            <a class="cs_text_btn cs_accent_color cs_medium cs_fs_24" href="{{ route('frontend.page', ['page' => 'flash-sale-product']) }}">
              <span>View	All</span>
            </a>
          </div>
        </div>
				<div class="cs_height_60 cs_height_lg_50"></div>
        <div class="cs_slider cs_style_1 cs_slider_gap_20 cs_show_arrow_hover">
					<div class="cs_slider_container" data-autoplay="0" data-loop="1" data-speed="600" data-center="0"	data-slides-per-view="responsive" data-xs-slides="1" data-sm-slides="2" data-md-slides="3"	data-lg-slides="4" data-xl-slides="5" data-add-slides="5">
						<div class="cs_slider_wrapper">
							<div class="cs_slider">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_label cs_accent_strong_bg cs_white_color">
                      <span>20%</span>
                      <span class="cs_fs_10">OFF</span>
                    </div>
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_1.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">GLOWIFY BEAUTY</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Rosewater Hydrating Mist</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$19.99 <small>$23.50</small></p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(871)</span>
                        </div>
                      </div>
                      <div class="cs_progress" data-progress="70">
                        <div class="cs_progress_in"></div>
                      </div>
                      <p class="cs_product_stock mb-0 cs_fs_14 cs_light">Stock: 10</p>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="cs_slider">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_label cs_accent_strong_bg cs_white_color">
                      <span>15%</span>
                      <span class="cs_fs_10">OFF</span>
                    </div>
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_2.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">LUXE LASHES</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Silk Lash Extensions</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$24.99 <small>$30.50</small></p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(110)</span>
                        </div>
                      </div>
                      <div class="cs_progress" data-progress="80">
                        <div class="cs_progress_in"></div>
                      </div>
                      <p class="cs_product_stock mb-0 cs_fs_14 cs_light">Stock: 5</p>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="cs_slider">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_label cs_accent_strong_bg cs_white_color">
                      <span>25%</span>
                      <span class="cs_fs_10">OFF</span>
                    </div>
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_3.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">RADIANT SKINCARE</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Vitamin C Serum</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$29.99 <small>$45.99</small></p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(1.1k)</span>
                        </div>
                      </div>
                      <div class="cs_progress" data-progress="90">
                        <div class="cs_progress_in"></div>
                      </div>
                      <p class="cs_product_stock mb-0 cs_fs_14 cs_light">Stock: 8</p>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="cs_slider">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_label cs_accent_strong_bg cs_white_color">
                      <span>20%</span>
                      <span class="cs_fs_10">OFF</span>
                    </div>
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_4.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">GLOWIFY BEAUTY</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Rosewater Hydrating Mist</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$19.99 <small>$23.50</small></p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(871)</span>
                        </div>
                      </div>
                      <div class="cs_progress" data-progress="70">
                        <div class="cs_progress_in"></div>
                      </div>
                      <p class="cs_product_stock mb-0 cs_fs_14 cs_light">Stock: 10</p>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="cs_slider">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_label cs_accent_strong_bg cs_white_color">
                      <span>20%</span>
                      <span class="cs_fs_10">OFF</span>
                    </div>
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_5.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">GLOWIFY BEAUTY</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Rosewater Hydrating Mist</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$19.99 <small>$23.50</small></p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(871)</span>
                        </div>
                      </div>
                      <div class="cs_progress" data-progress="70">
                        <div class="cs_progress_in"></div>
                      </div>
                      <p class="cs_product_stock mb-0 cs_fs_14 cs_light">Stock: 10</p>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="cs_slider">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_label cs_accent_strong_bg cs_white_color">
                      <span>20%</span>
                      <span class="cs_fs_10">OFF</span>
                    </div>
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_6.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">MAKEUP</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Dewy Finish Foundation</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$39.99 <small>$23.50</small></p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(123)</span>
                        </div>
                      </div>
                      <div class="cs_progress" data-progress="80">
                        <div class="cs_progress_in"></div>
                      </div>
                      <p class="cs_product_stock mb-0 cs_fs_14 cs_light">Stock: 7</p>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
            </div>
          </div>
          <div class="cs_pagination cs_style_1 cs_mobile_show"></div>
					<div class="cs_slider_arrows cs_style_1 cs_mobile_hide">
						<div class="cs_left_arrow cs_center">
              <svg width="6" height="12" viewBox="0 0 6 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M-4.76837e-07 6.00003C-4.76837e-07 5.87216 0.0488744 5.74416 0.146499 5.64653L5.1465 0.646531C5.34187 0.451156 5.65825 0.451156 5.8535 0.646531C6.04875 0.841906 6.04887 1.15828 5.8535 1.35353L1.207 6.00003L5.8535 10.6465C6.04887 10.8419 6.04887 11.1583 5.8535 11.3535C5.65812 11.5488 5.34175 11.5489 5.1465 11.3535L0.146499 6.35353C0.0488744 6.25591 -4.76837e-07 6.12791 -4.76837e-07 6.00003Z" fill="currentColor"/>
              </svg>                
            </div>
						<div class="cs_right_arrow cs_center">
              <svg width="6" height="12" viewBox="0 0 6 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.00003 6.00003C6.00003 5.87216 5.95116 5.74416 5.85353 5.64653L0.853531 0.646531C0.658156 0.451156 0.341781 0.451156 0.146531 0.646531C-0.0487188 0.841906 -0.0488437 1.15828 0.146531 1.35353L4.79303 6.00003L0.146531 10.6465C-0.0488437 10.8419 -0.0488437 11.1583 0.146531 11.3535C0.341906 11.5488 0.658281 11.5489 0.853531 11.3535L5.85353 6.35353C5.95116 6.25591 6.00003 6.12791 6.00003 6.00003Z" fill="currentColor"/>
              </svg>                
            </div>
					</div>
        </div>
			</div>
      <div class="cs_height_122 cs_height_lg_80"></div>
    </section>
    <!-- End Flash Sale Section -->
    <!-- Start Featured Products Section -->
    <section>
      <div class="cs_height_140 cs_height_lg_75"></div>
      <div class="container">
				<div class="cs_section_heading cs_style_1">
          <div class="cs_section_heading_in">
            <h3 class="cs_section_heading_title cs_fs_54 cs_semibold mb-0 d-flex align-items-center">FEATURED PRODUCTS</h3>
          </div>
          <div class="cs_section_heading_right">
            <a class="cs_text_btn cs_accent_color cs_medium cs_fs_24" href="{{ route('frontend.shop') }}">
              <span>View	All</span>
            </a>
          </div>
        </div>
				<div class="cs_height_60 cs_height_lg_50"></div>
        <div class="cs_slider cs_style_1 cs_slider_gap_20 cs_show_arrow_hover">
					<div class="cs_slider_container" data-autoplay="0" data-loop="1" data-speed="600" data-center="0"	data-slides-per-view="responsive" data-xs-slides="1" data-sm-slides="2" data-md-slides="3"	data-lg-slides="4" data-xl-slides="5" data-add-slides="5">
						<div class="cs_slider_wrapper">
							<div class="cs_slider">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_6.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">MAKEUP</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Dewy Finish Foundation</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$39.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.5/5)</span>
                          <span> | 369 Sold</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="cs_slider">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_7.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">MAKEUP TOOLS</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Pro-Blend Makeup Brushes</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$29.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.8">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.8/5)</span>
                          <span>| 1.5K Sold</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="cs_slider">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_8.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">SKINCARE</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Organic Facial Cleanser</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$19.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.3">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.3/5)</span>
                          <span>| 120 Sold</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="cs_slider">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_9.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">HAIRCARE</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Nourishing Hair Mask</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$24.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.7">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.7/5)</span>
                          <span>| 691 Sold</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="cs_slider">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_10.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">MAKEUP</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Bold Matte Lipstick</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$14.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.6">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.6/5)</span>
                          <span>| 793 Sold</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="cs_slider">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_2.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">LUXE LASHES</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Silk Lash Extensions</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$24.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.3">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.3/5)</span>
                          <span>| 120 Sold</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
            </div>
          </div>
          <div class="cs_pagination cs_style_1 cs_mobile_show"></div>
					<div class="cs_slider_arrows cs_style_1 cs_mobile_hide">
						<div class="cs_left_arrow cs_center">
              <svg width="6" height="12" viewBox="0 0 6 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M-4.76837e-07 6.00003C-4.76837e-07 5.87216 0.0488744 5.74416 0.146499 5.64653L5.1465 0.646531C5.34187 0.451156 5.65825 0.451156 5.8535 0.646531C6.04875 0.841906 6.04887 1.15828 5.8535 1.35353L1.207 6.00003L5.8535 10.6465C6.04887 10.8419 6.04887 11.1583 5.8535 11.3535C5.65812 11.5488 5.34175 11.5489 5.1465 11.3535L0.146499 6.35353C0.0488744 6.25591 -4.76837e-07 6.12791 -4.76837e-07 6.00003Z" fill="currentColor"/>
              </svg>                
            </div>
						<div class="cs_right_arrow cs_center">
              <svg width="6" height="12" viewBox="0 0 6 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.00003 6.00003C6.00003 5.87216 5.95116 5.74416 5.85353 5.64653L0.853531 0.646531C0.658156 0.451156 0.341781 0.451156 0.146531 0.646531C-0.0487188 0.841906 -0.0488437 1.15828 0.146531 1.35353L4.79303 6.00003L0.146531 10.6465C-0.0488437 10.8419 -0.0488437 11.1583 0.146531 11.3535C0.341906 11.5488 0.658281 11.5489 0.853531 11.3535L5.85353 6.35353C5.95116 6.25591 6.00003 6.12791 6.00003 6.00003Z" fill="currentColor"/>
              </svg>                
            </div>
					</div>
        </div>
			</div>
    </section>
    <!-- End Featured Products Section -->
    <!-- Start CTA Section -->
    <div class="container">
      <div class="cs_height_120 cs_height_lg_40"></div>
      <a href="{{ route('frontend.shop') }}" class="cs_cta cs_style_1 cs_fs_54 cs_primary_font cs_center text-uppercase cs_white_color cs_radius_12 cs_semibold text-center cs_bg_filed" data-src="{{ asset('template/frontend/assets/images/cta_bg.jpg') }}">Discover the Latest <br>Trending Product</a>
    </div>
    <!-- End CTA Section -->
    <!-- Start New in Store -->
    <section>
      <div class="cs_height_140 cs_height_lg_70"></div>
      <div class="container">
				<div class="cs_section_heading cs_style_1">
          <div class="cs_section_heading_in">
            <h3 class="cs_section_heading_title cs_fs_54 cs_semibold mb-0 d-flex align-items-center">NEW IN STORE</h3>
          </div>
          <div class="cs_section_heading_right">
            <a class="cs_text_btn cs_accent_color cs_medium cs_fs_24" href="{{ route('frontend.shop') }}">
              <span>View	All</span>
            </a>
          </div>
        </div>
				<div class="cs_height_60 cs_height_lg_50"></div>
        <div class="row cs_gap_y_40">
          <div class="col-xxl-7">
            <div class="row cs_row_gap_10 cs_new_item_list">
              <div class="col-lg-4 col-sm-6">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_11.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">MAKEUP</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Radiant Creamy Concealer</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$39.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.5/5) </span>
                          <span>| 20 Sold</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="col-lg-4 col-sm-6">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_12.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">EYES MAKEUP</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Eyeshadow Palette</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$29.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.9">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.9/5)</span>
                          <span>| 31 Sold</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="col-lg-4 col-sm-6">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_13.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">SKINCARE</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Hyaluronic Acid Serum</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$19.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.8">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.8/5)</span>
                          <span>| 19 Sold</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="col-lg-4 col-sm-6">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_14.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">HAIRCARE</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Curl Defining Cream</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$24.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.6">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.6/5)</span>
                          <span>| 17 Sold</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="col-lg-4 col-sm-6">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_15.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">EYES MAKEUP</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Liquid Eyeliner</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$14.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.7/5)</span>
                          <span>| 26 Sold</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
              <div class="col-lg-4 col-sm-6">
                <div class="cs_product_card cs_style_1 cs_radius_12">
                  <div class="cs_product_card_in">
                    <div class="cs_product_thumb cs_center">
                      <img src="{{ asset('template/frontend/assets/images/product_16.png') }}" alt="Product">
                      <div class="cs_products_btns">
                        <button class="cs_btn cs_style_1 cs_medium cs_size_md">
                          <img src="{{ asset('template/frontend/assets/images/icons/cart_white.svg') }}" alt="">                           
                          <span>Add To Bag</span>
                        </button>
                        <button class="cs_like_btn cs_center cs_accent_color">
                          <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                          </svg>                            
                          <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                          </svg>                            
                        </button>
                      </div>
                    </div>
                    <div class="cs_product_info">
                      <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                        <a href="{{ route('frontend.shop') }}">FACE MAKEUP</a>
                      </div>
                      <h2 class="cs_product_title cs_fs_18 cs_normal cs_secondary_font">Matte Setting Powder</h2>
                      <p class="cs_product_price cs_fs_24 cs_primary_color cs_medium">$12.99</p>
                      <div class="cs_product_ratings">
                        <div class="cs_rating" data-rating="4.5">
                          <div class="cs_rating_percentage"></div>
                        </div>
                        <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                          <span>(4.5/5)</span>
                          <span>| 18 Sold</span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <a href="{{ route('frontend.product-details') }}" class="cs_product_link"></a>
                </div>
              </div>
            </div>
          </div>
          <div class="col-xxl-5">
            <div class="cs_product_card cs_style_2 cs_radius_20">
              <div class="cs_single_product_slider_1">
                <div class="cs_single_product_thumb">
                  <div class="cs_single_product_thumb_item">
                    <img src="{{ asset('template/frontend/assets/images/product_17.png') }}" alt="Thumb">
                  </div>
                  <div class="cs_single_product_thumb_item">
                    <img src="{{ asset('template/frontend/assets/images/product_18.png') }}" alt="Thumb">
                  </div>
                  <div class="cs_single_product_thumb_item">
                    <img src="{{ asset('template/frontend/assets/images/product_19.png') }}" alt="Thumb">
                  </div>
                  <div class="cs_single_product_thumb_item">
                    <img src="{{ asset('template/frontend/assets/images/product_17.png') }}" alt="Thumb">
                  </div>
                  <div class="cs_single_product_thumb_item">
                    <img src="{{ asset('template/frontend/assets/images/product_18.png') }}" alt="Thumb">
                  </div>
                  <div class="cs_single_product_thumb_item">
                    <img src="{{ asset('template/frontend/assets/images/product_19.png') }}" alt="Thumb">
                  </div>
                </div>
                <div class="position-relative">
                  <div class="cs_single_product_nav">
                    <div class="cs_single_product_thumb_mini">
                      <img src="{{ asset('template/frontend/assets/images/product_17.png') }}" alt="Thumb">
                    </div>
                    <div class="cs_single_product_thumb_mini">
                      <img src="{{ asset('template/frontend/assets/images/product_18.png') }}" alt="Thumb">
                    </div>
                    <div class="cs_single_product_thumb_mini">
                      <img src="{{ asset('template/frontend/assets/images/product_19.png') }}" alt="Thumb">
                    </div>
                    <div class="cs_single_product_thumb_mini">
                      <img src="{{ asset('template/frontend/assets/images/product_17.png') }}" alt="Thumb">
                    </div>
                    <div class="cs_single_product_thumb_mini">
                      <img src="{{ asset('template/frontend/assets/images/product_18.png') }}" alt="Thumb">
                    </div>
                    <div class="cs_single_product_thumb_mini">
                      <img src="{{ asset('template/frontend/assets/images/product_19.png') }}" alt="Thumb">
                    </div>
                  </div>
                  <div class="cs_single_left_arrow">
                    <svg width="17" height="32" viewBox="0 0 17 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M0 15.5833C0 15.221 0.138477 14.8584 0.415081 14.5818L14.5817 0.41517C15.1352 -0.13839 16.0316 -0.13839 16.5848 0.41517C17.138 0.968729 17.1384 1.86512 16.5848 2.41833L3.41982 15.5833L16.5848 28.7484C17.1384 29.3019 17.1384 30.1983 16.5848 30.7515C16.0313 31.3047 15.1349 31.3051 14.5817 30.7515L0.415081 16.5849C0.138477 16.3083 0 15.9457 0 15.5833Z" fill="currentColor"/>
                    </svg>                    
                  </div>
                  <div class="cs_single_right_arrow">
                    <svg width="17" height="32" viewBox="0 0 17 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M17 15.5833C17 15.221 16.8615 14.8584 16.5849 14.5818L2.41833 0.41517C1.86477 -0.13839 0.968375 -0.13839 0.41517 0.41517C-0.138036 0.968729 -0.13839 1.86512 0.41517 2.41833L13.5802 15.5833L0.41517 28.7484C-0.13839 29.3019 -0.13839 30.1983 0.41517 30.7515C0.968729 31.3047 1.86512 31.3051 2.41833 30.7515L16.5849 16.5849C16.8615 16.3083 17 15.9457 17 15.5833Z" fill="currentColor"/>
                    </svg>                    
                  </div>
                </div>
              </div>
              <div class="cs_product_info">
                <div class="cs_product_category text-uppercase cs_fs_14 cs_light">
                  <a href="{{ route('frontend.shop') }}">EYES MAKEUP</a>
                </div>
                <div class="cs_product_row_1">
                  <div>
                    <h2 class="cs_product_title cs_fs_24 cs_normal cs_secondary_font"><a href="{{ route('frontend.product-details') }}">Mascara Perfect Black</a></h2>
                    <div class="cs_product_ratings">
                      <div class="cs_rating" data-rating="4.5">
                        <div class="cs_rating_percentage"></div>
                      </div>
                      <div class="cs_rating_number cs_ternary_color cs_fs_14 cs_light">
                        <span>(4.7/5)</span>
                        <span>| 56 Sold</span>
                      </div>
                    </div>
                  </div>
                  <div>
                    <p class="cs_product_price cs_fs_36 cs_primary_color cs_medium">$12.99</p>
                  </div>
                </div>
                <div class="cs_product_row_2">
                  <div class="cs_light">QUANTITY</div>
                  <div>
                    <div class="cs_quantity cs_style_1">
                      <button class="cs_quantity_button cs_decrement">
                        <svg width="12" height="2" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M0.580007 1.18555C0.425021 1.18215 0.277528 1.11823 0.169117 1.00742C0.0607065 0.896604 0 0.74771 0 0.592687C0 0.437664 0.0607065 0.288839 0.169117 0.178028C0.277528 0.0672157 0.425021 0.00322354 0.580007 -0.000172257H11.249C11.404 0.00322354 11.5515 0.0672157 11.6599 0.178028C11.7683 0.288839 11.829 0.437664 11.829 0.592687C11.829 0.74771 11.7683 0.896604 11.6599 1.00742C11.5515 1.11823 11.404 1.18215 11.249 1.18555H0.580007Z" fill="currentColor"/>
                        </svg>                          
                      </button>
                      <span class="cs_quantity_input cs_primary_color cs_medium">0</span>
                      <button class="cs_quantity_button cs_increment">
                        <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M14.4141 6.91406H8.08594V0.585938C8.08594 0.262324 7.82361 0 7.5 0C7.17639 0 6.91406 0.262324 6.91406 0.585938V6.91406H0.585938C0.262324 6.91406 0 7.17639 0 7.5C0 7.82361 0.262324 8.08594 0.585938 8.08594H6.91406V14.4141C6.91406 14.7377 7.17639 15 7.5 15C7.82361 15 8.08594 14.7377 8.08594 14.4141V8.08594H14.4141C14.7377 8.08594 15 7.82361 15 7.5C15 7.17639 14.7377 6.91406 14.4141 6.91406Z" fill="currentColor"/>
                        </svg>                          
                      </button>
                    </div>
                  </div>
                </div>
                <div class="cs_products_btns">
                  <button class="cs_btn cs_style_2 cs_medium cs_size_md">
                    <svg width="15" height="19" viewBox="0 0 15 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M7.49995 10.15C6.62562 10.151 5.77796 9.86171 5.10131 9.33137C4.42467 8.80103 3.96088 8.06245 3.78893 7.24139C3.77523 7.15491 3.78132 7.0666 3.80678 6.98259C3.83225 6.89858 3.87648 6.82088 3.93641 6.75487C3.99634 6.68886 4.07054 6.63611 4.15387 6.60029C4.2372 6.56448 4.32766 6.54644 4.41899 6.54743C4.56909 6.54534 4.71503 6.59464 4.83054 6.68647C4.94605 6.77829 5.02354 6.9066 5.04904 7.04829C5.1677 7.59074 5.47765 8.07756 5.92682 8.42698C6.376 8.77639 6.93704 8.96712 7.5157 8.96712C8.09436 8.96712 8.6554 8.77639 9.10458 8.42698C9.55375 8.07756 9.8637 7.59074 9.98236 7.04829C10.0079 6.9066 10.0853 6.77829 10.2009 6.68647C10.3164 6.59464 10.4623 6.54534 10.6124 6.54743C10.7037 6.54644 10.7942 6.56448 10.8775 6.60029C10.9609 6.63611 11.0351 6.68886 11.095 6.75487C11.1549 6.82088 11.1992 6.89858 11.2246 6.98259C11.2501 7.0666 11.2562 7.15491 11.2425 7.24139C11.0695 8.06756 10.6011 8.81007 9.91792 9.341C9.23477 9.87193 8.37967 10.158 7.49995 10.15Z" fill="currentColor"/>
                      <path d="M13.1075 18.1036H1.89252C1.63615 18.1039 1.38239 18.0542 1.14668 17.9577C0.910966 17.8611 0.698235 17.7196 0.521424 17.5418C0.344612 17.3639 0.207417 17.1535 0.118184 16.9233C0.0289511 16.6931 -0.0104547 16.448 0.00236435 16.2027L0.512708 5.79928C0.533829 5.33287 0.742257 4.89231 1.09447 4.56959C1.44668 4.24687 1.91544 4.06695 2.40287 4.06738H12.5971C13.0846 4.06695 13.5533 4.24687 13.9055 4.56959C14.2577 4.89231 14.4662 5.33287 14.4873 5.79928L14.9976 16.2027C15.0105 16.448 14.9711 16.6931 14.8818 16.9233C14.7926 17.1535 14.6554 17.3639 14.4786 17.5418C14.3018 17.7196 14.089 17.8611 13.8533 17.9577C13.6176 18.0542 13.3639 18.1039 13.1075 18.1036ZM2.40287 5.28031C2.23577 5.28031 2.07551 5.34389 1.95735 5.45706C1.8392 5.57023 1.77281 5.72372 1.77281 5.88376L1.26247 16.2631C1.2582 16.3448 1.27133 16.4265 1.30108 16.5033C1.33082 16.58 1.37655 16.6501 1.43549 16.7094C1.49443 16.7687 1.56534 16.8159 1.64391 16.8481C1.72248 16.8802 1.80707 16.8968 1.89252 16.8967H13.1075C13.1929 16.8968 13.2775 16.8802 13.3561 16.8481C13.4347 16.8159 13.5056 16.7687 13.5645 16.7094C13.6234 16.6501 13.6692 16.58 13.6989 16.5033C13.7287 16.4265 13.7418 16.3448 13.7375 16.2631L13.2272 5.85962C13.2272 5.69958 13.1608 5.54609 13.0426 5.43292C12.9245 5.31975 12.7642 5.25618 12.5971 5.25618L2.40287 5.28031Z" fill="currentColor"/>
                      <path d="M11.2803 4.67672H10.0202V3.62069C10.0202 2.98051 9.75468 2.36655 9.28205 1.91388C8.80941 1.46121 8.16839 1.2069 7.49999 1.2069C6.83158 1.2069 6.19056 1.46121 5.71793 1.91388C5.24529 2.36655 4.97977 2.98051 4.97977 3.62069V4.67672H3.71967V3.62069C3.71967 2.66042 4.11795 1.73949 4.8269 1.06048C5.53584 0.381464 6.49738 0 7.49999 0C8.50259 0 9.46413 0.381464 10.1731 1.06048C10.882 1.73949 11.2803 2.66042 11.2803 3.62069V4.67672Z" fill="currentColor"/>
                    </svg>                                                
                    <span>ADD TO BAG</span>
                  </button>
                  <button class="cs_btn cs_style_1 cs_medium cs_size_md">                         
                    <span>BUY NOW</span>
                  </button>
                  <button class="cs_like_btn cs_center cs_accent_color">
                    <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10 17.8873C9.71527 17.8873 9.44077 17.7842 9.22684 17.5968C8.41888 16.8903 7.63992 16.2264 6.95267 15.6408L6.94916 15.6377C4.93423 13.9207 3.19427 12.4378 1.98364 10.9771C0.630341 9.34409 0 7.79578 0 6.10434C0 4.46097 0.563507 2.94485 1.58661 1.83508C2.62192 0.712189 4.04251 0.09375 5.58716 0.09375C6.74164 0.09375 7.79892 0.45874 8.72955 1.1785C9.19922 1.54181 9.62494 1.98645 10 2.5051C10.3752 1.98645 10.8008 1.54181 11.2706 1.1785C12.2012 0.45874 13.2585 0.09375 14.413 0.09375C15.9575 0.09375 17.3782 0.712189 18.4135 1.83508C19.4366 2.94485 20 4.46097 20 6.10434C20 7.79578 19.3698 9.34409 18.0165 10.9769C16.8059 12.4378 15.0661 13.9205 13.0515 15.6374C12.363 16.224 11.5828 16.8889 10.773 17.5971C10.5592 17.7842 10.2846 17.8873 10 17.8873ZM5.58716 1.26532C4.37363 1.26532 3.25882 1.74963 2.44781 2.62915C1.62476 3.52194 1.17142 4.75607 1.17142 6.10434C1.17142 7.52692 1.70013 8.79919 2.88559 10.2296C4.03137 11.6122 5.73563 13.0645 7.70889 14.7462L7.71255 14.7492C8.4024 15.3371 9.18442 16.0036 9.99832 16.7153C10.8171 16.0023 11.6003 15.3347 12.2916 14.7458C14.2647 13.0642 15.9688 11.6122 17.1146 10.2296C18.2999 8.79919 18.8286 7.52692 18.8286 6.10434C18.8286 4.75607 18.3752 3.52194 17.5522 2.62915C16.7413 1.74963 15.6264 1.26532 14.413 1.26532C13.524 1.26532 12.7078 1.54791 11.9872 2.10516C11.3449 2.60199 10.8975 3.23004 10.6352 3.66949C10.5003 3.89548 10.2629 4.03036 10 4.03036C9.73709 4.03036 9.49966 3.89548 9.36478 3.66949C9.10263 3.23004 8.65524 2.60199 8.01285 2.10516C7.29218 1.54791 6.47598 1.26532 5.58716 1.26532Z" fill="currentColor"/>
                    </svg>                            
                    <svg width="21" height="19" viewBox="0 0 21 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.4135 18.6287C10.1288 18.6287 9.85431 18.5255 9.64038 18.3381C8.83243 17.6317 8.05347 16.9677 7.36621 16.3821L7.3627 16.3791C5.34778 14.662 3.60782 13.1791 2.39719 11.7184C1.04388 10.0854 0.413544 8.53711 0.413544 6.84567C0.413544 5.2023 0.977051 3.68619 2.00015 2.57642C3.03546 1.45352 4.45605 0.835083 6.0007 0.835083C7.15518 0.835083 8.21246 1.20007 9.1431 1.91983C9.61276 2.28314 10.0385 2.72778 10.4135 3.24643C10.7888 2.72778 11.2143 2.28314 11.6841 1.91983C12.6148 1.20007 13.6721 0.835083 14.8265 0.835083C16.371 0.835083 17.7918 1.45352 18.8271 2.57642C19.8502 3.68619 20.4135 5.2023 20.4135 6.84567C20.4135 8.53711 19.7834 10.0854 18.4301 11.7183C17.2194 13.1791 15.4796 14.6618 13.465 16.3788C12.7765 16.9653 11.9963 17.6303 11.1866 18.3384C10.9728 18.5255 10.6981 18.6287 10.4135 18.6287ZM6.0007 6.84567C4.78717 6.84567 7.311 5.62048 6.5 6.5C5.67694 7.39279 13.465 3.42343 13.465 4.7717C13.465 6.19427 17.6416 7.48105 18.8271 8.91141C19.9729 10.294 12.8533 11.9751 14.8265 13.6568L13.465 14.8386C14.1548 15.4266 11.8651 14.8386 11.0488 15.5495C11.8676 14.8365 9.80878 16.5888 10.5 16C12.4731 14.3183 12.3192 15.0394 13.465 13.6568C14.6503 12.2264 15.5 8.92258 15.5 7.5C15.5 6.15173 14.2881 7.73846 13.465 6.84567C12.6541 5.96616 12.2621 4.41083 11.0488 4.41083C10.1598 4.41083 13.1214 2.28925 12.4007 2.8465C11.7585 3.34332 11.3111 3.97137 11.0488 4.41083C11.3117 4.41083 10.9139 4.63681 11.0488 4.41083C10.7859 4.41083 9.91321 4.63681 9.77832 4.41083C9.51617 3.97137 12.3265 4.49683 11.6841 4C13.6696 7.99918 6.88953 6.84567 6.0007 6.84567Z" fill="currentColor"/>
                    </svg>                            
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
			</div>
    </section>
    <!-- End New in Store -->
    <!-- Start Banner Section -->
    <div class="cs_height_150 cs_height_lg_80"></div>
    <div class="container">
      <div class="row cs_gap_y_20">
        <div class="col-lg-6">
          <a href="{{ route('frontend.shop') }}" class="cs_banner cs_style_1 cs_accent_light_bg cs_radius_12 overflow-hidden position-relative">
            <div class="cs_banner_text">
              <p class="cs_fs_24 cs_medium text-uppercase mb-0">LIMITED TIME OFFER</p>
              <h2 class="cs_fs_100 cs_accent_color mb-0">Save <br>20%</h2>
            </div>
            <img src="{{ asset('template/frontend/assets/images/banner/banner_img_1.png') }}" alt="Banner" class="cs_banner_img">
            <div class="cs_banner_shape">
              <svg width="792" height="760" viewBox="0 0 792 760" fill="none" xmlns="http://www.w3.org/2000/svg">
                <mask id="mask0_79_29" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="792" height="760">
                <rect width="792" height="760" rx="12" fill="#FFF1E5"/>
                </mask>
                <g mask="url(#mask0_79_29)">
                <path opacity="0.5" fill-rule="evenodd" clip-rule="evenodd" d="M317.842 411.305C480.36 364.357 608.002 127.058 759.271 202.799C896.263 271.391 810.991 493.659 783.397 644.409C761.888 761.911 720.736 881.23 622.623 949.315C535.69 1009.64 420.899 991.427 317.842 967.479C239.581 949.294 194.17 879.901 127.958 834.371C31.3601 767.947 -137.566 760.783 -151.985 644.409C-166.156 530.037 -28.9793 451.896 74.2255 400.691C149.926 363.133 236.66 434.756 317.842 411.305Z" fill="white"/>
                <path class="cs_accent_color" opacity="0.3" d="M-10 307C26.8333 403.5 173.1 577.8 463.5 503C753.9 428.2 733.5 634.833 687 747.5" stroke="currentColor" stroke-width="2"/>
                </g>
              </svg>                
            </div>  
            <div class="cs_star_shape_1 cs_accent_strong_color">
              <svg width="71" height="71" viewBox="0 0 71 71" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1.35818 33.6219L11.5443 30.7047C16.1314 29.4087 20.3098 26.9546 23.6798 23.5774C27.0498 20.2001 29.4986 16.0126 30.7918 11.4156L33.7027 1.20737C33.8491 0.85022 34.0981 0.544746 34.4181 0.329765C34.7381 0.114783 35.1147 0 35.5 0C35.8853 0 36.2619 0.114783 36.5819 0.329765C36.9019 0.544746 37.1509 0.85022 37.2973 1.20737L40.2082 11.4156C41.5014 16.0126 43.9502 20.2001 47.3202 23.5774C50.6902 26.9546 54.8686 29.4087 59.4557 30.7047L69.6418 33.6219C70.0329 33.7332 70.3772 33.9692 70.6223 34.2943C70.8674 34.6194 71 35.0157 71 35.4231C71 35.8306 70.8674 36.2269 70.6223 36.552C70.3772 36.877 70.0329 37.1131 69.6418 37.2243L59.4557 40.1415C54.8686 41.4375 50.6902 43.8916 47.3202 47.2689C43.9502 50.6462 41.5014 54.8337 40.2082 59.4307L37.2973 69.6389C37.1863 70.0308 36.9508 70.3758 36.6264 70.6215C36.302 70.8671 35.9066 71 35.5 71C35.0934 71 34.698 70.8671 34.3736 70.6215C34.0492 70.3758 33.8137 70.0308 33.7027 69.6389L30.7918 59.4307C29.4986 54.8337 27.0498 50.6462 23.6798 47.2689C20.3098 43.8916 16.1314 41.4375 11.5443 40.1415L1.35818 37.2243C0.967072 37.1131 0.622841 36.877 0.377731 36.552C0.132622 36.2269 0 35.8306 0 35.4231C0 35.0157 0.132622 34.6194 0.377731 34.2943C0.622841 33.9692 0.967072 33.7332 1.35818 33.6219Z" fill="currentColor"/>
              </svg>                
            </div>           
            <div class="cs_star_shape_2 cs_accent_strong_color">
              <svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.55475 13.7329L4.71528 12.5414C6.58887 12.012 8.29557 11.0096 9.67204 9.63019C11.0485 8.25073 12.0487 6.54034 12.5769 4.66269L13.7659 0.493151C13.8257 0.347273 13.9274 0.222502 14.0581 0.134693C14.1888 0.0468833 14.3426 0 14.5 0C14.6574 0 14.8112 0.0468833 14.9419 0.134693C15.0726 0.222502 15.1743 0.347273 15.2341 0.493151L16.4231 4.66269C16.9513 6.54034 17.9515 8.25073 19.328 9.63019C20.7044 11.0096 22.4111 12.012 24.2847 12.5414L28.4452 13.7329C28.605 13.7783 28.7456 13.8748 28.8457 14.0075C28.9458 14.1403 29 14.3022 29 14.4686C29 14.635 28.9458 14.7969 28.8457 14.9297C28.7456 15.0624 28.605 15.1589 28.4452 15.2043L24.2847 16.3958C22.4111 16.9252 20.7044 17.9276 19.328 19.307C17.9515 20.6865 16.9513 22.3969 16.4231 24.2745L15.2341 28.444C15.1888 28.6041 15.0926 28.7451 14.9601 28.8454C14.8276 28.9457 14.6661 29 14.5 29C14.3339 29 14.1724 28.9457 14.0399 28.8454C13.9074 28.7451 13.8112 28.6041 13.7659 28.444L12.5769 24.2745C12.0487 22.3969 11.0485 20.6865 9.67204 19.307C8.29557 17.9276 6.58887 16.9252 4.71528 16.3958L0.55475 15.2043C0.395 15.1589 0.2544 15.0624 0.154284 14.9297C0.0541668 14.7969 0 14.635 0 14.4686C0 14.3022 0.0541668 14.1403 0.154284 14.0075C0.2544 13.8748 0.395 13.7783 0.55475 13.7329Z" fill="currentColor"/>
              </svg>                              
            </div>           
          </a>
        </div>
        <div class="col-lg-6">
          <a href="{{ route('frontend.shop') }}" class="cs_banner cs_style_2 cs_white_bg cs_radius_12 overflow-hidden position-relative">
            <div class="cs_banner_text">
              <p class="cs_fs_24 cs_primary_color mb-0">Free Shipping on <br>Orders Over</p>
              <h2 class="cs_fs_64 cs_accent_color mb-0 cs_normal cs_secondary_font">$50</h2>
            </div>
            <img src="{{ asset('template/frontend/assets/images/banner/banner_img_2.png') }}" alt="Banner" class="cs_banner_img">
            <div class="cs_banner_shape cs_accent_light_color">
              <svg width="750" height="395" viewBox="0 0 750 395" fill="none" xmlns="http://www.w3.org/2000/svg">
                <mask id="mask0_80_39" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="750" height="395">
                <rect width="750" height="395" rx="12" fill="currentColor"/>
                </mask>
                <g mask="url(#mask0_80_39)">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M191.415 -139.716C258.116 -156.6 331.31 -131.556 382.428 -85.5006C435.859 -37.361 475.521 34.5887 463.599 105.512C452.544 171.283 369.227 189.561 327.453 241.55C274.467 307.492 272.491 420.116 191.415 444.251C103.034 470.56 3.8481 423.459 -59.9415 356.869C-122.693 291.363 -165.042 190.406 -133.077 105.512C-103.839 27.8625 11.3752 41.6937 77.5704 -8.33202C125.631 -44.6528 133.016 -124.933 191.415 -139.716Z" fill="currentColor"/>
                </g>
              </svg>                                
            </div>
          </a>
          <div class="cs_height_20 cs_height_lg_20"></div>
          <a href="{{ route('frontend.shop') }}" class="cs_banner cs_style_3 cs_accent_light_bg cs_radius_12 overflow-hidden position-relative">
            <div class="cs_banner_text">
              <h2 class="cs_fs_54 cs_accent_color mb-0 cs_semibold">Exclusive <br>Discounts!</h2>
              <p class="cs_fs_24 cs_primary_color mb-0">For New Customers</p>
            </div>
            <img src="{{ asset('template/frontend/assets/images/banner/banner_img_3.png') }}" alt="Banner" class="cs_banner_img">
            <div class="cs_banner_shape cs_accent_light_color">
              <svg width="457" height="390" viewBox="0 0 457 390" fill="none" xmlns="http://www.w3.org/2000/svg">
                <mask id="mask0_81_109" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="457" height="390">
                <rect x="0.5" y="0.5" width="456" height="389" fill="#FFF1E5" stroke="currentColor"/>
                </mask>
                <g mask="url(#mask0_81_109)">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M349.415 5.28434C416.116 -11.5997 489.31 13.4443 540.428 59.4994C593.859 107.639 633.521 179.589 621.599 250.512C610.544 316.283 527.227 334.561 485.453 386.55C432.467 452.492 430.491 565.116 349.415 589.251C261.034 615.56 161.848 568.459 98.0585 501.869C35.3074 436.363 -7.04242 335.406 24.9233 250.512C54.1614 172.863 169.375 186.694 235.57 136.668C283.631 100.347 291.016 20.067 349.415 5.28434Z" fill="white"/>
                </g>
              </svg>                                              
            </div>
          </a>
        </div>
      </div>
    </div>
    <!-- End Banner Section -->
    <!-- Start Feature Section -->
    <div class="container">
      <div class="cs_height_30 cs_height_lg_30"></div>
      <div class="cs_grid_5_column cs_iconbox_style_1_wrap">
        <div class="cs_grid_col">
          <div class="cs_iconbox cs_style_1 text-center cs_radius_6">
            <img src="{{ asset('template/frontend/assets/images/icons/feature_icon_1.svg') }}" alt="Icon">
            <p class="mb-0 cs_semibold">Quality Assurance</p>
          </div>
        </div>
        <div class="cs_grid_col">
          <div class="cs_iconbox cs_style_1 text-center cs_radius_6">
            <img src="{{ asset('template/frontend/assets/images/icons/feature_icon_2.svg') }}" alt="Icon">
            <p class="mb-0 cs_semibold">Customer Satisfaction</p>
          </div>
        </div>
        <div class="cs_grid_col">
          <div class="cs_iconbox cs_style_1 text-center cs_radius_6">
            <img src="{{ asset('template/frontend/assets/images/icons/feature_icon_3.svg') }}" alt="Icon">
            <p class="mb-0 cs_semibold">Trust and Reliability</p>
          </div>
        </div>
        <div class="cs_grid_col">
          <div class="cs_iconbox cs_style_1 text-center cs_radius_6">
            <img src="{{ asset('template/frontend/assets/images/icons/feature_icon_4.svg') }}" alt="Icon">
            <p class="mb-0 cs_semibold">Personalization</p>
          </div>
        </div>
        <div class="cs_grid_col">
          <div class="cs_iconbox cs_style_1 text-center cs_radius_6">
            <img src="{{ asset('template/frontend/assets/images/icons/feature_icon_5.svg') }}" alt="Icon">
            <p class="mb-0 cs_semibold">Continuous Improvement</p>
          </div>
        </div>
      </div>
      <div class="cs_height_140 cs_height_lg_70"></div>
    </div>
    <!-- End Feature Section -->
    <!-- Start Blog Section -->
    <section>
      <div class="container">
        <div class="cs_section_heading cs_style_1 justify-content-center">
          <div class="cs_section_heading_in">
            <h3 class="cs_section_heading_title cs_fs_54 cs_semibold mb-0 d-flex align-items-center">EXPERT TIPS AND INSPIRATION</h3>
          </div>
        </div>
        <div class="cs_height_60 cs_height_lg_50"></div>
        <div class="row cs_gap_y_30">
          <div class="col-lg-4">
            <div class="cs_post cs_style_1">
              <div class="cs_post_category text-uppercase cs_accent_color cs_light text-center cs_accent_light_bg">SKINCARE</div>
              <div class="cs_post_thumb_wrap">
                <a href="{{ route('frontend.shop') }}" class="cs_post_thumb cs_bg_filed" data-src="{{ asset('template/frontend/assets/images/blog/post_1.jpg') }}"></a>
              </div>
              <div class="cs_post_info">
                <h2 class="cs_post_title cs_fs_24 cs_medium cs_secondary_font"><a href="{{ route('frontend.shop') }}">10 Skincare Tips for a Healthy Glow from Health Code</a></h2>
                <div class="cs_post_meta cs_light">
                  <span>
                    <i class="fa-solid fa-clock"></i> May 5, 2024                     
                  </span>
                  <span>
                    <i class="fa-solid fa-circle-user"></i> Diana Jones                    
                  </span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="cs_post cs_style_1">
              <div class="cs_post_category text-uppercase cs_accent_color cs_light text-center cs_accent_light_bg">MAKEUP</div>
              <div class="cs_post_thumb_wrap">
                <a href="{{ route('frontend.shop') }}" class="cs_post_thumb cs_bg_filed" data-src="{{ asset('template/frontend/assets/images/blog/post_2.jpg') }}"></a>
              </div>
              <div class="cs_post_info">
                <h2 class="cs_post_title cs_fs_24 cs_medium cs_secondary_font"><a href="{{ route('frontend.shop') }}">The Ultimate Guide to Makeup Application</a></h2>
                <div class="cs_post_meta cs_light">
                  <span>
                    <i class="fa-solid fa-clock"></i> April 20, 2024                     
                  </span>
                  <span>
                    <i class="fa-solid fa-circle-user"></i> Fabian Wright                    
                  </span>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="cs_post cs_style_1">
              <div class="cs_post_category text-uppercase cs_accent_color cs_light text-center cs_accent_light_bg">MAKEUP</div>
              <div class="cs_post_thumb_wrap">
                <a href="{{ route('frontend.shop') }}" class="cs_post_thumb cs_bg_filed" data-src="{{ asset('template/frontend/assets/images/blog/post_3.jpg') }}"></a>
              </div>
              <div class="cs_post_info">
                <h2 class="cs_post_title cs_fs_24 cs_medium cs_secondary_font"><a href="{{ route('frontend.shop') }}">How to Choose the Perfect Foundation Shade</a></h2>
                <div class="cs_post_meta cs_light">
                  <span>
                    <i class="fa-solid fa-clock"></i> March 15, 2024                     
                  </span>
                  <span>
                    <i class="fa-solid fa-circle-user"></i> Lisa Dominic                  
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="cs_height_150 cs_height_lg_80"></div>
    </section>
    <!-- End Blog Section -->
    <!-- Start FAQ Section -->
    <section class="cs_accent_light_bg cs_sibling_newsletter">
      <div class="cs_height_150 cs_height_lg_80"></div>
      <div class="container">
        <div class="row">
          <div class="col-lg-5">
            <div class="cs_section_heading cs_style_1">
              <div class="cs_section_heading_in">
                <h3 class="cs_section_heading_title cs_fs_54 cs_semibold mb-0 d-flex align-items-center">Got Questions?<br>
                  We've Got <br>Answers!</h3>
              </div>
            </div>
            <div class="cs_height_60 cs_height_lg_50"></div>
          </div>
          <div class="col-lg-7">
            <div class="cs_accordians cs_style_1 cs_light">
							<div class="cs_accordian active">
								<div class="cs_accordian_head">
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">How can I	track my order?	</h3>
									<span class="cs_accordian_toggle"></span>
								</div>
								<div class="cs_accordian_body">
									<p class="cs_secondary_color cs_font_26 fw-light mb-0">Once your order is shipped,	you will receive a	tracking number via email. You can use this tracking number to track the progress of your shipment	on our website.</p>
								</div>
							</div>
							<div class="cs_accordian">
								<div class="cs_accordian_head">
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">What	payment methods do you	accept?</h3>
									<span class="cs_accordian_toggle"></span>
								</div>
								<div class="cs_accordian_body">
									<p class="cs_secondary_color cs_font_26 fw-light mb-0">Once your order is shipped,	you will receive a	tracking number via email. You can use this tracking number to track the progress of your shipment on our website.</p>
								</div>
							</div>
							<div class="cs_accordian">
								<div class="cs_accordian_head">
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">Do you offer international	shipping?</h3>
									<span class="cs_accordian_toggle"></span>
								</div>
								<div class="cs_accordian_body">
									<p class="cs_secondary_color cs_font_26 fw-light mb-0">Once your order is shipped,	you will receive a	tracking number via email. You can use this tracking number to track the progress of your shipment	on our website.</p>
								</div>
							</div>
							<div class="cs_accordian">
								<div class="cs_accordian_head">
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">What is your return policy?
									</h3>
									<span class="cs_accordian_toggle"></span>
								</div>
								<div class="cs_accordian_body">
									<p class="cs_secondary_color cs_font_26 fw-light mb-0">Once your order is shipped,	you will receive a	tracking number via email. You can use this tracking number to track the progress of your shipment	on our website.</p>
								</div>
							</div>
							<div class="cs_accordian">
								<div class="cs_accordian_head">
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">Are your products	cruelty-free?</h3>
									<span class="cs_accordian_toggle"></span>
								</div>
								<div class="cs_accordian_body">
									<p class="cs_secondary_color cs_font_26 fw-light mb-0">Once your order is shipped, you will receive a tracking number via email. You can use this tracking number to track the progress of your shipment on our website.</p>
								</div>
							</div>
						</div>

          </div>
        </div>
      </div>
      <div class="cs_height_150 cs_height_lg_80"></div>
    </section>
    <!-- End FAQ Section -->
@endsection
