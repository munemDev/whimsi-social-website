<?php

namespace Tests\Feature;

use App\Mail\InquiryAcknowledgement;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class InquiryTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function payload(array $overrides = []): array
    {
        return $overrides + [
            'first_name' => 'Test',
            'last_name' => 'Person',
            'email' => 'test.person@example.com',
            'phone' => '+1 555 0100',
            'company' => 'Sample Co',
            'website' => 'sample.example',
            'budget' => array_key_first(config('content.form.budgets')),
            'message' => 'We need help with social.',
            'consent' => '1',
            'source_page' => 'contact',
        ];
    }

    public function test_submission_is_saved_and_both_emails_are_sent(): void
    {
        Mail::fake();

        $this->post('/contact', $this->payload())->assertRedirect()->assertSessionHas('inquiry_success');

        $inquiry = Inquiry::sole();
        $this->assertSame('test.person@example.com', $inquiry->email);
        $this->assertSame('https://sample.example', $inquiry->website);
        $this->assertSame('new', $inquiry->status);
        $this->assertNotNull($inquiry->admin_notified_at);
        $this->assertNotNull($inquiry->acknowledged_at);

        Mail::assertSent(InquiryReceived::class, fn ($m) => $m->hasTo(config('brand.inquiry_recipient')));
        Mail::assertSent(InquiryAcknowledgement::class, fn ($m) => $m->hasTo('test.person@example.com'));
    }

    public function test_ajax_submission_returns_json(): void
    {
        Mail::fake();
        $this->postJson('/contact', $this->payload())->assertOk()->assertJsonStructure(['message']);
        $this->assertDatabaseCount('inquiries', 1);
    }

    public function test_invalid_and_spam_submissions_are_rejected(): void
    {
        Mail::fake();
        $this->postJson('/contact', $this->payload(['email' => 'nope', 'consent' => null]))
            ->assertStatus(422)->assertJsonValidationErrors(['email', 'consent']);
        $this->postJson('/contact', $this->payload(['company_url' => 'http://spam.test']))->assertStatus(422);
        $this->assertDatabaseCount('inquiries', 0);
        Mail::assertNothingSent();
    }

    public function test_admin_requires_login(): void
    {
        $this->get('/admin/inquiries')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_admin_can_view_update_and_export(): void
    {
        Mail::fake();
        $this->post('/contact', $this->payload());
        $inquiry = Inquiry::sole();
        $admin = User::factory()->create();

        $this->actingAs($admin)->get('/admin/inquiries')->assertOk()->assertSee('Test Person');
        $this->actingAs($admin)->get("/admin/inquiries/{$inquiry->id}")->assertOk()->assertSee('We need help with social.');
        $this->assertSame('read', $inquiry->fresh()->status);

        $this->actingAs($admin)->patch("/admin/inquiries/{$inquiry->id}", ['status' => 'contacted', 'admin_notes' => 'Called back'])
            ->assertRedirect();
        $this->assertSame('contacted', $inquiry->fresh()->status);

        $csv = $this->actingAs($admin)->get('/admin/inquiries/export');
        $csv->assertOk();
        $this->assertStringContainsString('test.person@example.com', $csv->streamedContent());
    }
}
