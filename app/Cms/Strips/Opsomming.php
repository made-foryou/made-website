<?php

declare(strict_types=1);

namespace App\Cms\Strips;

use App\Cms\Fields\StripFields;
use Made\CmsPackage\Content\Strips\Fields\Button;
use Made\CmsPackage\Content\Strips\Fields\Choice;
use Made\CmsPackage\Content\Strips\Fields\Heading;
use Made\CmsPackage\Content\Strips\Fields\Image;
use Made\CmsPackage\Content\Strips\Fields\Items;
use Made\CmsPackage\Content\Strips\Fields\LongText;
use Made\CmsPackage\Content\Strips\Fields\Text;
use Made\CmsPackage\Content\Strips\StripType;

/**
 * A row of services or subjects beside a photo, each with a heading, a short text and a text link (artboard
 * Elementen / Opsomming-stroken). Home has a version of its own, with a number in the pill and the codes as big
 * letters behind the strip.
 */
final class Opsomming extends StripType
{
    public const string HOME = 'home';

    public const string REGULAR = 'gewoon';

    public function key(): string
    {
        return 'opsomming';
    }

    public function label(): string
    {
        return 'Opsomming';
    }

    public function description(): string
    {
        return 'Een rij diensten of onderwerpen, elk met een kop, een korte tekst en een link, naast een foto.';
    }

    public function category(): string
    {
        return 'Lijsten en stappen';
    }

    public function preview(): string
    {
        return 'cms/strips/opsomming.webp';
    }

    public function fields(): array
    {
        return [
            Choice::make('opzet', [self::REGULAR => 'Gewoon', self::HOME => 'Home'])->label('Opzet')->default(self::REGULAR),
            StripFields::background(StripFields::LIGHT_BEIGE),
            Text::make('nummer')->label('Nummer')->hint('In het blokje voor het label, zoals 01.')->showWhen('opzet', self::HOME),
            StripFields::codes()->hint('Het blokje voor het label; bij Home de grote letters en de tegel op de foto.'),
            StripFields::label(),
            Heading::make('kop')->tag('h2')->tags(['h2', 'h3'])->emphasis()->required(),
            Items::make('rijen', [
                Heading::make('titel')->tag('h3')->tags(['h3', 'h4'])->emphasis()->required(),
                LongText::make('tekst')->label('Tekst'),
                Button::make('knop')->label('Link'),
            ])->label('Rijen')->itemLabel('Rij')->min(1)->max(8),
            Image::make('foto')->label('Foto'),
            Choice::make('fotokant', ['rechts' => 'Rechts', 'links' => 'Links'])->label('Foto staat')->default('rechts'),
        ];
    }
}
