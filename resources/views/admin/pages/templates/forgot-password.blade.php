@extends('admin.layouts.app')

@section('title', 'Health Code Admin')

@section('content')


    <!-- #wrapper -->
    <div id="wrapper">
        <!-- #page -->
        <div id="page" class="">
            <div class="login-page">
                <div class="left">
                    <img src="images/images-section/sign-in.jpg" alt="image">
                </div>
                <div class="right">
                    <div class="login-box">
                        <form class="form-login flex flex-column gap22 w-full" action="https://tfdataflow.vercel.app/index.html">
                            <div>
                                <h3>Reset your password</h3>
                            </div>
                            <fieldset class="email">
                                <div class="body-title mb-10 text-white">Email address <span class="tf-color-1">*</span></div>
                                <input class="flex-grow" type="email" placeholder="Enter your email address" name="email" tabindex="0" value="" required="">
                            </fieldset>
                            <fieldset class="password">
                                <div class="body-title mb-10 text-white">Password <span class="tf-color-1">*</span></div>
                                <input class="password-input" type="password" placeholder="Enter your password" name="password" tabindex="0" value="" required="">
                                <span class="show-pass">
                                    <i class="icon-eye view"></i>
                                    <i class="icon-eye-off hide"></i>
                                </span>
                            </fieldset>
                            <fieldset class="password">
                                <div class="body-title mb-10 text-white">Confirm Password <span class="tf-color-1">*</span></div>
                                <input class="password-input" type="password" placeholder="Confirm password" name="password" tabindex="0" value="" required="">
                                <span class="show-pass">
                                    <i class="icon-eye view"></i>
                                    <i class="icon-eye-off hide"></i>
                                </span>
                            </fieldset>
                            <button type="submit" class="tf-button w-full">Submit</button>
                        </form>

                        <div class="bottom body-text text-center text-center text-white w-full">
                            Already have account? 
                            <a href="{{ route('admin.page', ['page' => 'login']) }}" class="body-text tf-color">Sign in here</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /#page -->
    </div>
    <!-- /#wrapper -->
    
    
@endsection
