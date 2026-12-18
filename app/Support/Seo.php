<?php

namespace App\Support;

use App\Models\SeoMeta;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Request-scoped SEO data for the current page. Controllers fill it, the layout renders it.
 * Admin-entered values always win; fallbacks only reuse the page's own existing title/summary
 * (never generated copy).
 */
class Seo
{
    public const SITE_NAME = 'Dr. Zohaib Nadeem Sial';   // used in page titles (patients search for the doctor)

    public const BRAND = 'ZNS Orthopedics';              // practice brand: social previews, schema, logo

    public const LOGO = '/images/logo-zns-full.png';

    public string $title = self::SITE_NAME;
    public ?string $description = null;
    public ?string $canonical = null;
    public ?string $ogTitle = null;
    public ?string $ogImage = null;
    public string $ogType = 'website';
    public bool $index = true;
    public bool $follow = true;
    public ?Carbon $modified = null;
    public ?Carbon $published = null;
    /** @var array<int, array{0:string,1:?string}> */
    public array $breadcrumbs = [];
    /** @var array<int, array> JSON-LD nodes */
    public array $schema = [];

    /**
     * Fill from a model's SEO record with fallbacks.
     *
     * @param  string  $fallbackTitle  e.g. the page title (site name is appended)
     */
    public function fill(?SeoMeta $meta, string $fallbackTitle, ?string $fallbackDescription, ?string $imagePath = null, ?Carbon $modified = null): static
    {
        $this->title = $meta?->meta_title ?: $fallbackTitle.' | '.self::SITE_NAME;
        $this->description = $meta?->meta_description ?: ($fallbackDescription ? Str::limit(strip_tags($fallbackDescription), 158) : null);
        $this->canonical = $meta?->canonical_url ?: null;
        $this->ogTitle = $meta?->og_title ?: $this->title;
        // Every page gets a share image: its own, else the doctor's photo from Settings.
        $image = $meta?->og_image_path ?: $imagePath ?: \App\Models\Setting::get('doctor_photo');
        $this->ogImage = $image ? static::imageUrl($image) : null;
        $this->index = $meta?->robots_index ?? true;
        $this->follow = $meta?->robots_follow ?? true;
        $this->modified = $modified;

        return $this;
    }

    public function noindex(): static
    {
        $this->index = false;

        return $this;
    }

    public function robots(): string
    {
        return ($this->index ? 'index' : 'noindex').', '.($this->follow ? 'follow' : 'nofollow')
            .($this->index ? ', max-image-preview:large' : '');
    }

    public function canonicalUrl(): string
    {
        return $this->canonical ?: url()->current();
    }

    /** @param array<int, array{0:string,1:?string}> $items label => url (null for current page) */
    public function breadcrumbs(array $items): static
    {
        $this->breadcrumbs = $items;

        return $this;
    }

    public function addSchema(array ...$nodes): static
    {
        foreach ($nodes as $node) {
            if ($node) {
                $this->schema[] = $node;
            }
        }

        return $this;
    }

    public static function imageUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        if (Str::startsWith($path, '/')) {
            return url($path);
        }

        return url(Storage::disk('public')->url($path));
    }
}
