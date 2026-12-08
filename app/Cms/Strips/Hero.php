<?php

declare(strict_types=1);

namespace App\Cms\Strips;

use App\Cms\Fields\StripFields;
use App\Navigation\Actions\BuildBreadcrumb;
use Made\CmsPackage\Content\Models\Page;
use Made\CmsPackage\Content\Strips\Fields\Button;
use Made\CmsPackage\Content\Strips\Fields\Choice;
use Made\CmsPackage\Content\Strips\Fields\Heading;
use Made\CmsPackage\Content\Strips\Fields\Image;
use Made\CmsPackage\Content\Strips\Fields\Items;
use Made\CmsPackage\Content\Strips\Fields\LongText;
use Made\CmsPackage\Content\Strips\Fields\Text;
use Made\CmsPackage\Content\Strips\StripType;

/**
 * The strip a page opens with (artboard Elementen / Hero-stroken): the h1 with a label, two texts and up to two
 * actions, next to one, two or three photos. Home has a version of its own. A page under another page gets the way
 * back to it above the label.
 */
final class Hero extends StripType
{
    public const string HOME = 'home';

    public const string REGULAR = 'gewoon';

    public function key(): string
    {
        return 'hero';
    }

    public function label(): string
    {
        return 'Hero';
    }

    public function description(): string
    {
        return 'De opening van een pagina, met de h1 en één, twee of drie foto\'s.';
    }

    public function category(): string
    {
        return 'Begin van de pagina';
    }

    public function preview(): string
    {
        return 'cms/strips/hero.webp';
    }

    public function fields(): array
    {
        return [
            Choice::make('opzet', [self::REGULAR => 'Gewoon', self::HOME => 'Home'])
                ->label('Opzet')
                ->hint('Home heeft een opzet van zichzelf, met één foto en een kaartje erop.')
                ->default(self::REGULAR),
            StripFields::codes(),
            StripFields::label(),
            Heading::make('kop')->tag('h1')->tags(['h1'])->emphasis()->required(),
            LongText::make('intro')->label('Inleiding'),
            LongText::make('tekst')->label('Tekst'),
            Items::make('acties', [
                Button::make('knop')->label('Knop')->required(),
                Choice::make('stijl', ['primair' => 'Primaire knop', 'secundair' => 'Secundaire knop', 'tekstlink' => 'Tekstlink'])
                    ->label('Stijl')
                    ->default('secundair'),
            ])->label('Acties')->itemLabel('Actie')->max(2),
            Items::make('fotos', [
                Image::make('foto')->label('Foto')->required(),
            ])->label('Foto\'s')->itemLabel('Foto')->hint('Bij Home telt alleen de eerste.')->max(3),
            Choice::make('fotokant', ['rechts' => 'Rechts', 'links' => 'Links'])
                ->label('Foto\'s staan')
                ->default('rechts')
                ->showWhen('opzet', self::REGULAR),
            Text::make('bijschrift')->label('Bijschrift')->hint('Bij Home het kaartje op de foto. Een " / " wordt een amber streep.'),
        ];
    }

    public function withPage(array $values, Page $page): array
    {
        return [
            'kruimel' => $values['opzet'] === self::HOME ? null : BuildBreadcrumb::make()->handle($page),
        ];
    }
}
