<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Support\SchemaFactory;
use App\Support\Seo;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request, Seo $seo)
    {
        $page = Page::byKey('blog');
        $category = $request->string('category')->toString() ?: null;

        $posts = Post::published()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();
        $categories = Post::published()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');

        $seo->fill($page->seo, $page->title, $page->intro, $page->image_path, $page->updated_at);
        // Filtered / paginated listings point search engines to the main blog page.
        if ($category || $posts->currentPage() > 1) {
            $seo->canonical = route('blog.index');
            $seo->noindex();
        }
        // An empty listing is thin content: keep it out of search until the first article is published.
        if ($posts->total() === 0) {
            $seo->noindex();
        }
        $seo->breadcrumbs([['Home', url('/')], [$page->title, null]]);
        $seo->addSchema(SchemaFactory::webPage('CollectionPage', $page->heading(), $seo->description, $page->updated_at));

        return view('blog.index', compact('page', 'posts', 'categories', 'category'));
    }

    public function show(Request $request, Seo $seo, Post $post)
    {
        abort_unless($post->isVisibleTo($request->user()), 404);
        $post->load(['seo', 'procedures' => fn ($q) => $q->published()->with('category')]);

        $seo->fill($post->seo, $post->title, $post->excerpt, $post->image_path, $post->updated_at);
        $seo->ogType = 'article';
        $seo->published = $post->published_at;
        if (! $post->is_published) {
            $seo->noindex();
        }
        $seo->breadcrumbs([['Home', url('/')], ['Blog', route('blog.index')], [$post->title, null]]);
        $seo->addSchema(SchemaFactory::person(), SchemaFactory::blogPosting($post, $seo->ogImage));

        $more = Post::published()->whereKeyNot($post->id)
            ->when($post->category, fn ($q) => $q->orderByRaw('category = ? desc', [$post->category]))
            ->latest('published_at')->take(3)->get();

        return view('blog.show', compact('post', 'more'));
    }
}
