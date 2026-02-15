<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $siteSettings = new SiteSetting([
            'site_name' => config('app.name'),
            'site_tagline' => 'Wellness Starts From Within ❤️',
            'primary_color' => '#c66a1f',
        ]);

        try {
            if (Schema::hasTable('site_settings')) {
                $siteSettings = SiteSetting::query()->find(1) ?? $siteSettings;
            }
        } catch (Throwable) {
            // Ignore boot-time DB issues and keep fallback values.
        }

        view()->share('siteSettings', $siteSettings);

        if (!empty($siteSettings->site_name)) {
            config(['app.name' => $siteSettings->site_name]);
        }

        if (!empty($siteSettings->smtp_host)) {
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => $siteSettings->smtp_host,
                'mail.mailers.smtp.port' => $siteSettings->smtp_port ?: config('mail.mailers.smtp.port'),
                'mail.mailers.smtp.username' => $siteSettings->smtp_username,
                'mail.mailers.smtp.password' => $siteSettings->smtp_password,
                'mail.mailers.smtp.encryption' => $siteSettings->smtp_encryption !== 'none'
                    ? $siteSettings->smtp_encryption
                    : null,
            ]);
        }

        if (!empty($siteSettings->smtp_from_email)) {
            config(['mail.from.address' => $siteSettings->smtp_from_email]);
        }

        if (!empty($siteSettings->smtp_from_name)) {
            config(['mail.from.name' => $siteSettings->smtp_from_name]);
        }

        if (!empty($siteSettings->captcha_site_key) || !empty($siteSettings->captcha_secret_key)) {
            config([
                'services.recaptcha.site_key' => $siteSettings->captcha_site_key,
                'services.recaptcha.secret_key' => $siteSettings->captcha_secret_key,
            ]);
        }
    }
}
