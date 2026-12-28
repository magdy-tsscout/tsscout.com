<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ContactSpamProtectionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        config([
            'cache.default' => 'array',
            'services.api.url' => 'https://support.test/api',
            'services.turnstile.site_key' => 'site',
            'services.turnstile.secret_key' => 'secret',
        ]);
    }

    private function fakeHttp(bool $turnstilePasses = true): void
    {
        Http::fake([
            'challenges.cloudflare.com/*' => Http::response(['success' => $turnstilePasses]),
            'support.test/*' => Http::response(['message' => 'Sent']),
        ]);
    }

    private function send(array $overrides = [])
    {
        return $this->postJson('/api/contact-us', array_merge([
            'name' => 'Sam',
            'subject' => 'Question',
            'email' => 'sam@example.com',
            'message' => 'Hello, see https://example.com/item',
            'website_url' => '',
            'cf-turnstile-response' => 'token',
        ], $overrides));
    }

    public function test_valid_message_is_forwarded_without_the_spam_fields(): void
    {
        $this->fakeHttp();

        $this->send()->assertOk()->assertJson(['success' => true, 'message' => 'Sent']);

        Http::assertSent(fn (Request $r) => str_contains($r->url(), 'siteverify')
            && $r['secret'] === 'secret' && $r['response'] === 'token');
        Http::assertSent(fn (Request $r) => $r->url() === 'https://support.test/api/support'
            && array_keys($r->data()) === ['name', 'subject', 'email', 'message']);
    }

    public function test_honeypot_submission_looks_successful_but_is_dropped(): void
    {
        $this->fakeHttp();

        $this->send(['website_url' => 'https://spam.test'])->assertOk()->assertJson(['success' => true]);

        Http::assertNothingSent();
    }

    public function test_missing_token_is_rejected(): void
    {
        $this->fakeHttp();

        $this->send(['cf-turnstile-response' => ''])->assertJsonValidationErrors('cf-turnstile-response');

        Http::assertNothingSent();
    }

    public function test_failed_turnstile_check_is_rejected(): void
    {
        $this->fakeHttp(turnstilePasses: false);

        $this->send()->assertJsonValidationErrors('cf-turnstile-response');

        Http::assertSentCount(1);
    }

    public function test_turnstile_is_skipped_until_keys_are_set(): void
    {
        config(['services.turnstile.secret_key' => null]);
        $this->fakeHttp();

        $this->send(['cf-turnstile-response' => ''])->assertOk();

        Http::assertSentCount(1);
    }

    #[DataProvider('spam')]
    public function test_spam_content_is_rejected(string $field, string $value): void
    {
        $this->fakeHttp();

        $this->send([$field => $value])->assertJsonValidationErrors($field);

        Http::assertNothingSent();
    }

    public static function spam(): array
    {
        return [
            'link in name' => ['name', 'Win https://spam.test'],
            'link in subject' => ['subject', 'www.spam.test'],
            'html link' => ['message', '<a href="https://spam.test">x</a>'],
            'bbcode link' => ['message', '[url=https://spam.test]x[/url]'],
            'too many links' => ['message', str_repeat('https://www.spam.test ', 6)],
        ];
    }

    public function test_five_links_are_allowed(): void
    {
        $this->fakeHttp();

        $this->send(['message' => str_repeat('https://www.example.com/item ', 5)])->assertOk();
    }
}
