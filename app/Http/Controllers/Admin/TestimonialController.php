<?php

namespace App\Http\Controllers\Admin;

use App\Models\Procedure;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends AdminController
{
    public function index()
    {
        return view('admin.testimonials.index', ['testimonials' => Testimonial::with('procedure')->orderBy('sort_order')->latest()->get()]);
    }

    public function create()
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial, 'procedures' => Procedure::orderBy('title')->get()]);
    }

    public function store(Request $request)
    {
        $t = new Testimonial;
        $this->persist($request, $t);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimonial saved.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.form', ['testimonial' => $testimonial, 'procedures' => Procedure::orderBy('title')->get()]);
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $this->persist($request, $testimonial);

        return redirect()->route('admin.testimonials.index')->with('status', 'Testimonial saved.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return back()->with('status', 'Testimonial deleted.');
    }

    private function persist(Request $request, Testimonial $t): void
    {
        $data = $request->validate([
            'procedure_id' => ['nullable', 'exists:procedures,id'],
            'patient_name' => ['required', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'treatment_label' => ['nullable', 'string', 'max:120'],
            'before_text' => ['nullable', 'string', 'max:1000'],
            'quote' => ['required', 'string', 'max:2000'],
            'after_text' => ['nullable', 'string', 'max:1000'],
            'video_url' => ['nullable', 'url:https', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'consent_confirmed' => ['nullable', 'boolean'],
            'is_approved' => ['nullable', 'boolean', 'declined_if:consent_confirmed,0', 'declined_if:consent_confirmed,null'],
        ], ['is_approved.declined_if' => 'A testimonial can only be approved after the patient\'s written consent is confirmed.']);

        $t->fill(collect($data)->except(['consent_confirmed', 'is_approved', 'sort_order'])->all());
        $t->sort_order = (int) ($data['sort_order'] ?? 0);
        $t->consent_confirmed = $request->boolean('consent_confirmed');
        $t->is_approved = $request->boolean('is_approved') && $t->consent_confirmed;
        $t->save();
    }
}
