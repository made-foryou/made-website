<?php

use Dom\Element;
use Made\CmsPackage\Content\Models\Page;

beforeEach(function () {
    $this->withoutVite();
});

test('an address without a page answers 404 with the page of the design, in the layout of the site', function () {
    seedSiteMenus();

    $response = $this->get('/deze-pagina-bestaat-niet')->assertNotFound();
    $page = htmlOf($response->getContent());

    expect(textsOf($page, 'title'))->toBe(['Pagina niet gevonden | MADE'])
        ->and(textsOf($page, 'h1'))->toBe(['Deze pagina is niet gevonden.'])
        ->and($page->querySelector('h1 em')?->textContent)->toBe('gevonden')
        ->and(textsOf($page, 'main .top404 .lbl'))->toBe(['Foutcode 404 / niet gevonden'])
        ->and(textsOf($page, 'main .top404 .kn'))->toBe(['Terug naar home', 'Alle diensten'])
        ->and(textsOf($page, 'nav[aria-label="Hoofdmenu"] .n'))->toBe(['Diensten', 'Over ons'])
        ->and($page->querySelector('footer'))->not->toBeNull();
});

test('the screen in the 404 shows the address the visitor asked for', function () {
    $page = htmlOf($this->get('/diensten/bestaat-niet')->assertNotFound()->getContent());

    expect(textsOf($page, '.adres'))->toBe(['made-website.test/diensten/bestaat-niet'])
        ->and(textsOf($page, '.adres s'))->toBe(['diensten/bestaat-niet']);
});

test('the search results in the 404 lead to services that are on the site, with their group', function () {
    seedSiteMenus();

    $page = htmlOf($this->get('/deze-pagina-bestaat-niet')->getContent());
    $links = array_map(
        fn (Element $link): ?string => $link->getAttribute('href'),
        iterator_to_array($page->querySelectorAll('.res a')),
    );

    expect(textsOf($page, '.res a'))->toBe(['SEO en GEO: gevonden worden', 'Websitebeheer voor een vast bedrag', 'Copywriter en tekstschrijver'])
        ->and($links)->toBe([url('/diensten/seo-en-geo'), url('/diensten/websitebeheer'), url('/diensten/copywriter')])
        ->and(textsOf($page, '.res .pad'))->toBe([
            'MA made-website.test › diensten › seo-en-geo',
            'MA/DE made-website.test › diensten › websitebeheer',
            'MA made-website.test › diensten › copywriter',
        ])
        ->and($page->querySelector('.pagineer a')?->getAttribute('href'))->toBe(url('/diensten'));
});

test('Muriël and Menno each say something about the missing page', function () {
    $page = htmlOf($this->get('/deze-pagina-bestaat-niet')->getContent());

    expect(textsOf($page, '.wie-kaart'))->toBe([
        'MA Muriël Deze zet ik in het rapport.',
        'DE Menno Doorverwijzing staat al klaar.',
    ]);
});

test('under the 404 a visitor finds every service in its group', function () {
    seedSiteMenus();

    $page = htmlOf($this->get('/deze-pagina-bestaat-niet')->getContent());

    expect(textsOf($page, 'main .band h2'))->toBe(['Of zoek zelf even verder'])
        ->and(textsOf($page, 'main .band .alle-diensten .lbl'))->toBe(['Marketing / Muriël', 'Development / Menno', 'Samen'])
        ->and(textsOf($page, 'main .band .links a'))->toBe(['SEO en GEO', 'Copywriter', 'Webapplicatie', 'Websitebeheer']);
});

test('an unpublished page answers with the same 404', function () {
    Page::factory()->at('/nog-niet-af')->create(['title' => 'Nog niet af']);

    $page = htmlOf($this->get('/nog-niet-af')->assertNotFound()->getContent());

    expect(textsOf($page, 'h1'))->toBe(['Deze pagina is niet gevonden.']);
});
