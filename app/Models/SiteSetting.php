<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name',
        'site_tagline',
        'primary_color',
        'logo_path',
        'smtp_host',
        'smtp_port',
        'smtp_username',
        'smtp_password',
        'smtp_encryption',
        'smtp_from_email',
        'smtp_from_name',
        'captcha_site_key',
        'captcha_secret_key',
        'delivery_details',
        'delivery_fee',
        'bank_name',
        'bank_account_number',
        'bank_account_name',
        'contact_email',
        'contact_phone',
        'whatsapp_number',
        'business_address',
    ];

    protected $casts = [
        'smtp_port' => 'integer',
        'delivery_fee' => 'decimal:2',
        'smtp_password' => 'encrypted',
        'captcha_secret_key' => 'encrypted',
    ];

    public static function current(): self
    {
        return static::query()->firstOrCreate(
            ['id' => 1],
            [
                'site_name' => config('app.name'),
                'site_tagline' => 'Wellness Starts From Within ❤️',
                'primary_color' => '#c66a1f',
            ]
        );
    }

    public function getPrimaryColorAttribute(?string $value): string
    {
        return $this->normalizeHexColor($value) ?? '#c66a1f';
    }

    public function getPrimaryColorDarkAttribute(): string
    {
        return $this->shiftHexColor($this->primary_color, -25);
    }

    public function getPrimaryColorLightAttribute(): string
    {
        return $this->shiftHexColor($this->primary_color, 80);
    }

    public function getLogoUrlAttribute(): string
    {
        return $this->logo_path
            ? asset('storage/' . ltrim($this->logo_path, '/'))
            : asset('logoo.png');
    }

    private function normalizeHexColor(?string $value): ?string
    {
        if (!is_string($value) || $value === '') {
            return null;
        }

        $hex = ltrim(trim($value), '#');

        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }

        if (!preg_match('/^[0-9a-f]{6}$/i', $hex)) {
            return null;
        }

        return '#' . strtoupper($hex);
    }

    private function shiftHexColor(string $hexColor, int $percent): string
    {
        $hex = $this->normalizeHexColor($hexColor);

        if ($hex === null) {
            $hex = '#c66a1f';
        }

        $hex = ltrim($hex, '#');

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $r = $this->shiftChannel($r, $percent);
        $g = $this->shiftChannel($g, $percent);
        $b = $this->shiftChannel($b, $percent);

        return sprintf('#%02X%02X%02X', $r, $g, $b);
    }

    private function shiftChannel(int $channel, int $percent): int
    {
        $shifted = $channel + (int) round(($percent / 100) * 255);

        return max(0, min(255, $shifted));
    }
}
