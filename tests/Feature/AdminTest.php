<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Page;
use App\Models\Procedure;
use App\Models\ServiceCategory;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function admin(): User
    {
        $u = User::factory()->create(['password' => 'secret-pass-123']);
        $u->forceFill(['is_admin' => true])->save();

        return $u;
    }

    public static function adminPages(): array
    {
        return [['/admin'], ['/admin/enquiries'], ['/admin/pages'], ['/admin/categories'], ['/admin/procedures'], ['/admin/posts'],
            ['/admin/faqs'], ['/admin/testimonials'], ['/admin/locations'], ['/admin/settings'], ['/admin/redirects'],
            ['/admin/categories/create'], ['/admin/procedures/create'], ['/admin/posts/create'], ['/admin/faqs/create'],
            ['/admin/testimonials/create'], ['/admin/locations/create']];
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('noindex', false);
    }

    public function test_non_admin_users_are_forbidden(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
    }

    public function test_only_admins_can_log_in(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass-123']);
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'secret-pass-123'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $admin = $this->admin();
        $this->post('/admin/login', ['email' => $admin->email, 'password' => 'secret-pass-123'])->assertRedirect('/admin');
        $this->assertAuthenticatedAs($admin);
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('adminPages')]
    public function test_admin_screens_render(string $url): void
    {
        $this->actingAs($this->admin())->get($url)->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_admin_edit_screens_render_for_every_record_type(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin);
        foreach (Page::all() as $p) {
            $this->get(route('admin.pages.edit', $p))->assertOk();
        }
        $this->get(route('admin.categories.edit', ServiceCategory::first()))->assertOk();
        $this->get(route('admin.procedures.edit', Procedure::first()))->assertOk();
        $e = Enquiry::create(['type' => 'contact', 'name' => 'Test', 'phone' => '03001234567']);
        $this->get(route('admin.enquiries.show', $e))->assertOk()->assertSee('03001234567');
    }

    public function test_admin_can_edit_procedure_content_and_seo(): void
    {
        $proc = Procedure::where('slug', 'hip-replacement')->first();
        $this->actingAs($this->admin())->put(route('admin.procedures.update', $proc), [
            'service_category_id' => $proc->service_category_id,
            'title' => 'Hip Replacement',
            'slug' => 'hip-replacement',
            'h1' => 'Hip Replacement Surgery in Faisalabad',
            'icon' => 'hip',
            'who_text' => "Groin pain\nLimping",
            'risks_text' => "Infection\nBlood clots",
            'is_published' => '1',
            'seo' => ['meta_title' => 'A brand new unique hip title', 'meta_description' => 'A brand new unique description.', 'robots_index' => '1', 'robots_follow' => '1'],
        ])->assertSessionHasNoErrors();

        $this->get('/treatments/joint-replacement/hip-replacement')
            ->assertSee('<title>A brand new unique hip title</title>', false)
            ->assertSee('Hip Replacement Surgery in Faisalabad')
            ->assertSee('Risks &amp; limitations', false)
            ->assertSee('Blood clots');
    }

    public function test_duplicate_seo_titles_and_descriptions_are_rejected(): void
    {
        $knee = Procedure::where('slug', 'knee-replacement')->with('seo')->first();
        $hip = Procedure::where('slug', 'hip-replacement')->first();

        $this->actingAs($this->admin())->put(route('admin.procedures.update', $hip), [
            'service_category_id' => $hip->service_category_id, 'title' => 'Hip', 'slug' => 'hip-replacement', 'icon' => 'hip',
            'seo' => ['meta_title' => $knee->seo->meta_title, 'meta_description' => $knee->seo->meta_description],
        ])->assertSessionHasErrors(['seo.meta_title', 'seo.meta_description']);
    }

    public function test_slugs_are_validated(): void
    {
        $hip = Procedure::where('slug', 'hip-replacement')->first();
        $this->actingAs($this->admin())->put(route('admin.procedures.update', $hip), [
            'service_category_id' => $hip->service_category_id, 'title' => 'Hip', 'slug' => 'Bad Slug!', 'icon' => 'hip',
        ])->assertSessionHasErrors('slug');

        $page = Page::where('key', 'about')->first();
        $this->put(route('admin.pages.update', $page), ['title' => 'About', 'h1' => 'About', 'slug' => 'treatments'])
            ->assertSessionHasErrors('slug');
    }

    public function test_admin_can_create_category_and_procedure_and_publish_them(): void
    {
        $this->actingAs($this->admin());
        $this->post(route('admin.categories.store'), [
            'title' => 'Spine Care', 'slug' => 'spine-care', 'icon' => 'bone', 'is_published' => '1',
        ])->assertSessionHasNoErrors();
        $cat = ServiceCategory::where('slug', 'spine-care')->firstOrFail();

        $this->post(route('admin.procedures.store'), [
            'service_category_id' => $cat->id, 'title' => 'Disc Surgery', 'slug' => 'disc-surgery', 'icon' => 'bone',
            'summary' => 'Summary text', 'is_published' => '1',
        ])->assertSessionHasNoErrors();

        $this->get('/treatments/spine-care/disc-surgery')->assertOk()->assertSee('Disc Surgery');
        $this->get('/sitemap.xml')->assertSee(url('/treatments/spine-care/disc-surgery'));
        $this->get('/')->assertSee('Spine Care');
    }

    public function test_reserved_category_slug_is_rejected(): void
    {
        $this->actingAs($this->admin())->post(route('admin.categories.store'), ['title' => 'X', 'slug' => 'admin', 'icon' => 'bone'])
            ->assertSessionHasErrors('slug');
    }

    public function test_homepage_content_is_editable(): void
    {
        $home = Page::where('key', 'home')->first();
        $this->actingAs($this->admin())->put(route('admin.pages.update', $home), [
            'title' => 'Home', 'h1' => "Don't let joint pain limit your life.",
            'content' => ['hero' => ['sub' => 'An edited sub-heading for testing.']],
        ])->assertSessionHasNoErrors();

        $this->get('/')->assertSee('An edited sub-heading for testing.')
            ->assertSee('Start with a free call');   // other sections keep their content
    }

    public function test_joint_replacement_count_shows_only_when_entered(): void
    {
        $this->get('/')->assertSee('Meet <em>your doctor</em>', false)->assertDontSee('Joint replacements performed');

        $home = Page::where('key', 'home')->first();
        $this->actingAs($this->admin())->put(route('admin.pages.update', $home), [
            'title' => 'Home', 'h1' => "Don't let joint pain limit your life.",
            'content' => ['meet' => ['surgeries' => '500+']],
        ])->assertSessionHasNoErrors();

        $this->get('/')->assertSeeInOrder(['500+', 'Joint replacements performed']);
    }

    public function test_every_faq_has_urdu_and_admin_requires_it(): void
    {
        $this->assertSame(0, \App\Models\Faq::where(fn ($q) => $q->whereNull('ur_question')->orWhere('ur_question', '')
            ->orWhereNull('ur_answer')->orWhere('ur_answer', ''))->count(), 'Every seeded FAQ needs Urdu');

        $this->actingAs($this->admin())->post(route('admin.faqs.store'), [
            'target' => 'general', 'question' => 'A new question?', 'answer' => 'An answer.',
        ])->assertSessionHasErrors(['ur_question', 'ur_answer']);
    }

    public function test_testimonial_cannot_be_approved_without_consent(): void
    {
        $this->actingAs($this->admin())->post(route('admin.testimonials.store'), [
            'patient_name' => 'A.K.', 'quote' => 'Very helpful.', 'consent_confirmed' => '0', 'is_approved' => '1',
        ])->assertSessionHasErrors('is_approved');

        $this->post(route('admin.testimonials.store'), [
            'patient_name' => 'A.K.', 'quote' => 'Explained everything clearly.', 'consent_confirmed' => '1', 'is_approved' => '1',
        ])->assertSessionHasNoErrors();
        $this->assertTrue(Testimonial::sole()->is_approved);
        $this->get('/')->assertSee('Explained everything clearly.');
    }

    public function test_uploaded_images_are_stored_as_webp(): void
    {
        Storage::fake('public');
        $proc = Procedure::where('slug', 'hip-replacement')->first();
        $this->actingAs($this->admin())->put(route('admin.procedures.update', $proc), [
            'service_category_id' => $proc->service_category_id, 'title' => 'Hip Replacement', 'slug' => 'hip-replacement', 'icon' => 'hip',
            'is_published' => '1',
            'image' => UploadedFile::fake()->image('hip.jpg', 2400, 1600),
            'image_alt' => 'Surgeon explaining a hip X-ray',
        ])->assertSessionHasNoErrors();

        $proc->refresh();
        $this->assertStringEndsWith('.webp', $proc->image_path);
        Storage::disk('public')->assertExists($proc->image_path);
        [$w] = getimagesizefromstring(Storage::disk('public')->get($proc->image_path));
        $this->assertSame(1600, $w);
        $this->get('/treatments/joint-replacement/hip-replacement')->assertSee('alt="Surgeon explaining a hip X-ray"', false);
    }

    public function test_enquiry_status_can_be_updated(): void
    {
        $e = Enquiry::create(['type' => 'contact', 'name' => 'Test', 'phone' => '03001234567']);
        $this->actingAs($this->admin())->patch(route('admin.enquiries.update', $e), ['status' => 'contacted', 'admin_notes' => 'Called back'])
            ->assertSessionHasNoErrors();
        $this->assertSame('contacted', $e->fresh()->status);
        $this->assertNotNull($e->fresh()->contacted_at);
    }

    public function test_settings_update_contact_details_and_video(): void
    {
        $this->actingAs($this->admin())->put(route('admin.settings.update'), [
            'doctor_name' => 'Dr. Zohaib Nadeem Sial',
            'whatsapp' => '+92 300 1234567',
            'intro_video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'stethoscope_cursor' => '0',
        ])->assertSessionHasNoErrors();

        $this->get('/')->assertSee('https://wa.me/923001234567', false)
            ->assertSee('Play video', false)
            ->assertDontSee('class="steth-cursor"', false);
    }
}
