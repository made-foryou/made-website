<?php

use Database\Seeders\SiteContentSeeder;
use Database\Seeders\SiteSeeder;
use Illuminate\Support\Facades\Storage;
use Made\CmsPackage\Content\Models\Media;
use Made\CmsPackage\Content\Models\Page;

beforeEach(function () {
    Storage::fake('public');
    $this->withoutVite();
});

test('the content seeder fills every page of the design with its strips and photos, once', function () {
    $this->seed([SiteSeeder::class, SiteContentSeeder::class]);

    $pages = Page::query()->published()->with('route')->get();

    expect($pages)->toHaveCount(19)
        ->and($pages->filter(fn (Page $page): bool => $page->strips === [])->map->title->all())->toBe([])
        ->and(Media::query()->images()->count())->toBe(22)
        ->and(Media::query()->images()->withoutAlt()->count())->toBe(0);

    foreach ($pages as $page) {
        $html = htmlOf($this->get((string) $page->route?->path)->assertOk()->getContent());

        expect(textsOf($html, 'h1'))->toHaveCount(1);
    }

    $seo = htmlOf($this->get('/diensten/seo-en-geo')->getContent());

    expect(textsOf($seo, 'h1'))->toBe(['Zoekmachine optimalisatie uitbesteden: SEO en GEO voor het mkb'])
        ->and($seo->querySelector('.hero img')->getAttribute('alt'))->toBe('Menno en Muriël zitten naast elkaar op bioscoopstoelen en lachen naar de camera');

    // A second run finds every page filled and every photo in the library.
    $strips = Page::query()->pluck('strips', 'id');

    $this->seed(SiteContentSeeder::class);

    expect(Media::query()->count())->toBe(22)
        ->and(Page::query()->pluck('strips', 'id'))->toEqual($strips);
});
