<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Marketing / Development / samen',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Websitebeheer voor een *vast* bedrag per maand',
            ],
            'intro' => 'Websitebeheer is het bijhouden van je website, zowel technisch als inhoudelijk. Bij MADE doet Menno de techniek, zoals updates, back-ups en beveiliging. Muriël houdt jouw teksten, afbeeldingen en nieuwsberichten actueel.',
            'tekst' => 'Je betaalt een vast bedrag per maand of per jaar, en jij hoeft er niet meer aan te denken.',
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
                    'tekst' => 'Menno en Muriël',
                ],
                [
                    'label' => 'Hosting, support en onderhoud',
                    'tekst' => '€30 per maand, excl. btw',
                ],
                [
                    'label' => 'Betalen',
                    'tekst' => 'Per maand of in één keer per jaar',
                ],
            ],
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'twee-teksten',
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Wat valt er onder websitebeheer?',
            ],
            'tekst' => '<p>Websitebeheer bestaat uit technisch beheer en inhoudelijk beheer. Bij MADE zijn dat twee mensen, ieder met een eigen vak.</p><ul><li>updates van je CMS en plugins</li><li>back-ups van je website</li><li>beveiliging bewaken</li><li>hosting en server regelen</li><li>storingen oplossen en snelheid bewaken</li></ul><ul><li>teksten aanpassen of toevoegen</li><li>afbeeldingen plaatsen of vervangen</li><li>nieuwsberichten en vacatures plaatsen</li><li>nieuwe pagina\'s opmaken</li><li>optioneel: vindbaarheid in de gaten houden</li></ul><p>Een CMS is het contentmanagementsysteem waarmee je je website beheert, zoals WordPress. Een plugin is een uitbreiding daarop, bijvoorbeeld voor een contactformulier. Beide krijgen regelmatig updates. Wie die overslaat, loopt achter op beveiliging en snelheid. Te veel plugins zorgen er ook voor dat jouw website trager wordt.</p><p>Heb je nog geen CMS of wil je er niet maandelijks voor betalen? Dan hebben wij ons eigen MADE-CMS. Dat kunnen we vooraf met je doorlopen, om te zien of dit bij je past.</p>',
            'tweede_tekst' => '<p><strong>Begrippen / kort uitgelegd</strong></p><ul><li><strong>CMS</strong>: Content management systeem: het systeem waarmee je zelf teksten en foto’s op je website aanpast, zoals WordPress.</li><li><strong>Plugin</strong>: Een uitbreiding voor je CMS die een extra functie toevoegt, zoals een formulier of een webshop.</li><li><strong>Hosting</strong>: De plek, een server, waar je website online staat.</li><li><strong>Back-up</strong>: Een reservekopie van je website, zodat we alles kunnen terugzetten als er iets misgaat.</li></ul>',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Wat kost websitebeheer?',
            ],
            'tekst' => '<p>Websitebeheer kost bij MADE een vast bedrag per maand. De hosting, support en onderhoud kosten €30 per maand, exclusief btw. Dit kan ook in één keer per jaar voldaan worden.</p><p>Voor het plaatsen van jouw geschreven teksten en afbeeldingen die jij aanlevert, vragen we een vast bedrag per maand. Hoeveel dit is, bepalen we op basis van jouw vraag. We willen namelijk niet dat je te veel betaalt.</p>',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'foto',
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Website laten onderhouden of zelf doen?',
            ],
            'tekst' => '<p>Zelf doen kan, als je website in een makkelijk systeem staat en je er tijd voor hebt. Teksten aanpassen in WordPress lukt de meeste ondernemers prima. Updates en back-ups zijn een ander verhaal: die vergeet je snel, en een mislukte update kan je site platleggen. Laat je website onderhouden, dan houdt Menno dat voor je in de gaten.</p>',
            'foto' => $site->photo('muriel-en-menno-aan-tafel'),
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Soms is beheer niet genoeg',
            ],
            'tekst' => '<p>Het komt voor dat iemand ons vraagt voor websitebeheer, en dat we iets anders adviseren. Bijvoorbeeld een opfrisbeurt, omdat de site verouderd oogt of lastig werkt op een telefoon. Dan zeggen we dat eerlijk.</p><p>Menno kan je site vernieuwen. Dat valt bij ons onder een <a href="/diensten/maatwerk-website">maatwerk website</a>. Wil je vooral beter gevonden worden, kijk dan bij <a href="/diensten/seo-en-geo">SEO en GEO</a>.</p>',
        ],
    ],
    [
        'alle-diensten',
        [],
    ],
    [
        'contact',
        [
            'tekst' => '<p>Vertel ons welke website je hebt en wat je wilt laten bijhouden. Dan zeggen we eerlijk wat het kost en of beheer het juiste is. Geen verkooppraatje en geen verplichtingen.</p>',
        ],
    ],
];
