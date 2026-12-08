<?php

declare(strict_types=1);

namespace App\Cms\Strips;

use App\Cms\Fields\StripFields;
use Made\CmsPackage\Content\Strips\Fields\Items;
use Made\CmsPackage\Content\Strips\Fields\Text;
use Made\CmsPackage\Content\Strips\StripType;

/**
 * A row of up to three facts under the hero of a service, each a label with a short text: who does it, what it costs.
 */
final class Feiten extends StripType
{
    public function key(): string
    {
        return 'feiten';
    }

    public function label(): string
    {
        return 'Feiten';
    }

    public function description(): string
    {
        return 'Drie korte feiten op een rij, zoals wie het doet en wat het kost.';
    }

    public function category(): string
    {
        return 'Begin van de pagina';
    }

    public function preview(): string
    {
        return 'cms/strips/feiten.webp';
    }

    public function fields(): array
    {
        return [
            StripFields::background(StripFields::LIGHT_BEIGE),
            Items::make('feiten', [
                Text::make('label')->label('Label')->required(),
                Text::make('tekst')->label('Tekst')->required(),
            ])->label('Feiten')->itemLabel('Feit')->min(1)->max(3),
        ];
    }
}
