@extends('admin.layouts.panel')

@section('title', 'Health Code Admin')

@section('panel_content')
<div class="main-content-inner">
                            <!-- main-content-wrap -->
                            <div class="main-content-wrap">
                                <div class="flex items-center flex-wrap justify-between gap20 mb-30">
                                    <h3>Edit Product</h3>
                                    <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                                        <li>
                                            <a href="{{ route('admin.page', ['page' => 'index-2']) }}"><div class="text-tiny">Dashboard</div></a>
                                        </li>
                                        <li>
                                            <i class="icon-chevron-right"></i>
                                        </li>
                                        <li>
                                            <a href="{{ route('admin.page', ['page' => 'product-list']) }}"><div class="text-tiny">Product</div></a>
                                        </li>
                                        <li>
                                            <i class="icon-chevron-right"></i>
                                        </li>
                                        <li>
                                            <div class="text-tiny">Edit Product</div>
                                        </li>
                                    </ul>
                                </div>
                                <!-- form-add-product -->
                                <form class="form-add-product" >
                                    <div class="wg-box mb-30">
                                        <fieldset>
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
                                                <div class="flex gap20 flex-wrap">
                                                    <div class="item">
                                                        <img src="images/upload/img-1.jpg" alt="image">
                                                    </div>
                                                    <div class="item">
                                                        <img src="images/upload/img-2.jpg" alt="image">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="body-text">You need to add at least 4 images. Pay attention to the quality of the pictures you add, comply with the background color standards. Pictures must be in certain dimensions. Notice that the product shows all the details</div>
                                        </fieldset>
                                    </div>
                                    <div class="wg-box mb-30">
                                        <fieldset class="name">
                                            <div class="body-title mb-10">Product title <span class="tf-color-1">*</span></div>
                                            <input class="mb-10" type="text" placeholder="Enter title" name="text" tabindex="0" value="Wool oversized T-shirt" required="">
                                            <div class="text-tiny text-surface-2">Do not exceed 20 characters when entering the product name.</div>
                                        </fieldset>
                                        <fieldset class="category">
                                            <div class="body-title mb-10">Category <span class="tf-color-1">*</span></div>
                                            <div class="multi-select" data-default='["Women" , "Dress" , "Clothing"]'>
                                                <div class="selected-tags"></div>
                                                <div class="toggle-dropdown">
                                                    <i class="icon icon-chevron-down"></i>
                                                </div>
                                                <div class="list-dropdown">
                                                  <div>Women</div>
                                                  <div>Dress</div>
                                                  <div>Sports</div>
                                                  <div>Clothing</div>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <div class="cols-lg gap22">
                                            <fieldset class="price">
                                                <div class="body-title mb-10">Price <span class="tf-color-1">*</span></div>
                                                <div class="input-has-pre">
                                                    <svg class="icon" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M8.62587 3.1499H9.31187V15.0499H8.62587V3.1499ZM6.73587 11.5079C6.79187 11.7599 6.90853 12.0119 7.08587 12.2639C7.27253 12.5066 7.52453 12.7119 7.84187 12.8799C8.16853 13.0386 8.58387 13.1179 9.08787 13.1179C9.80653 13.1179 10.3385 12.9499 10.6839 12.6139C11.0292 12.2779 11.2019 11.8812 11.2019 11.4239C11.2019 11.0599 11.1039 10.7612 10.9079 10.5279C10.7119 10.2946 10.4459 10.1032 10.1099 9.9539C9.77387 9.79524 9.39587 9.65524 8.97587 9.5339C8.60253 9.43124 8.2292 9.31924 7.85587 9.1979C7.49187 9.06724 7.16053 8.90857 6.86187 8.7219C6.5632 8.5259 6.3252 8.2739 6.14787 7.9659C5.97053 7.6579 5.88187 7.27524 5.88187 6.8179C5.88187 6.26724 6.01253 5.79124 6.27387 5.3899C6.5352 4.97924 6.90387 4.6619 7.37987 4.4379C7.85587 4.2139 8.4112 4.1019 9.04587 4.1019C9.59653 4.1019 10.0772 4.18124 10.4879 4.3399C10.8985 4.49857 11.2392 4.72257 11.5099 5.0119C11.7899 5.2919 11.9952 5.61857 12.1259 5.9919L11.1319 6.3699C11.0665 6.15524 10.9405 5.9499 10.7539 5.7539C10.5672 5.54857 10.3245 5.38057 10.0259 5.2499C9.7272 5.11924 9.38653 5.0539 9.00387 5.0539C8.63053 5.0539 8.28987 5.11924 7.98187 5.2499C7.6832 5.38057 7.4452 5.56724 7.26787 5.8099C7.09053 6.05257 7.00187 6.34657 7.00187 6.6919C7.00187 7.06524 7.10453 7.3639 7.30987 7.5879C7.52453 7.80257 7.80453 7.9799 8.14987 8.1199C8.50453 8.25057 8.89187 8.37657 9.31187 8.4979C9.69453 8.61924 10.0632 8.7499 10.4179 8.8899C10.7819 9.0299 11.1039 9.20257 11.3839 9.4079C11.6732 9.61324 11.9019 9.8699 12.0699 10.1779C12.2379 10.4859 12.3219 10.8639 12.3219 11.3119C12.3219 11.8066 12.2052 12.2686 11.9719 12.6979C11.7385 13.1179 11.3839 13.4586 10.9079 13.7199C10.4412 13.9719 9.8392 14.0979 9.10187 14.0979C8.48587 14.0979 7.94453 14.0046 7.47787 13.8179C7.0112 13.6219 6.62853 13.3606 6.32987 13.0339C6.0312 12.7072 5.82587 12.3339 5.71387 11.9139L6.73587 11.5079Z" fill="#303030" fill-opacity="0.5"/>
                                                    </svg>
                                                    <input class="" type="number" placeholder="Price" name="text" tabindex="0" value="98.99" required="">
                                                </div>
                                            </fieldset>
                                            <fieldset class="sale-price">
                                                <div class="body-title mb-10">Sale Price </div>
                                                <div class="input-has-pre">
                                                    <svg class="icon" width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M8.62587 3.1499H9.31187V15.0499H8.62587V3.1499ZM6.73587 11.5079C6.79187 11.7599 6.90853 12.0119 7.08587 12.2639C7.27253 12.5066 7.52453 12.7119 7.84187 12.8799C8.16853 13.0386 8.58387 13.1179 9.08787 13.1179C9.80653 13.1179 10.3385 12.9499 10.6839 12.6139C11.0292 12.2779 11.2019 11.8812 11.2019 11.4239C11.2019 11.0599 11.1039 10.7612 10.9079 10.5279C10.7119 10.2946 10.4459 10.1032 10.1099 9.9539C9.77387 9.79524 9.39587 9.65524 8.97587 9.5339C8.60253 9.43124 8.2292 9.31924 7.85587 9.1979C7.49187 9.06724 7.16053 8.90857 6.86187 8.7219C6.5632 8.5259 6.3252 8.2739 6.14787 7.9659C5.97053 7.6579 5.88187 7.27524 5.88187 6.8179C5.88187 6.26724 6.01253 5.79124 6.27387 5.3899C6.5352 4.97924 6.90387 4.6619 7.37987 4.4379C7.85587 4.2139 8.4112 4.1019 9.04587 4.1019C9.59653 4.1019 10.0772 4.18124 10.4879 4.3399C10.8985 4.49857 11.2392 4.72257 11.5099 5.0119C11.7899 5.2919 11.9952 5.61857 12.1259 5.9919L11.1319 6.3699C11.0665 6.15524 10.9405 5.9499 10.7539 5.7539C10.5672 5.54857 10.3245 5.38057 10.0259 5.2499C9.7272 5.11924 9.38653 5.0539 9.00387 5.0539C8.63053 5.0539 8.28987 5.11924 7.98187 5.2499C7.6832 5.38057 7.4452 5.56724 7.26787 5.8099C7.09053 6.05257 7.00187 6.34657 7.00187 6.6919C7.00187 7.06524 7.10453 7.3639 7.30987 7.5879C7.52453 7.80257 7.80453 7.9799 8.14987 8.1199C8.50453 8.25057 8.89187 8.37657 9.31187 8.4979C9.69453 8.61924 10.0632 8.7499 10.4179 8.8899C10.7819 9.0299 11.1039 9.20257 11.3839 9.4079C11.6732 9.61324 11.9019 9.8699 12.0699 10.1779C12.2379 10.4859 12.3219 10.8639 12.3219 11.3119C12.3219 11.8066 12.2052 12.2686 11.9719 12.6979C11.7385 13.1179 11.3839 13.4586 10.9079 13.7199C10.4412 13.9719 9.8392 14.0979 9.10187 14.0979C8.48587 14.0979 7.94453 14.0046 7.47787 13.8179C7.0112 13.6219 6.62853 13.3606 6.32987 13.0339C6.0312 12.7072 5.82587 12.3339 5.71387 11.9139L6.73587 11.5079Z" fill="#303030" fill-opacity="0.5"/>
                                                    </svg>
                                                    <input class="" type="number" placeholder="Sale Price " name="text" tabindex="0" value="79.99">
                                                </div>
                                            </fieldset>
                                            <fieldset class="schedule">
                                                <div class="body-title mb-10">Schedule</div>
                                                <input type="date" name="date" value="2026-01-01">
                                            </fieldset>
                                        </div>
                                        <div class="cols-lg gap22">
                                            <fieldset class="choose-brand">
                                                <div class="body-title mb-10">Brand <span class="tf-color-1">*</span></div>
                                                <input class="" type="text" placeholder="Choose brand" name="text" tabindex="0" value="Nike" required="">
                                            </fieldset>
                                            <fieldset class="variant-picker-item">
                                                <div class="variant-picker-label body-title">
                                                    Color: <span class="body-title-2 fw-4 variant-picker-label-value">Orange</span>
                                                </div>
                                                <div class="variant-picker-values">
                                                    <input id="values-orange" type="radio" name="color" checked="">
                                                    <label class="radius-60" for="values-orange" data-value="Orange">
                                                        <span class="btn-checkbox bg-color-orange"></span>
                                                    </label>
                                                    <input id="values-blue" type="radio" name="color">
                                                    <label class="radius-60" for="values-blue" data-value="Blue">
                                                        <span class="btn-checkbox bg-color-blue"></span>
                                                    </label>
                                                    <input id="values-yellow" type="radio" name="color">
                                                    <label class="radius-60" for="values-yellow" data-value="Yellow">
                                                        <span class="btn-checkbox bg-color-yellow"></span>
                                                    </label>
                                                    <input id="values-black" type="radio" name="color">
                                                    <label class="radius-60" for="values-black" data-value="Black">
                                                        <span class="btn-checkbox bg-color-black"></span>
                                                    </label>
                                                </div>
                                            </fieldset>
                                            <fieldset class="variant-picker-item">
                                                <div class="variant-picker-label body-title">
                                                    Size: <span class="body-title-2 variant-picker-label-value">M</span>
                                                </div>
                                                <div class="variant-picker-values">
                                                    <input type="radio" name="size" id="values-s">
                                                    <label class="style-text" for="values-s" data-value="S">
                                                        <span class="text">S</span>
                                                    </label>
                                                    <input type="radio" name="size" id="values-m" checked="">
                                                    <label class="style-text" for="values-m" data-value="M">
                                                        <span class="text">M</span>
                                                    </label>
                                                    <input type="radio" name="size" id="values-l">
                                                    <label class="style-text" for="values-l" data-value="L">
                                                        <span class="text">L</span>
                                                    </label>
                                                    <input type="radio" name="size" id="values-xl">
                                                    <label class="style-text" for="values-xl" data-value="XL">
                                                        <span class="text">XL</span>
                                                    </label>
                                                </div>
                                            </fieldset>
                                        </div>
                                        <div class="cols-lg gap22">
                                            <fieldset class="sku">
                                                <div class="body-title mb-10">SKU</div>
                                                <input class="" type="text" placeholder="Enter SKU" name="text" tabindex="0" value="53453412">
                                            </fieldset>
                                            <fieldset class="category">
                                                <div class="body-title mb-10">Stock <span class="tf-color-1">*</span></div>
                                                <input class="" type="text" placeholder="Enter Stock" name="text" tabindex="0" value="Instock" required="">
                                            </fieldset>
                                            <fieldset class="sku">
                                                <div class="body-title mb-10">Tags</div>
                                                <input class="" type="text" placeholder="Enter a tag" name="text" tabindex="0" value="Clothes">
                                            </fieldset>
                                        </div>
                                        <fieldset class="description">
                                            <div class="body-title mb-10">Description <span class="tf-color-1">*</span></div>
                                            <textarea class="mb-10" name="description" placeholder="Short description about product" tabindex="0" required="">Nodding to retro styles, this Hyperbola T-shirt is defined by its off-the-shoulder design. It's spun from a green stretch cotton jersey and adorned with an embroidered AC logo on the front, a brand's signature. Thick knitted fabric. Short design. Straight design. Rounded neck. Sleeveless. Straps. Unclosed. Cable knit finish. Co-ord.</textarea>
                                            <div class="text-tiny">Do not exceed 1000 characters when entering the product description .</div>
                                        </fieldset>
                                    </div>
                                
                                    <div class="cols gap10">
                                        <button class="tf-button w380" type="submit">Save & Publish</button>
                                        <a href="#" class="tf-button style-3 w380">Cancel</a>
                                    </div>
                                </form>
                                <!-- /form-add-product -->
                            </div>
                            <!-- /main-content-wrap -->
                        </div>
                        <!-- /main-content-wrap -->
                        
@endsection
