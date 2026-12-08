<?php

use Made\CmsPackage\Content\Models\Media;
use Made\CmsPackage\Content\Models\Page;

beforeEach(function () {
    $this->withoutVite();
});

test('the text strip prints its label, heading and running text, with a table in its frame', function () {
    publishStrips(Page::factory()->published()->at('/proef')->create(), [['tekst', [
        'achtergrond' => 'donkergroen',
        'codes' => 'MA',
        'label' => 'Muriël',
        'kop' => ['text' => 'Wat is een *SEO-tekst*?'],
        'tekst' => '<p>Een tekst die een zoekvraag beantwoordt.</p><ul><li>een zoekwoordonderzoek</li></ul>'
            .'<table><thead><tr><th>Lezer</th><th>Google</th></tr></thead><tbody><tr><td>Snel</td><td>Duidelijk</td></tr></tbody></table>',
        'knop' => ['text' => 'Neem contact op', 'link' => ['url' => '/contact']],
    ]]]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    expect($page->querySelector('.strook.op-donker .ts-een'))->not->toBeNull()
        ->and(textsOf($page, '.ts .label'))->toBe(['MA Muriël'])
        ->and($page->querySelector('.ts h2')->innerHTML)->toBe('Wat is een <em>SEO-tekst</em>?')
        ->and(textsOf($page, '.ts .rt > p, .ts .rt li'))->toBe(['Een tekst die een zoekvraag beantwoordt.', 'een zoekwoordonderzoek'])
        ->and(textsOf($page, '.ts .tabelwrap > table.tab thead th'))->toBe(['Lezer', 'Google'])
        ->and(textsOf($page, '.ts .kn--primair'))->toBe(['Neem contact op']);
});

test('a photo beside the text sets the columns by its shape, on the side the editor chose', function (int $width, int $height, string $shape) {
    $photo = Media::factory()->create(['width' => $width, 'height' => $height]);

    publishStrips(Page::factory()->published()->at('/proef')->create(), [['tekst', [
        'opzet' => 'foto',
        'kop' => ['text' => 'Blogs laten schrijven'],
        'tekst' => '<p>Met blogs beantwoord je vragen.</p>',
        'foto' => $photo->id,
        'fotokant' => 'rechts',
        'bijschrift' => 'Twee mensen / één plan',
    ]]]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    expect($page->querySelector(".ts-g--{$shape}.is-foto-rechts .ts-foto img"))->not->toBeNull()
        ->and(textsOf($page, '.ts-bijschrift .lbl'))->toBe(['Twee mensen / één plan']);
})->with([
    'portrait' => [1200, 1500, 'staand'],
    'landscape' => [1600, 1200, 'liggend'],
]);

test('the text strip can hold two texts side by side under one heading', function () {
    publishStrips(Page::factory()->published()->at('/proef')->create(), [['tekst', [
        'opzet' => 'twee-teksten',
        'kop' => ['text' => 'Wat krijg je?'],
        'tekst' => '<p>Links</p>',
        'tweede_tekst' => '<p>Rechts</p>',
    ]]]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    expect(textsOf($page, '.ts-duo .rt'))->toBe(['Links', 'Rechts']);
});
