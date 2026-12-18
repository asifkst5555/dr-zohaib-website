<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Faq extends Model
{
    protected $fillable = [
        'faqable_type', 'faqable_id', 'question', 'answer', 'ur_question', 'ur_answer', 'show_on_home', 'sort_order', 'is_published',
    ];

    protected function casts(): array
    {
        return ['show_on_home' => 'boolean', 'is_published' => 'boolean'];
    }

    public function faqable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('is_published', true);
    }

    public function scopeGeneral(Builder $q): Builder
    {
        return $q->whereNull('faqable_type');
    }
}
