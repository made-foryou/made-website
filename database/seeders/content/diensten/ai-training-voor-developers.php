<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Development / Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'AI-training voor developers: sneller ontwikkelen met *AI*',
            ],
            'intro' => 'In de AI-training voor developers leert Menno jou of jouw team hoe je AI efficiënt inzet bij het bouwen van websites en applicaties. Menno is full stack developer en bouwt al ruim 16 jaar websites en webapplicaties.',
            'tekst' => 'Hij werkt zelf veel met AI, omdat het zijn werk sneller en nauwkeuriger maakt. Vervangen kan AI hem nog niet. Want een mens moet het altijd checken. Iemand zonder kennis zou zomaar fouten over kunnen nemen.',
            'fotos' => [
                [
                    'foto' => $site->photo('menno-trap-laptop'),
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
                    'label' => 'Groep',
                    'tekst' => 'Één-op-één, of tot 10 developers',
                ],
                [
                    'label' => 'Prijs',
                    'tekst' => 'Op aanvraag, na een kennismaking',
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
                'text' => 'Voor wie is deze AI-training?',
            ],
            'tekst' => '<p>De training is voor developers en development-teams die beter, meer of efficiënter met AI willen werken. Bijvoorbeeld als:</p><ul><li>je AI al gebruikt, maar er nog weinig tijd mee wint</li><li>je team wil afspreken hoe en waarvoor jullie AI inzetten</li><li>je een eigen development-team hebt, binnen een bureau of bedrijf</li></ul><p>Wil je zelf AI-toepassingen of agents (AI die zelf meerdere stappen uitvoert) bouwen? Dan zit je bij Menno helemaal goed.</p>',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Wat leer je in de training?',
            ],
            'tekst' => '<p>Je leert AI inzetten bij je dagelijkse development-werk, zonder de controle uit handen te geven. Menno laat zien hoe hij het zelf doet.</p><ul><li>welke taken je aan AI kunt geven, en welke beter niet</li><li>duidelijke opdrachten schrijven, zodat de code klopt met wat je bedoelt</li><li>code van AI controleren voordat je hem gebruikt</li><li>AI inpassen in de werkwijze van je team</li><li>gebruik van Claude, inclusief het bouwen van agents, skills en andere AI-toepassingen</li></ul>',
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Waarom controle nodig blijft',
            ],
            'tekst' => '<p>AI schrijft snel code, maar kent jouw project niet zoals jij. Waar Menno vroeger alle code zelf typte, werkt hij nu veel met AI. Echter kan dat nog niet zonder goede controle en een menselijke touch. Doe je dit niet, dan neem je mogelijk code over die zorgt dat ergens anders iets kapotgaat.</p>',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Zo ziet de training eruit',
            ],
            'tekst' => '<p>De training is praktisch en afgestemd op jullie werk. Menno begint met een gesprek over hoe je team nu werkt, met welke talen en tools. Daarop stemt hij de training af. Menno werkt het beste één-op-één, maar een groep tot 10 developers is ook geen enkel probleem.</p><table><thead><tr><th>Onderdeel</th><th>Zo werkt het</th></tr></thead><tbody><tr><th>Waar</th><td>bij jou op locatie</td></tr><tr><th>Duur</th><td>afhankelijk van voorkennis en afspraken</td></tr><tr><th>Groepsgrootte</th><td>max. 10 developers</td></tr><tr><th>Techstack</th><td>afgestemd op de talen en tools van je team</td></tr><tr><th>Prijs</th><td>op aanvraag, na een kennismaking</td></tr></tbody></table>',
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Vervangt AI een developer?',
            ],
            'tekst' => '<p>Nee, nog niet. AI versnelt het werk van een developer, maar iemand moet blijven controleren of de code klopt, veilig is en past bij het project. Daarom leert Menno je AI gebruiken als hulpmiddel, en blijf jij de developer.</p>',
        ],
    ],
    [
        'alle-diensten',
        [],
    ],
    [
        'contact',
        [
            'tekst' => '<p>Wil je met je team beter gebruikmaken van AI? Menno komt het je graag praktisch uitleggen. Geen verkooppraatje en geen verplichtingen.</p>',
            'ontvanger' => 'development',
        ],
    ],
];
