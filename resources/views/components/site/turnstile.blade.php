{{--
    Temporary, until made-cms-package checks its forms itself: the widget of
    Cloudflare Turnstile (App\Turnstile). In a form it adds the field
    cf-turnstile-response with a token, which the request of the form has
    Cloudflare check. Most visitors never see it: it only shows when Cloudflare
    wants them to click. The script loads once, also with two forms on a page.
--}}
@props(['siteKey'])

<div {{ $attributes->class(['cf-turnstile']) }} data-sitekey="{{ $siteKey }}" data-theme="light" data-language="nl" data-size="flexible" data-appearance="interaction-only"></div>
@once
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endonce
