<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Procedure;
use App\Models\ServiceCategory;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    /** XML sitemap: only published, indexable pages; procedures only when their category is also published. */
    public function sitemap()
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), function () {
            $indexable = fn ($q) => $q->whereDoesntHave('seo', fn ($s) => $s->where('robots_index', false));
            $urls = collect();

            $hasPosts = Post::published()->exists();
            Page::published()->where($indexable)->get()
                ->reject(fn (Page $p) => $p->key === 'blog' && ! $hasPosts)
                ->each(
                fn (Page $p) => $urls->push([$p->url(), $p->updated_at, $p->key === 'home' ? '1.0' : '0.7'])
            );

            ServiceCategory::published()->where($indexable)->orderBy('sort_order')->get()->each(
                fn ($c) => $urls->push([$c->url(), $c->updated_at, '0.9'])
            );

            Procedure::published()->where($indexable)
                ->whereHas('category', fn ($q) => $q->where('is_published', true))
                ->with('category')->get()->each(fn ($p) => $urls->push([$p->url(), $p->updated_at, '0.8']));

            Post::published()->where($indexable)->latest('published_at')->get()->each(
                fn ($p) => $urls->push([$p->url(), $p->updated_at, '0.6'])
            );

            return view('seo.sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /enquiries', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];   // never index staging/local copies

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
