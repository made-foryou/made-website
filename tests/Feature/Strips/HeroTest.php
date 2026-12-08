<?php

use Made\CmsPackage\Content\Models\Media;
use Made\CmsPackage\Content\Models\Page;

beforeEach(function () {
    $this->withoutVite();
});

test('the hero opens the page with its label, heading, texts, actions and photo', function () {
    $photo = Media::factory()->withAlt('Menno en Muriël op een bank')->create();
    $contact = Page::factory()->published()->at('/contact')->create(['title' => 'Contact']);

    publishStrips(Page::factory()->published()->at('/over-ons')->create(['title' => 'Over ons']), [['hero', [
        'codes' => 'MA/DE',
        'label' => 'Marketing / Development',
        'kop' => ['text' => 'Over *MADE*'],
        'intro' => 'MADE ontstond in 2022.',
        'tekst' => 'Gemaakt voor jou.',
        'acties' => [
            ['knop' => ['text' => 'Neem contact op', 'link' => ['page' => $contact->id]], 'stijl' => 'secundair'],
            ['knop' => ['text' => 'Mail ons', 'link' => ['email' => 'info@made-foryou.nl']], 'stijl' => 'tekstlink'],
        ],
        'fotos' => [['foto' => $photo->id]],
    ]]]);

    $page = htmlOf($this->get('/over-ons')->assertOk()->getContent());

    expect(textsOf($page, '.hero .label'))->toBe(['MA/DE Marketing / Development'])
        ->and($page->querySelector('.hero h1')->innerHTML)->toBe('Over <em>MADE</em>')
        ->and(textsOf($page, '.hero .intro, .hero .tekst'))->toBe(['MADE ontstond in 2022.', 'Gemaakt voor jou.'])
        ->and(textsOf($page, '.hero .hero-acties .kn--secundair'))->toBe(['Neem contact op'])
        ->and(textsOf($page, '.hero .hero-acties .kn-link'))->toBe(['Mail ons'])
        ->and($page->querySelector('.hero .enkel img')->getAttribute('alt'))->toBe('Menno en Muriël op een bank')
        ->and($page->querySelector('.hero .kruimel'))->toBeNull();
});

test('the hero of a page under another one leads back to that page', function () {
    $services = Page::factory()->published()->at('/diensten')->create(['title' => 'Diensten']);
    $page = Page::factory()->published()->under($services)->at('/diensten/seo-en-geo')->create(['title' => 'SEO en GEO']);

    publishStrips($page, [['hero', ['kop' => ['text' => 'SEO en *GEO*']]]]);

    $html = htmlOf($this->get('/diensten/seo-en-geo')->assertOk()->getContent());

    expect($html->querySelector('.kruimel-terug')->getAttribute('href'))->toBe(url('/diensten'))
        ->and(textsOf($html, '.kruimel-terug, .kruimel-hier'))->toBe(['Diensten', 'SEO en GEO']);
});

test('the number of photos chooses the picture of the hero, and the home hero has its own', function (string $layout, int $photos, string $selector) {
    $images = Media::factory()->count($photos)->create();

    publishStrips(Page::factory()->published()->at('/proef')->create(), [['hero', [
        'opzet' => $layout,
        'kop' => ['text' => 'Wij bouwen het'],
        'bijschrift' => 'Twee mensen / één plan',
        'fotos' => $images->map(fn (Media $image): array => ['foto' => $image->id])->all(),
    ]]]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    expect($page->querySelectorAll("{$selector} img"))->toHaveCount($photos)
        ->and(textsOf($page, '.hero-kaart .lbl, .hero-bijschrift'))->toBe(['Twee mensen / één plan']);
})->with([
    'one photo' => ['gewoon', 1, '.enkel'],
    'two photos' => ['gewoon', 2, '.duo-beeld'],
    'three photos' => ['gewoon', 3, '.collage'],
    'home' => ['home', 1, '.hero-beeld'],
]);
