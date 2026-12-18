<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait Publishable
{
    public static function bootPublishable(): void
    {
        static::saving(function ($model) {
            if ($model->is_published && ! $model->published_at) {
                $model->published_at = now();
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where($this->getTable().'.is_published', true);
    }

    /** Public visitors see published items; logged-in admins may preview drafts. */
    public function isVisibleTo(?\App\Models\User $user): bool
    {
        return $this->is_published || ($user?->is_admin ?? false);
    }
}
