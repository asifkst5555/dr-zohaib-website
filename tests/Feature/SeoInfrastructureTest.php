<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Procedure;
use App\Models\Redirect;
use App\Models\ServiceCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoInfrastructureTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_sitemap_lists_only_published_indexable_pages(): void
    {
        $res = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $xml = simplexml_load_string($res->getContent());
        $this->assertNotFalse($xml, 'Sitemap is not valid XML');
        $locs = [];
        foreach ($xml->url as $u) {
            $locs[] = (string) $u->loc;
        }

        $this->assertContains(url('/'), $locs);
        $this->assertContains(url('/treatments/joint-replacement'), $locs);
        $this->assertContains(url('/treatments/joint-replacement/knee-replacement'), $locs);
        $this->assertContains(url('/about'), $locs);
        // drafts excluded
        $this->assertNotContains(url('/treatments/sports-injuries/acl-reconstruction'), $locs);
        $this->assertNotContains(url('/blog/when-is-knee-replacement-necessary'), $locs);
        // every entry has a lastmod
        foreach ($xml->url as $u) {
            $this->assertNotEmpty((string) $u->lastmod);
        }
    }

    public function test_noindex_pages_are_left_out_of_the_sitemap(): void
    {
        $knee = Procedure::where('slug', 'knee-replacement')->first();
        $knee->saveSeo(['robots_index' => false]);

        $this->get('/sitemap.xml')->assertDontSee(url('/treatments/joint-replacement/knee-replacement'));
        $this->get('/treatments/joint-replacement/knee-replacement')->assertSee('content="noindex', false);
    }

    public function test_published_posts_appear_in_sitemap_and_link_to_treatments(): void
    {
        $post = Post::where('slug', 'when-is-knee-replacement-necessary')->first();
        $post->update(['is_published' => true]);

        $this->get('/sitemap.xml')->assertSee(url('/blog/when-is-knee-replacement-necessary'));
        $this->get('/blog/when-is-knee-replacement-necessary')->assertOk()
            ->assertSee('"@type":"BlogPosting"', false)
            ->assertSee(url('/treatments/joint-replacement/knee-replacement'), false);
        // and the procedure links back to the article
        $this->get('/treatments/joint-replacement/knee-replacement')->assertSee(url('/blog/when-is-knee-replacement-necessary'), false);
    }

    public function test_robots_txt_blocks_everything_outside_production(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
    }

    public function test_robots_txt_in_production_references_sitemap(): void
    {
        $this->app['env'] = 'production';
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('Sitemap: '.url('/sitemap.xml'));
    }

    public function test_changing_a_procedure_slug_creates_a_301_redirect(): void
    {
        $knee = Procedure::where('slug', 'knee-replacement')->first();
        $knee->update(['slug' => 'knee-replacement-surgery']);

        $this->get('/treatments/joint-replacement/knee-replacement')
            ->assertStatus(301)
            ->assertRedirect('/treatments/joint-replacement/knee-replacement-surgery');
        $this->get('/treatments/joint-replacement/knee-replacement-surgery')->assertOk();
    }

    public function test_changing_a_category_slug_redirects_the_category_and_all_its_procedures(): void
    {
        ServiceCategory::where('slug', 'joint-replacement')->first()->update(['slug' => 'hip-and-knee']);

        $this->get('/treatments/joint-replacement')->assertStatus(301)->assertRedirect('/treatments/hip-and-knee');
        $this->get('/treatments/joint-replacement/hip-replacement')->assertStatus(301)->assertRedirect('/treatments/hip-and-knee/hip-replacement');
    }

    public function test_redirects_do_not_chain_or_loop(): void
    {
        Redirect::record('/a', '/b');
        Redirect::record('/b', '/c');      // /a should now point straight to /c
        $this->assertSame('/c', Redirect::where('from_path', '/a')->value('to_path'));

        Redirect::record('/c', '/a');      // would loop: /a -> /c -> /a
        $this->assertNull(Redirect::where('from_path', '/a')->first());
    }

    public function test_query_string_is_kept_on_redirect(): void
    {
        Redirect::record('/old-page', '/contact');
        $this->get('/old-page?utm_source=x')->assertStatus(301)->assertRedirect('/contact?utm_source=x');
    }

    public function test_paginated_or_filtered_blog_points_canonical_to_main_blog(): void
    {
        $this->get('/blog?category=Joint%20Replacement')
            ->assertSee('<link rel="canonical" href="'.url('/blog').'"', false)
            ->assertSee('content="noindex', false);
    }
}
