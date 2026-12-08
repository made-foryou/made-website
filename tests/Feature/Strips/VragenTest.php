<?php

use Made\CmsPackage\Content\Models\Page;

test('the questions strip folds every answer under its question, marked up for search engines', function () {
    $this->withoutVite();

    publishStrips(Page::factory()->published()->at('/proef')->create(), [['vragen', [
        'kop' => ['text' => 'Vragen die we vaak horen'],
        'vragen' => [
            ['vraag' => 'Wat kost SEO?', 'antwoord' => '<p>Dat spreken we per opdracht af.</p>'],
            ['vraag' => 'Zit ik ergens aan vast?', 'antwoord' => '<p>Nee.</p>'],
        ],
    ]]]);

    $page = htmlOf($this->get('/proef')->assertOk()->getContent());

    expect(textsOf($page, '[itemtype="https://schema.org/FAQPage"] details.faq summary[itemprop="name"]'))
        ->toBe(['Wat kost SEO?', 'Zit ik ergens aan vast?'])
        ->and(textsOf($page, '.faq [itemprop="acceptedAnswer"] [itemprop="text"]'))
        ->toBe(['Dat spreken we per opdracht af.', 'Nee.']);
});
