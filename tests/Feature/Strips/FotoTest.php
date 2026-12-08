<?php

use Made\CmsPackage\Content\Models\Media;
use Made\CmsPackage\Content\Models\Page;

test('the photo strip shows a wide photo with a short description beside it', function () {
    $this->withoutVite();
    $photo = Media::factory()->withAlt('Muriël en Menno voor een raam')->create();

    publishStrips(Page::factory()->published()->at('/proef')->create(), [['foto', [
        'foto' => $photo->id,
        'fotokant' => 'rechts',
        'label' => 'Hier vind je ons',
        'tekst' => "van der Merckstraat 5\n3295 XW, 's Gravendeel",
    ]]]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    expect($page->querySelector('.fo-g.is-foto-rechts .fo-beeld img')->getAttribute('alt'))->toBe('Muriël en Menno voor een raam')
        ->and(textsOf($page, '.fo-tekst .lbl'))->toBe(['Hier vind je ons'])
        ->and($page->querySelector('.fo-tekst .klein')->innerHTML)->toContain('van der Merckstraat 5<br>');
});
