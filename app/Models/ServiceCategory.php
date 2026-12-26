<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\Publishable;
use App\Models\Concerns\TracksUrlChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class ServiceCategory extends Model
{
    use HasSeo, Publishable, TracksUrlChanges;

    /** Slugs that would clash with fixed routes under /treatments. */
    public const RESERVED_SLUGS = ['create', 'edit', 'admin', 'search', 'page'];

    protected $fillable = [
        'title', 'slug', 'h1', 'urdu_title', 'kicker', 'icon', 'summary', 'intro', 'treatment_groups', 'ur_summary',
        'who_heading', 'who', 'options', 'steps', 'image_path', 'image_alt', 'is_featured', 'sort_order',
        'is_published', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'who' => 'array', 'options' => 'array', 'steps' => 'array', 'treatment_groups' => 'array',
            'is_featured' => 'boolean', 'is_published' => 'boolean', 'published_at' => 'datetime',
        ];
    }

    public function procedures(): HasMany
    {
        // chaperone() sets the inverse "category" relation, so $procedure->url() needs no extra query.
        return $this->hasMany(Procedure::class)->chaperone('category')->orderBy('sort_order')->orderBy('title');
    }

    public function publishedProcedures(): HasMany
    {
        return $this->procedures()->where('is_published', true);
    }

    public function faqs(): MorphMany
    {
        return $this->morphMany(Faq::class, 'faqable')->orderBy('sort_order');
    }

    public function heading(): string
    {
        return $this->h1 ?: $this->title;
    }

    public function publicPath(): string
    {
        return '/treatments/'.$this->slug;
    }

    public function url(): string
    {
        return route('treatments.category', $this->slug);
    }

    /** Procedure URLs change when the category slug changes. */
    public function childPaths(): array
    {
        return $this->procedures()->get()->mapWithKeys(
            fn (Procedure $p) => ['procedure-'.$p->id => $this->publicPath().'/'.$p->slug]
        )->all();
    }
}
