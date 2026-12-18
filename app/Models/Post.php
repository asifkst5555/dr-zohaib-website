<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\Publishable;
use App\Models\Concerns\TracksUrlChanges;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasSeo, Publishable, TracksUrlChanges;

    protected $fillable = [
        'title', 'slug', 'category', 'excerpt', 'body', 'image_path', 'image_alt', 'author_name',
        'medically_reviewed_at', 'is_published', 'published_at',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'published_at' => 'datetime', 'medically_reviewed_at' => 'date'];
    }

    public function procedures(): BelongsToMany
    {
        return $this->belongsToMany(Procedure::class);
    }

    public function publicPath(): string
    {
        return '/blog/'.$this->slug;
    }

    public function url(): string
    {
        return route('blog.show', $this->slug);
    }

    /** Markdown body rendered safely: raw HTML is stripped, unsafe links are removed. */
    public function bodyHtml(): HtmlString
    {
        return new HtmlString(Str::markdown((string) $this->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]));
    }

    public function readingMinutes(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags((string) $this->body)) / 200));
    }
}
