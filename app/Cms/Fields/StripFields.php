<?php

declare(strict_types=1);

namespace App\Cms\Fields;

use Made\CmsPackage\Content\Strips\Fields\Choice;
use Made\CmsPackage\Content\Strips\Fields\Text;

/**
 * The fields many strips share, so each asks the same question in the same words: the ground the strip stands on,
 * and the label above its heading with the codes of a group (MA, DE) in a pill before it.
 */
final class StripFields
{
    public const string BEIGE = 'beige';

    public const string LIGHT_BEIGE = 'lichtbeige';

    public const string DARK_GREEN = 'donkergroen';

    public const string NO_CODES = 'geen';

    public static function background(string $default = self::BEIGE): Choice
    {
        return Choice::make('achtergrond', [
            self::BEIGE => 'Beige',
            self::LIGHT_BEIGE => 'Lichtbeige',
            self::DARK_GREEN => 'Donkergroen',
        ])->label('Achtergrond')->default($default);
    }

    /**
     * The codes are stored as the pill shows them, "MA/DE" for both, so a view splits them on the slash.
     */
    public static function codes(): Choice
    {
        return Choice::make('codes', [
            self::NO_CODES => 'Geen',
            'MA' => 'MA: marketing',
            'DE' => 'DE: development',
            'MA/DE' => 'MA / DE: samen',
        ])->label('Codes')->hint('Het blokje voor het label.')->default(self::NO_CODES);
    }

    public static function label(string $key = 'label'): Text
    {
        return Text::make($key)
            ->label('Label')
            ->hint('De kleine hoofdletters boven de kop. Een " / " wordt een amber streep.');
    }
}
