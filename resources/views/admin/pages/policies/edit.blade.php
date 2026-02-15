@extends('admin.layouts.panel')

@section('title', 'Health Code Admin')

@section('panel_content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-30">
            <h3>{{ $policyPage->title }}</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index') }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">{{ $policyPage->title }}</div></li>
            </ul>
        </div>

        @if (session('status'))
            <div class="alert alert-success mb-24">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-24">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="form-setting form-style-2" method="POST" action="{{ route($updateRoute) }}">
            @csrf
            @method('PUT')

            <div class="wg-box">
                <div class="left">
                    <div class="h5 mb-4">Content Setup</div>
                    <div class="body-text">Edit this content and it will show on the frontend page.</div>
                </div>
                <div class="right flex-grow">
                    <fieldset class="mb-24">
                        <div class="body-title mb-10">Page Title</div>
                        <input class="flex-grow" type="text" name="title" value="{{ old('title', $policyPage->title) }}" required>
                        @error('title')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                    </fieldset>

                    <fieldset class="mb-24">
                        <div class="body-title mb-10">Page Content</div>
                        <textarea class="flex-grow" name="content" rows="18" placeholder="Write your content here...">{{ old('content', $policyPage->content) }}</textarea>
                        @error('content')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                    </fieldset>

                    <p class="body-text">
                        Last updated:
                        <strong>{{ optional($policyPage->updated_at)->format('M d, Y h:i A') ?? 'Never' }}</strong>
                    </p>
                </div>
            </div>

            <div class="cols gap10">
                <button class="tf-button w380" type="submit">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection
