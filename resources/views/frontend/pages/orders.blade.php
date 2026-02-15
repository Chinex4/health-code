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
        <li class="breadcrumb-item active">Orders</li>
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
                    <tr>
                      <td><a href="{{ route('frontend.order-details') }}">#239012834</a></td>
                      <td>05/05/2024</td>
                      <td class="cs_primary_color">Delivered</td>
                      <td>$700</td>
                      <td class="text-end">
                        <a class="cs_text_btn" href="{{ route('frontend.order-details') }}">
                          <span>View Details</span>
                        </a>
                      </td>
                    </tr>
                    <tr>
                      <td><a href="{{ route('frontend.order-details') }}">#786123096</a></td>
                      <td>28/04/2024</td>
                      <td class="cs_ternary_color">Canceled</td>
                      <td>$702</td>
                      <td class="text-end">
                        <a class="cs_text_btn" href="{{ route('frontend.order-details') }}">
                          <span>View Details</span>
                        </a>
                      </td>
                    </tr>
                    <tr>
                      <td><a href="{{ route('frontend.order-details') }}">#890187263</a></td>
                      <td>20/04/2024</td>
                      <td class="cs_primary_color">Delivered</td>
                      <td>$489</td>
                      <td class="text-end">
                        <a class="cs_text_btn" href="{{ route('frontend.order-details') }}">
                          <span>View Details</span>
                        </a>
                      </td>
                    </tr>
                    <tr>
                      <td><a href="{{ route('frontend.order-details') }}">#091827374</a></td>
                      <td>19/04/2024</td>
                      <td class="cs_ternary_color">Canceled</td>
                      <td>$900</td>
                      <td class="text-end">
                        <a class="cs_text_btn" href="{{ route('frontend.order-details') }}">
                          <span>View Details</span>
                        </a>
                      </td>
                    </tr>
                    <tr>
                      <td><a href="{{ route('frontend.order-details') }}">#781092837</a></td>
                      <td>10/04/2024</td>
                      <td class="cs_primary_color">Delivered</td>
                      <td>$2020</td>
                      <td class="text-end">
                        <a class="cs_text_btn" href="{{ route('frontend.order-details') }}">
                          <span>View Details</span>
                        </a>
                      </td>
                    </tr>
                    <tr>
                      <td><a href="{{ route('frontend.order-details') }}">#782736489</a></td>
                      <td>25/03/2024</td>
                      <td class="cs_primary_color">Delivered</td>
                      <td>$1400</td>
                      <td class="text-end">
                        <a class="cs_text_btn" href="{{ route('frontend.order-details') }}">
                          <span>View Details</span>
                        </a>
                      </td>
                    </tr>
                    <tr>
                      <td><a href="{{ route('frontend.order-details') }}">#981203982</a></td>
                      <td>10/03/2024</td>
                      <td class="cs_primary_color">Delivered</td>
                      <td>$1200</td>
                      <td class="text-end">
                        <a class="cs_text_btn" href="{{ route('frontend.order-details') }}">
                          <span>View Details</span>
                        </a>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="cs_table_1_footer">
                <div class="cs_table_1_footer_left">
                  Page 
                  <select>
                    <option value="1">1</option>
                    <option value="2">3</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                  </select>
                  Of 12
                </div>
                <div class="cs_table_1_footer_right">
                  <ul class="pagination justify-content-center justify-content-md-start mb-0">
                    <li class="page-item disabled">
                      <a class="page-link" href="#">
                        <i class="fa-solid fa-angles-left"></i>
                      </a>
                    </li>
                    <li class="page-item active">
                      <a class="page-link" href="#">1</a>
                    </li>
                    <li class="page-item">
                      <a class="page-link" href="#">2</a>
                    </li>
                    <li class="page-item">
                      <span class="page-link">
                        <i class="fa-solid fa-ellipsis"></i>
                      </span>
                    </li>
                    <li class="page-item">
                      <a class="page-link" href="#">6</a>
                    </li>
                    <li class="page-item">
                      <a class="page-link" href="#">7</a>
                    </li>
                    <li class="page-item">
                      <a class="page-link" href="#">
                        <i class="fa-solid fa-angles-right"></i>
                      </a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="cs_height_120 cs_height_lg_70"></div>
@endsection
