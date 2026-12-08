<?php

declare(strict_types=1);

namespace App\Cms\Strips;

use App\Cms\Fields\StripFields;
use Made\CmsPackage\Content\Strips\Fields\Heading;
use Made\CmsPackage\Content\Strips\Fields\Items;
use Made\CmsPackage\Content\Strips\Fields\RichText;
use Made\CmsPackage\Content\Strips\Fields\Text;
use Made\CmsPackage\Content\Strips\StripType;

/**
 * Questions people often ask, each folding open to its answer. The markup tells search engines it is a list of
 * questions with their answers (schema.org FAQPage).
 */
final class Vragen extends StripType
{
    public function key(): string
    {
        return 'vragen';
    }

    public function label(): string
    {
        return 'Vragen';
    }

    public function description(): string
    {
        return 'Veelgestelde vragen die openklappen naar hun antwoord.';
    }

    public function category(): string
    {
        return 'Lijsten en stappen';
    }

    public function preview(): string
    {
        return 'cms/strips/vragen.webp';
    }

    public function fields(): array
    {
        return [
            StripFields::background(StripFields::LIGHT_BEIGE),
            Heading::make('kop')->tag('h2')->tags(['h2', 'h3'])->emphasis()->default(['text' => 'Vragen die we vaak horen']),
            Items::make('vragen', [
                Text::make('vraag')->label('Vraag')->required(),
                RichText::make('antwoord')->label('Antwoord')->required(),
            ])->label('Vragen')->itemLabel('Vraag')->min(1),
        ];
    }
}
