<?php

use App\Navigation\Actions\BuildNavigation;
use App\Navigation\Data\MenuGroup;
use App\Navigation\Data\MenuLink;
use App\Navigation\Data\Navigation;
use Database\Seeders\SiteSeeder;
use Made\CmsPackage\Content\Models\Page;

/**
 * The titles of the links of every menu, keyed by the key of the menu, with the main menu as "main".
 *
 * @return array<string, list<string>>
 */
function menuTitles(Navigation $navigation): array
{
    $titles = fn (array $links): array => array_map(fn (MenuLink $link): string => $link->title, $links);
    $menus = ['main' => array_map(fn ($item): string => $item->link->title, $navigation->main)];

    foreach ([...$navigation->services, ...$navigation->siteMenus] as $group) {
        /** @var MenuGroup $group */
        $menus[$group->key] = $titles($group->links);
    }

    return $menus;
}

/**
 * @return list<string>
 */
function pagePaths(): array
{
    return Page::query()->with('route')->get()->map(fn (Page $page): ?string => $page->route?->path)->sort()->values()->all();
}

test('the seeder publishes the pages of the design at nested addresses', function () {
    $this->seed(SiteSeeder::class);

    expect(pagePaths())->toBe([
        '/',
        '/contact',
        '/diensten',
        '/diensten/ai-training-voor-developers',
        '/diensten/content-marketing-uitbesteden',
        '/diensten/copywriter',
        '/diensten/maatwerk-website',
        '/diensten/online-marketeer-inhuren',
        '/diensten/seo-en-geo',
        '/diensten/seo-teksten-laten-schrijven',
        '/diensten/social-media-beheer',
        '/diensten/webapplicatie',
        '/diensten/websitebeheer',
        '/over-ons',
        '/over-ons/menno',
        '/over-ons/muriel',
        '/privacyverklaring',
        '/website-laten-maken-dordrecht',
        '/website-laten-maken-hoeksche-waard',
    ])->and(Page::query()->published()->count())->toBe(19);
});

test('the seeder puts the pages in the menus of the design', function () {
    $this->seed(SiteSeeder::class);

    expect(menuTitles(BuildNavigation::run()))->toBe([
        'main' => ['Diensten', 'Over ons'],
        'marketing' => [
            'SEO en GEO',
            'SEO-teksten laten schrijven',
            'Copywriter',
            'Social media beheer',
            'Content marketing uitbesteden',
            'Online marketeer inhuren',
        ],
        'development' => ['Maatwerk website', 'Webapplicatie', 'AI-training voor developers'],
        'samen' => ['Websitebeheer'],
        'paginas' => ['Diensten', 'Over ons', 'Muriël', 'Menno', 'Contact'],
        'werkgebied' => ['Dordrecht', 'Hoeksche Waard'],
    ]);
});

test('the seeder gives a page the title and description in Google of the design', function () {
    $this->seed(SiteSeeder::class);

    $page = Page::query()->where('title', 'SEO en GEO')->sole();

    expect($page->meta_title)->toBe('SEO en GEO: zoekmachine optimalisatie uitbesteden | MADE')
        ->and($page->meta_description)->toStartWith('Zoekmachine optimalisatie uitbesteden? SEO en GEO voor het mkb.');
});

test('the home page of the seeder opens with the layout of the site', function () {
    $this->withoutVite()->seed(SiteSeeder::class);

    $this->get('/')->assertOk()->assertSee('Bekijk alle diensten');
});

test('running the seeder again keeps one copy of every page and menu', function () {
    $this->seed(SiteSeeder::class);
    $menus = menuTitles(BuildNavigation::run());

    $this->seed(SiteSeeder::class);

    expect(Page::query()->count())->toBe(19)
        ->and(menuTitles(BuildNavigation::run()))->toBe($menus);
});
