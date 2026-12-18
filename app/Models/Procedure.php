<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\Publishable;
use App\Models\Concerns\TracksUrlChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Procedure extends Model
{
    use HasSeo, Publishable, TracksUrlChanges;

    protected $fillable = [
        'service_category_id', 'title', 'slug', 'h1', 'kicker', 'urdu_title', 'icon', 'summary', 'ur_summary',
        'who_heading', 'who', 'options', 'steps', 'risks', 'body', 'image_path', 'image_alt',
        'medically_reviewed_at', 'sort_order', 'is_published', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'who' => 'array', 'options' => 'array', 'steps' => 'array', 'risks' => 'array',
            'is_published' => 'boolean', 'published_at' => 'datetime', 'medically_reviewed_at' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function faqs(): MorphMany
    {
        return $this->morphMany(Faq::class, 'faqable')->orderBy('sort_order');
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }

    public function heading(): string
    {
        return $this->h1 ?: $this->title;
    }

    public function publicPath(): string
    {
        return '/treatments/'.$this->category->slug.'/'.$this->slug;
    }

    public function url(): string
    {
        return route('treatments.procedure', [$this->category->slug, $this->slug]);
    }

    protected function urlAttributes(): array
    {
        return ['slug', 'service_category_id'];
    }

    protected function urlRelations(): array
    {
        return ['category'];
    }
}
