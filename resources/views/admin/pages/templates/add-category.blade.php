@extends('admin.layouts.panel')

@section('title', 'Health Code Admin')

@section('panel_content')
<div class="main-content-inner">
                            <!-- main-content-wrap -->
                            <div class="main-content-wrap">
                                <div class="flex items-center flex-wrap justify-between gap20 mb-30">
                                    <h3>Add Category</h3>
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
                                            <div class="text-tiny">Add Category</div>
                                        </li>
                                    </ul>
                                </div>
                                <!-- form-add-category -->
                                <form class="form-add-category" >
                                    <div class="wg-box mb-30">
                                        <fieldset class="name mw-585">
                                            <div class="body-title mb-10">Category name <span class="tf-color-1">*</span></div>
                                            <input class="mb-10" type="text" placeholder="Category name" name="text" tabindex="0" value="" required="">
                                        </fieldset>
                                        <fieldset class="mw-585">
                                            <div class="body-title mb-10">Upload images</div>
                                            <div class="upload-image mb-16">
                                                <div class="up-load">
                                                    <label class="uploadfile" for="myFile">
                                                        <span class="icon">
                                                            <i class="icon-upload-cloud"></i>
                                                        </span>
                                                        <span class="text-tiny">Drop your images here or select <span class="text-secondary">click to browse</span></span>
                                                        <input type="file" id="myFile" name="filename">
                                                        <img src="images/index.html" id="myFile-input" alt="image">
                                                    </label>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                    <div class="cols gap10">
                                        <button class="tf-button w380" type="submit">Add Category</button>
                                        <a href="#" class="tf-button style-3 w380">Cancel</a>
                                    </div>
                                </form>
                                <!-- /form-add-category -->
                            </div>
                            <!-- /main-content-wrap -->
                        </div>
                        <!-- /main-content-wrap -->
                        
@endsection
