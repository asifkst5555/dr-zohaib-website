<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;
use App\Models\Procedure;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FaqController extends AdminController
{
    public function index(Request $request)
    {
        $faqs = Faq::with('faqable')->orderByRaw('faqable_type is not null')->orderBy('faqable_type')->orderBy('faqable_id')->orderBy('sort_order')->get();

        return view('admin.faqs.index', compact('faqs'));
    }

    public function create(Request $request)
    {
        return view('admin.faqs.form', ['faq' => new Faq(['is_published' => true]), 'targets' => $this->targets(), 'target' => $request->string('target')->toString() ?: 'general']);
    }

    public function store(Request $request)
    {
        $faq = new Faq;
        $this->persist($request, $faq);

        return redirect()->route('admin.faqs.index')->with('status', 'FAQ created.');
    }

    public function edit(Faq $faq)
    {
        $target = $faq->faqable_type ? class_basename($faq->faqable_type).':'.$faq->faqable_id : 'general';

        return view('admin.faqs.form', ['faq' => $faq, 'targets' => $this->targets(), 'target' => strtolower($target)]);
    }

    public function update(Request $request, Faq $faq)
    {
        $this->persist($request, $faq);

        return redirect()->route('admin.faqs.index')->with('status', 'FAQ saved.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return back()->with('status', 'FAQ deleted.');
    }

    /** "general", "servicecategory:ID" or "procedure:ID" */
    private function targets(): array
    {
        $t = ['general' => 'General (homepage / patient guide)'];
        foreach (ServiceCategory::orderBy('sort_order')->get() as $c) {
            $t['servicecategory:'.$c->id] = 'Category: '.$c->title;
        }
        foreach (Procedure::with('category')->orderBy('service_category_id')->orderBy('sort_order')->get() as $p) {
            $t['procedure:'.$p->id] = 'Procedure: '.$p->category->title.' › '.$p->title;
        }

        return $t;
    }

    private function persist(Request $request, Faq $faq): void
    {
        $data = $request->validate([
            'target' => ['required', Rule::in(array_keys($this->targets()))],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:3000'],
            'ur_question' => ['required', 'string', 'max:255'],   // every FAQ is shown in English and Urdu
            'ur_answer' => ['required', 'string', 'max:3000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        [$type, $id] = array_pad(explode(':', $data['target']), 2, null);
        $faq->faqable_type = match ($type) {
            'servicecategory' => ServiceCategory::class,
            'procedure' => Procedure::class,
            default => null,
        };
        $faq->faqable_id = $faq->faqable_type ? (int) $id : null;
        $faq->fill(collect($data)->only(['question', 'answer', 'ur_question', 'ur_answer'])->all());
        $faq->sort_order = (int) ($data['sort_order'] ?? 0);
        $faq->show_on_home = $request->boolean('show_on_home') && ! $faq->faqable_type;
        $faq->is_published = $request->boolean('is_published');
        $faq->save();
    }
}
