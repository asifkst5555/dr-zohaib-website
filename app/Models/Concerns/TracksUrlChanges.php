<?php

namespace App\Models\Concerns;

use App\Models\Redirect;

/**
 * When a published page's URL changes (slug or parent category), record a 301 redirect
 * from the old path to the new one so search engines and bookmarks keep working.
 *
 * Models implement publicPath(): string and may implement childPaths(): array (old => model)
 * for nested URLs (e.g. procedures inside a category).
 */
trait TracksUrlChanges
{
    /** @var array<string,string> old paths captured before saving */
    protected array $pathsBeforeUpdate = [];

    public static function bootTracksUrlChanges(): void
    {
        static::updating(function ($model) {
            if (! $model->urlAffectingAttributesChanged()) {
                return;
            }
            $original = $model->newQuery()->with($model->urlRelations())->find($model->getKey());
            if (! $original) {
                return;
            }
            $model->pathsBeforeUpdate = $original->allPathsKeyed();
        });

        static::updated(function ($model) {
            if (! $model->pathsBeforeUpdate) {
                return;
            }
            $fresh = $model->newQuery()->with($model->urlRelations())->find($model->getKey());
            $new = $fresh->allPathsKeyed();
            foreach ($model->pathsBeforeUpdate as $key => $oldPath) {
                if (isset($new[$key]) && $new[$key] !== $oldPath) {
                    Redirect::record($oldPath, $new[$key]);
                }
            }
            $model->pathsBeforeUpdate = [];
        });
    }

    protected function urlAffectingAttributesChanged(): bool
    {
        return $this->isDirty($this->urlAttributes());
    }

    /** Attributes that change the URL. */
    protected function urlAttributes(): array
    {
        return ['slug'];
    }

    /** Relations needed to compute the URL. */
    protected function urlRelations(): array
    {
        return [];
    }

    /** Own path plus any nested child paths, keyed by a stable identifier. */
    public function allPathsKeyed(): array
    {
        return ['self' => $this->publicPath()] + (method_exists($this, 'childPaths') ? $this->childPaths() : []);
    }
}
