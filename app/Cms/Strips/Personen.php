<?php

declare(strict_types=1);

namespace App\Cms\Strips;

use App\Cms\Fields\StripFields;
use Made\CmsPackage\Content\Strips\Fields\Choice;
use Made\CmsPackage\Content\Strips\Fields\Heading;
use Made\CmsPackage\Content\Strips\Fields\Image;
use Made\CmsPackage\Content\Strips\Fields\Items;
use Made\CmsPackage\Content\Strips\Fields\Link;
use Made\CmsPackage\Content\Strips\Fields\LongText;
use Made\CmsPackage\Content\Strips\Fields\Text;
use Made\CmsPackage\Content\Strips\StripType;

/**
 * Muriël and Menno side by side, each a card with a photo, the tile of their group, their roles and a short text,
 * leading to their own page.
 */
final class Personen extends StripType
{
    public function key(): string
    {
        return 'personen';
    }

    public function label(): string
    {
        return 'Personen';
    }

    public function description(): string
    {
        return 'Een kaart per persoon met foto en rol, die naar de eigen pagina leidt.';
    }

    public function category(): string
    {
        return 'Diensten, mensen en contact';
    }

    public function preview(): string
    {
        return 'cms/strips/personen.webp';
    }

    public function fields(): array
    {
        return [
            StripFields::background(),
            StripFields::label(),
            Heading::make('kop')->tag('h2')->tags(['h2', 'h3'])->emphasis(),
            Items::make('personen', [
                Image::make('foto')->label('Foto')->required(),
                Choice::make('groep', ['marketing' => 'Marketing', 'development' => 'Development'])->label('Groep')->default('marketing'),
                Heading::make('naam')->tag('h3')->tags(['h3'])->required(),
                Text::make('rollen')->label('Rollen')->hint('Een " / " wordt een amber streep.'),
                LongText::make('tekst')->label('Tekst'),
                Link::make('link')->label('Gaat naar')->required(),
            ])->label('Personen')->itemLabel('Persoon')->min(1)->max(2),
        ];
    }
}
