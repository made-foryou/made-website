<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Development / Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Webapplicatie laten maken: *maatwerk* software voor jouw proces',
            ],
            'intro' => 'Een webapplicatie laten maken betekent dat je software laat bouwen die een proces van je overneemt, en die je gewoon in je browser gebruikt. Denk aan een klantportaal, een planning of een koppeling met systemen die je al hebt.',
            'tekst' => 'Bij MADE bouwt Menno hem. Hij is full stack developer en bouwt al ruim 16 jaar websites en webapplicaties.',
            'fotos' => [
                [
                    'foto' => $site->photo('menno-portret-bioscoopstoel'),
                ],
            ],
        ],
    ],
    [
        'feiten',
        [
            'feiten' => [
                [
                    'label' => 'Wie',
                    'tekst' => 'Menno, full stack developer',
                ],
                [
                    'label' => 'Tarief',
                    'tekst' => 'Vanaf €75 per uur, excl. btw',
                ],
                [
                    'label' => 'Ervaring',
                    'tekst' => 'Ruim 16 jaar websites en webapplicaties',
                ],
            ],
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Wat is een webapplicatie?',
            ],
            'tekst' => '<p>Een webapplicatie is software die in je browser werkt, zonder dat je iets hoeft te installeren. Het verschil met een website zit in wat je ermee doet:</p><table><thead><tr><th>Verschil</th><th>Website</th><th>Webapplicatie</th></tr></thead><tbody><tr><th>Doel</th><td>informeren en overtuigen</td><td>een taak uitvoeren</td></tr><tr><th>Wat je doet</th><td>lezen en contact opnemen</td><td>inloggen, gegevens invullen, plannen, bestellen</td></tr><tr><th>Voorbeeld</th><td>je bedrijfswebsite</td><td>een klantportaal of een planningssysteem</td></tr></tbody></table>',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'twee-teksten',
            'achtergrond' => 'lichtbeige',
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Wanneer laat je een webapplicatie maken?',
            ],
            'tekst' => '<p>Een webapplicatie laten maken loont als je werk vastloopt in handwerk en losse bestanden. Groei je de Excel-bestanden voorbij? Dan is het tijd voor software. Herken je een van deze situaties, dan is het de moeite waard om met Menno te praten:</p>',
            'tweede_tekst' => '<ul><li>je werkt met spreadsheets die niemand meer overziet</li><li>je doet elke week hetzelfde handwerk opnieuw</li><li>je klanten willen zelf iets regelen, zoals een afspraak of hun gegevens</li><li>je systemen wisselen geen gegevens met elkaar uit</li></ul>',
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Wat voor maatwerk software bouwt Menno?',
            ],
            'tekst' => '<p>Menno bouwt maatwerk software die past bij hoe jij werkt, in plaats van andersom. Een paar voorbeelden:</p><ul><li>een klantportaal, waar klanten inloggen en zelf hun zaken regelen</li><li>een planningssysteem voor afspraken, roosters of projecten</li><li>koppelingen tussen systemen die je al gebruikt, via een API: een vaste manier waarop twee systemen gegevens uitwisselen</li><li>een intern overzicht of dashboard met de cijfers die jij nodig hebt</li></ul><p>Zoek je vooral een nieuwe website, kijk dan bij <a href="/diensten/maatwerk-website">maatwerk website</a>.</p>',
        ],
    ],
    [
        'stappen',
        [
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Zo maken we je webapplicatie',
            ],
            'stappen' => [
                [
                    'tekst' => 'Menno gaat met je in gesprek over het probleem dat de software moet oplossen, en voor wie.',
                ],
                [
                    'tekst' => 'Je krijgt een offerte met een tijdsindicatie.',
                ],
                [
                    'tekst' => 'Samen leggen jullie vast hoe de schermen eruitzien en werken. Het ontwerp kan met AI, of door een ontwerper uit ons netwerk.',
                ],
                [
                    'tekst' => 'Menno bouwt de frontend (wat je ziet) en de backend (wat erachter gebeurt, zoals de database en koppelingen).',
                ],
                [
                    'tekst' => 'De webapplicatie wordt getest door jou en Menno en gaat live.',
                ],
                [
                    'tekst' => 'Daarna kan Menno hem onderhouden en verder uitbouwen.',
                ],
            ],
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'foto',
            'achtergrond' => 'lichtbeige',
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Onderhoud en doorontwikkelen',
            ],
            'tekst' => '<p>Een webapplicatie heeft onderhoud nodig, net als een website. Menno houdt de software veilig en up-to-date, en bouwt verder als je wensen veranderen. Zo groeit je webapplicatie mee met je bedrijf.</p>',
            'foto' => $site->photo('menno-bioscoopstoel-laptop'),
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Wat kost een webapplicatie?',
            ],
            'tekst' => '<p>Het uurtarief van Menno is vanaf €75 per uur, exclusief btw. De precieze prijs hangt af van het aantal functies, het aantal gebruikers en de koppelingen met andere systemen.</p><p>Je kunt ook klein beginnen met een eerste versie die al werkt, en daarna uitbreiden. Dat heet een MVP: een minimale versie om mee te starten. Na het eerste gesprek krijg je een offerte, zodat je vooraf weet waar je aan toe bent.</p>',
        ],
    ],
    [
        'vragen',
        [
            'achtergrond' => 'lichtbeige',
            'kop' => [
                'text' => 'Vragen die we vaak horen over webapplicaties',
            ],
            'vragen' => [
                [
                    'vraag' => 'Kan ik zelf een webapplicatie maken?',
                    'antwoord' => '<p>Een eenvoudige toepassing kun je soms zelf maken met no-code tools: programma\'s waarmee je zonder te programmeren iets bouwt. Moet je software koppelen met andere systemen, veilig met gegevens omgaan of door veel mensen gebruikt worden, dan heb je een developer nodig.</p>',
                ],
                [
                    'vraag' => 'Is de code van mij?',
                    'antwoord' => '<p>Als Menno voor jou de webapplicatie ontwikkelt, dan is de code van jou. Gebruik je een van onze webapplicaties? Dan blijven wij hier eigenaar van. Dat is belangrijk als je later wilt overstappen of uitbreiden. Vraag het altijd na, ook bij andere partijen.</p>',
                ],
            ],
        ],
    ],
    [
        'alle-diensten',
        [],
    ],
    [
        'contact',
        [
            'tekst' => '<p>Vertel Menno welk proces je wilt verbeteren. Hij kijkt eerlijk of maatwerk software nodig is, of dat bestaande software al volstaat. Geen verkooppraatje en geen verplichtingen.</p>',
            'ontvanger' => 'development',
        ],
    ],
];
