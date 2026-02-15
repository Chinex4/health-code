@php
    $currentPage = request()->route('page');
    $isDashboard = request()->routeIs('admin.index') || $currentPage === 'index-2';
    $isProduct = in_array($currentPage, ['product-list', 'add-product', 'edit-product', 'product-details'], true);
    $isCategory = in_array($currentPage, ['category-list', 'add-category'], true);
    $isOrder = in_array($currentPage, ['oder-list', 'oder-detail', 'oder-tracking'], true);
    $isUser = in_array($currentPage, ['all-user', 'add-new-user'], true);
    $isSetting = request()->routeIs('admin.setting.edit') || $currentPage === 'setting';
    $isTerms = request()->routeIs('admin.policy.terms.edit') || $currentPage === 'terms-conditions';
    $isFaqs = request()->routeIs('admin.policy.faqs.edit') || $currentPage === 'faqs';
    $isPrivacy = request()->routeIs('admin.policy.privacy.edit') || $currentPage === 'privacy-policy';
@endphp

<div class="overplay-menu d-lg-none"></div>
<div class="section-menu-left">
    <div class="box-logo">
        <a href="{{ route('admin.index') }}" id="site-logo-inner">
            <img id="logo_header" alt="{{ $siteSettings->site_name }} Logo" src="{{ $siteSettings->logo_url }}" style="max-height: 44px;">
        </a>
        <div class="button-show-hide">
            <i class="icon-chevron-left"></i>
        </div>
    </div>

    <div class="section-menu-left-wrap">
        <div class="center">
            <div class="center-item">
                <ul>
                    <li class="menu-item {{ $isDashboard ? 'active' : '' }}">
                        <a href="{{ route('admin.index') }}" class="menu-item-button">
                            <div class="icon"><i class="icon-home"></i></div>
                            <div class="text">Dashboard</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $isDashboard ? 'activee' : '' }}">
                        <a href="{{ route('frontend.home') }}" class="menu-item-button">
                            <div class="icon"><i class="icon-home"></i></div>
                            <div class="text">View store</div>
                        </a>
                    </li>

                    <li class="menu-item has-children {{ $isProduct ? 'active' : '' }}">
                        <a href="#" class="menu-item-button">
                            <div class="icon"><i class="icon-file-plus"></i></div>
                            <div class="text">Product</div>
                        </a>
                        <ul class="sub-menu" style="{{ $isProduct ? 'display: block;' : '' }}">
                            <li class="sub-menu-item {{ $currentPage === 'product-list' ? 'active' : '' }}">
                                <a href="{{ route('admin.page', ['page' => 'product-list']) }}"><div class="text">All Products</div></a>
                            </li>
                            <li class="sub-menu-item {{ $currentPage === 'add-product' ? 'active' : '' }}">
                                <a href="{{ route('admin.page', ['page' => 'add-product']) }}"><div class="text">Add Product</div></a>
                            </li>
                            <li class="sub-menu-item {{ $currentPage === 'edit-product' ? 'active' : '' }}">
                                <a href="{{ route('admin.page', ['page' => 'edit-product']) }}"><div class="text">Edit Product</div></a>
                            </li>
                            <li class="sub-menu-item {{ $currentPage === 'product-details' ? 'active' : '' }}">
                                <a href="{{ route('admin.page', ['page' => 'product-details']) }}"><div class="text">Product Details</div></a>
                            </li>
                        </ul>
                    </li>

                    <li class="menu-item has-children {{ $isCategory ? 'active' : '' }}">
                        <a href="#" class="menu-item-button">
                            <div class="icon"><i class="icon-layers"></i></div>
                            <div class="text">Category</div>
                        </a>
                        <ul class="sub-menu" style="{{ $isCategory ? 'display: block;' : '' }}">
                            <li class="sub-menu-item {{ $currentPage === 'category-list' ? 'active' : '' }}">
                                <a href="{{ route('admin.page', ['page' => 'category-list']) }}"><div class="text">All Category</div></a>
                            </li>
                            <li class="sub-menu-item {{ $currentPage === 'add-category' ? 'active' : '' }}">
                                <a href="{{ route('admin.page', ['page' => 'add-category']) }}"><div class="text">Add Category</div></a>
                            </li>
                        </ul>
                    </li>

                    <li class="menu-item has-children {{ $isOrder ? 'active' : '' }}">
                        <a href="#" class="menu-item-button">
                            <div class="icon"><i class="icon-shopping-cart"></i></div>
                            <div class="text">Order</div>
                        </a>
                        <ul class="sub-menu" style="{{ $isOrder ? 'display: block;' : '' }}">
                            <li class="sub-menu-item {{ $currentPage === 'oder-list' ? 'active' : '' }}">
                                <a href="{{ route('admin.page', ['page' => 'oder-list']) }}"><div class="text">Order List</div></a>
                            </li>
                            <li class="sub-menu-item {{ $currentPage === 'oder-detail' ? 'active' : '' }}">
                                <a href="{{ route('admin.page', ['page' => 'oder-detail']) }}"><div class="text">Order Detail</div></a>
                            </li>
                            <li class="sub-menu-item {{ $currentPage === 'oder-tracking' ? 'active' : '' }}">
                                <a href="{{ route('admin.page', ['page' => 'oder-tracking']) }}"><div class="text">Order Tracking</div></a>
                            </li>
                        </ul>
                    </li>

                    <li class="menu-item has-children {{ $isUser ? 'active' : '' }}">
                        <a href="#" class="menu-item-button">
                            <div class="icon"><i class="icon-user"></i></div>
                            <div class="text">Users</div>
                        </a>
                        <ul class="sub-menu" style="{{ $isUser ? 'display: block;' : '' }}">
                            <li class="sub-menu-item {{ $currentPage === 'all-user' ? 'active' : '' }}">
                                <a href="{{ route('admin.page', ['page' => 'all-user']) }}"><div class="text">All Users</div></a>
                            </li>
                            <li class="sub-menu-item {{ $currentPage === 'add-new-user' ? 'active' : '' }}">
                                <a href="{{ route('admin.page', ['page' => 'add-new-user']) }}"><div class="text">Add New User</div></a>
                            </li>
                        </ul>
                    </li>

                    <li class="menu-item {{ $currentPage === 'report' ? 'active' : '' }}">
                        <a href="{{ route('admin.page', ['page' => 'report']) }}" class="menu-item-button">
                            <div class="icon"><i class="icon-pie-chart"></i></div>
                            <div class="text">Report</div>
                        </a>
                    </li>

                    <li class="menu-item {{ $isSetting ? 'active' : '' }}">
                        <a href="{{ route('admin.setting.edit') }}" class="menu-item-button">
                            <div class="icon"><i class="icon-settings"></i></div>
                            <div class="text">Setting</div>
                        </a>
                    </li>

                    <li class="menu-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="menu-item-button" style="width: 100%; border: none; background: transparent; text-align: left;">
                                <div class="icon"><i class="icon-log-out"></i></div>
                                <div class="text">Log out</div>
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

            <div class="center-item">
                <div class="center-heading">Support</div>
                <ul>
                    <li class="menu-item {{ $isTerms ? 'active' : '' }}">
                        <a href="{{ route('admin.policy.terms.edit') }}" class="menu-item-button">
                            <div class="icon"><i class="icon-help-circle"></i></div>
                            <div class="text">Terms & Conditions</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $isFaqs ? 'active' : '' }}">
                        <a href="{{ route('admin.policy.faqs.edit') }}" class="menu-item-button">
                            <div class="icon"><i class="icon-headphones"></i></div>
                            <div class="text">FAQs</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $isPrivacy ? 'active' : '' }}">
                        <a href="{{ route('admin.policy.privacy.edit') }}" class="menu-item-button">
                            <div class="icon"><i class="icon-file-text"></i></div>
                            <div class="text">Privacy Policy</div>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
