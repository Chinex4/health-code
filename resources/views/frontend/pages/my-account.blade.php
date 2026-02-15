@extends('frontend.layouts.app')

@section('title', 'Health Code - Herbal Wellness Store')
@section('header_variant', 'default')
@section('footer_variant', 'type_2')

@section('content')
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
            <img src="{{ asset('template/frontend/assets/images/avatar_1.jpg') }}" alt="">
            <h3 class=""><span>Hello,</span> <br>{{ auth()->user()->name ?? 'User' }}</h3>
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
              <a href="{{ route('frontend.account-details') }}"><span>Account Details</span></a>
            </li>
            <li>
              <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="cs_text_btn" style="border:none;background:transparent;padding:0;"><span>Logout</span></button>
              </form>
            </li>
          </ul>
        </div>
        <div class="cs_account_content">
          <div class="cs_account_card cs_radius_10">
            <div class="cs_account_card_head">
              <h3 class="cs_fs_18 mb-0">Personal Profile</h3>
              <a class="cs_text_btn cs_accent_color cs_medium" href="{{ route('frontend.account-details') }}">
                <span>Edit</span>
              </a>
            </div>
            <div class="cs_account_body">
              <div class="cs_personal_info">
                <p>Name: {{ auth()->user()->name ?? 'User' }}</p>
                <p>Email: <a href="mailto:{{ auth()->user()->email ?? 'mamapjoy17@gmail.com' }}">{{ auth()->user()->email ?? 'mamapjoy17@gmail.com' }}</a></p>
                <p>Number: 08085688523</p>
              </div>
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
