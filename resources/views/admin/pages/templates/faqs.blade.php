@extends('admin.layouts.panel')

@section('title', 'Health Code Admin')

@section('panel_content')
<div class="main-content-inner">
                            <!-- main-content-wrap -->
                            <div class="main-content-wrap">
                                <div class="flex items-center flex-wrap justify-between gap20 mb-30">
                                    <h3>FAQs</h3>
                                    <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                                        <li>
                                            <a href="{{ route('admin.page', ['page' => 'index-2']) }}"><div class="text-tiny">Dashboard</div></a>
                                        </li>
                                        <li>
                                            <i class="icon-chevron-right"></i>
                                        </li>
                                        <li>
                                            <div class="text-tiny">FAQs</div>
                                        </li>
                                    </ul>
                                </div>
                                <!-- FAQs -->
                                <div class="wg-box mb-30">
                                    <div class="flex items-center justify-between">
                                        <div class="h5">Shopping Information</div>
                                    </div>
                                    <div class="faq-wrap" id="accordion1">
                                        <div class="widget-accordion">
                                            <div class="accordion-title" data-bs-toggle="collapse"
                                                data-bs-target="#collapse1" aria-expanded="true"
                                                aria-controls="collapse1" role="button">
                                                <span>How long will it take for my order to ship?</span>
                                                <span class="icon icon-chevron-down"></span>
                                            </div>
                                            <div id="collapse1" class="accordion-collapse collapse show"
                                                role="region" aria-label="headingOne" data-bs-parent="#accordion1">
                                                <div class="accordion-body widget-desc">
                                                    <p class="body-text">
                                                        Orders are typically processed and shipped within 1–3 business days.
                                                        You'll receive a confirmation email once your order is on the way
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="widget-accordion">
                                            <div class="accordion-title collapsed" data-bs-toggle="collapse"
                                                data-bs-target="#collapse2" aria-expanded="false"
                                                aria-controls="collapse2" role="button">
                                                <span>Do you offer free shipping?</span>
                                                <span class="icon icon-chevron-down"></span>
                                            </div>
                                            <div id="collapse2" class="accordion-collapse collapse"
                                                role="region" aria-label="headingTwo" data-bs-parent="#accordion1">
                                                <div class="accordion-body widget-material">
                                                    <p class="body-text">
                                                        Yes, we offer free standard shipping on orders over $50. Shipping
                                                        rates will be calculated at checkout for smaller orders.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="widget-accordion">
                                            <div class="accordion-title collapsed" data-bs-toggle="collapse"
                                                data-bs-target="#collapse3" aria-expanded="false"
                                                aria-controls="collapse3" role="button">
                                                <span>Can I change my shipping address after placing an order?</span>
                                                <span class="icon icon-chevron-down"></span>
                                            </div>
                                            <div id="collapse3" class="accordion-collapse collapse"
                                                role="region" aria-label="headingThree" data-bs-parent="#accordion1">
                                                <div class="accordion-body">
                                                    <p class="body-text">
                                                        If your order hasn’t been shipped yet, we may be able to update your
                                                        shipping address. Please contact our support team as soon as
                                                        possible for assistance.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="widget-accordion">
                                            <div class="accordion-title collapsed" data-bs-toggle="collapse"
                                                data-bs-target="#collapse4" aria-expanded="false"
                                                aria-controls="collapse4" role="button">
                                                <span>What if my package is delayed or lost?</span>
                                                <span class="icon icon-chevron-down"></span>
                                            </div>
                                            <div id="collapse4" class="accordion-collapse collapse"
                                                role="region" aria-label="headingFour" data-bs-parent="#accordion1">
                                                <div class="accordion-body">
                                                    <p class="body-text">
                                                        If your package is delayed or lost, please reach out to our customer
                                                        support. We’ll work with the carrier to locate your order or arrange
                                                        a replacement if necessary.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
    
                                    </div>
                                </div>
                                <div class="wg-box mb-30">
                                    <div class="flex items-center justify-between">
                                        <div class="h5">Payment Information</div>
                                    </div>
                                    <div class="faq-wrap" id="accordion2">
                                        <div class="widget-accordion">
                                            <div class="accordion-title" data-bs-toggle="collapse"
                                                data-bs-target="#collapse5" aria-expanded="true"
                                                aria-controls="collapse5" role="button">
                                                <span>What payment methods do you accept?</span>
                                                <span class="icon icon-chevron-down"></span>
                                            </div>
                                            <div id="collapse5" class="accordion-collapse collapse show"
                                                role="region" aria-label="headingOne" data-bs-parent="#accordion2">
                                                <div class="accordion-body widget-desc">
                                                    <p class="body-text">
                                                        We accept all major credit cards, PayPal, Apple Pay, and Google Pay. All transactions are secure and encrypted for your protection
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="widget-accordion">
                                            <div class="accordion-title collapsed" data-bs-toggle="collapse"
                                                data-bs-target="#collapse6" aria-expanded="false"
                                                aria-controls="collapse6" role="button">
                                                <span>Is my payment information secure?</span>
                                                <span class="icon icon-chevron-down"></span>
                                            </div>
                                            <div id="collapse6" class="accordion-collapse collapse"
                                                role="region" aria-label="headingTwo" data-bs-parent="#accordion2">
                                                <div class="accordion-body widget-material">
                                                    <p class="body-text">
                                                        We accept all major credit cards, PayPal, Apple Pay, and Google Pay. All transactions are secure and encrypted for your protection
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="widget-accordion">
                                            <div class="accordion-title collapsed" data-bs-toggle="collapse"
                                                data-bs-target="#collapse7" aria-expanded="false"
                                                aria-controls="collapse7" role="button">
                                                <span>Can I use multiple payment methods for my order?</span>
                                                <span class="icon icon-chevron-down"></span>
                                            </div>
                                            <div id="collapse7" class="accordion-collapse collapse"
                                                role="region" aria-label="headingThree" data-bs-parent="#accordion2">
                                                <div class="accordion-body">
                                                    <p class="body-text">
                                                        We accept all major credit cards, PayPal, Apple Pay, and Google Pay. All transactions are secure and encrypted for your protection
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="widget-accordion">
                                            <div class="accordion-title collapsed" data-bs-toggle="collapse"
                                                data-bs-target="#collapse8" aria-expanded="false"
                                                aria-controls="collapse8" role="button">
                                                <span>When will I be charged for my order?</span>
                                                <span class="icon icon-chevron-down"></span>
                                            </div>
                                            <div id="collapse8" class="accordion-collapse collapse"
                                                role="region" aria-label="headingFour" data-bs-parent="#accordion2">
                                                <div class="accordion-body">
                                                    <p class="body-text">
                                                        We accept all major credit cards, PayPal, Apple Pay, and Google Pay. All transactions are secure and encrypted for your protection
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
    
                                    </div>
                                </div>
                                <div class="wg-box">
                                    <div class="flex items-center justify-between">
                                        <div class="h5">Return & Exchange</div>
                                    </div>
                                    <div class="faq-wrap" id="accordion3">
                                        <div class="widget-accordion">
                                            <div class="accordion-title" data-bs-toggle="collapse"
                                                data-bs-target="#collapse9" aria-expanded="true"
                                                aria-controls="collapse9" role="button">
                                                <span>What is your return policy?</span>
                                                <span class="icon icon-chevron-down"></span>
                                            </div>
                                            <div id="collapse9" class="accordion-collapse collapse show"
                                                role="region" aria-label="headingOne" data-bs-parent="#accordion3">
                                                <div class="accordion-body widget-desc">
                                                    <p class="body-text">
                                                        Your payment is processed immediately after you complete your purchase. If there are any issues with the transaction, you’ll be notified right away.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="widget-accordion">
                                            <div class="accordion-title collapsed" data-bs-toggle="collapse"
                                                data-bs-target="#collapse10" aria-expanded="false"
                                                aria-controls="collapse10" role="button">
                                                <span>How do I return an item?</span>
                                                <span class="icon icon-chevron-down"></span>
                                            </div>
                                            <div id="collapse10" class="accordion-collapse collapse"
                                                role="region" aria-label="headingTwo" data-bs-parent="#accordion3">
                                                <div class="accordion-body widget-material">
                                                    <p class="body-text">
                                                        Your payment is processed immediately after you complete your purchase. If there are any issues with the transaction, you’ll be notified right away.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="widget-accordion">
                                            <div class="accordion-title collapsed" data-bs-toggle="collapse"
                                                data-bs-target="#collapse11" aria-expanded="false"
                                                aria-controls="collapse11" role="button">
                                                <span>Are there any items that cannot be returned?</span>
                                                <span class="icon icon-chevron-down"></span>
                                            </div>
                                            <div id="collapse11" class="accordion-collapse collapse"
                                                role="region" aria-label="headingThree" data-bs-parent="#accordion3">
                                                <div class="accordion-body">
                                                    <p class="body-text">
                                                        Your payment is processed immediately after you complete your purchase. If there are any issues with the transaction, you’ll be notified right away.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="widget-accordion">
                                            <div class="accordion-title collapsed" data-bs-toggle="collapse"
                                                data-bs-target="#collapse12" aria-expanded="false"
                                                aria-controls="collapse12" role="button">
                                                <span>When will I receive my refund?</span>
                                                <span class="icon icon-chevron-down"></span>
                                            </div>
                                            <div id="collapse12" class="accordion-collapse collapse"
                                                role="region" aria-label="headingFour" data-bs-parent="#accordion3">
                                                <div class="accordion-body">
                                                    <p class="body-text">
                                                        Your payment is processed immediately after you complete your purchase. If there are any issues with the transaction, you’ll be notified right away.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
    
                                    </div>
                                </div>
                                <!-- /FAQs -->
                            </div>
                            <!-- /main-content-wrap -->
                        </div>
                        <!-- /main-content-wrap -->
                        
@endsection
