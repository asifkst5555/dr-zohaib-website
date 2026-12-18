<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Procedure;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public static function publicUrls(): array
    {
        return [
            'home' => ['/', "Don't let joint pain"],
            'about' => ['/about', 'A surgeon'],
            'treatments' => ['/treatments', 'Pain, stiffness or an injury?'],
            'category' => ['/treatments/joint-replacement', 'Joint Replacement Surgery in Faisalabad'],
            'procedure' => ['/treatments/joint-replacement/knee-replacement', 'Knee Replacement in Faisalabad'],
            'sports procedure' => ['/treatments/sports-injuries/arthroscopy-and-sports-injury-surgery', 'Sports Injuries'],
            'general category' => ['/treatments/general-orthopedics', 'General Orthopedic Care'],
            'international' => ['/international-patients', 'Planning treatment in Pakistan'],
            'patient guide' => ['/patient-guide', 'Know what to expect'],
            'contact' => ['/contact', 'how we can help'],
            'blog' => ['/blog', 'patients really ask'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('publicUrls')]
    public function test_public_page_renders_with_seo_essentials(string $url, string $h1Text): void
    {
        $res = $this->get($url)->assertOk();
        $html = $res->getContent();

        // exactly one H1, containing the expected heading
        $this->assertSame(1, substr_count($html, '<h1'), "Expected exactly one <h1> on $url");
        $this->assertMatchesRegularExpression('/<h1[^>]*>.*'.preg_quote(e($h1Text), '/').'/s', $html);

        $res->assertSee('<title>', false)
            ->assertSee('<meta name="description"', false)
            ->assertSee('<link rel="canonical" href="'.url($url === '/' ? '/' : $url).'"', false)
            ->assertSee('<meta property="og:title"', false)
            ->assertSee('<meta property="og:image"', false)
            // the blog listing stays noindex until its first article is published
            ->assertSee('<meta name="robots" content="'.($url === '/blog' ? 'noindex' : 'index, follow'), false);

        // valid JSON-LD with a @graph
        preg_match('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $json = json_decode($m[1] ?? '', true);
        $this->assertIsArray($json, "Invalid JSON-LD on $url");
        $this->assertSame('https://schema.org', $json['@context']);
        $types = array_column($json['@graph'], '@type');
        $this->assertContains('Physician', $types);
        if ($url !== '/') {
            $this->assertContains('BreadcrumbList', $types);
            $res->assertSee('aria-label="Breadcrumb"', false);
        }
    }

    public function test_every_public_page_has_a_unique_title_and_description(): void
    {
        $titles = $descriptions = [];
        foreach (self::publicUrls() as [$url]) {
            $html = $this->get($url)->getContent();
            preg_match('#<title>(.*?)</title>#s', $html, $t);
            preg_match('#<meta name="description" content="(.*?)">#s', $html, $d);
            $titles[$url] = $t[1];
            $descriptions[$url] = $d[1];
        }
        foreach ($titles as $url => $t) {
            $this->assertLessThanOrEqual(65, mb_strlen(html_entity_decode($t)), "Title too long on $url");
        }
        foreach ($descriptions as $url => $d) {
            $this->assertLessThanOrEqual(160, mb_strlen(html_entity_decode($d)), "Meta description too long on $url");
        }
        $this->assertSame(count($titles), count(array_unique($titles)), 'Duplicate <title> found');
        $this->assertSame(count($descriptions), count(array_unique($descriptions)), 'Duplicate meta description found');
    }

    public function test_procedure_page_has_medical_schema_faq_and_internal_links(): void
    {
        $html = $this->get('/treatments/joint-replacement/knee-replacement')->assertOk()->getContent();
        $this->assertStringContainsString('"@type":"MedicalWebPage"', $html);
        $this->assertStringContainsString('"@type":"MedicalProcedure"', $html);
        $this->assertStringContainsString('"@type":"FAQPage"', $html);
        // links to its category and sibling procedures
        $this->assertStringContainsString('href="'.url('/treatments/joint-replacement').'"', $html);
        $this->assertStringContainsString('href="'.url('/treatments/joint-replacement/hip-replacement').'"', $html);
    }

    public function test_draft_procedure_is_hidden_from_visitors_but_previewable_by_admins(): void
    {
        $this->get('/treatments/sports-injuries/acl-reconstruction')->assertNotFound();

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin)->get('/treatments/sports-injuries/acl-reconstruction')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex', false);
    }

    public function test_draft_procedures_are_not_linked_from_the_homepage(): void
    {
        $this->get('/')->assertOk()->assertDontSee('/treatments/sports-injuries/acl-reconstruction');
    }

    public function test_homepage_has_pausable_self_identification_slides_after_the_hero(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        $this->assertSame(4, substr_count($html, 'aria-roledescription="slide"'));
        $this->assertStringContainsString('Pause slideshow', $html);   // WCAG 2.2.2: auto-moving content can be paused
        $this->assertTrue(strpos($html, 'Does this sound') < strpos($html, 'id="callback"'), 'Slides should come before the callback form');
        $this->assertStringContainsString('Do you now pray on a chair?', $html);
    }

    public function test_site_uses_american_spelling_and_brand(): void
    {
        foreach (['/', '/about', '/treatments', '/treatments/joint-replacement/knee-replacement', '/international-patients', '/patient-guide', '/contact'] as $url) {
            $html = strip_tags($this->get($url)->getContent());
            $this->assertDoesNotMatchRegularExpression('/\b(orthopaedic|orthopaedics|anaesthe\w*|speciality|specialities|centre|programme|travelling|enquiry|enquiries|colour)\b/i', $html, "British spelling on $url");
        }
        $this->get('/')->assertSee('<meta property="og:site_name" content="ZNS Orthopedics">', false)
            ->assertSee('"name":"ZNS Orthopedics"', false)
            ->assertSee('alt="ZNS Orthopedics"', false);
    }

    public function test_old_general_orthopaedics_url_redirects_permanently(): void
    {
        \App\Models\ServiceCategory::where('slug', 'general-orthopedics')->first()->update(['slug' => 'general-orthopaedics']);
        \App\Models\ServiceCategory::where('slug', 'general-orthopaedics')->first()->update(['slug' => 'general-orthopedics']);
        $this->get('/treatments/general-orthopaedics')->assertStatus(301)->assertRedirect(url('/treatments/general-orthopedics'));
    }

    public function test_faqs_are_shown_in_english_and_urdu_on_every_page(): void
    {
        foreach (['/', '/patient-guide', '/treatments/joint-replacement/knee-replacement', '/treatments/joint-replacement/hip-replacement',
            '/treatments/joint-replacement/revision-joint-replacement', '/treatments/sports-injuries/arthroscopy-and-sports-injury-surgery',
            '/treatments/general-orthopedics'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $english = substr_count($html, '<span class="faq-q">');
            $this->assertGreaterThan(0, $english, "No FAQs on $url");
            $this->assertSame($english, substr_count($html, 'class="faq-q-ur"'), "Urdu question missing on $url");
            $this->assertSame($english, substr_count($html, 'class="faq-ur"'), "Urdu answer missing on $url");
        }
    }

    public function test_homepage_shows_the_trust_band_with_verified_points(): void
    {
        $this->get('/')->assertOk()
            ->assertSee('Why patients and families')
            ->assertSee('robotic-assisted joint replacement')
            ->assertSee('Pak Arthroplasty Conference 2023');
    }

    public function test_main_menu_has_the_agreed_items_in_order(): void
    {
        $html = $this->get('/about')->getContent();
        preg_match('#<nav class="nav"[^>]*>(.*?)</nav>#s', $html, $m);
        preg_match_all('#<a href="[^"]*"[^>]*>\s*([^<]+?)\s*(?:<span|</a>)#', preg_replace('#<div class="drop".*?</div>\s*</div>#s', '', $m[1]), $links);
        $this->assertSame(['Home', 'About', 'Treatments', 'International Patients', 'Patient&#039;s Guide', 'Blogs', 'Contact', 'Request a callback'], $links[1]);
    }

    public function test_no_static_robots_file_shadows_the_generated_one(): void
    {
        // A file in public/ is served by the web server before Laravel, hiding the environment-aware rules and sitemap line.
        $this->assertFileDoesNotExist(public_path('robots.txt'));
    }

    public function test_empty_blog_is_kept_out_of_the_sitemap_until_an_article_is_published(): void
    {
        $this->get('/sitemap.xml')->assertDontSee('<loc>'.url('/blog').'</loc>', false);
        \App\Models\Post::query()->first()->forceFill(['is_published' => true, 'published_at' => now()->subDay()])->save();
        \Illuminate\Support\Facades\Cache::flush();
        $this->get('/sitemap.xml')->assertSee('<loc>'.url('/blog').'</loc>', false);
        $this->get('/blog')->assertSee('<meta name="robots" content="index, follow', false);
    }

    public function test_urdu_text_is_not_split_into_broken_characters(): void
    {
        // "م" is the bytes D9 85; 0x85 must not be treated as a line break.
        $this->assertSame([['a', 'ہڈیوں اور جوڑوں کے دیگر مسائل', 'b']], \App\Support\Text::rows('a | ہڈیوں اور جوڑوں کے دیگر مسائل | b'));
        $this->get('/')->assertOk()->assertSee('ہڈیوں اور جوڑوں کے دیگر مسائل')->assertDontSee("\u{FFFD}");
    }

    public function test_procedure_slug_must_belong_to_its_category(): void
    {
        // knee-replacement exists, but not under sports-injuries
        $this->get('/treatments/sports-injuries/knee-replacement')->assertNotFound();
    }

    public function test_unknown_url_returns_custom_404_with_noindex(): void
    {
        $this->get('/this-page-does-not-exist')->assertNotFound()
            ->assertSee("We couldn't find that page", false)
            ->assertSee('noindex', false);
    }

    public function test_reserved_and_invalid_slugs_never_reach_page_controller(): void
    {
        $this->get('/Treatments')->assertNotFound();
        $this->get('/about/extra')->assertNotFound();
    }

    public function test_unpublished_static_page_returns_404(): void
    {
        Page::where('key', 'about')->update(['is_published' => false]);
        $this->get('/about')->assertNotFound();
    }

    public function test_unpublished_category_hides_its_procedures(): void
    {
        ServiceCategory::where('slug', 'joint-replacement')->update(['is_published' => false]);
        $this->get('/treatments/joint-replacement')->assertNotFound();
        $this->get('/treatments/joint-replacement/knee-replacement')->assertNotFound();
    }

    public function test_security_headers_are_sent(): void
    {
        $this->get('/')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    }
}

