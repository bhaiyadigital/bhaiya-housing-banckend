<?php

namespace Tests\Feature;

use App\Models\Contact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * The Customer and Landowner contact forms are protected by reCAPTCHA v3 like the floating
 * enquiry form. Google and Facebook are faked, nothing leaves the machine.
 */
class ContactRecaptchaTest extends TestCase
{
    use RefreshDatabase;

    private const VERIFY = 'www.google.com/recaptcha/api/siteverify';

    private function customer(array $extra = []): array
    {
        return array_merge(['name' => 'Rahim', 'phone' => '01712345678', 'subject' => 'Flat', 'message' => 'Hello'], $extra);
    }

    private function landowner(array $extra = []): array
    {
        return array_merge(['name' => 'Karim', 'phone' => '01812345678', 'locality' => 'Uttara', 'land_category' => 'Residential', 'message' => 'Land'], $extra);
    }

    private function google(array $result): void
    {
        Http::fake([self::VERIFY => Http::response($result, 200), '*' => Http::response(['ok' => true], 200)]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.recaptcha.secret_key' => 'test-secret']);
    }

    public function test_customer_form_is_saved_when_recaptcha_passes(): void
    {
        $this->google(['success' => true, 'score' => 0.9, 'action' => 'customer_contact']);

        $this->post(route('contact.store'), $this->customer(['g-recaptcha-response' => 'tok']))->assertSessionHasNoErrors();

        $this->assertSame(1, Contact::where('type', 'customer')->count());
        Http::assertSent(fn($r) => str_contains($r->url(), 'recaptcha/api/siteverify') && $r['response'] === 'tok');
    }

    public function test_customer_form_without_a_token_is_rejected_and_not_saved(): void
    {
        $this->google(['success' => true, 'score' => 0.9, 'action' => 'customer_contact']);

        $this->post(route('contact.store'), $this->customer())->assertSessionHasErrors('g-recaptcha-response');

        $this->assertSame(0, Contact::count());
    }

    public function test_low_score_is_rejected(): void
    {
        $this->google(['success' => true, 'score' => 0.2, 'action' => 'customer_contact']);

        $this->post(route('contact.store'), $this->customer(['g-recaptcha-response' => 'tok']))->assertSessionHasErrors('g-recaptcha-response');
        $this->assertSame(0, Contact::count());
    }

    public function test_token_made_for_another_form_is_rejected(): void
    {
        $this->google(['success' => true, 'score' => 0.9, 'action' => 'inquiry_submit']);

        $this->post(route('contact.store'), $this->customer(['g-recaptcha-response' => 'tok']))->assertSessionHasErrors('g-recaptcha-response');
        $this->assertSame(0, Contact::count());
    }

    public function test_failed_google_answer_is_rejected(): void
    {
        $this->google(['success' => false, 'error-codes' => ['invalid-input-response']]);

        $this->post(route('contact.store'), $this->customer(['g-recaptcha-response' => 'bad']))->assertSessionHasErrors('g-recaptcha-response');
        $this->assertSame(0, Contact::count());
    }

    public function test_landowner_form_is_protected_too(): void
    {
        $this->google(['success' => true, 'score' => 0.9, 'action' => 'landowner_contact']);

        $this->post(route('landowner.store'), $this->landowner())->assertSessionHasErrors('g-recaptcha-response');
        $this->assertSame(0, Contact::count());

        $this->post(route('landowner.store'), $this->landowner(['g-recaptcha-response' => 'tok']))->assertSessionHasNoErrors();
        $this->assertSame(1, Contact::where('type', 'landowner')->count());
    }

    public function test_real_enquiry_is_not_lost_when_google_cannot_be_reached(): void
    {
        Http::fake([self::VERIFY => fn() => throw new ConnectionException('down'), '*' => Http::response(['ok' => true], 200)]);

        $this->post(route('contact.store'), $this->customer(['g-recaptcha-response' => 'tok']))->assertSessionHasNoErrors();
        $this->assertSame(1, Contact::count());
    }

    public function test_check_is_skipped_when_no_secret_is_configured(): void
    {
        config(['services.recaptcha.secret_key' => null]);
        Http::fake(['*' => Http::response(['ok' => true], 200)]);

        $this->post(route('contact.store'), $this->customer())->assertSessionHasNoErrors();
        $this->assertSame(1, Contact::count());
        Http::assertNotSent(fn($r) => str_contains($r->url(), 'recaptcha'));
    }
}
