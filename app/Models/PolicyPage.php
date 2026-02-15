<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class PolicyPage extends Model
{
    public const SLUG_TERMS = 'terms-conditions';
    public const SLUG_FAQS = 'faqs';
    public const SLUG_PRIVACY = 'privacy-policy';

    protected $fillable = [
        'slug',
        'title',
        'content',
    ];

    public static function pageFor(string $slug): self
    {
        if (!self::isAllowedSlug($slug)) {
            throw new InvalidArgumentException('Unsupported policy page slug.');
        }

        return static::query()->firstOrCreate(
            ['slug' => $slug],
            [
                'title' => self::defaultTitle($slug),
                'content' => self::defaultContent($slug),
            ]
        );
    }

    public static function isAllowedSlug(string $slug): bool
    {
        return in_array($slug, [
            self::SLUG_TERMS,
            self::SLUG_FAQS,
            self::SLUG_PRIVACY,
        ], true);
    }

    private static function defaultTitle(string $slug): string
    {
        return match ($slug) {
            self::SLUG_TERMS => 'Terms & Conditions',
            self::SLUG_FAQS => 'Frequently Asked Questions',
            self::SLUG_PRIVACY => 'Privacy Policy',
            default => 'Policy Page',
        };
    }

    private static function defaultContent(string $slug): string
    {
        return match ($slug) {
            self::SLUG_TERMS => "Add your terms and conditions here.\n\nThis content is editable from Admin > Support > Terms & Conditions.",
            self::SLUG_FAQS => "Add your FAQ content here.\n\nExample:\nQ: How long does delivery take?\nA: Delivery takes 2-5 business days.",
            self::SLUG_PRIVACY => "Add your privacy policy here.\n\nExplain how you collect, use, and protect customer data.",
            default => '',
        };
    }
}
