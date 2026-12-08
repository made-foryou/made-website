<?php

declare(strict_types=1);

namespace App\Cms\Strips;

use App\Cms\Fields\StripFields;
use Made\CmsPackage\Content\Strips\Fields\Button;
use Made\CmsPackage\Content\Strips\Fields\Choice;
use Made\CmsPackage\Content\Strips\Fields\Heading;
use Made\CmsPackage\Content\Strips\Fields\Image;
use Made\CmsPackage\Content\Strips\Fields\LongText;
use Made\CmsPackage\Content\Strips\StripType;

/**
 * A wide photo with a panel half over it (artboard Elementen / Paneel-stroken): the tiles MA and DE, a label, a
 * heading, a short text and a button. The photo takes eight columns, the panel six; they overlap two.
 */
final class Paneel extends StripType
{
    public function key(): string
    {
        return 'paneel';
    }

    public function label(): string
    {
        return 'Paneel';
    }

    public function description(): string
    {
        return 'Een brede foto met een paneel erover, voor één dienst of boodschap met een knop.';
    }

    public function category(): string
    {
        return 'Tekst en beeld';
    }

    public function preview(): string
    {
        return 'cms/strips/paneel.webp';
    }

    public function fields(): array
    {
        return [
            StripFields::background(),
            Choice::make('paneel', ['donker' => 'Donkergroen', 'wit' => 'Wit'])->label('Paneel')->default('donker'),
            Image::make('foto')->label('Foto'),
            Choice::make('fotokant', ['links' => 'Links', 'rechts' => 'Rechts'])->label('Foto staat')->default('links'),
            StripFields::codes()->label('Tegels')->hint('De tegels boven in het paneel.'),
            StripFields::label(),
            Heading::make('kop')->tag('h2')->tags(['h2', 'h3'])->emphasis()->required(),
            LongText::make('tekst')->label('Tekst'),
            Button::make('knop')->label('Knop'),
        ];
    }
}
