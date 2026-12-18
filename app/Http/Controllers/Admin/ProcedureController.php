<?php

namespace App\Http\Controllers\Admin;

use App\Models\Procedure;
use App\Models\ServiceCategory;
use App\Support\Icon;
use App\Support\Text;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProcedureController extends AdminController
{
    public function index(Request $request)
    {
        $procedures = Procedure::with('category')
            ->when($request->integer('category'), fn ($q, $id) => $q->where('service_category_id', $id))
            ->orderBy('service_category_id')->orderBy('sort_order')->get();
        $categories = ServiceCategory::orderBy('sort_order')->get();

        return view('admin.procedures.index', compact('procedures', 'categories'));
    }

    public function create(Request $request)
    {
        return view('admin.procedures.form', [
            'procedure' => new Procedure(['icon' => 'knee', 'service_category_id' => $request->integer('category') ?: null]),
            'categories' => ServiceCategory::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $procedure = new Procedure;
        $this->persist($request, $procedure);

        return redirect()->route('admin.procedures.edit', $procedure)->with('status', 'Procedure created.');
    }

    public function edit(Procedure $procedure)
    {
        $procedure->load('seo', 'category', 'faqs');

        return view('admin.procedures.form', ['procedure' => $procedure, 'categories' => ServiceCategory::orderBy('sort_order')->get()]);
    }

    public function update(Request $request, Procedure $procedure)
    {
        $this->persist($request, $procedure);

        return back()->with('status', 'Procedure saved.');
    }

    public function destroy(Procedure $procedure)
    {
        $procedure->faqs()->delete();
        $procedure->delete();

        return redirect()->route('admin.procedures.index')->with('status', 'Procedure deleted.');
    }

    private function persist(Request $request, Procedure $procedure): void
    {
        $categoryId = $request->integer('service_category_id');
        $data = $request->validate([
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => $this->slugRules('procedures', $procedure, [], fn ($rule) => $rule->where('service_category_id', $categoryId)),
            'h1' => ['nullable', 'string', 'max:255'],
            'kicker' => ['nullable', 'string', 'max:255'],
            'urdu_title' => ['nullable', 'string', 'max:255'],
            'icon' => ['required', Rule::in(Icon::names())],
            'summary' => ['nullable', 'string', 'max:600'],
            'ur_summary' => ['nullable', 'string', 'max:2000'],
            'who_heading' => ['nullable', 'string', 'max:255'],
            'who_text' => ['nullable', 'string', 'max:5000'],
            'options_text' => ['nullable', 'string', 'max:8000'],
            'steps_text' => ['nullable', 'string', 'max:8000'],
            'risks_text' => ['nullable', 'string', 'max:8000'],
            'body' => ['nullable', 'string', 'max:50000'],
            'medically_reviewed_at' => ['nullable', 'date', 'before_or_equal:today'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            ...$this->imageRules(),
            ...$this->seoRules($procedure),
        ], $this->seoMessages() + ['slug.unique' => 'Another procedure in this category already uses this URL slug.']);

        DB::transaction(function () use ($request, $procedure, $data) {
            $procedure->fill(collect($data)->only([
                'service_category_id', 'title', 'slug', 'h1', 'kicker', 'urdu_title', 'icon', 'summary', 'ur_summary',
                'who_heading', 'body', 'medically_reviewed_at',
            ])->all());
            $procedure->who = Text::textToList($data['who_text'] ?? null);
            $procedure->options = Text::textToPairs($data['options_text'] ?? null);
            $procedure->steps = Text::textToPairs($data['steps_text'] ?? null);
            $procedure->risks = Text::textToList($data['risks_text'] ?? null);
            $procedure->sort_order = (int) ($data['sort_order'] ?? 0);
            $procedure->is_published = $request->boolean('is_published');
            $procedure->fill($this->handleImage($request, $procedure, 'procedures'));
            $procedure->save();
            $this->saveSeo($request, $procedure);
        });
    }
}
