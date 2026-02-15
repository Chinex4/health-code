@extends('admin.layouts.panel')

@section('title', 'Health Code Admin')

@section('panel_content')
<div class="main-content-inner">
                            <!-- main-content-wrap -->
                            <div class="main-content-wrap">
                                <div class="flex items-center flex-wrap justify-between gap20 mb-30">
                                    <h3>All Category</h3>
                                    <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                                        <li>
                                            <a href="{{ route('admin.page', ['page' => 'index-2']) }}"><div class="text-tiny">Dashboard</div></a>
                                        </li>
                                        <li>
                                            <i class="icon-chevron-right"></i>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.page', ['page' => 'category-list']) }}"><div class="text-tiny">Category</div></a>
                                        </li>
                                        <li>
                                            <i class="icon-chevron-right"></i>
                                        </li>
                                        <li>
                                            <div class="text-tiny">All Category</div>
                                        </li>
                                    </ul>
                                </div>
                                <!-- product-list -->
                                <div class="wg-box">
                                    <div class="flex items-center justify-between gap10 flex-wrap">
                                        <div class="wg-filter flex-grow">
                                            <div class="show">
                                                <div class="text-tiny">Showing</div>
                                                <div class="select">
                                                    <select class="">
                                                        <option>10</option>
                                                        <option>20</option>
                                                        <option>30</option>
                                                    </select>
                                                </div>
                                                <div class="text-tiny">entries</div>
                                            </div>
                                            <form class="form-search">
                                                <fieldset class="name">
                                                    <input type="text" placeholder="Search here..." class="" name="name" tabindex="2" value="" required="">
                                                </fieldset>
                                                <div class="button-submit">
                                                    <button class="" type="submit"><i class="icon-search"></i></button>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="flex items-center justify-between gap10 flex-wrap">
                                            <div class="tf-select">
                                                <select class="">
                                                    <option selected="">All Categories</option>
                                                    <option>TShirt</option>
                                                    <option>Pants</option>
                                                    <option>Hat</option>
                                                </select>
                                            </div>
                                            <div class="tf-select">
                                                <select class="">
                                                    <option selected="">All Status</option>
                                                    <option>Publish</option>
                                                    <option>Draft</option>
                                                </select>
                                            </div>
                                            <div class="tf-select">
                                                <select class="">
                                                    <option selected="">Sort by (Defaut)</option>
                                                    <option>ID</option>
                                                    <option>Name</option>
                                                    <option>Price</option>
                                                    <option>Payment</option>
                                                </select>
                                            </div>
                                            <a class="tf-button px-40" href="{{ route('admin.page', ['page' => 'add-category']) }}"><i class="icon-plus"></i>Add new</a>
                                        </div>
                                    </div>
                                    <div class="wg-table table-all-category">
                                        <ul class="table-title flex gap20 mb-14">
                                            <li>
                                                <div class="body-title">Category</div>
                                            </li>    
                                            <li>
                                                <div class="body-title">Quantity</div>
                                            </li>
                                            <li>
                                                <div class="body-title">Sale</div>
                                            </li>
                                            <li>
                                                <div class="body-title">Start date</div>
                                            </li>
                                            <li>
                                                <div class="body-title">Action</div>
                                            </li>
                                        </ul>
                                        <ul class="flex flex-column">
                                            <li class="wg-product item-row gap20">
                                                <div class="name">
                                                    <div class="image">
                                                        <img src="images/products/product-1.jpg" alt="image">
                                                    </div>
                                                    <div class="title line-clamp-2 mb-0">
                                                        <a href="{{ route('admin.page', ['page' => 'product-details']) }}" class="body-text">Shirt</a>
                                                    </div>
                                                </div>
                                                <div class="body-text text-main-dark mt-4">1,638</div>
                                                <div class="body-text text-main-dark mt-4">20</div>
                                                <div class="body-text text-main-dark mt-4">20 Nov 2023</div>
                                                <div class="list-icon-function">
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item eye">
                                                        <i class="icon-eye text-main"></i>
                                                    </a>
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </a>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name">
                                                    <div class="image">
                                                        <img src="images/products/product-2.jpg" alt="image">
                                                    </div>
                                                    <div class="title line-clamp-2 mb-0">
                                                        <a href="{{ route('admin.page', ['page' => 'product-details']) }}" class="body-text">T-shirt</a>
                                                    </div>
                                                </div>
                                                <div class="body-text text-main-dark mt-4">1,638</div>
                                                <div class="body-text text-main-dark mt-4">20</div>
                                                <div class="body-text text-main-dark mt-4">20 Nov 2023</div>
                                                <div class="list-icon-function">
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item eye">
                                                        <i class="icon-eye text-main"></i>
                                                    </a>
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </a>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name">
                                                    <div class="image">
                                                        <img src="images/products/product-3.jpg" alt="image">
                                                    </div>
                                                    <div class="title line-clamp-2 mb-0">
                                                        <a href="{{ route('admin.page', ['page' => 'product-details']) }}" class="body-text">Oversized shirt</a>
                                                    </div>
                                                </div>
                                                <div class="body-text text-main-dark mt-4">1,638</div>
                                                <div class="body-text text-main-dark mt-4">20</div>
                                                <div class="body-text text-main-dark mt-4">20 Nov 2023</div>
                                                <div class="list-icon-function">
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item eye">
                                                        <i class="icon-eye text-main"></i>
                                                    </a>
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </a>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name">
                                                    <div class="image">
                                                        <img src="images/products/product-4.jpg" alt="image">
                                                    </div>
                                                    <div class="title line-clamp-2 mb-0">
                                                        <a href="{{ route('admin.page', ['page' => 'product-details']) }}" class="body-text">Wool oversized T-shirt</a>
                                                    </div>
                                                </div>
                                                <div class="body-text text-main-dark mt-4">1,638</div>
                                                <div class="body-text text-main-dark mt-4">20</div>
                                                <div class="body-text text-main-dark mt-4">20 Nov 2023</div>
                                                <div class="list-icon-function">
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item eye">
                                                        <i class="icon-eye text-main"></i>
                                                    </a>
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </a>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name">
                                                    <div class="image">
                                                        <img src="images/products/product-5.jpg" alt="image">
                                                    </div>
                                                    <div class="title line-clamp-2 mb-0">
                                                        <a href="{{ route('admin.page', ['page' => 'product-details']) }}" class="body-text">Knitted T-shirt</a>
                                                    </div>
                                                </div>
                                                <div class="body-text text-main-dark mt-4">1,638</div>
                                                <div class="body-text text-main-dark mt-4">20</div>
                                                <div class="body-text text-main-dark mt-4">20 Nov 2023</div>
                                                <div class="list-icon-function">
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item eye">
                                                        <i class="icon-eye text-main"></i>
                                                    </a>
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </a>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name">
                                                    <div class="image">
                                                        <img src="images/products/product-6.jpg" alt="image">
                                                    </div>
                                                    <div class="title line-clamp-2 mb-0">
                                                        <a href="{{ route('admin.page', ['page' => 'product-details']) }}" class="body-text">Corduroy </a>
                                                    </div>
                                                </div>
                                                <div class="body-text text-main-dark mt-4">1,638</div>
                                                <div class="body-text text-main-dark mt-4">20</div>
                                                <div class="body-text text-main-dark mt-4">20 Nov 2023</div>
                                                <div class="list-icon-function">
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item eye">
                                                        <i class="icon-eye text-main"></i>
                                                    </a>
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </a>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name">
                                                    <div class="image">
                                                        <img src="images/products/product-7.jpg" alt="image">
                                                    </div>
                                                    <div class="title line-clamp-2 mb-0">
                                                        <a href="{{ route('admin.page', ['page' => 'product-details']) }}" class="body-text">Neptune Long-sleeve</a>
                                                    </div>
                                                </div>
                                                <div class="body-text text-main-dark mt-4">1,638</div>
                                                <div class="body-text text-main-dark mt-4">20</div>
                                                <div class="body-text text-main-dark mt-4">20 Nov 2023</div>
                                                <div class="list-icon-function">
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item eye">
                                                        <i class="icon-eye text-main"></i>
                                                    </a>
                                                    <a href="{{ route('admin.page', ['page' => 'add-category']) }}" class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </a>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="divider"></div>
                                    <div class="flex items-center justify-between flex-wrap gap10">
                                        <div class="text-tiny text-surface-2">Showing 10 entries</div>
                                        <ul class="wg-pagination">
                                            <li>
                                                <a href="#"><i class="icon-chevron-left"></i></a>
                                            </li>
                                            <li>
                                                <a href="#">1</a>
                                            </li>
                                            <li class="active">
                                                <a href="#">2</a>
                                            </li>
                                            <li>
                                                <a href="#">3</a>
                                            </li>
                                            <li>
                                                <a href="#"><i class="icon-chevron-right"></i></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- /product-list -->
                            </div>
                            <!-- /main-content-wrap -->
                        </div>
                        <!-- /main-content-wrap -->
                        
@endsection
