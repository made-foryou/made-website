<?php

use Made\CmsPackage\Content\Models\Page;

test('the facts strip prints up to three facts, each a label and a text', function () {
    $this->withoutVite();

    publishStrips(Page::factory()->published()->at('/proef')->create(), [['feiten', [
        'feiten' => [
            ['label' => 'Wie', 'tekst' => 'Muriël voor SEO'],
            ['label' => 'Tarief', 'tekst' => '€70 – €90 per uur'],
        ],
    ]]]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    expect(textsOf($page, '.band .feit .lbl'))->toBe(['Wie', 'Tarief'])
        ->and(textsOf($page, '.feit .kt'))->toBe(['Muriël voor SEO', '€70 – €90 per uur']);
});
