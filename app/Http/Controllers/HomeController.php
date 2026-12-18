<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Page;
use App\Models\Testimonial;
use App\Support\SchemaFactory;
use App\Support\Seo;

class HomeController extends Controller
{
    public function __invoke(Seo $seo)
    {
        $page = Page::byKey('home');
        $faqs = Faq::general()->published()->where('show_on_home', true)->orderBy('sort_order')->get();
        $testimonials = Testimonial::approved()->with('procedure.category')->take(6)->get();

        $seo->fill($page->seo, $page->title, $page->block('hero.moments'), $page->image_path ?: \App\Models\Setting::get('doctor_photo', '/images/dr/headshot.jpg'), $page->updated_at);
        $seo->canonical = $seo->canonical ?: url('/');
        $seo->addSchema(
            SchemaFactory::person(),
            SchemaFactory::webPage('WebPage', $page->heading(), $seo->description, $page->updated_at),
            SchemaFactory::faqPage($faqs),
        );

        return view('pages.home', compact('page', 'faqs', 'testimonials'));
    }
}
