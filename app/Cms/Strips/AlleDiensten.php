<?php

declare(strict_types=1);

namespace App\Cms\Strips;

use App\Navigation\Actions\BuildNavigation;
use Made\CmsPackage\Content\Models\Page;
use Made\CmsPackage\Content\Strips\Fields\Heading;
use Made\CmsPackage\Content\Strips\StripType;

/**
 * Every service of MADE in its group, from the menus of the CMS, with the page it is on marked: the way on at the
 * bottom of a service.
 */
final class AlleDiensten extends StripType
{
    public function key(): string
    {
        return 'alle-diensten';
    }

    public function label(): string
    {
        return 'Alle diensten';
    }

    public function description(): string
    {
        return 'De diensten per groep, uit de menu\'s Marketing, Development en Samen.';
    }

    public function category(): string
    {
        return 'Diensten, mensen en contact';
    }

    public function preview(): string
    {
        return 'cms/strips/alle-diensten.webp';
    }

    public function fields(): array
    {
        return [
            Heading::make('kop')->tag('h2')->tags(['h2', 'h3'])->emphasis()->default(['text' => 'Alle *diensten*']),
        ];
    }

    public function withPage(array $values, Page $page): array
    {
        return ['groepen' => BuildNavigation::make()->handle($page->route?->path)->services];
    }
}
