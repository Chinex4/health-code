@extends('frontend.layouts.app')

@section('title', 'Health Code - Herbal Wellness Store')
@section('header_variant', 'default')
@section('footer_variant', 'type_2')

@section('content')
    @php
        $user = auth()->user();
        $countries = config('countries.all', []);
        $selectedCountry = old('shipping_country', $user?->shipping_country);
    @endphp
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
                    <img src="{{ $user?->profile_photo_url }}" alt="Profile photo"
                        style="width:60px;height:60px;object-fit:cover;"
                        onerror="this.onerror=null;this.src='{{ asset('template/frontend/assets/images/avatar_1.jpg') }}';">
                    <h3 class=""><span>Hello,</span> <br>{{ $user?->name ?? 'User' }}</h3>
                </div>
                <ul class="cs_account_nav_list cs_mp_0">
                    <li class="active">
                        <a href="{{ route('frontend.my-account') }}"><span>Dashboard</span></a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.orders') }}"><span>Orders</span></a>
                    </li>
                    <li>
                        <a href="{{ route('frontend.address') }}"><span>Address</span></a>
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="cs_text_btn text-red-400"
                                style="border:none;background:transparent;padding:0; margin: .7rem 1.7rem;"><span>Logout</span></button>
                        </form>
                    </li>
                </ul>
            </div>
            <div class="cs_account_content">
                @if (session('status') === 'shipping-address-updated')
                    <div class="alert alert-success">Shipping address updated successfully.</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="cs_account_card cs_radius_10">
                    <div class="cs_account_card_head cs_type_1">
                        <h3 class="cs_fs_18 mb-0">Shipping address</h3>
                    </div>
                    <div class="cs_plr_25">
                        <form action="{{ route('frontend.update-address.save') }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <hr>
                            <div class="cs_height_25 cs_height_lg_25"></div>
                            <div class="row cs_gap_y_20">
                                <div class="col-lg-6">
                                    <label class="cs_medium">First Name <span>*</span></label>
                                    <input type="text" name="shipping_first_name" class="cs_form_field"
                                        value="{{ old('shipping_first_name', $user?->shipping_first_name) }}" required>
                                </div>
                                <div class="col-lg-6">
                                    <label class="cs_medium">Last Name <span>*</span></label>
                                    <input type="text" name="shipping_last_name" class="cs_form_field"
                                        value="{{ old('shipping_last_name', $user?->shipping_last_name) }}" required>
                                </div>
                            </div>
                            <div class="cs_height_20 cs_height_lg_20"></div>
                            <div class="row cs_gap_y_20">
                                <div class="col-lg-6">
                                    <label class="cs_medium">Phone <span>*</span></label>
                                    <input type="text" name="shipping_phone" class="cs_form_field"
                                        value="{{ old('shipping_phone', $user?->shipping_phone ?? $user?->phone) }}"
                                        required>
                                </div>
                                <div class="col-lg-6">
                                    <label class="cs_medium">Email address <span>*</span></label>
                                    <input type="text" class="cs_form_field" disabled value="{{ $user?->email }}">
                                </div>
                            </div>
                            <div class="cs_height_20 cs_height_lg_20"></div>
                            <div>
                                <label class="cs_medium">Company name (optional)</label>
                                <input type="text" name="shipping_company" class="cs_form_field"
                                    value="{{ old('shipping_company', $user?->shipping_company) }}">
                                <div class="cs_height_20 cs_height_lg_20"></div>
                            </div>
                            <div>
                                <label class="cs_medium">Country / Region <span>*</span></label>
                                <select name="shipping_country" class="cs_form_field" required>
                                    <option value="">Select country</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country }}" @selected($country === $selectedCountry)>{{ $country }}</option>
                                    @endforeach
                                </select>
                                <div class="cs_height_20 cs_height_lg_20"></div>
                            </div>
                            <div>
                                <label class="cs_medium">Street address <span>*</span></label>
                                <input type="text" name="shipping_street_address" class="cs_form_field"
                                    value="{{ old('shipping_street_address', $user?->shipping_street_address) }}" required>
                                <div class="cs_height_20 cs_height_lg_20"></div>
                            </div>
                            <div>
                                <label class="cs_medium">Town / City <span>*</span></label>
                                <input type="text" name="shipping_city" class="cs_form_field"
                                    value="{{ old('shipping_city', $user?->shipping_city) }}" required>
                                <div class="cs_height_20 cs_height_lg_20"></div>
                            </div>
                            <div>
                                <label class="cs_medium">State <span>*</span></label>
                                <input type="text" name="shipping_state" class="cs_form_field"
                                    value="{{ old('shipping_state', $user?->shipping_state) }}" required>
                                <div class="cs_height_20 cs_height_lg_20"></div>
                            </div>
                            <div>
                                <label class="cs_medium">ZIP Code <span>*</span></label>
                                <input type="text" name="shipping_zip_code" class="cs_form_field"
                                    value="{{ old('shipping_zip_code', $user?->shipping_zip_code) }}" required>
                                <div class="cs_height_20 cs_height_lg_20"></div>
                            </div>
                            <div>
                                <div class="cs_height_10 cs_height_lg_10"></div>
                                <button type="submit" class="cs_btn cs_style_1 cs_type_1"><span>Update
                                        Address</span></button>
                            </div>
                            <div class="cs_height_30 cs_height_lg_30"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="cs_height_120 cs_height_lg_70"></div>
@endsection
