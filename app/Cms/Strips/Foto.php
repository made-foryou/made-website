<?php

declare(strict_types=1);

namespace App\Cms\Strips;

use App\Cms\Fields\StripFields;
use Made\CmsPackage\Content\Strips\Fields\Choice;
use Made\CmsPackage\Content\Strips\Fields\Image;
use Made\CmsPackage\Content\Strips\Fields\LongText;
use Made\CmsPackage\Content\Strips\StripType;

/**
 * A wide photo with the brand mark on its corner and a short description beside it (artboard Foto met omschrijving).
 */
final class Foto extends StripType
{
    public function key(): string
    {
        return 'foto';
    }

    public function label(): string
    {
        return 'Foto met omschrijving';
    }

    public function description(): string
    {
        return 'Een brede foto met een label en een paar regels tekst ernaast.';
    }

    public function category(): string
    {
        return 'Tekst en beeld';
    }

    public function preview(): string
    {
        return 'cms/strips/foto.webp';
    }

    public function fields(): array
    {
        return [
            StripFields::background(),
            Image::make('foto')->label('Foto')->hint('Liggend: de foto wordt 16:9.')->required(),
            Choice::make('fotokant', ['links' => 'Links', 'rechts' => 'Rechts'])->label('Foto staat')->default('links'),
            StripFields::label(),
            LongText::make('tekst')->label('Tekst'),
        ];
    }
}
