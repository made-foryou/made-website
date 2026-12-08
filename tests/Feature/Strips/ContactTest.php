<?php

use Made\CmsPackage\Content\Models\Page;

test('the contact strip lists who to reach and holds the form, with the recipient the editor chose', function () {
    $this->withoutVite();

    publishStrips(Page::factory()->published()->at('/over-ons/muriel')->create(['title' => 'Muriël']), [['contact', [
        'kop' => ['text' => 'Neem contact op met *Muriël*'],
        'tekst' => 'Stuur je vraag, dan reageert Muriël.',
        'ontvanger' => 'marketing',
    ]]]);

    $page = htmlOf($this->get('/over-ons/muriel')->assertOk()->getContent());

    expect(textsOf($page, '.contactrij .contactrij-naam'))->toBe(['Algemeen', 'Muriël', 'Menno'])
        ->and(textsOf($page, '.contactrij a[href^="mailto:"]'))->toBe(['info@made-foryou.nl', 'muriel@made-foryou.nl', 'menno@made-foryou.nl'])
        ->and($page->querySelector('.contactform input[name="ontvanger"][checked]')->getAttribute('value'))->toBe('marketing')
        ->and($page->querySelectorAll('.contactform :is(input[name="naam"], input[name="email"], textarea[name="bericht"])'))->toHaveCount(3);
});

test('the contact strip can open the page with its h1', function () {
    $this->withoutVite();

    publishStrips(Page::factory()->published()->at('/contact')->create(['title' => 'Contact']), [['contact', [
        'kop' => ['text' => 'Wie wil je aan de *lijn*?', 'tag' => 'h1'],
    ]]]);

    $page = htmlOf($this->get('/contact')->assertOk()->getContent());

    expect($page->querySelectorAll('h1'))->toHaveCount(1)
        ->and($page->querySelector('.contact h1.display')->innerHTML)->toBe('Wie wil je aan de <em>lijn</em>?');
});
