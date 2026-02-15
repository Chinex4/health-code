@extends('admin.layouts.panel')

@section('title', 'Health Code Admin')

@section('panel_content')
<div class="main-content-inner">
    <div class="main-content-wrap">
        <div class="flex items-center flex-wrap justify-between gap20 mb-30">
            <h3>Setting</h3>
            <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                <li><a href="{{ route('admin.index') }}"><div class="text-tiny">Dashboard</div></a></li>
                <li><i class="icon-chevron-right"></i></li>
                <li><div class="text-tiny">Setting</div></li>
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

        <form class="form-setting form-style-2" method="POST" action="{{ route('admin.setting.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="wg-box">
                <div class="left">
                    <div class="h5 mb-4">Site Identity</div>
                    <div class="body-text">Global site branding and visual style.</div>
                </div>
                <div class="right flex-grow">
                    <div class="cols gap24">
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">Site Name</div>
                            <input class="flex-grow" type="text" name="site_name" value="{{ old('site_name', $settings->site_name) }}" required>
                            @error('site_name')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">Tagline</div>
                            <input class="flex-grow" type="text" name="site_tagline" value="{{ old('site_tagline', $settings->site_tagline) }}">
                            @error('site_tagline')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                    </div>
                    <div class="cols gap24">
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">Primary Color</div>
                            <div class="flex items-center gap14">
                                <input id="primary_color_picker" type="color" value="{{ old('primary_color', $settings->primary_color) }}" style="width:56px;height:44px;padding:4px;border:1px solid #d9dce3;border-radius:8px;">
                                <input id="primary_color_input" class="flex-grow" type="text" name="primary_color" value="{{ old('primary_color', $settings->primary_color) }}" placeholder="#C66A1F">
                            </div>
                            @error('primary_color')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">Site Logo</div>
                            <input class="flex-grow" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp">
                            @error('logo')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                            <div class="mt-12">
                                <img src="{{ $settings->logo_url }}" alt="Current logo" style="max-height:56px;">
                            </div>
                        </fieldset>
                    </div>
                </div>
            </div>

            <div class="wg-box">
                <div class="left">
                    <div class="h5 mb-4">Contact & Business</div>
                    <div class="body-text">Public contact details and business address.</div>
                </div>
                <div class="right flex-grow">
                    <div class="cols gap24">
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">Contact Email</div>
                            <input class="flex-grow" type="email" name="contact_email" value="{{ old('contact_email', $settings->contact_email) }}">
                            @error('contact_email')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">Phone Number</div>
                            <input class="flex-grow" type="text" name="contact_phone" value="{{ old('contact_phone', $settings->contact_phone) }}">
                            @error('contact_phone')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                    </div>
                    <div class="cols gap24">
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">WhatsApp Number</div>
                            <input class="flex-grow" type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}">
                            @error('whatsapp_number')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">Business Address</div>
                            <textarea class="flex-grow" name="business_address" rows="3">{{ old('business_address', $settings->business_address) }}</textarea>
                            @error('business_address')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                    </div>
                </div>
            </div>

            <div class="wg-box">
                <div class="left">
                    <div class="h5 mb-4">Payment & Delivery</div>
                    <div class="body-text">Bank account and delivery settings.</div>
                </div>
                <div class="right flex-grow">
                    <div class="cols gap24">
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">Bank Name</div>
                            <input class="flex-grow" type="text" name="bank_name" value="{{ old('bank_name', $settings->bank_name) }}">
                            @error('bank_name')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">Bank Account Name</div>
                            <input class="flex-grow" type="text" name="bank_account_name" value="{{ old('bank_account_name', $settings->bank_account_name) }}">
                            @error('bank_account_name')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                    </div>
                    <div class="cols gap24">
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">Bank Account Number</div>
                            <input class="flex-grow" type="text" name="bank_account_number" value="{{ old('bank_account_number', $settings->bank_account_number) }}">
                            @error('bank_account_number')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">Delivery Fee</div>
                            <input class="flex-grow" type="number" step="0.01" min="0" name="delivery_fee" value="{{ old('delivery_fee', $settings->delivery_fee) }}">
                            @error('delivery_fee')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                    </div>
                    <fieldset class="mb-24">
                        <div class="body-title mb-10">Delivery Details</div>
                        <textarea class="flex-grow" name="delivery_details" rows="3">{{ old('delivery_details', $settings->delivery_details) }}</textarea>
                        @error('delivery_details')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                    </fieldset>
                </div>
            </div>

            <div class="wg-box">
                <div class="left">
                    <div class="h5 mb-4">SMTP & Captcha</div>
                    <div class="body-text">Email delivery and captcha credentials.</div>
                </div>
                <div class="right flex-grow">
                    <div class="cols gap24">
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">SMTP Host</div>
                            <input class="flex-grow" type="text" name="smtp_host" value="{{ old('smtp_host', $settings->smtp_host) }}">
                            @error('smtp_host')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">SMTP Port</div>
                            <input class="flex-grow" type="number" name="smtp_port" value="{{ old('smtp_port', $settings->smtp_port) }}">
                            @error('smtp_port')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                    </div>
                    <div class="cols gap24">
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">SMTP Username</div>
                            <input class="flex-grow" type="text" name="smtp_username" value="{{ old('smtp_username', $settings->smtp_username) }}">
                            @error('smtp_username')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">SMTP Password</div>
                            <input class="flex-grow" type="password" name="smtp_password" placeholder="Leave blank to keep current password">
                            @error('smtp_password')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                    </div>
                    <div class="cols gap24">
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">SMTP Encryption</div>
                            <select class="flex-grow" name="smtp_encryption">
                                @php($smtpEncryption = old('smtp_encryption', $settings->smtp_encryption))
                                <option value="">Select encryption</option>
                                <option value="tls" @selected($smtpEncryption === 'tls')>TLS</option>
                                <option value="ssl" @selected($smtpEncryption === 'ssl')>SSL</option>
                                <option value="none" @selected($smtpEncryption === 'none')>None</option>
                            </select>
                            @error('smtp_encryption')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">SMTP From Name</div>
                            <input class="flex-grow" type="text" name="smtp_from_name" value="{{ old('smtp_from_name', $settings->smtp_from_name) }}">
                            @error('smtp_from_name')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                    </div>
                    <div class="cols gap24">
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">SMTP From Email</div>
                            <input class="flex-grow" type="email" name="smtp_from_email" value="{{ old('smtp_from_email', $settings->smtp_from_email) }}">
                            @error('smtp_from_email')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">Captcha Site Key</div>
                            <input class="flex-grow" type="text" name="captcha_site_key" value="{{ old('captcha_site_key', $settings->captcha_site_key) }}">
                            @error('captcha_site_key')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                    </div>
                    <fieldset class="mb-24">
                        <div class="body-title mb-10">Captcha Secret Key</div>
                        <input class="flex-grow" type="text" name="captcha_secret_key" value="{{ old('captcha_secret_key', $settings->captcha_secret_key) }}">
                        @error('captcha_secret_key')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                    </fieldset>
                </div>
            </div>

            <div class="wg-box">
                <div class="left">
                    <div class="h5 mb-4">Admin Login</div>
                    <div class="body-text">Update admin email and password.</div>
                </div>
                <div class="right flex-grow">
                    <div class="cols gap24">
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">Admin Email</div>
                            <input class="flex-grow" type="email" name="admin_email" value="{{ old('admin_email', $adminUser->email) }}" required>
                            @error('admin_email')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                        <fieldset class="mb-24">
                            <div class="body-title mb-10">New Password</div>
                            <input class="flex-grow" type="password" name="admin_password" placeholder="Leave blank to keep current password">
                            @error('admin_password')<p class="text-danger mt-8">{{ $message }}</p>@enderror
                        </fieldset>
                    </div>
                    <fieldset class="mb-24">
                        <div class="body-title mb-10">Confirm New Password</div>
                        <input class="flex-grow" type="password" name="admin_password_confirmation">
                    </fieldset>
                </div>
            </div>

            <div class="cols gap10">
                <button class="tf-button w380" type="submit">Save Settings</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const colorPicker = document.getElementById('primary_color_picker');
        const colorInput = document.getElementById('primary_color_input');

        if (!colorPicker || !colorInput) {
            return;
        }

        colorPicker.addEventListener('input', function () {
            colorInput.value = colorPicker.value;
        });

        colorInput.addEventListener('input', function () {
            if (/^#([0-9a-f]{3}|[0-9a-f]{6})$/i.test(colorInput.value)) {
                colorPicker.value = colorInput.value;
            }
        });
    })();
</script>
@endpush
