<?php

namespace App\Providers;

use App\Models\Location;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Support\Seo;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public const NAV_CACHE = 'site.nav';

    public function register(): void
    {
        $this->app->scoped(Seo::class);
    }

    public function boot(): void
    {
        Model::preventLazyLoading(! $this->app->isProduction());

        RateLimiter::for('enquiries', fn (Request $r) => [
            Limit::perMinute(3)->by($r->ip()),
            Limit::perDay(20)->by($r->ip()),
        ]);
        RateLimiter::for('login', fn (Request $r) => Limit::perMinute(5)->by(strtolower((string) $r->input('email')).'|'.$r->ip()));

        // Shared data for every public page (cached; cleared when content is saved in the admin).
        View::composer(['layouts.app', 'partials.*', 'components.*', 'pages.*', 'treatments.*', 'blog.*', 'errors::*', 'errors.*'], function ($view) {
            $view->with('site', Setting::allCached());
            $view->with('seo', app(Seo::class));
            // Loaded once per request (two small indexed queries). Laravel 13 does not unserialize
            // Eloquent objects from the cache by default, so models are not cached.
            $nav = once(fn () => [
                'categories' => ServiceCategory::published()->with(['publishedProcedures' => fn ($q) => $q->select('id', 'service_category_id', 'title', 'slug', 'kicker', 'icon', 'sort_order')])
                    ->orderBy('sort_order')->get(),
                'locations' => Location::published()->get(),
            ]);
            $view->with('navCategories', $nav['categories']);
            $view->with('locations', $nav['locations']);
        });

        $flush = function () {
            Cache::forget(self::NAV_CACHE);
            Cache::forget('sitemap.xml');
            Cache::forget('site.pages.nav');
        };
        foreach ([ServiceCategory::class, \App\Models\Procedure::class, Location::class, \App\Models\Page::class, \App\Models\Post::class, \App\Models\SeoMeta::class] as $model) {
            $model::saved($flush);
            $model::deleted($flush);
        }
    }
}
