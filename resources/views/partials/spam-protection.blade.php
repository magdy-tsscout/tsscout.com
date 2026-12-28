{{-- Honeypot: hidden from people, so only bots fill it in --}}
<div style="position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden;" aria-hidden="true">
    <label>Leave this field empty
        <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
    </label>
</div>

@if (\App\Rules\Turnstile::enabled())
    <div class="col-md-12 mb-4">
        <div class="cf-turnstile" data-sitekey="{{ config('services.turnstile.site_key') }}" data-theme="light" data-size="flexible"></div>
    </div>
    @once
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endonce
@endif
