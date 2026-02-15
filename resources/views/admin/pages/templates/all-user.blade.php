@extends('admin.layouts.panel')

@section('title', 'Health Code Admin')

@section('panel_content')
<div class="main-content-inner">
                            <!-- main-content-wrap -->
                            <div class="main-content-wrap">
                                <div class="flex items-center flex-wrap justify-between gap20 mb-30">
                                    <h3>All User</h3>
                                    <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                                        <li>
                                            <a href="{{ route('admin.page', ['page' => 'index-2']) }}"><div class="text-tiny">Dashboard</div></a>
                                        </li>
                                        <li>
                                            <i class="icon-chevron-right"></i>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.page', ['page' => 'all-user']) }}"><div class="text-tiny">User</div></a>
                                        </li>
                                        <li>
                                            <i class="icon-chevron-right"></i>
                                        </li>
                                        <li>
                                            <div class="text-tiny">All User</div>
                                        </li>
                                    </ul>
                                </div>
                                <!-- all-user -->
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
                                            <a class="tf-button px-40" href="{{ route('admin.page', ['page' => 'add-new-user']) }}"><i class="icon-plus"></i>Add new</a>
                                        </div>
                                    </div>
                                    <div class="wg-table table-all-user">
                                        <ul class="table-title bg-dark-1 flex gap20 mb-14">
                                            <li>
                                                <div class="body-title">User</div>
                                            </li>    
                                            <li>
                                                <div class="body-title">Phone</div>
                                            </li>
                                            <li>
                                                <div class="body-title">Email</div>
                                            </li>
                                            <li>
                                                <div class="body-title">Action</div>
                                            </li>
                                        </ul>
                                        <ul class="flex flex-column">
                                            <li class="wg-product item-row gap20">
                                                <div class="name flex-grow">
                                                    <div class="image rounded-circle">
                                                        <img src="images/avatar/user-2.png" alt="image">
                                                    </div>
                                                    <div>
                                                        <div class="title">
                                                            <a href="#" class="body-text">Devon Lane</a>
                                                        </div>
                                                        <div class="text-tiny">Product name</div>
                                                    </div>
                                                </div>
                                                <div class="body-text">0123645896</div>
                                                <div class="body-text">user01@dataflow.com</div>
                                                <div class="list-icon-function">
                                                    <div class="item eye">
                                                        <i class="icon-eye"></i>
                                                    </div>
                                                    <div class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </div>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name flex-grow">
                                                    <div class="image rounded-circle">
                                                        <img src="images/avatar/user-3.png" alt="image">
                                                    </div>
                                                    <div>
                                                        <div class="title">
                                                            <a href="#" class="body-text">Neptune Longsleeve</a>
                                                        </div>
                                                        <div class="text-tiny">Product name</div>
                                                    </div>
                                                </div>
                                                <div class="body-text">0123645896</div>
                                                <div class="body-text">user01@dataflow.com</div>
                                                <div class="list-icon-function">
                                                    <div class="item eye">
                                                        <i class="icon-eye"></i>
                                                    </div>
                                                    <div class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </div>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name flex-grow">
                                                    <div class="image rounded-circle">
                                                        <img src="images/avatar/user-4.png" alt="image">
                                                    </div>
                                                    <div>
                                                        <div class="title">
                                                            <a href="#" class="body-text">Ribbed Tank Top</a>
                                                        </div>
                                                        <div class="text-tiny">Product name</div>
                                                    </div>
                                                </div>
                                                <div class="body-text">0123645896</div>
                                                <div class="body-text">user01@dataflow.com</div>
                                                <div class="list-icon-function">
                                                    <div class="item eye">
                                                        <i class="icon-eye"></i>
                                                    </div>
                                                    <div class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </div>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name flex-grow">
                                                    <div class="image rounded-circle">
                                                        <img src="images/avatar/user-5.png" alt="image">
                                                    </div>
                                                    <div>
                                                        <div class="title">
                                                            <a href="#" class="body-text">Oversized Motif T-shirt</a>
                                                        </div>
                                                        <div class="text-tiny">Product name</div>
                                                    </div>
                                                </div>
                                                <div class="body-text">0123645896</div>
                                                <div class="body-text">user01@dataflow.com</div>
                                                <div class="list-icon-function">
                                                    <div class="item eye">
                                                        <i class="icon-eye"></i>
                                                    </div>
                                                    <div class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </div>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name flex-grow">
                                                    <div class="image rounded-circle">
                                                        <img src="images/products/product-5.jpg" alt="image">
                                                    </div>
                                                    <div>
                                                        <div class="title">
                                                            <a href="#" class="body-text">Jersey thong body</a>
                                                        </div>
                                                        <div class="text-tiny">Product name</div>
                                                    </div>
                                                </div>
                                                <div class="body-text">0123645896</div>
                                                <div class="body-text">user01@dataflow.com</div>
                                                <div class="list-icon-function">
                                                    <div class="item eye">
                                                        <i class="icon-eye"></i>
                                                    </div>
                                                    <div class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </div>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name flex-grow">
                                                    <div class="image rounded-circle">
                                                        <img src="images/avatar/user-2.png" alt="image">
                                                    </div>
                                                    <div>
                                                        <div class="title">
                                                            <a href="#" class="body-text">Devon Lane</a>
                                                        </div>
                                                        <div class="text-tiny">Product name</div>
                                                    </div>
                                                </div>
                                                <div class="body-text">0123645896</div>
                                                <div class="body-text">user01@dataflow.com</div>
                                                <div class="list-icon-function">
                                                    <div class="item eye">
                                                        <i class="icon-eye"></i>
                                                    </div>
                                                    <div class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </div>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name flex-grow">
                                                    <div class="image rounded-circle">
                                                        <img src="images/avatar/user-3.png" alt="image">
                                                    </div>
                                                    <div>
                                                        <div class="title">
                                                            <a href="#" class="body-text">Neptune Longsleeve</a>
                                                        </div>
                                                        <div class="text-tiny">Product name</div>
                                                    </div>
                                                </div>
                                                <div class="body-text">0123645896</div>
                                                <div class="body-text">user01@dataflow.com</div>
                                                <div class="list-icon-function">
                                                    <div class="item eye">
                                                        <i class="icon-eye"></i>
                                                    </div>
                                                    <div class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </div>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name flex-grow">
                                                    <div class="image rounded-circle">
                                                        <img src="images/avatar/user-4.png" alt="image">
                                                    </div>
                                                    <div>
                                                        <div class="title">
                                                            <a href="#" class="body-text">Ribbed Tank Top</a>
                                                        </div>
                                                        <div class="text-tiny">Product name</div>
                                                    </div>
                                                </div>
                                                <div class="body-text">0123645896</div>
                                                <div class="body-text">user01@dataflow.com</div>
                                                <div class="list-icon-function">
                                                    <div class="item eye">
                                                        <i class="icon-eye"></i>
                                                    </div>
                                                    <div class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </div>
                                                    <div class="item trash">
                                                        <i class="icon-trash-2"></i>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="wg-product item-row gap20">
                                                <div class="name flex-grow">
                                                    <div class="image rounded-circle">
                                                        <img src="images/avatar/user-5.png" alt="image">
                                                    </div>
                                                    <div>
                                                        <div class="title">
                                                            <a href="#" class="body-text">Oversized Motif T-shirt</a>
                                                        </div>
                                                        <div class="text-tiny">Product name</div>
                                                    </div>
                                                </div>
                                                <div class="body-text">0123645896</div>
                                                <div class="body-text">user01@dataflow.com</div>
                                                <div class="list-icon-function">
                                                    <div class="item eye">
                                                        <i class="icon-eye"></i>
                                                    </div>
                                                    <div class="item edit">
                                                        <i class="icon-edit-3"></i>
                                                    </div>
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
                                <!-- /all-user -->
                            </div>
                            <!-- /main-content-wrap -->
                        </div>
                        <!-- /main-content-wrap -->
                        
@endsection
