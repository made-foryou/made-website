<?php

use Dom\Element;
use Made\CmsPackage\Content\Models\Page;

test('every strip carries its anchor as its id, where a link to the strip lands', function () {
    $this->withoutVite();

    $questions = ['vragen', [
        'kop' => ['text' => 'Vragen die we vaak horen'],
        'vragen' => [['vraag' => 'Wat kost SEO?', 'antwoord' => '<p>Dat spreken we per opdracht af.</p>']],
    ]];

    publishStrips(Page::factory()->published()->at('/proef')->create(), [
        $questions,
        ['tekst', ['kop' => ['text' => 'Wat is een SEO-tekst?'], 'tekst' => '<p>Een tekst die een zoekvraag beantwoordt.</p>']],
        $questions,
    ]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    $ids = array_map(
        fn (Element $strip): ?string => $strip->getAttribute('id'),
        iterator_to_array($page->querySelectorAll('main [data-cms-strip]')),
    );

    expect(array_values($ids))->toBe(['vragen', 'tekst', 'vragen-2']);
});
