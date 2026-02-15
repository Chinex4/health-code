@extends('frontend.layouts.app')

@section('title', 'Health Code - Herbal Wellness Store')
@section('header_variant', 'default')
@section('footer_variant', 'type_2')

@section('content')
    <!-- Start Breadcamp -->
    <div class="cs_height_40 cs_height_lg_30"></div>
    <div class="container">
      <div class="cs_breadcamp_wrap cs_style_1 cs_accent_light_bg cs_bg_filed cs_radius_8" data-src="{{ asset('template/frontend/assets/images/breadcamp_bg_8.jpg') }}">
        <div>
          <h1 class="cs_breadcamp_title cs_fs_54 cs_semibold">Frequently Asked Questions</h1>
          <ol class="breadcrumb cs_fs_18 mb-0">
            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
            <li class="breadcrumb-item active">FAQ</li>
          </ol>
        </div>
      </div>
    </div>
    <!-- End Breadcamp -->
    <!-- Start FAQ Section -->
    <section>
      <div class="cs_height_120 cs_height_lg_70"></div>
      <div class="container">
        <div class="row">
          <div class="col-lg-5">
            <div class="cs_section_heading cs_style_1">
              <div class="cs_section_heading_in">
                <h3 class="cs_section_heading_title cs_fs_54 cs_semibold mb-0 d-flex align-items-center">General Questions <br>Answers!</h3>
              </div>
            </div>
            <div class="cs_height_60 cs_height_lg_50"></div>
          </div>
          <div class="col-lg-7">
            <hr>
            <div class="cs_accordians cs_style_1 cs_light cs_type_1">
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
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">How long does it take for home delivery?</h3>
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
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">What Shipping Methods Are Available?</h3>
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
            <hr>
          </div>
        </div>
        <div class="cs_height_120 cs_height_lg_70"></div>
        <div class="row">
          <div class="col-lg-5">
            <div class="cs_section_heading cs_style_1">
              <div class="cs_section_heading_in">
                <h3 class="cs_section_heading_title cs_fs_54 cs_semibold mb-0 d-flex align-items-center">Payment Methods <br>Answers!</h3>
              </div>
            </div>
            <div class="cs_height_60 cs_height_lg_50"></div>
          </div>
          <div class="col-lg-7">
            <hr>
            <div class="cs_accordians cs_style_1 cs_light cs_type_1">
							<div class="cs_accordian active">
								<div class="cs_accordian_head">
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">What Payment Methods Are Accepted?</h3>
									<span class="cs_accordian_toggle"></span>
								</div>
								<div class="cs_accordian_body">
									<p class="cs_secondary_color cs_font_26 fw-light mb-0">Once your order is shipped,	you will receive a	tracking number via email. You can use this tracking number to track the progress of your shipment	on our website.</p>
								</div>
							</div>
							<div class="cs_accordian">
								<div class="cs_accordian_head">
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">Can I use a different payment method?</h3>
									<span class="cs_accordian_toggle"></span>
								</div>
								<div class="cs_accordian_body">
									<p class="cs_secondary_color cs_font_26 fw-light mb-0">Once your order is shipped,	you will receive a	tracking number via email. You can use this tracking number to track the progress of your shipment on our website.</p>
								</div>
							</div>
							<div class="cs_accordian">
								<div class="cs_accordian_head">
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">How Do I Track My Order?</h3>
									<span class="cs_accordian_toggle"></span>
								</div>
								<div class="cs_accordian_body">
									<p class="cs_secondary_color cs_font_26 fw-light mb-0">Once your order is shipped,	you will receive a	tracking number via email. You can use this tracking number to track the progress of your shipment	on our website.</p>
								</div>
							</div>
							<div class="cs_accordian">
								<div class="cs_accordian_head">
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">Is it possible to cash on delivery?</h3>
									<span class="cs_accordian_toggle"></span>
								</div>
								<div class="cs_accordian_body">
									<p class="cs_secondary_color cs_font_26 fw-light mb-0">Once your order is shipped, you will receive a tracking number via email. You can use this tracking number to track the progress of your shipment on our website.</p>
								</div>
							</div>
						</div>
            <hr>
          </div>
        </div>
        <div class="cs_height_120 cs_height_lg_70"></div>
        <div class="row">
          <div class="col-lg-5">
            <div class="cs_section_heading cs_style_1">
              <div class="cs_section_heading_in">
                <h3 class="cs_section_heading_title cs_fs_54 cs_semibold mb-0 d-flex align-items-center">Orders & Returns <br>Answers!</h3>
              </div>
            </div>
            <div class="cs_height_60 cs_height_lg_50"></div>
          </div>
          <div class="col-lg-7">
            <hr>
            <div class="cs_accordians cs_style_1 cs_light cs_type_1">
							<div class="cs_accordian active">
								<div class="cs_accordian_head">
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">How Can I Cancel Or Change My Order?</h3>
									<span class="cs_accordian_toggle"></span>
								</div>
								<div class="cs_accordian_body">
									<p class="cs_secondary_color cs_font_26 fw-light mb-0">Once your order is shipped,	you will receive a	tracking number via email. You can use this tracking number to track the progress of your shipment	on our website.</p>
								</div>
							</div>
							<div class="cs_accordian">
								<div class="cs_accordian_head">
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">How do I place an Order? </h3>
									<span class="cs_accordian_toggle"></span>
								</div>
								<div class="cs_accordian_body">
									<p class="cs_secondary_color cs_font_26 fw-light mb-0">Once your order is shipped,	you will receive a	tracking number via email. You can use this tracking number to track the progress of your shipment on our website.</p>
								</div>
							</div>
							<div class="cs_accordian">
								<div class="cs_accordian_head">
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">How Can I Return a Product?</h3>
									<span class="cs_accordian_toggle"></span>
								</div>
								<div class="cs_accordian_body">
									<p class="cs_secondary_color cs_font_26 fw-light mb-0">Once your order is shipped,	you will receive a	tracking number via email. You can use this tracking number to track the progress of your shipment	on our website.</p>
								</div>
							</div>
							<div class="cs_accordian">
								<div class="cs_accordian_head">
									<h3 class="cs_accordian_title cs_primary_color cs_fs_24 fw-medium mb-0">Do I need an account to place an order?</h3>
									<span class="cs_accordian_toggle"></span>
								</div>
								<div class="cs_accordian_body">
									<p class="cs_secondary_color cs_font_26 fw-light mb-0">Once your order is shipped,	you will receive a	tracking number via email. You can use this tracking number to track the progress of your shipment	on our website.</p>
								</div>
							</div>
						</div>
            <hr>
          </div>
        </div>
      </div>
      <div class="cs_height_120 cs_height_lg_70"></div>
    </section>
    <!-- End FAQ Section -->
@endsection
