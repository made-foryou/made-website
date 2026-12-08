<?php

declare(strict_types=1);

namespace App\Cms\Actions;

use Lorisleiva\Actions\Concerns\AsAction;
use Made\CmsPackage\Content\Actions\AddStrip;
use Made\CmsPackage\Content\Actions\PublishPage;
use Made\CmsPackage\Content\Actions\UpdateStrip;
use Made\CmsPackage\Content\Models\Page;

final class FillPage
{
    use AsAction;

    /**
     * Puts the strips on an empty page in their order, each the key of its type and its values, and publishes the page.
     * The levels of the headings are the ones the values give, as an editor who may choose them would.
     *
     * @param  list<array{0: string, 1: array<string, mixed>}>  $strips
     */
    public function handle(Page $page, array $strips): void
    {
        foreach ($strips as $position => [$type, $values]) {
            $strip = AddStrip::make()->handle($page, $type, $position);
            UpdateStrip::make()->handle($page, $strip->id, $values, chooseLevels: true);
        }

        PublishPage::run($page->refresh());
    }
}
