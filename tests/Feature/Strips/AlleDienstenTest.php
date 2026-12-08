<?php

use Made\CmsPackage\Content\Models\Page;

test('the strip of all services lists the groups of the menus and marks the page it is on', function () {
    $this->withoutVite();
    seedSiteMenus();

    publishStrips(Page::query()->where('title', 'SEO en GEO')->sole(), [['alle-diensten', []]]);

    $page = htmlOf($this->get('/diensten/seo-en-geo')->assertOk()->getContent());

    expect(textsOf($page, '.alle-diensten nav > .label'))->toBe(['MA Marketing / Muriël', 'DE Development / Menno', 'MA/DE Samen'])
        ->and(textsOf($page, '.alle-diensten .links a'))->toBe(['SEO en GEO', 'Copywriter', 'Webapplicatie', 'Websitebeheer'])
        ->and(textsOf($page, '.alle-diensten a.actief[aria-current="page"]'))->toBe(['SEO en GEO'])
        ->and($page->querySelector('.alle-diensten-kop h2')->innerHTML)->toBe('Alle <em>diensten</em>');
});
