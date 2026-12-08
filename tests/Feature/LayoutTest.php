<?php

use Dom\Element;
use Made\CmsPackage\Access\Models\Editor;
use Made\CmsPackage\Content\Models\Page;

beforeEach(function () {
    $this->withoutVite();
});

test('the header holds the main menu with the groups of services, and the contact button', function () {
    seedSiteMenus();

    $page = htmlOf($this->get('/over-ons/muriel')->assertOk()->getContent());

    expect(textsOf($page, 'nav[aria-label="Hoofdmenu"] .n'))->toBe(['Diensten', 'Over ons'])
        ->and(textsOf($page, '.mega .mega-kop'))->toBe(['MA Marketing', 'DE Development', 'MADE Samen'])
        ->and(textsOf($page, '.mega a'))->toBe(['SEO en GEO', 'Copywriter', 'Webapplicatie', 'Websitebeheer', 'Bekijk alle diensten'])
        ->and(textsOf($page, '.sub:not(.sub--diensten) .submenu a'))->toBe([
            'Over MADE Wie wij zijn / hoe wij werken',
            'Muriël MA / SEO-specialist',
            'Menno DE / Developer',
        ])
        ->and(textsOf($page, 'nav[aria-label="Hoofdmenu"] .kn--primair'))->toBe(['Contact']);
});

test('the mobile menu holds the same menus as the header', function () {
    seedSiteMenus();

    $page = htmlOf($this->get('/over-ons/muriel')->getContent());

    expect(textsOf($page, '.mmenu .mhoofd'))->toBe(['Diensten', 'Over ons'])
        ->and(textsOf($page, '.mmenu .msub-blok .lbl'))->toBe(['Marketing', 'Development', 'Samen'])
        ->and(textsOf($page, '.mmenu a.mlink'))->toBe([
            'SEO en GEO', 'Copywriter', 'Webapplicatie', 'Websitebeheer',
            'Over MADE Wie wij zijn / hoe wij werken', 'Muriël MA / SEO-specialist', 'Menno DE / Developer',
        ]);
});

test('the menus mark the current page and the menu item above it', function () {
    seedSiteMenus();

    $page = htmlOf($this->get('/over-ons/muriel')->getContent());
    $current = array_map(
        fn (Element $link): ?string => $link->getAttribute('href'),
        iterator_to_array($page->querySelectorAll('a[aria-current="page"]')),
    );

    expect(array_values(array_unique($current)))->toBe([url('/over-ons/muriel')])
        ->and(textsOf($page, 'nav[aria-label="Hoofdmenu"] .n.actief'))->toBe(['Over ons']);
});

test('the footer holds the groups of services, the menus of the site and the contact details', function () {
    seedSiteMenus();

    $page = htmlOf($this->get('/over-ons/muriel')->getContent());

    expect(textsOf($page, 'footer .voet-kol > .label, footer .voet-kol > .lbl'))
        ->toBe(['MA Marketing / Muriël', 'DE Development / Menno', 'MA/DE Samen', "Pagina's", 'Werkgebied'])
        ->and(textsOf($page, 'footer .voet-links a'))
        ->toBe(['SEO en GEO', 'Copywriter', 'Webapplicatie', 'Websitebeheer', 'Muriël', 'Dordrecht'])
        ->and(textsOf($page, 'footer .voet-cel a'))
        ->toBe(['info@made-foryou.nl', 'muriel@made-foryou.nl', 'menno@made-foryou.nl'])
        ->and(implode(' ', textsOf($page, 'footer .voet-onder')))->toContain('KvK 89071484', 'BTW NL864870449B01');
});

test('a keyboard can skip the menus to the content', function () {
    seedSiteMenus();

    $page = htmlOf($this->get('/over-ons/muriel')->getContent());

    expect($page->querySelector('body a')?->getAttribute('href'))->toBe('#inhoud')
        ->and($page->querySelector('main')?->getAttribute('id'))->toBe('inhoud');
});

test('the page comes in with motion for a visitor and in the preview, but stands still in the edit mode of the CMS', function () {
    Page::factory()->published()->at('/over-ons')->create(['title' => 'Over ons']);
    $editor = Editor::factory()->create();

    $moves = fn (string $html): bool => in_array('beweging', explode(' ', htmlOf($html)->documentElement->getAttribute('class') ?? ''), true);

    expect($moves($this->get('/over-ons')->getContent()))->toBeTrue()
        ->and($moves($this->actingAs($editor, 'made-cms')->get('/over-ons?made-cms=preview')->assertOk()->getContent()))->toBeTrue()
        ->and($moves($this->actingAs($editor, 'made-cms')->get('/over-ons?made-cms=edit')->assertOk()->getContent()))->toBeFalse();
});

test('the page asks a visitor for consent before Google Tag Manager loads, and the footer lets them choose again', function () {
    config(['services.google_tag_manager.id' => 'GTM-TEST123']);
    Page::factory()->published()->at('/over-ons')->create(['title' => 'Over ons']);

    $html = $this->get('/over-ons')->assertOk()->getContent();
    $page = htmlOf($html);

    expect($page->querySelector('[data-cookies]')?->getAttribute('data-cookies'))->toBe('GTM-TEST123')
        ->and($page->querySelector('.voet [data-cookies-open]'))->not->toBeNull()
        ->and($html)->not->toContain('googletagmanager.com');
});

test('the page asks nothing without a container of Google Tag Manager, nor of a signed-in editor', function () {
    Page::factory()->published()->at('/over-ons')->create(['title' => 'Over ons']);

    config(['services.google_tag_manager.id' => null]);
    $withoutContainer = htmlOf($this->get('/over-ons')->assertOk()->getContent());

    config(['services.google_tag_manager.id' => 'GTM-TEST123']);
    $forEditor = htmlOf($this->actingAs(Editor::factory()->create(), 'made-cms')->get('/over-ons')->assertOk()->getContent());

    expect($withoutContainer->querySelector('[data-cookies], [data-cookies-open]'))->toBeNull()
        ->and($forEditor->querySelector('[data-cookies], [data-cookies-open]'))->toBeNull();
});

test('the cookie notice and the footer lead to the privacy statement', function () {
    config(['services.google_tag_manager.id' => 'GTM-TEST123']);
    Page::factory()->published()->at('/over-ons')->create(['title' => 'Over ons']);

    $page = htmlOf($this->get('/over-ons')->assertOk()->getContent());

    expect($page->querySelector('[data-cookies] a')?->getAttribute('href'))->toBe(url('/privacyverklaring'))
        ->and(textsOf($page, '.voet-onder a'))->toBe(['Privacyverklaring']);
});

test('a browser tab and a home screen show the brand mark as the icon of the site', function () {
    Page::factory()->published()->at('/over-ons')->create(['title' => 'Over ons']);

    $icons = array_map(
        fn (Element $link): array => [$link->getAttribute('rel'), $link->getAttribute('href')],
        iterator_to_array(htmlOf($this->get('/over-ons')->assertOk()->getContent())->querySelectorAll('head link[rel~="icon"], head link[rel="apple-touch-icon"]')),
    );

    expect($icons)->toBe([
        ['icon', asset('favicon.ico')],
        ['icon', asset('favicon.svg')],
        ['apple-touch-icon', asset('apple-touch-icon.png')],
    ])
        ->and(public_path('favicon.ico'))->toBeFile()
        ->and(public_path('favicon.svg'))->toBeFile()
        ->and(public_path('apple-touch-icon.png'))->toBeFile();
});
