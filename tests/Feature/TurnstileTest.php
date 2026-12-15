<?php

use App\Turnstile\Exceptions\TurnstileUnavailable;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Made\CmsPackage\Content\Models\Page;

/*
 * Temporary, like App\Turnstile: Cloudflare Turnstile on the contact form, until made-cms-package checks its forms
 * itself. The keys are Cloudflare's test keys.
 */

beforeEach(function () {
    $this->withoutVite();
    Mail::fake();
    Http::preventStrayRequests();
    config([
        'services.turnstile.site_key' => '1x00000000000000000000AA',
        'services.turnstile.secret_key' => '1x0000000000000000000000000000000AA',
    ]);

    publishStrips(Page::factory()->published()->at('/contact')->create(['title' => 'Contact']), [
        ['contact', ['ontvanger' => 'development']],
    ]);

    $this->strip = htmlOf($this->get('/contact')->getContent())->querySelector('.contact')?->getAttribute('data-cms-strip');
});

/**
 * The contact form of the page /contact, filled in, with the token the Turnstile widget put in it.
 *
 * @param  array<string, mixed>  $changes
 * @return array<string, mixed>
 */
function formWithTurnstileToken(array $changes = []): array
{
    return [
        'strip' => test()->strip,
        'ontvanger' => 'development',
        'naam' => 'Sanne de Vries',
        'email' => 'sanne@bedrijf.nl',
        'bericht' => 'Kunnen jullie onze site bouwen?',
        'website' => '',
        'cf-turnstile-response' => 'XXXX.DUMMY.TOKEN.XXXX',
        ...$changes,
    ];
}

/**
 * Cloudflare's answer to the question whether a person filled in the form.
 *
 * @param  list<string>  $errorCodes
 */
function turnstileAnswers(bool $success, array $errorCodes = []): void
{
    Http::fake(['challenges.cloudflare.com/*' => Http::response(['success' => $success, 'error-codes' => $errorCodes])]);
}

test('every contact form carries the widget with the site key, and the page loads its script once', function () {
    publishStrips(Page::factory()->published()->at('/twee-formulieren')->create(['title' => 'Twee formulieren']), [['contact'], ['contact']]);

    $page = htmlOf($this->get('/twee-formulieren')->getContent());
    $widgets = $page->querySelectorAll('.contactform .cf-turnstile');

    expect($widgets)->toHaveCount(2)
        ->and($widgets->item(0)->getAttribute('data-sitekey'))->toBe('1x00000000000000000000AA')
        ->and($page->querySelectorAll('script[src^="https://challenges.cloudflare.com/turnstile/"]'))->toHaveCount(1);
});

test('without both keys there is no widget, and a message goes out without asking Cloudflare', function (?string $siteKey, ?string $secretKey) {
    config(['services.turnstile.site_key' => $siteKey, 'services.turnstile.secret_key' => $secretKey]);

    $page = htmlOf($this->get('/contact')->getContent());

    expect($page->querySelector('.cf-turnstile'))->toBeNull()
        ->and($page->querySelector('script[src^="https://challenges.cloudflare.com/"]'))->toBeNull();

    $this->from('/contact')->post(route('contact.send'), formWithTurnstileToken(['cf-turnstile-response' => '']))
        ->assertSessionHasNoErrors();

    Mail::assertSentCount(1);
    Http::assertNothingSent();
})->with([
    'no keys' => [null, null],
    'only the site key' => ['1x00000000000000000000AA', ''],
    'only the secret key' => ['', '1x0000000000000000000000000000000AA'],
]);

test('a message goes out once Cloudflare says a person filled in the form', function () {
    turnstileAnswers(success: true);

    $this->from('/contact')->post(route('contact.send'), formWithTurnstileToken())->assertSessionHasNoErrors();

    Mail::assertSentCount(1);
    Http::assertSent(fn (Request $request): bool => $request->url() === 'https://challenges.cloudflare.com/turnstile/v0/siteverify'
        && $request->isForm()
        && $request['secret'] === '1x0000000000000000000000000000000AA'
        && $request['response'] === 'XXXX.DUMMY.TOKEN.XXXX');
});

test('a form Cloudflare does not trust sends nothing; the visitor keeps the message and can mail directly', function () {
    Exceptions::fake();
    turnstileAnswers(success: false, errorCodes: ['invalid-input-response']);

    $page = htmlOf($this->followingRedirects()->from('/contact')->post(route('contact.send'), formWithTurnstileToken())->getContent());

    Mail::assertNothingSent();
    Exceptions::assertNothingReported();

    expect(textsOf($page, '.contactform [role="alert"]'))->toBe([
        'We konden niet nagaan of je bericht van een mens komt. Probeer het nog eens. Of mail ons direct op info@made-foryou.nl.',
    ])
        ->and($page->querySelector('.contactform textarea[name="bericht"]')->textContent)->toBe('Kunnen jullie onze site bouwen?');
});

test('a form without a token sends nothing, without asking Cloudflare', function (mixed $token) {
    $this->from('/contact')->post(route('contact.send'), formWithTurnstileToken(['cf-turnstile-response' => $token]))
        ->assertSessionHasErrors('formulier');

    Mail::assertNothingSent();
    Http::assertNothingSent();
})->with([
    'empty' => [''],
    'not text' => [['XXXX.DUMMY.TOKEN.XXXX']],
    'longer than Cloudflare makes them' => [str_repeat('x', 2049)],
]);

test('when Cloudflare cannot check the form, that is reported and nothing is sent', function (Closure $answer) {
    Exceptions::fake();
    $answer();

    $this->from('/contact')->post(route('contact.send'), formWithTurnstileToken())
        ->assertSessionHasErrors('formulier');

    Mail::assertNothingSent();
    Exceptions::assertReported(TurnstileUnavailable::class);
})->with([
    'not reached' => [fn () => Http::fake(['challenges.cloudflare.com/*' => Http::failedConnection()])],
    'a server error' => [fn () => Http::fake(['challenges.cloudflare.com/*' => Http::response('', 500)])],
    'the secret key turned down' => [fn () => turnstileAnswers(success: false, errorCodes: ['invalid-input-secret'])],
]);

test('Cloudflare is only asked when the rest of the form is right', function (array $changes) {
    $this->from('/contact')->post(route('contact.send'), formWithTurnstileToken($changes))
        ->assertSessionHasErrors();

    Mail::assertNothingSent();
    Http::assertNothingSent();
})->with([
    'a field only a bot fills in' => [['website' => 'https://spam.example']],
    'a field left empty' => [['naam' => '']],
]);
