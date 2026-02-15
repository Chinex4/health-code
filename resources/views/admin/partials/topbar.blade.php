<div class="header-dashboard">
    <div class="wrap">
        <div class="header-left">
            <a href="{{ route('admin.index') }}">
                <img id="logo_header_mobile" alt="{{ $siteSettings->site_name }} Logo" src="{{ $siteSettings->logo_url }}" style="max-height: 34px;">
            </a>
            <div class="button-show-hide">
                <i class="icon-chevron-left"></i>
            </div>
            <form class="form-search flex-grow">
                <fieldset class="name">
                    <input type="text" placeholder="Search" class="show-search" name="search" value="">
                </fieldset>
                <div class="button-submit">
                    <button type="submit"><i class="icon-search"></i></button>
                </div>
            </form>
        </div>

        <div class="header-grid">
            <div class="header-item">
                <span class="body-text">Welcome, {{ auth()->user()->name }}</span>
            </div>
            <div class="header-item">
                <a href="{{ route('frontend.home') }}" class="tf-button style-2">View Store</a>
            </div>
        </div>
    </div>
</div>
