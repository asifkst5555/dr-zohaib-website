<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\ImageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

abstract class AdminController extends Controller
{
    public const SLUG_REGEX = '/^[a-z0-9]+(?:-[a-z0-9]+)*$/';

    /** Validation rules for the shared SEO panel. Titles/descriptions must be unique across the whole site. */
    protected function seoRules(?Model $model): array
    {
        $seoId = $model?->seo?->id;

        return [
            'seo.meta_title' => ['nullable', 'string', 'max:160', Rule::unique('seo_meta', 'meta_title')->ignore($seoId)],
            'seo.meta_description' => ['nullable', 'string', 'max:320', Rule::unique('seo_meta', 'meta_description')->ignore($seoId)],
            'seo.canonical_url' => ['nullable', 'url:http,https', 'max:255'],
            'seo.og_title' => ['nullable', 'string', 'max:160'],
            'seo_og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'seo.robots_index' => ['nullable', 'boolean'],
            'seo.robots_follow' => ['nullable', 'boolean'],
        ];
    }

    protected function seoMessages(): array
    {
        return [
            'seo.meta_title.unique' => 'Another page already uses this SEO title. Every page needs its own title.',
            'seo.meta_description.unique' => 'Another page already uses this meta description. Every page needs its own description.',
        ];
    }

    protected function saveSeo(Request $request, Model $model): void
    {
        $data = $request->input('seo', []);
        // Indexable by default; only an explicit "off" from the form makes a page noindex.
        $data['robots_index'] = $request->has('seo.robots_index') ? $request->boolean('seo.robots_index') : ($model->seo?->robots_index ?? true);
        $data['robots_follow'] = $request->has('seo.robots_follow') ? $request->boolean('seo.robots_follow') : ($model->seo?->robots_follow ?? true);

        if ($request->hasFile('seo_og_image')) {
            ImageService::delete($model->seo?->og_image_path);
            $data['og_image_path'] = ImageService::store($request->file('seo_og_image'), 'social', 1200);
        } elseif ($request->boolean('seo_remove_og_image')) {
            ImageService::delete($model->seo?->og_image_path);
            $data['og_image_path'] = null;
        }

        $model->saveSeo($data);
    }

    protected function imageRules(string $field = 'image'): array
    {
        return [
            $field => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            $field.'_alt' => ['nullable', 'string', 'max:255', 'required_with:'.$field],
        ];
    }

    /** Store an uploaded image (resized WebP) and return the attributes to save. */
    protected function handleImage(Request $request, Model $model, string $folder, string $field = 'image', string $column = 'image_path'): array
    {
        $attrs = [];
        if ($request->hasFile($field)) {
            ImageService::delete($model->{$column});
            $attrs[$column] = ImageService::store($request->file($field), $folder);
        } elseif ($request->boolean('remove_'.$field)) {
            ImageService::delete($model->{$column});
            $attrs[$column] = null;
        }
        if ($request->has($field.'_alt')) {
            $attrs['image_alt'] = $request->input($field.'_alt');
        }

        return $attrs;
    }

    protected function slugRules(string $table, ?Model $model, array $reserved = [], ?\Closure $scope = null): array
    {
        $unique = Rule::unique($table, 'slug')->ignore($model?->id);
        if ($scope) {
            $unique = $scope($unique);
        }

        return ['required', 'string', 'max:120', 'regex:'.self::SLUG_REGEX, Rule::notIn($reserved), $unique];
    }
}
