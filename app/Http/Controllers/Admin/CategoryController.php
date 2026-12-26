<?php

namespace App\Http\Controllers\Admin;

use App\Models\ServiceCategory;
use App\Support\Icon;
use App\Support\Text;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CategoryController extends AdminController
{
    public function index()
    {
        $categories = ServiceCategory::withCount(['procedures', 'publishedProcedures'])->orderBy('sort_order')->get();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.form', ['category' => new ServiceCategory(['icon' => 'knee', 'is_published' => false])]);
    }

    public function store(Request $request)
    {
        $category = new ServiceCategory;
        $this->persist($request, $category);

        return redirect()->route('admin.categories.edit', $category)->with('status', 'Category created.');
    }

    public function edit(ServiceCategory $category)
    {
        $category->load('seo', 'procedures');

        return view('admin.categories.form', compact('category'));
    }

    public function update(Request $request, ServiceCategory $category)
    {
        $this->persist($request, $category);

        return back()->with('status', 'Category saved.');
    }

    public function destroy(ServiceCategory $category)
    {
        if ($category->procedures()->exists()) {
            return back()->with('error', 'Move or delete the procedures in this category first.');
        }
        $category->delete();

        return redirect()->route('admin.categories.index')->with('status', 'Category deleted.');
    }

    private function persist(Request $request, ServiceCategory $category): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => $this->slugRules('service_categories', $category, ServiceCategory::RESERVED_SLUGS),
            'h1' => ['nullable', 'string', 'max:255'],
            'urdu_title' => ['nullable', 'string', 'max:255'],
            'kicker' => ['nullable', 'string', 'max:255'],
            'icon' => ['required', Rule::in(Icon::names())],
            'summary' => ['nullable', 'string', 'max:600'],
            'intro' => ['nullable', 'string', 'max:2000'],
            'ur_summary' => ['nullable', 'string', 'max:2000'],
            'who_heading' => ['nullable', 'string', 'max:255'],
            'groups_text' => ['nullable', 'string', 'max:8000'],
            'who_text' => ['nullable', 'string', 'max:5000'],
            'options_text' => ['nullable', 'string', 'max:8000'],
            'steps_text' => ['nullable', 'string', 'max:8000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            ...$this->imageRules(),
            ...$this->seoRules($category),
        ], $this->seoMessages());

        DB::transaction(function () use ($request, $category, $data) {
            $category->fill(collect($data)->only([
                'title', 'slug', 'h1', 'urdu_title', 'kicker', 'icon', 'summary', 'intro', 'ur_summary', 'who_heading',
            ])->all());
            $category->treatment_groups = Text::textToGroups($data['groups_text'] ?? null);
            $category->who = Text::textToList($data['who_text'] ?? null);
            $category->options = Text::textToPairs($data['options_text'] ?? null);
            $category->steps = Text::textToPairs($data['steps_text'] ?? null);
            $category->sort_order = (int) ($data['sort_order'] ?? 0);
            $category->is_featured = $request->boolean('is_featured');
            $category->is_published = $request->boolean('is_published');
            $category->fill($this->handleImage($request, $category, 'categories'));
            $category->save();
            $this->saveSeo($request, $category);
        });
    }
}
