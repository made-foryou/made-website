<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Werkgebied / Dordrecht',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Website laten maken in *Dordrecht*, en gevonden worden',
            ],
            'intro' => 'Laat je bij MADE een website maken in Dordrecht, dan bouwt Menno hem en zorgt Muriël dat hij gevonden wordt. Wij werken vanuit \'s-Gravendeel, aan de andere kant van de Kiltunnel.',
            'tekst' => 'Voor ondernemers, stichtingen en mkb in Dordrecht en de Drechtsteden komen we graag langs, voor een kennismaking. Wil je ons af en toe graag op kantoor zien, dan kan dat. Wij zijn flexibel, ben jij dat dan ook?',
            'fotos' => [
                [
                    'foto' => $site->photo('muriel-en-menno-van-bovenaf'),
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
                    'tekst' => 'Menno bouwt, Muriël schrijft en optimaliseert',
                ],
                [
                    'label' => 'Website',
                    'tekst' => 'Vanaf €2.000, excl. btw',
                ],
                [
                    'label' => 'Locatie',
                    'tekst' => 'Vanuit \'s-Gravendeel, net over de Kiltunnel',
                ],
            ],
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Wat we voor ondernemers in Dordrecht doen',
            ],
            'tekst' => '<p>In Dordrecht bouwen we websites en webapplicaties, en zorgen we voor SEO, teksten en online marketing. Bij elke dienst zie je wie het doet.</p><table><thead><tr><th>Dienst</th><th>Wie</th><th>Meer lezen</th></tr></thead><tbody><tr><th>Website laten maken, op maat</th><td>Menno</td><td><a href="/diensten/maatwerk-website">maatwerk website</a></td></tr><tr><th>Webapplicatie laten maken</th><td>Menno</td><td><a href="/diensten/webapplicatie">webapplicatie laten maken</a></td></tr><tr><th>SEO en GEO, ook lokaal</th><td>Muriël</td><td><a href="/diensten/seo-en-geo">SEO en GEO</a></td></tr><tr><th>Teksten als tekstschrijver en copywriter</th><td>Muriël</td><td><a href="/diensten/copywriter">copywriter</a></td></tr><tr><th>Online marketing en social media</th><td>Muriël</td><td><a href="/diensten/online-marketeer-inhuren">online marketeer inhuren</a></td></tr><tr><th>Websitebeheer</th><td>Menno en Muriël</td><td><a href="/diensten/websitebeheer">websitebeheer</a></td></tr></tbody></table><p>De meeste bedrijven hebben twee partijen: iemand die de website bouwt en iemand die hem vindbaar maakt. Dat geeft veel ge-mail. Wij werken samen. Dat scheelt veel tijd.</p>',
        ],
    ],
    [
        'stappen',
        [
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Website laten maken in Dordrecht: zo werkt het',
            ],
            'stappen' => [
                [
                    'tekst' => 'Je maakt kennis met Menno, bij jou in Dordrecht of online.',
                ],
                [
                    'tekst' => 'Je krijgt een offerte met een tijdsindicatie. Daarin staat ook een optie over de teksten.',
                ],
                [
                    'tekst' => 'Het ontwerp maken we met AI, of een ontwerper uit jouw of ons netwerk maakt het.',
                ],
                [
                    'tekst' => 'Menno bouwt de website. Muriël schrijft (als je hiervoor gekozen hebt) de teksten en zorgt voor de vindbaarheid.',
                ],
                [
                    'tekst' => 'De website gaat live. Daarna kunnen we hem voor je bijhouden.',
                ],
            ],
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Wat kost een website laten maken in Dordrecht?',
            ],
            'tekst' => '<p>Een website laten maken kost bij MADE vanaf €2.000, exclusief btw. De prijs hangt af van het aantal pagina\'s, de functies en de teksten. Wij maken een offerte altijd persoonlijk en passend bij jouw aanvraag. Na het eerste gesprek weet je waar je aan toe bent.</p>',
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'SEO in Dordrecht: lokaal gevonden worden',
            ],
            'tekst' => '<p>Lokaal gevonden worden begint bij een goed ingevuld Google Bedrijfsprofiel en een website die zegt waar je werkt. Zoekt iemand een dienst in Dordrecht, dan laat Google eerst bedrijven uit de buurt zien, met hun reviews. Ook AI-overzichten noemen bij zulke zoekopdrachten lokale bedrijven met hun adres en reviews.</p><p><a href="/over-ons/muriel">Muriël is SEO-specialist.</a> Ze richt jouw Bedrijfsprofiel in en schrijft pagina\'s die passen bij hoe mensen in jouw regio zoeken.</p>',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Ben je zelf webdesigner of bureau in Dordrecht?',
            ],
            'tekst' => '<p>Dan kun je ons ook white label inschakelen: wij doen het werk, onder jouw naam. Wij ontwerpen zelf niet, dus webdesigners zijn voor ons partners. Menno bouwt wat jij ontwerpt, en Muriël schrijft de teksten of doet de SEO onder jouw naam. Ook bij drukte of ziekte springen we bij.</p>',
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Voor wie in Dordrecht werkten we al?',
            ],
            'tekst' => '<p>Menno heeft al voor meerdere verenigingen en bedrijven websites gebouwd in Dordrecht. Zo bouwde en onderhoudt hij de website van TTV Merwestad. Voor het Closed Singers Ensemble doet hij het beheer en de hosting. Bij digitaal bureau Elephant werkte hij white label.</p>',
        ],
    ],
    [
        'vragen',
        [
            'achtergrond' => 'lichtbeige',
            'vragen' => [
                [
                    'vraag' => 'Komen jullie ook langs in Dordrecht?',
                    'antwoord' => '<p>Ja. Kom je uit Dordrecht of de Drechtsteden, dan maken we graag fysiek kennis en komen we regelmatig langs. Ook op locatie werken kan. Verder werken we vanuit ons eigen kantoor.</p>',
                ],
                [
                    'vraag' => 'Werken jullie alleen in Dordrecht?',
                    'antwoord' => '<p>Nee, we werken in heel de Drechtsteden en daarbuiten. Denk aan Zwijndrecht, Papendrecht en Sliedrecht, maar ook de <a href="/website-laten-maken-hoeksche-waard">Hoeksche Waard</a>, Rotterdam en Breda. Daarbuiten zie je ons vooral online.</p>',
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
            'tekst' => '<p>Vertel ons wat je nodig hebt. Wij kijken eerlijk of wij hiervoor de juiste mensen zijn. Geen verkooppraatje en geen verplichtingen.</p>',
        ],
    ],
];
