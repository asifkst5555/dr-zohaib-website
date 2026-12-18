<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Procedure;
use App\Models\ServiceCategory;
use App\Models\Testimonial;
use App\Support\SchemaFactory;
use App\Support\Seo;
use Illuminate\Http\Request;

class TreatmentController extends Controller
{
    public function index(Seo $seo)
    {
        $page = Page::byKey('treatments');
        $categories = ServiceCategory::published()->with('publishedProcedures')->orderBy('sort_order')->get();

        $seo->fill($page->seo, $page->title, $page->intro, $page->image_path, $page->updated_at);
        $seo->breadcrumbs([['Home', url('/')], [$page->title, null]]);
        $seo->addSchema(
            SchemaFactory::webPage('CollectionPage', $page->heading(), $seo->description, $page->updated_at) + [
                'mainEntity' => [
                    '@type' => 'ItemList',
                    'itemListElement' => $categories->values()->map(fn ($c, $i) => [
                        '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c->title, 'url' => $c->url(),
                    ])->all(),
                ],
            ],
        );

        return view('treatments.index', compact('page', 'categories'));
    }

    public function category(Request $request, Seo $seo, ServiceCategory $category)
    {
        abort_unless($category->isVisibleTo($request->user()), 404);
        $category->load(['seo', 'faqs' => fn ($q) => $q->where('is_published', true), 'publishedProcedures']);

        $seo->fill($category->seo, $category->title, $category->intro ?: $category->summary, $category->image_path, $category->updated_at);
        if (! $category->is_published) {
            $seo->noindex();
        }
        $seo->breadcrumbs([['Home', url('/')], ['Treatments', route('treatments.index')], [$category->title, null]]);
        $seo->addSchema(
            SchemaFactory::webPage('MedicalWebPage', $category->heading(), $seo->description, $category->updated_at) + array_filter([
                'specialty' => 'https://schema.org/Musculoskeletal',
                'hasPart' => $category->publishedProcedures->map(fn ($p) => ['@type' => 'MedicalWebPage', 'name' => $p->title, 'url' => $p->url()])->all() ?: null,
            ]),
            SchemaFactory::faqPage($category->faqs),
        );

        $others = ServiceCategory::published()->whereKeyNot($category->id)->orderBy('sort_order')->get();

        return view('treatments.category', compact('category', 'others'));
    }

    public function procedure(Request $request, Seo $seo, ServiceCategory $category, Procedure $procedure)
    {
        abort_unless($category->isVisibleTo($request->user()) && $procedure->isVisibleTo($request->user()), 404);
        $procedure->setRelation('category', $category);
        $procedure->load([
            'seo',
            'faqs' => fn ($q) => $q->where('is_published', true),
            'posts' => fn ($q) => $q->published()->latest('published_at')->take(3),
        ]);

        $seo->fill($procedure->seo, $procedure->title, $procedure->summary, $procedure->image_path, $procedure->updated_at);
        if (! $procedure->is_published || ! $category->is_published) {
            $seo->noindex();
        }
        $seo->breadcrumbs([
            ['Home', url('/')], ['Treatments', route('treatments.index')], [$category->title, $category->url()], [$procedure->title, null],
        ]);
        $seo->addSchema(
            SchemaFactory::medicalWebPageForProcedure($procedure, (string) $seo->description),
            SchemaFactory::faqPage($procedure->faqs),
        );

        $related = $category->publishedProcedures()->whereKeyNot($procedure->id)->get();
        $testimonials = Testimonial::approved()->where('procedure_id', $procedure->id)->take(3)->get();

        return view('treatments.procedure', compact('category', 'procedure', 'related', 'testimonials'));
    }
}
