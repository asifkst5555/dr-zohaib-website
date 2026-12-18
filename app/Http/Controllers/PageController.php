<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Location;
use App\Models\Page;
use App\Models\Testimonial;
use App\Support\SchemaFactory;
use App\Support\Seo;

/**
 * Static pages served at /{slug}: about, contact, international patients, patient guide.
 */
class PageController extends Controller
{
    private const VIEWS = [
        'about' => ['pages.about', 'AboutPage'],
        'contact' => ['pages.contact', 'ContactPage'],
        'international' => ['pages.international', 'MedicalWebPage'],
        'patient-guide' => ['pages.patient-guide', 'MedicalWebPage'],
    ];

    public function show(Seo $seo, Page $page)
    {
        abort_unless(isset(self::VIEWS[$page->key]) && $page->is_published, 404);
        [$view, $schemaType] = self::VIEWS[$page->key];
        $page->load('seo');

        $seo->fill($page->seo, $page->title, $page->intro, $page->image_path, $page->updated_at);
        $seo->breadcrumbs([['Home', url('/')], [$page->title, null]]);
        $seo->addSchema(SchemaFactory::webPage($schemaType, $page->heading(), $seo->description, $page->updated_at));

        $data = ['page' => $page];

        if ($page->key === 'about') {
            $seo->addSchema(SchemaFactory::person());
        }
        if ($page->key === 'contact') {
            $seo->addSchema(...Location::published()->get()->map(fn ($l) => SchemaFactory::hospital($l))->all());
        }
        if ($page->key === 'patient-guide') {
            $data['faqs'] = Faq::general()->published()->orderBy('sort_order')->get();
            $data['testimonials'] = Testimonial::approved()->with('procedure')->get();
            $seo->addSchema(SchemaFactory::faqPage($data['faqs']));
        }

        return view($view, $data);
    }
}
