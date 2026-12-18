<?php

namespace App\Http\Controllers\Admin;

use App\Models\Post;
use App\Models\Procedure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends AdminController
{
    public function index()
    {
        return view('admin.posts.index', ['posts' => Post::latest('updated_at')->paginate(20)]);
    }

    public function create()
    {
        return view('admin.posts.form', ['post' => new Post(['author_name' => 'Dr. Zohaib Nadeem Sial']), 'procedures' => $this->procedures()]);
    }

    public function store(Request $request)
    {
        $post = new Post;
        $this->persist($request, $post);

        return redirect()->route('admin.posts.edit', $post)->with('status', 'Article created.');
    }

    public function edit(Post $post)
    {
        $post->load('seo', 'procedures');

        return view('admin.posts.form', ['post' => $post, 'procedures' => $this->procedures()]);
    }

    public function update(Request $request, Post $post)
    {
        $this->persist($request, $post);

        return back()->with('status', 'Article saved.');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Article deleted.');
    }

    private function procedures()
    {
        return Procedure::with('category')->orderBy('service_category_id')->orderBy('sort_order')->get();
    }

    private function persist(Request $request, Post $post): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => $this->slugRules('posts', $post),
            'category' => ['nullable', 'string', 'max:80'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'body' => ['nullable', 'string', 'max:100000'],
            'author_name' => ['required', 'string', 'max:255'],
            'medically_reviewed_at' => ['nullable', 'date', 'before_or_equal:today'],
            'published_at' => ['nullable', 'date'],
            'procedures' => ['nullable', 'array'],
            'procedures.*' => ['integer', 'exists:procedures,id'],
            ...$this->imageRules(),
            ...$this->seoRules($post),
        ], $this->seoMessages());

        DB::transaction(function () use ($request, $post, $data) {
            $post->fill(collect($data)->only([
                'title', 'slug', 'category', 'excerpt', 'body', 'author_name', 'medically_reviewed_at', 'published_at',
            ])->all());
            $post->is_published = $request->boolean('is_published');
            $post->fill($this->handleImage($request, $post, 'posts'));
            $post->save();
            $post->procedures()->sync($data['procedures'] ?? []);
            $this->saveSeo($request, $post);
        });
    }
}
