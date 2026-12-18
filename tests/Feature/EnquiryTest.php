<?php

namespace Tests\Feature;

use App\Mail\NewEnquiry;
use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class EnquiryTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'type' => 'symptom_callback',
            'name' => 'Ahmad Raza',
            'phone' => '0300 1234567',
            'concern' => 'Knee pain',
            'message' => 'My knee hurts on stairs.',
            'consent' => '1',
            'website' => '',
            'started_at' => now()->subMinute()->timestamp,
        ], $overrides);
    }

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('enquiries');
    }

    public function test_valid_symptom_callback_is_stored(): void
    {
        $this->from('/')->post('/enquiries', $this->payload())
            ->assertRedirect(url('/').'#enquiry-sent')
            ->assertSessionHas('enquiry_sent');

        $e = Enquiry::sole();
        $this->assertSame('symptom_callback', $e->type);
        $this->assertSame('Knee pain', $e->concern);
        $this->assertSame('new', $e->status);
        $this->assertNotNull($e->ip_address);
    }

    public function test_consultation_call_with_preferred_time_is_stored(): void
    {
        $this->post('/enquiries', $this->payload(['type' => 'consultation_call', 'concern' => null, 'preferred_day' => 'Tuesday', 'preferred_time' => 'Morning']))
            ->assertSessionHasNoErrors();
        $this->assertSame('Tuesday', Enquiry::sole()->preferred_day);
    }

    public function test_html_is_stripped_from_free_text(): void
    {
        $this->post('/enquiries', $this->payload(['name' => '<b>Ali</b>', 'message' => '<script>alert(1)</script>Hello']));
        $e = Enquiry::sole();
        $this->assertSame('Ali', $e->name);
        $this->assertStringNotContainsString('<script>', $e->message);
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->post('/enquiries', $this->payload(['phone' => 'call me', 'name' => '', 'consent' => null, 'concern' => null]))
            ->assertSessionHasErrors(['phone', 'name', 'consent', 'concern']);
        $this->assertSame(0, Enquiry::count());
    }

    public function test_unknown_choice_values_are_rejected(): void
    {
        $this->post('/enquiries', $this->payload(['type' => 'hack', 'preferred_day' => 'Sunday']))
            ->assertSessionHasErrors(['type']);
    }

    public function test_honeypot_and_instant_submission_are_blocked(): void
    {
        $this->post('/enquiries', $this->payload(['website' => 'http://spam.example']))->assertSessionHasErrors('website');
        $this->post('/enquiries', $this->payload(['started_at' => now()->timestamp]))->assertSessionHasErrors('website');
        $this->assertSame(0, Enquiry::count());
    }

    public function test_enquiries_are_rate_limited(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->post('/enquiries', $this->payload())->assertRedirect();
        }
        $this->post('/enquiries', $this->payload())->assertStatus(429);
        $this->assertSame(3, Enquiry::count());
    }

    public function test_assistant_is_emailed_when_notification_address_is_set(): void
    {
        Mail::fake();
        Setting::put(['enquiry_notify_email' => 'assistant@example.com']);

        $this->post('/enquiries', $this->payload());

        Mail::assertSent(NewEnquiry::class, fn ($m) => $m->hasTo('assistant@example.com'));
    }

    public function test_csrf_token_is_required_outside_tests(): void
    {
        // Laravel disables CSRF checks in tests; make sure the form includes the token.
        $this->get('/')->assertSee('name="_token"', false);
    }
}
