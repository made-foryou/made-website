<?php

use Made\CmsPackage\Content\Models\Media;
use Made\CmsPackage\Content\Models\Page;

$rows = [
    ['titel' => ['text' => 'SEO */* GEO'], 'tekst' => 'Beter vindbaar.', 'knop' => ['text' => 'Lees meer over SEO en GEO', 'link' => ['url' => '/diensten/seo-en-geo']]],
    ['titel' => ['text' => 'Copywriter'], 'tekst' => 'Teksten die passen.'],
];

test('the list strip prints its rows, each with a heading, a text and a link, beside a photo', function () use ($rows) {
    $this->withoutVite();

    publishStrips(Page::factory()->published()->at('/proef')->create(), [['opsomming', [
        'codes' => 'MA',
        'label' => 'Marketing / Muriël',
        'kop' => ['text' => 'Wat Muriël *regelt*'],
        'rijen' => $rows,
        'foto' => Media::factory()->create()->id,
        'fotokant' => 'links',
    ]]]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    expect(textsOf($page, '.os-g.is-foto-links .dienst h3'))->toBe(['SEO / GEO', 'Copywriter'])
        ->and(textsOf($page, '.dienst .klein'))->toBe(['Beter vindbaar.', 'Teksten die passen.'])
        ->and(textsOf($page, '.dienst .kn-link'))->toBe(['Lees meer over SEO en GEO'])
        ->and($page->querySelector('.os-foto img'))->not->toBeNull();
});

test('the list strip of the home page has a number in its pill and the letters of its codes behind it', function () use ($rows) {
    $this->withoutVite();

    publishStrips(Page::factory()->published()->at('/proef')->create(), [['opsomming', [
        'opzet' => 'home',
        'nummer' => '01',
        'codes' => 'DE',
        'label' => 'Development',
        'kop' => ['text' => 'Wat Menno *bouwt*'],
        'rijen' => $rows,
    ]]]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    expect(textsOf($page, '.os--home .label'))->toBe(['01 Development'])
        ->and(textsOf($page, '.os--home .letters'))->toBe(['DE'])
        ->and(textsOf($page, '.os--home .rij--groot h3'))->toBe(['SEO / GEO', 'Copywriter']);
});
