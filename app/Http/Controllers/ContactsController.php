<?php

namespace App\Http\Controllers;

use App\Rules\Turnstile;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContactsController extends Controller
{
    private const MAX_LINKS = 5;

    private string $send_to;
    public function __construct() {
        $this->send_to = config('mail.send_to');
    }


    public function store(Request $request)
    {
        // Honeypot: people never see this field. Report success so bots don't adapt.
        if ($request->filled('website_url')) {
            Log::info('Contact form: honeypot submission dropped.');

            return response()->json([
                'success' => true,
                'message' => 'Contact form submitted successfully.',
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', $this->withoutLinks()],
            'subject' => ['required', 'string', 'max:255', $this->withoutLinks()],
            'email' => 'required|email|max:255',
            'message' => ['required', 'string', 'max:5000', $this->notSpam()],
        ]);

        // Checked last because each token can only be verified once
        if (Turnstile::enabled()) {
            $request->validate(
                ['cf-turnstile-response' => ['bail', 'required', 'string', 'max:2048', new Turnstile]],
                ['cf-turnstile-response.required' => 'Please complete the security check.'],
            );
        }

        $apiUrl = rtrim((string) config('services.api.url'), '/');

        if ($apiUrl === '') {
            return response()->json([
                'success' => false,
                'message' => 'Support service is not configured.',
            ], 500);
        }

        $response = Http::asForm()
            ->acceptJson()
            ->withHeaders([
                'X-Requested-With' => 'XMLHttpRequest',
                'API-KEY' => (string) env('API_KEY'),
                'API-SECRET' => (string) env('API_SECRET'),
            ])
            ->post($apiUrl . '/support', $validated);

        if ($response->successful()) {
            return response()->json([
                'success' => true,
                'message' => data_get($response->json(), 'message', 'Contact form submitted successfully.'),
            ]);
        }

        if ($response->status() === 422) {
            return response()->json([
                'success' => false,
                'errors' => data_get($response->json(), 'errors', []),
                'message' => data_get($response->json(), 'message', 'Validation failed.'),
            ], 422);
        }

        return response()->json([
            'success' => false,
            'message' => data_get($response->json(), 'message', 'Failed to submit contact form.'),
        ], $response->status() >= 400 ? $response->status() : 500);
    }

    private function withoutLinks(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) {
            if (is_string($value) && preg_match('~https?://|www\.~i', $value)) {
                $fail("Please remove links from the {$attribute} field.");
            }
        };
    }

    private function notSpam(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) {
            if (! is_string($value)) {
                return;
            }

            // HTML and BBCode links are typical of spam bots, not people
            if (preg_match('~<a\s[^>]*href|\[(url|link)[=\]]~i', $value)) {
                $fail('Please use plain text links in your message.');
            } elseif (preg_match_all('~https?://|(?<!//)www\.~i', $value) > self::MAX_LINKS) {
                $fail('Please include no more than '.self::MAX_LINKS.' links in your message.');
            }
        };
    }
}
