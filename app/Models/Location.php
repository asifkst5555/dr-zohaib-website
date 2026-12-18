<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'name', 'role', 'address', 'city', 'days', 'hours', 'phone', 'map_query', 'image_path', 'image_alt', 'sort_order', 'is_published',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true)->orderBy('sort_order');
    }

    public function mapsUrl(): string
    {
        return 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($this->map_query ?: $this->name.', '.$this->city);
    }

    public function mapsEmbedUrl(): string
    {
        return 'https://www.google.com/maps?q='.rawurlencode($this->map_query ?: $this->name.', '.$this->city).'&output=embed';
    }
}
