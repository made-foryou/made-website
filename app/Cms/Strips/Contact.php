<?php

declare(strict_types=1);

namespace App\Cms\Strips;

use App\Cms\Fields\StripFields;
use App\Contact\Actions\ListContactPeople;
use Made\CmsPackage\Content\Strips\Fields\Choice;
use Made\CmsPackage\Content\Strips\Fields\Heading;
use Made\CmsPackage\Content\Strips\Fields\RichText;
use Made\CmsPackage\Content\Strips\StripType;

/**
 * Who to reach at MADE and the form to write to them. The people come from config/site.php, the form is the same on
 * every page; the editor chooses who it goes to first.
 */
final class Contact extends StripType
{
    public function key(): string
    {
        return 'contact';
    }

    public function label(): string
    {
        return 'Contact';
    }

    public function description(): string
    {
        return 'Wie je kunt mailen en het contactformulier.';
    }

    public function category(): string
    {
        return 'Diensten, mensen en contact';
    }

    public function preview(): string
    {
        return 'cms/strips/contact.webp';
    }

    public function fields(): array
    {
        return [
            StripFields::background(),
            StripFields::label()->default('Contact'),
            Heading::make('kop')->tag('h2')->tags(['h1', 'h2', 'h3'])->emphasis()->default(['text' => 'Even *kennismaken*?'])
                ->hint('Kies h1 als de strook de pagina opent, zoals op Contact.'),
            RichText::make('tekst')->label('Tekst'),
            Choice::make('ontvanger', [
                ListContactPeople::GENERAL => 'Algemeen',
                'marketing' => 'Muriël',
                'development' => 'Menno',
            ])->label('Bericht gaat eerst naar')->default(ListContactPeople::GENERAL),
        ];
    }

    public function with(array $values): array
    {
        return ['mensen' => ListContactPeople::make()->handle()];
    }
}
