<?php

declare(strict_types=1);

namespace App\Cms\Strips;

use App\Cms\Fields\StripFields;
use Made\CmsPackage\Content\Strips\Fields\Button;
use Made\CmsPackage\Content\Strips\Fields\Choice;
use Made\CmsPackage\Content\Strips\Fields\Heading;
use Made\CmsPackage\Content\Strips\Fields\Image;
use Made\CmsPackage\Content\Strips\Fields\RichText;
use Made\CmsPackage\Content\Strips\Fields\Text;
use Made\CmsPackage\Content\Strips\StripType;

/**
 * All running text of a page (artboard Elementen / Tekst-stroken): one column, text beside a photo, or two texts side
 * by side under one heading. Beside a photo the photo sets the columns: a standing photo leaves the text more room
 * than a lying one.
 */
final class Tekst extends StripType
{
    public const string ONE_COLUMN = 'een-kolom';

    public const string WITH_PHOTO = 'foto';

    public const string TWO_TEXTS = 'twee-teksten';

    public function key(): string
    {
        return 'tekst';
    }

    public function label(): string
    {
        return 'Tekst';
    }

    public function description(): string
    {
        return 'Lopende tekst met een kop: in één kolom, naast een foto of als twee teksten naast elkaar.';
    }

    public function category(): string
    {
        return 'Tekst en beeld';
    }

    public function preview(): string
    {
        return 'cms/strips/tekst.webp';
    }

    public function fields(): array
    {
        return [
            Choice::make('opzet', [
                self::ONE_COLUMN => 'Eén kolom',
                self::WITH_PHOTO => 'Tekst met een foto',
                self::TWO_TEXTS => 'Twee teksten naast elkaar',
            ])->label('Opzet')->default(self::ONE_COLUMN),
            StripFields::background(),
            StripFields::codes(),
            StripFields::label(),
            Heading::make('kop')->tag('h2')->tags(['h2', 'h3'])->emphasis()->required(),
            Choice::make('kopgrootte', ['normaal' => 'Normaal', 'groot' => 'Groot'])
                ->label('Grootte van de kop')
                ->hint('Een grote kop past bij een korte tekst.')
                ->default('normaal')
                ->showWhen('opzet', self::ONE_COLUMN),
            RichText::make('tekst')->label('Tekst')->headings(['h3'])->tables(),
            RichText::make('tweede_tekst')->label('Tweede tekst')->headings(['h3'])->tables()->showWhen('opzet', self::TWO_TEXTS),
            Image::make('foto')->label('Foto')->hint('Een staande foto geeft de tekst meer ruimte dan een liggende.')->showWhen('opzet', self::WITH_PHOTO),
            Choice::make('fotokant', ['links' => 'Links', 'rechts' => 'Rechts'])->label('Foto staat')->default('links')->showWhen('opzet', self::WITH_PHOTO),
            Text::make('bijschrift')->label('Bijschrift')->hint('Onder de foto. Een " / " wordt een amber streep.')->showWhen('opzet', self::WITH_PHOTO),
            Button::make('knop')->label('Knop'),
        ];
    }

    /**
     * Whether the photo stands (higher than wide) or lies, which sets the columns of text and photo.
     */
    public function with(array $values): array
    {
        $photo = $values['foto'] ?? null;
        $isStanding = is_array($photo) && is_int($photo['width']) && is_int($photo['height']) && $photo['height'] > $photo['width'];

        return ['fotovorm' => $isStanding ? 'staand' : 'liggend'];
    }
}
