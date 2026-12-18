<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PageController extends AdminController
{
    public function index()
    {
        return view('admin.pages.index', ['pages' => Page::with('seo')->orderBy('id')->get()]);
    }

    public function edit(Page $page)
    {
        $page->load('seo');

        return view('admin.pages.form', ['page' => $page, 'homeFields' => $page->key === 'home' ? config('home') : null]);
    }

    public function update(Request $request, Page $page)
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'h1' => ['required', 'string', 'max:255'],
            'intro' => ['nullable', 'string', 'max:2000'],
            'content' => ['nullable', 'array'],
            'content.*' => ['nullable'],                       // homepage groups (arrays) or simple fields
            'content.*.*' => ['nullable', 'string', 'max:5000'],
            'content.message' => ['nullable', 'string', 'max:8000'],
            'block_image' => ['nullable', 'array'],
            'block_image.*.*' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:5120'],
            ...$this->imageRules(),
            ...$this->seoRules($page),
        ];
        if (! $page->hasFixedSlug()) {
            $rules['slug'] = $this->slugRules('pages', $page, Page::RESERVED_SLUGS);
        }
        $data = $request->validate($rules, $this->seoMessages());

        DB::transaction(function () use ($request, $page, $data) {
            $page->fill(collect($data)->only(['title', 'h1', 'intro'])->all());
            if (! $page->hasFixedSlug()) {
                $page->slug = $data['slug'];
            }
            // Merge so that fields not shown on this form are kept.
            $content = array_replace_recursive($page->content ?? [], $data['content'] ?? []);
            // Homepage section images (e.g. the "Does this sound like you?" slides), stored as optimized WebP.
            if ($page->key === 'home') {
                foreach (config('home') as $group => $def) {
                    foreach ($def['fields'] as $field => [, $type]) {
                        if ($type !== 'image') {
                            continue;
                        }
                        $old = $page->content[$group][$field] ?? null;
                        if ($file = $request->file("block_image.$group.$field")) {
                            \App\Support\ImageService::delete($old);
                            $content[$group][$field] = \App\Support\ImageService::store($file, 'home');
                        } elseif ($request->boolean("remove_block_image.$group.$field")) {
                            \App\Support\ImageService::delete($old);
                            $content[$group][$field] = null;
                        }
                    }
                }
            }
            $page->content = $content;
            if ($page->key !== 'home') {
                $page->is_published = $request->boolean('is_published');
            }
            $page->fill($this->handleImage($request, $page, 'pages'));
            $page->save();
            $this->saveSeo($request, $page);
        });

        return back()->with('status', 'Page saved.');
    }
}
