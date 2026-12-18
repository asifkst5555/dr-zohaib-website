<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SeoMeta extends Model
{
    protected $table = 'seo_meta';

    protected $fillable = [
        'meta_title', 'meta_description', 'canonical_url', 'og_title', 'og_image_path', 'robots_index', 'robots_follow',
    ];

    protected function casts(): array
    {
        return ['robots_index' => 'boolean', 'robots_follow' => 'boolean'];
    }

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }
}
