<?php

use Made\CmsPackage\Content\Models\Media;
use Made\CmsPackage\Content\Models\Page;

test('the people strip shows a card per person that leads to their page', function () {
    $this->withoutVite();
    $muriel = Page::factory()->published()->at('/over-ons/muriel')->create(['title' => 'Muriël']);

    publishStrips(Page::factory()->published()->at('/over-ons')->create(), [['personen', [
        'label' => 'Wie wij zijn',
        'kop' => ['text' => 'Even *voorstellen*…'],
        'personen' => [[
            'foto' => Media::factory()->create()->id,
            'groep' => 'marketing',
            'naam' => ['text' => 'Muriël'],
            'rollen' => 'SEO / GEO / Online marketing',
            'tekst' => 'Muriël werkte zeven jaar in de online marketing.',
            'link' => ['page' => $muriel->id],
        ]],
    ]]]);

    $page = htmlOf($this->get('/over-ons')->assertOk()->getContent());

    expect($page->querySelector('a.persoonkaart')->getAttribute('href'))->toBe('/over-ons/muriel')
        ->and(textsOf($page, '.persoonkaart .tegel'))->toBe(['MA'])
        ->and(textsOf($page, '.persoonkaart-tekst .lbl'))->toBe(['Marketing'])
        ->and(textsOf($page, '.persoonkaart-tekst .bij'))->toBe(['SEO / GEO / Online marketing'])
        ->and(textsOf($page, '.persoonkaart .kn-link'))->toBe(['Lees meer over Muriël']);
});

test('the people strip may go without a heading, as on Home, and leads on by first name', function () {
    $this->withoutVite();
    $menno = Page::factory()->published()->at('/over-ons/menno')->create(['title' => 'Menno']);

    publishStrips(Page::factory()->published()->at('/proef')->create(), [['personen', [
        'personen' => [[
            'foto' => Media::factory()->create()->id,
            'groep' => 'development',
            'naam' => ['text' => 'Menno Tempelaar'],
            'link' => ['page' => $menno->id],
        ]],
    ]]]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    expect($page->querySelector('.personen h2'))->toBeNull()
        ->and($page->querySelector('.personen-kop'))->toBeNull()
        ->and(textsOf($page, '.persoonkaart .tegel'))->toBe(['DE'])
        ->and(textsOf($page, '.persoonkaart .kn-link'))->toBe(['Lees meer over Menno']);
});
