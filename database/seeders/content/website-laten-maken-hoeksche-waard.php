<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Werkgebied / Hoeksche Waard',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Website laten maken in de *Hoeksche Waard*, vanuit \'s-Gravendeel',
            ],
            'intro' => 'Laat je een website maken in de Hoeksche Waard, dan zit je bij MADE er middenin: wij werken vanuit \'s-Gravendeel. Menno bouwt jouw website op maat. Muriël schrijft de teksten en zorgt dat hij gevonden wordt.',
            'tekst' => 'Kennismaken doen we bij jou op de zaak, of online als je dat makkelijker vindt.',
            'fotos' => [
                [
                    'foto' => $site->photo('muriel-en-menno-lachend-op-een-bank'),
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
                    'tekst' => 'Vanuit \'s-Gravendeel, midden in de Hoeksche Waard',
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
                'text' => 'Waar let je op als je een website laat maken?',
            ],
            'tekst' => '<p>Let bij een nieuwe website op vier dingen: beheer, onderhoud, vindbaarheid en eigendom. Zo pakken wij die aan:</p><table><thead><tr><th>Waar je op let</th><th>Waarom</th><th>Zo doen wij het</th></tr></thead><tbody><tr><th>Beheer</th><td>zelf teksten en foto\'s kunnen aanpassen</td><td>in een zelfgekozen CMS (het systeem waarmee je je website bijhoudt) of het MADE-CMS</td></tr><tr><th>Onderhoud en hosting</th><td>updates, back-ups en beveiliging kosten tijd</td><td><a href="/diensten/websitebeheer">websitebeheer</a> voor een vast bedrag per maand of per jaar</td></tr><tr><th>Vindbaarheid</th><td>een website die niet gevonden wordt, is een dure folder</td><td>Muriël schrijft de teksten en doet de SEO. In elke offerte staat een deel over de content.</td></tr><tr><th>Eigendom</th><td>domeinnaam, teksten en code moeten van jou zijn</td><td>alles wat we voor jou bouwen, is van jou. Tools van ons die je gebruikt, zoals het MADE-CMS, blijven van ons.</td></tr></tbody></table>',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Wat we voor ondernemers in de Hoeksche Waard doen',
            ],
            'tekst' => '<p>Wij bouwen websites en webapplicaties, en zorgen dat de websites gevonden worden, als jij dit wilt. Voor ondernemers, stichtingen en mkb in de Hoeksche Waard doen we:</p><ul><li><a href="/diensten/maatwerk-website">maatwerk website</a> en <a href="/diensten/webapplicatie">webapplicatie laten maken</a>, door Menno</li><li><a href="/diensten/seo-en-geo">SEO en GEO</a>, teksten als <a href="/diensten/copywriter">copywriter</a> en <a href="/diensten/social-media-beheer">social media beheer</a>, door Muriël</li><li><a href="/diensten/websitebeheer">websitebeheer</a>, door allebei: Menno de techniek, Muriël de teksten</li></ul><p>Ontwerpen doen we zelf niet. Het ontwerp maken we met AI, of een ontwerper uit ons netwerk maakt het. Een opfrisbeurt kan al met AI, en die passen we aan tot jij tevreden bent.</p>',
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Website laten maken in Oud-Beijerland, Strijen of \'s-Gravendeel?',
            ],
            'tekst' => '<p>We werken in heel de Hoeksche Waard, van Oud-Beijerland en Puttershoek tot Strijen en Numansdorp. We maken graag fysiek kennis en komen regelmatig langs. Ook op locatie werken is mogelijk.</p><p>Wil je zelf gevonden worden door klanten op het eiland? Dan richt Muriël jouw Google Bedrijfsprofiel in en schrijft ze pagina\'s die passen bij hoe mensen hier zoeken. Lees meer bij <a href="/diensten/seo-en-geo">SEO en GEO</a>.</p>',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Wat kost een website laten maken in de Hoeksche Waard?',
            ],
            'tekst' => '<p>De prijs hangt af van het aantal pagina\'s, de functies en de teksten. Na het eerste gesprek krijg je een persoonlijke offerte met een tijdsindicatie. Zo weet je vooraf wat het kost en wanneer je wat kunt verwachten.</p><p>Een website laten maken kost bij MADE vanaf €2.000, exclusief btw.</p>',
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Voor wie in de Hoeksche Waard werkten we al?',
            ],
            'tekst' => '<p>We doen het websitebeheer voor HaarMoment in \'s-Gravendeel en Menno werkte white label voor Congos, dus onder hun naam.</p>',
        ],
    ],
    [
        'vragen',
        [
            'achtergrond' => 'lichtbeige',
            'vragen' => [
                [
                    'vraag' => 'Zijn jullie een webdesignbureau?',
                    'antwoord' => '<p>Nee, MADE bestaat uit Menno en Muriël. Menno is full stack developer, Muriël is SEO-specialist en online marketeer. Voor ontwerp, foto en video werken we met mensen uit ons netwerk.</p>',
                ],
                [
                    'vraag' => 'Ik heb al een website. Moet die opnieuw?',
                    'antwoord' => '<p>Nee, vaak is een opfrisbeurt dan voldoende. We lopen wel altijd de techniek, snelheid en mobiele gebruiksvriendelijkheid na. Is de basis erg summier, dan kan het wel zo zijn dat we een nieuwe website aanraden. Soms is je bestaande site prima, en kun je beter investeren in vindbaarheid. Of volstaat een sjabloon waar je om maatwerk vroeg. Dat zeggen we je dan eerlijk.</p>',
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
            'tekst' => '<p>Vertel ons wat je nodig hebt, dan komen we langs. Wij kijken eerlijk of wij hiervoor de juiste mensen zijn en of we een klik voelen.</p>',
        ],
    ],
];
