<?php

declare(strict_types=1);

namespace App\Cms\Strips;

use App\Cms\Fields\StripFields;
use Made\CmsPackage\Content\Strips\Fields\Choice;
use Made\CmsPackage\Content\Strips\Fields\Heading;
use Made\CmsPackage\Content\Strips\Fields\Items;
use Made\CmsPackage\Content\Strips\Fields\LongText;
use Made\CmsPackage\Content\Strips\StripType;

/**
 * A way of working in numbered steps (artboard Elementen / Stappen-stroken), in rows of three. The numbers follow the
 * order of the steps. Home shows its steps as cards on a timeline.
 */
final class Stappen extends StripType
{
    public const string HOME = 'home';

    public const string REGULAR = 'gewoon';

    public function key(): string
    {
        return 'stappen';
    }

    public function label(): string
    {
        return 'Stappen';
    }

    public function description(): string
    {
        return 'Een werkwijze in genummerde stappen, drie naast elkaar.';
    }

    public function category(): string
    {
        return 'Lijsten en stappen';
    }

    public function preview(): string
    {
        return 'cms/strips/stappen.webp';
    }

    public function fields(): array
    {
        return [
            Choice::make('opzet', [self::REGULAR => 'Gewoon', self::HOME => 'Home: kaarten aan een tijdlijn'])->label('Opzet')->default(self::REGULAR),
            StripFields::background(StripFields::DARK_GREEN),
            StripFields::codes(),
            StripFields::label(),
            Heading::make('kop')->tag('h2')->tags(['h2', 'h3'])->emphasis()->required(),
            LongText::make('tekst')->label('Inleiding'),
            Items::make('stappen', [
                Heading::make('titel')->tag('h3')->tags(['h3', 'h4']),
                LongText::make('tekst')->label('Tekst')->required(),
            ])->label('Stappen')->itemLabel('Stap')->min(1)->max(12),
        ];
    }
}
