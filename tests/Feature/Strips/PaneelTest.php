<?php

use Made\CmsPackage\Content\Models\Media;
use Made\CmsPackage\Content\Models\Page;

test('the panel strip lays a dark panel with the tiles, a heading and a button over a wide photo', function () {
    $this->withoutVite();

    publishStrips(Page::factory()->published()->at('/proef')->create(), [['paneel', [
        'foto' => Media::factory()->create()->id,
        'codes' => 'MA/DE',
        'label' => 'Marketing / Development',
        'kop' => ['text' => 'Website *beheer*'],
        'tekst' => 'Updates, back-ups en beveiliging.',
        'knop' => ['text' => 'Lees meer over websitebeheer', 'link' => ['url' => '/diensten/websitebeheer']],
    ]]]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    expect($page->querySelector('.pn-g .pn-foto img'))->not->toBeNull()
        ->and(textsOf($page, '.paneel.op-donker .paneel-tegels .tegel'))->toBe(['MA', 'DE'])
        ->and($page->querySelector('.paneel h2')->innerHTML)->toBe('Website <em>beheer</em>')
        ->and(textsOf($page, '.paneel .kn--primair'))->toBe(['Lees meer over websitebeheer']);
});

test('a white panel leaves out the tiles it was not given', function () {
    $this->withoutVite();

    publishStrips(Page::factory()->published()->at('/proef')->create(), [['paneel', [
        'paneel' => 'wit',
        'fotokant' => 'rechts',
        'kop' => ['text' => 'Waar wij *werken*'],
    ]]]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    expect($page->querySelector('.pn-g.is-foto-rechts .paneel.op-licht'))->not->toBeNull()
        ->and($page->querySelector('.paneel-tegels'))->toBeNull();
});
