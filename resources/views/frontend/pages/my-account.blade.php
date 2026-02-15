@extends('frontend.layouts.app')

@section('title', 'Health Code - Herbal Wellness Store')
@section('header_variant', 'default')
@section('footer_variant', 'type_2')

@section('content')
    @php($user = auth()->user())
    <div class="container">
        <div class="cs_height_45 cs_height_lg_45"></div>
        <ol class="breadcrumb cs_fs_18 mb-0">
            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('frontend.shop') }}">Shop</a></li>
            <li class="breadcrumb-item active">Details</li>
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
                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success">Profile updated successfully.</div>
                @endif
                @if (session('status') === 'password-updated')
                    <div class="alert alert-success">Password changed successfully.</div>
                @endif

                <div class="cs_account_card cs_radius_10">
                    <div class="cs_account_card_head">
                        <h3 class="cs_fs_18 mb-0">Personal Profile</h3>
                    </div>
                    <div class="cs_account_body">
                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PATCH')
                            <div class="row">
                                <div class="col-lg-6">
                                    <label class="cs_semibold">Full Name</label>
                                    <input class="cs_form_field" type="text" name="name"
                                        value="{{ old('name', $user?->name) }}" required>
                                    @error('name')
                                        <p class="cs_accent_color mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="col-lg-6">
                                    <label class="cs_semibold">Email Address (Not editable)</label>
                                    <input class="cs_form_field" type="email" value="{{ $user?->email }}" readonly
                                        disabled>
                                </div>
                            </div>
                            <div class="cs_height_20 cs_height_lg_20"></div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <label class="cs_semibold">Phone Number</label>
                                    <input class="cs_form_field" type="text" name="phone"
                                        value="{{ old('phone', $user?->phone) }}" placeholder="Enter phone number">
                                    @error('phone')
                                        <p class="cs_accent_color mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div class="col-lg-6">
                                    <label class="cs_semibold">Profile Picture</label>
                                    <input class="cs_form_field" type="file" name="profile_photo"
                                        accept=".jpg,.jpeg,.png,.webp">
                                    @error('profile_photo')
                                        <p class="cs_accent_color mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="cs_height_20 cs_height_lg_20"></div>
                            <button type="submit" class="cs_btn cs_style_1 cs_medium">
                                <span>Save Profile</span>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="cs_height_30 cs_height_lg_30"></div>
                <div class="cs_account_card cs_radius_10">
                    <div class="cs_account_card_head">
                        <h3 class="cs_fs_18 mb-0">Change Password</h3>
                    </div>
                    <div class="cs_account_body">
                        <form action="{{ route('password.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-lg-6">
                                    <label class="cs_semibold">Current Password</label>
                                    <input class="cs_form_field" type="password" name="current_password"
                                        autocomplete="current-password" required>
                                    @if ($errors->updatePassword->has('current_password'))
                                        <p class="cs_accent_color mt-1">
                                            {{ $errors->updatePassword->first('current_password') }}</p>
                                    @endif
                                </div>
                                <div class="col-lg-6">
                                    <label class="cs_semibold">New Password</label>
                                    <input class="cs_form_field" type="password" name="password" autocomplete="new-password"
                                        required>
                                    @if ($errors->updatePassword->has('password'))
                                        <p class="cs_accent_color mt-1">{{ $errors->updatePassword->first('password') }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="cs_height_20 cs_height_lg_20"></div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <label class="cs_semibold">Confirm New Password</label>
                                    <input class="cs_form_field" type="password" name="password_confirmation"
                                        autocomplete="new-password" required>
                                </div>
                            </div>
                            <div class="cs_height_20 cs_height_lg_20"></div>
                            <button type="submit" class="cs_btn cs_style_1 cs_medium">
                                <span>Update Password</span>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="cs_height_30 cs_height_lg_30"></div>
                <div class="cs_account_card cs_radius_10">
                    <div class="cs_account_card_head cs_type_1">
                        <h3 class="cs_fs_18 mb-0">Your Orders</h3>
                        <select>
                            <option value="1">All Order</option>
                            <option value="2">Pending</option>
                            <option value="3">Delivered</option>
                            <option value="3">Canceled</option>
                        </select>
                    </div>
                    <div class="cs_plr_25">
                        <div class="table-responsive">
                            <table class="cs_table_1 m-0">
                                <thead>
                                    <tr>
                                        <th>Order</th>
                                        <th>Placed On</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><a href="{{ route('frontend.order-details') }}">#129818276</a></td>
                                        <td>25/05/2024</td>
                                        <td class="cs_accent_color">Pending</td>
                                        <td>$724</td>
                                        <td class="text-end">
                                            <a class="cs_text_btn" href="{{ route('frontend.order-details') }}">
                                                <span>View Details</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><a href="{{ route('frontend.order-details') }}">#676515234</a></td>
                                        <td>19/05/2024</td>
                                        <td class="cs_accent_color">Pending</td>
                                        <td>$876</td>
                                        <td class="text-end">
                                            <a class="cs_text_btn" href="{{ route('frontend.order-details') }}">
                                                <span>View Details</span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><a href="{{ route('frontend.order-details') }}">#091827653</a></td>
                                        <td>14/05/2024</td>
                                        <td class="cs_accent_color">Pending</td>
                                        <td>$1002</td>
                                        <td class="text-end">
                                            <a class="cs_text_btn" href="{{ route('frontend.order-details') }}">
                                                <span>View Details</span>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="cs_height_120 cs_height_lg_70"></div>
@endsection
