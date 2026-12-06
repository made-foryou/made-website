<?php

use App\Navigation\Actions\BuildNavigation;
use App\Navigation\Data\MenuGroup;
use App\Navigation\Data\MenuLink;
use Made\CmsPackage\Content\Models\Page;

/**
 * @param  list<MenuLink>  $links
 * @return list<string>
 */
function linkTitles(array $links): array
{
    return array_map(fn (MenuLink $link): string => $link->title, $links);
}

test('the main menu gives a page with pages under it a submenu, with the page itself first', function () {
    seedSiteMenus();

    $about = BuildNavigation::run()->main[1];

    expect($about->link->title)->toBe('Over ons')
        ->and($about->link->url)->toBe(url('/over-ons'))
        ->and(linkTitles($about->links))->toBe(['Over MADE', 'Muriël', 'Menno'])
        ->and(array_map(fn (MenuLink $link): ?string => $link->description, $about->links))
        ->toBe(['Wie wij zijn / hoe wij werken', 'MA / SEO-specialist', 'DE / Developer']);
});

test('the services page opens the groups of services instead of the pages under it', function () {
    seedSiteMenus();

    $services = BuildNavigation::run()->main[0];

    expect($services->link->title)->toBe('Diensten')
        ->and($services->links)->toBe([])
        ->and(array_map(fn (MenuGroup $group): string => $group->key, $services->groups))
        ->toBe(['marketing', 'development', 'samen']);
});

test('a group of services holds the published pages of its menu, in the order of that menu', function () {
    seedSiteMenus();

    [$marketing, $development, $together] = BuildNavigation::run()->services;

    expect(linkTitles($marketing->links))->toBe(['SEO en GEO', 'Copywriter'])
        ->and($marketing->label)->toBe('Marketing')
        ->and($marketing->codes)->toBe(['MA'])
        ->and($marketing->person)->toBe('Muriël')
        ->and($marketing->email)->toBe('muriel@made-foryou.nl')
        ->and(linkTitles($development->links))->toBe(['Webapplicatie'])
        ->and($together->codes)->toBe(['MA', 'DE'])
        ->and($together->person)->toBeNull()
        ->and(linkTitles($together->links))->toBe(['Websitebeheer']);
});

test('a group of services without published pages is left out', function () {
    Page::factory()->published()->at('/diensten/webapplicatie')
        ->inOtherMenu('development')->create(['title' => 'Webapplicatie']);
    Page::factory()->at('/diensten/seo-en-geo')->inOtherMenu('marketing')->create(['title' => 'SEO en GEO']);

    expect(array_map(fn (MenuGroup $group): string => $group->key, BuildNavigation::run()->services))
        ->toBe(['development']);
});

test('the menus of the site follow the groups of services in the footer', function () {
    seedSiteMenus();

    [$pages, $area] = BuildNavigation::run()->siteMenus;

    expect($pages->key)->toBe('paginas')
        ->and($pages->label)->toBe("Pagina's")
        ->and(linkTitles($pages->links))->toBe(['Muriël'])
        ->and($area->key)->toBe('werkgebied')
        ->and(linkTitles($area->links))->toBe(['Dordrecht']);
});

test('the current page is marked, and the pages above it are active', function () {
    seedSiteMenus();

    $navigation = BuildNavigation::run('/over-ons/muriel');
    [$services, $about] = $navigation->main;

    expect($about->link->isCurrent)->toBeFalse()
        ->and($about->link->isActive)->toBeTrue()
        ->and($about->links[0]->isCurrent)->toBeFalse()
        ->and($about->links[1]->isCurrent)->toBeTrue()
        ->and($services->link->isActive)->toBeFalse()
        ->and($navigation->siteMenus[0]->links[0]->isCurrent)->toBeTrue();
});

test('the contact button goes to the contact page', function () {
    expect(BuildNavigation::run()->contactUrl)->toBe(url('/contact'));
});
