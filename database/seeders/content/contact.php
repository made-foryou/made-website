<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'contact',
        [
            'kop' => [
                'text' => 'Wie wil je aan de *lijn*?',
                'tag' => 'h1',
            ],
            'tekst' => '<p>Wat leuk dat je contact met ons op wilt nemen! Wij streven ernaar om op werkdagen binnen 48 uur jouw mail te beantwoorden.</p>',
            'ontvanger' => 'algemeen',
        ],
    ],
    [
        'foto',
        [
            'achtergrond' => 'lichtbeige',
            'foto' => $site->photo('muriel-en-menno-voor-een-raam'),
            'label' => 'Hier vind je ons',
            'tekst' => 'van der Merckstraat 5
3295 XW, \'s Gravendeel',
        ],
    ],
];
