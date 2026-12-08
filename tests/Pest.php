<?php

use Dom\Element;
use Dom\HTMLDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Made\CmsPackage\Content\Actions\AddStrip;
use Made\CmsPackage\Content\Actions\PublishPage;
use Made\CmsPackage\Content\Actions\UpdateStrip;
use Made\CmsPackage\Content\Models\Page;
use Tests\TestCase;

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

/**
 * The pages the menus of the site are made of: the main menu with Diensten and Over ons, two groups of services (one
 * with a draft in it) and the two menus of the footer.
 */
function seedSiteMenus(): void
{
    $services = Page::factory()->published()->atPosition(0)->at('/diensten')->create(['title' => 'Diensten']);
    $about = Page::factory()->published()->atPosition(1)->at('/over-ons')->create(['title' => 'Over ons']);

    Page::factory()->published()->under($about)->atPosition(0)->at('/over-ons/muriel')
        ->inOtherMenu('paginas')->create(['title' => 'Muriël']);
    Page::factory()->published()->under($about)->atPosition(1)->at('/over-ons/menno')->create(['title' => 'Menno']);

    Page::factory()->published()->under($services)->at('/diensten/copywriter')
        ->inOtherMenu('marketing', 1)->create(['title' => 'Copywriter']);
    Page::factory()->published()->under($services)->at('/diensten/seo-en-geo')
        ->inOtherMenu('marketing', 0)->create(['title' => 'SEO en GEO']);
    Page::factory()->under($services)->at('/diensten/nog-niet-af')
        ->inOtherMenu('marketing', 2)->create(['title' => 'Nog niet af']);
    Page::factory()->published()->under($services)->at('/diensten/webapplicatie')
        ->inOtherMenu('development')->create(['title' => 'Webapplicatie']);
    Page::factory()->published()->under($services)->at('/diensten/websitebeheer')
        ->inOtherMenu('samen')->create(['title' => 'Websitebeheer']);

    Page::factory()->published()->inMenu(false)->at('/dordrecht')
        ->inOtherMenu('werkgebied')->create(['title' => 'Dordrecht']);
}

/**
 * Puts strips on the page through the CMS, which checks their values as an editor's, and publishes it.
 *
 * @param  list<array{0: string, 1?: array<string, mixed>}>  $strips  each the key of a strip type and its values
 */
function publishStrips(Page $page, array $strips): Page
{
    foreach ($strips as $position => $strip) {
        $added = AddStrip::make()->handle($page, $strip[0], $position);
        UpdateStrip::make()->handle($page, $added->id, $strip[1] ?? [], chooseLevels: true);
    }

    PublishPage::make()->handle($page->refresh());

    return $page->refresh();
}

/**
 * The page as a DOM, to look things up in it with a CSS selector.
 */
function htmlOf(string $html): HTMLDocument
{
    return HTMLDocument::createFromString($html, LIBXML_NOERROR);
}

/**
 * The trimmed text of every element the selector finds.
 *
 * @return list<string>
 */
function textsOf(HTMLDocument $document, string $selector): array
{
    return array_values(array_map(
        fn (Element $element): string => trim((string) preg_replace('/\s+/', ' ', $element->textContent ?? '')),
        iterator_to_array($document->querySelectorAll($selector)),
    ));
}
