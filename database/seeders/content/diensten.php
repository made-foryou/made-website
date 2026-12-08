<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Diensten',
            'kop' => [
                'text' => 'Onze *diensten*',
            ],
            'intro' => 'MADE levert verschillende diensten op het gebied van marketing en development. Menno bouwt, Muriël zorgt voor de vindbaarheid. Wij werken voor zzp\'ers, MKB-bedrijven, stichtingen en kleine marketingbureaus (white label) in de Drechtsteden, de Hoeksche Waard, omgeving van Rotterdam en Breda. Verder weg kan ook, maar dan zie je ons voornamelijk online.',
            'tekst' => 'De reden dat we dit samen doen is simpel. Een website die technisch prachtig is maar niet gezien of gevonden wordt, is een dure folder. En een plan voor de vindbaarheid van een site die traag is of niet converteert, is weggegooid geld. Die twee moeten op elkaar afgestemd zijn. Dat scheelt veel mailverkeer en communicatieproblemen.',
            'fotos' => [
                [
                    'foto' => $site->photo('muriel-en-menno-van-bovenaf'),
                ],
                [
                    'foto' => $site->photo('muriel-bioscoopstoel-laptop'),
                ],
                [
                    'foto' => $site->photo('menno-bioscoopstoel-laptop'),
                ],
            ],
            'bijschrift' => 'Acht diensten / twee mensen',
        ],
    ],
    [
        'opsomming',
        [
            'label' => 'Marketing / Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Wat Muriël *regelt*',
            ],
            'rijen' => [
                [
                    'titel' => [
                        'text' => 'SEO / GEO',
                    ],
                    'tekst' => 'Wil jij dat jouw website of webshop beter vindbaar is? We helpen je graag van content tot techniek.',
                    'knop' => [
                        'text' => 'Lees meer over SEO en GEO',
                        'link' => $site->page('/diensten/seo-en-geo'),
                    ],
                ],
                [
                    'titel' => [
                        'text' => 'SEO-teksten laten schrijven',
                    ],
                    'tekst' => 'SEO-teksten laten schrijven betekent dat een specialist je teksten schrijft voor je lezer en voor zoekmachines als Google. Bij MADE doet Muriël dat, als SEO-copywriter.',
                    'knop' => [
                        'text' => 'Lees meer over SEO-teksten',
                        'link' => $site->page('/diensten/seo-teksten-laten-schrijven'),
                    ],
                ],
                [
                    'titel' => [
                        'text' => 'Copywriter',
                    ],
                    'tekst' => 'Heb jij teksten nodig voor je online of offline kanalen? Creatief geschreven, en als je wilt ook vindbaar in Google en AI.',
                    'knop' => [
                        'text' => 'Lees meer over copywriting',
                        'link' => $site->page('/diensten/copywriter'),
                    ],
                ],
                [
                    'titel' => [
                        'text' => 'Social media beheer',
                    ],
                    'tekst' => 'Social media beheer betekent dat iemand je kanalen bijhoudt: van plan en teksten tot het plaatsen van je posts. Bij MADE doet Muriël dat, organisch.',
                    'knop' => [
                        'text' => 'Lees meer over social media beheer',
                        'link' => $site->page('/diensten/social-media-beheer'),
                    ],
                ],
            ],
            'foto' => $site->photo('muriel-portret-laptop'),
        ],
    ],
    [
        'opsomming',
        [
            'label' => 'Development / Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Wat Menno *bouwt*',
            ],
            'rijen' => [
                [
                    'titel' => [
                        'text' => 'Maatwerk website',
                    ],
                    'tekst' => 'Een website gemaakt, passend bij jouw bedrijf. Niet vast aan een specifiek thema of plug-in. Alles is mogelijk.',
                    'knop' => [
                        'text' => 'Lees meer over maatwerk websites',
                        'link' => $site->page('/diensten/maatwerk-website'),
                    ],
                ],
                [
                    'titel' => [
                        'text' => 'Webapplicatie',
                    ],
                    'tekst' => 'Groei jij de excelbestanden voorbij? Dan is het tijd voor software. Dit ontwikkelen we graag op maat voor jou.',
                    'knop' => [
                        'text' => 'Lees meer over webapplicaties',
                        'link' => $site->page('/diensten/webapplicatie'),
                    ],
                ],
                [
                    'titel' => [
                        'text' => 'AI training',
                    ],
                    'tekst' => 'Wil jij dat jouw development-team beter, meer of efficiënter met AI gaat ontwikkelen? We helpen je graag.',
                    'knop' => [
                        'text' => 'Lees meer over de AI-training',
                        'link' => $site->page('/diensten/ai-training-voor-developers'),
                    ],
                ],
            ],
            'foto' => $site->photo('menno-portret-trap'),
            'fotokant' => 'links',
        ],
    ],
    [
        'paneel',
        [
            'foto' => $site->photo('muriel-van-bovenaf-made-logo'),
            'fotokant' => 'rechts',
            'codes' => 'MA/DE',
            'label' => 'Marketing / Development / samen',
            'kop' => [
                'text' => 'Website*beheer*',
            ],
            'tekst' => 'Heb jij een website, maar geen tijd om hem bij te houden? Menno helpt je met de techniek, Muriël regelt de inhoud. Dit alles voor één vast bedrag per maand (of per jaar).',
            'knop' => [
                'text' => 'Lees meer over websitebeheer',
                'link' => $site->page('/diensten/websitebeheer'),
            ],
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'foto',
            'achtergrond' => 'donkergroen',
            'label' => 'Package deal?',
            'kop' => [
                'text' => 'Zo wordt MA/DE, *MADE*',
            ],
            'tekst' => '<p>Wil je een nieuwe website? Menno bouwt hem, Muriël zorgt dat het een goede structuur en passende content krijgt, uiteraard is dit ook mogelijk met het oog op de vindbaarheid in Google en AI.</p><p>Wil je een betere vindbaarheid? Muriël zorgt voor de content, het zoekwoordonderzoek, linking en zet de technische optimalisaties klaar. Menno voert de technische optimalisaties uit die alleen developers kunnen.</p>',
            'foto' => $site->photo('muriel-en-menno-lachend-op-een-bank'),
            'fotokant' => 'rechts',
            'bijschrift' => 'MA / DE / één offerte',
        ],
    ],
    [
        'contact',
        [
            'kop' => [
                'text' => 'Wil je met ons *sparren*?',
            ],
        ],
    ],
];
