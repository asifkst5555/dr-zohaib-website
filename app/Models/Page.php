<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\TracksUrlChanges;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasSeo, TracksUrlChanges;

    /** Pages whose URL is fixed by the route structure (slug cannot be edited). */
    public const FIXED_KEYS = ['home', 'treatments', 'blog'];

    /** Slugs a page may not take (they belong to other routes). */
    public const RESERVED_SLUGS = ['admin', 'treatments', 'blog', 'sitemap.xml', 'robots.txt', 'enquiries', 'login', 'logout', 'up', 'storage', 'build', 'home'];

    protected $fillable = ['key', 'title', 'slug', 'h1', 'intro', 'content', 'image_path', 'image_alt', 'is_published'];

    protected function casts(): array
    {
        return ['content' => 'array', 'is_published' => 'boolean'];
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true);
    }

    public static function byKey(string $key): self
    {
        return static::with('seo')->where('key', $key)->firstOrFail();
    }

    public function hasFixedSlug(): bool
    {
        return in_array($this->key, self::FIXED_KEYS, true);
    }

    public function heading(): string
    {
        return $this->h1 ?: $this->title;
    }

    /** Read an editable content field with a fallback. */
    public function block(string $field, mixed $default = null): mixed
    {
        $value = data_get($this->content, $field);

        return ($value === null || $value === '') ? $default : $value;
    }

    public function publicPath(): string
    {
        return match ($this->key) {
            'home' => '/',
            'treatments' => '/treatments',
            'blog' => '/blog',
            default => '/'.$this->slug,
        };
    }

    public function url(): string
    {
        return url($this->publicPath());
    }
}
