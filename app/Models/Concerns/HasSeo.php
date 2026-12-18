<?php

namespace App\Models\Concerns;

use App\Models\SeoMeta;
use Illuminate\Database\Eloquent\Relations\MorphOne;

/**
 * Gives a model its own editable SEO record (title, description, canonical, social, robots).
 */
trait HasSeo
{
    public static function bootHasSeo(): void
    {
        static::deleting(fn ($model) => $model->seo()->delete());
    }

    public function seo(): MorphOne
    {
        return $this->morphOne(SeoMeta::class, 'seoable');
    }

    /** Save SEO fields from the admin form. Empty strings are stored as null (so uniqueness ignores them). */
    public function saveSeo(array $data): SeoMeta
    {
        $clean = collect($data)->only([
            'meta_title', 'meta_description', 'canonical_url', 'og_title', 'og_image_path', 'robots_index', 'robots_follow',
        ])->map(fn ($v) => is_string($v) ? (trim($v) === '' ? null : trim($v)) : $v)->all();

        return $this->seo()->updateOrCreate([], $clean);
    }
}
