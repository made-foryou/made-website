<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Marketing / Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'SEO-teksten laten schrijven die gevonden én *gelezen* worden',
            ],
            'intro' => 'SEO-teksten laten schrijven betekent dat een specialist je teksten schrijft voor je lezer en voor zoekmachines als Google. Bij MADE doet Muriël dat, als SEO-copywriter. Ze is sinds 2019 SEO-specialist en copywriter.',
            'tekst' => 'Elke tekst begint bij het proberen te begrijpen van de klant en het product. Door die combinatie kun je inschatten hoe je klant zoekt, en een zoekwoordonderzoek starten. Zo sluit jouw tekst aan op wat mensen zoeken, en past hij bij jouw merk.',
            'fotos' => [
                [
                    'foto' => $site->photo('muriel-van-bovenaf-made-logo'),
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
                    'tekst' => 'Muriël, SEO-specialist sinds 2019',
                ],
                [
                    'label' => 'Tarief',
                    'tekst' => '€70 – €90 per uur, excl. btw',
                ],
                [
                    'label' => 'Techniek',
                    'tekst' => 'Door Menno, voor hetzelfde tarief',
                ],
            ],
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Wat is een SEO-tekst?',
            ],
            'tekst' => '<p>Een SEO-tekst is een tekst die een zoekvraag beantwoordt, in de woorden die je doelgroep zelf gebruikt. Maar wel aangepast aan jouw merk en tone of voice. SEO staat voor search engine optimization: zorgen dat je gevonden wordt in zoekmachines.</p><p>Als je SEO-teksten gaat schrijven, houd je rekening met twee begrippen:</p><table><thead><tr><th>Begrip</th><th>Wat het betekent</th></tr></thead><tbody><tr><th>Zoekwoord</th><td>Het woord of de zin die iemand in Google typt, zoals "tekstschrijver website"</td></tr><tr><th>Zoekintentie</th><td>Wat iemand met die zoekopdracht wil: iets weten, vergelijken of iets kopen</td></tr></tbody></table><p>Een goede SEO-tekst past bij allebei. Het zoekwoord staat er natuurlijk in, en de tekst geeft wat de zoeker verwacht. In principe schrijf je een pagina per intentie, en daar pas je de zoekwoorden op aan.</p>',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Wat krijg je als je SEO-teksten laat schrijven?',
            ],
            'tekst' => '<p>Je krijgt een tekst die klaar is om online te zetten, met alles wat Google nodig heeft:</p><ul><li>een zoekwoordonderzoek: welke woorden je klanten gebruiken en hoeveel concurrentie er is</li><li>een duidelijke opbouw, met tussenkoppen en onder elke kop eerst het antwoord</li><li>een meta titel en meta description: de titel en het korte tekstje dat Google laat zien</li><li>links naar je andere pagina\'s, zodat bezoekers en Google verder kunnen klikken</li><li>antwoorden op de vragen die mensen stellen in Google en in AI-tools</li></ul><p>Moet er technisch iets veranderen, dan zet Muriël het klaar. Want Muriël kan niet alleen SEO-teksten schrijven, ze kan alles rondom SEO. Dus ook zoekwoordonderzoek, linking en de techniek. Menno voert sommige technische elementen uit, voor hetzelfde tarief als Muriël. Zo krijg je twee specialisten voor dezelfde prijs.</p><p>Heb je al een webdeveloper? Dan zet ze de aan te passen elementen zo klaar dat diegene er direct mee aan de slag kan.</p>',
        ],
    ],
    [
        'stappen',
        [
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Zo start een samenwerking',
            ],
            'stappen' => [
                [
                    'tekst' => 'We beginnen met een kennismaking over jouw bedrijf, merk en jou als persoon. Een samenwerking moet klikken. Deze kennismaking neemt Muriël, met toestemming, op. Dit helpt haar bij het onthouden, maar ook bij het gebruiken van jouw tone of voice in het schrijven.',
                ],
                [
                    'tekst' => 'Is er een klik? Dan doet Muriël het zoekwoordonderzoek. Dat kan vooraf voor alle teksten, of per tekst terwijl ze schrijft. Dit stemt ze af op jouw voorkeur.',
                ],
                [
                    'tekst' => 'Ze schrijft de tekst in jouw tone of voice: de toon en woorden die bij jouw bedrijf passen. Dit is een combinatie van hoe jij zelf jouw product of dienst uitlegt, hoe mensen zoeken en eventueel jouw huidige teksten.',
                ],
                [
                    'tekst' => 'Jij leest mee en geeft feedback. Daarna volgt de laatste versie.',
                ],
                [
                    'tekst' => 'Als je wilt, plaatsen we de tekst ook op je website. Dat scheelt jou werk en tijd.',
                ],
                [
                    'tekst' => 'Elke tekst laten we indexeren (opnemen in Google) via Google Search Console, de gratis tool van Google. Daarna volgen we de posities op de zoekwoorden. Zo kunnen we ook laten zien wat deze teksten opleveren.',
                ],
            ],
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'SEO copywriting voor Google én AI',
            ],
            'tekst' => '<p>AI-tools als ChatGPT nemen het liefst een stuk tekst over dat een vraag in één keer beantwoordt. Daarom schrijft Muriël onder elke vraagkop eerst het antwoord, en daarna pas de uitleg.</p><p>Nieuw is dat overigens niet. Google toonde zulke antwoorden al jaren bovenaan de zoekresultaten.</p>',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'foto',
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Blogs laten schrijven',
            ],
            'tekst' => '<p>Met blogs beantwoord je de vragen die je klanten stellen voordat ze iets kopen. Een blog kan bezoekers trekken die nog aan het oriënteren zijn. Muriël kijkt eerst op welke vragen genoeg wordt gezocht. Zo schrijf je geen blogs die niemand leest.</p><p>Zoek je iemand die je hele content kan oppakken, met planning en strategie, kijk dan bij <a href="/diensten/content-marketing-uitbesteden">content marketing uitbesteden</a>. Dan zie je of dat past bij wat je zoekt.</p>',
            'foto' => $site->photo('muriel-bioscoopstoel-laptop'),
            'fotokant' => 'rechts',
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Wat kost het om SEO-teksten te laten schrijven?',
            ],
            'tekst' => '<p>Het uurtarief van Muriël ligt tussen de €70 en €90 per uur, exclusief btw. We spreken het uurtarief altijd van tevoren met elkaar af. Hij wordt bepaald op basis van de duur en het type van de opdracht.</p><p>Voor stichtingen en non-profits hebben we een aparte prijs. Die willen we graag helpen, dus neem daarvoor contact met ons op.</p>',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Wanneer heb je geen SEO-tekst nodig?',
            ],
            'tekst' => '<p>Niet elke pagina hoeft gevonden te worden. Is je website vooral een digitaal visitekaartje of portfolio, dan heb je meer aan een site die goed bijgehouden wordt. In dat geval adviseren we eerder <a href="/diensten/websitebeheer">websitebeheer</a> dan een hele SEO-strategie. De kans dat er niemand op jouw dienst zoekt, is erg klein. We kijken ook altijd of er wel zoekvolume is als je het op een andere manier verwoordt.</p><p>Teksten voor andere kanalen, zoals een nieuwsbrief, folder of LinkedIn, schrijft Muriël als <a href="/diensten/copywriter">copywriter</a>.</p>',
        ],
    ],
    [
        'vragen',
        [
            'kop' => [
                'text' => 'Vragen die we vaak horen over SEO-teksten',
            ],
            'vragen' => [
                [
                    'vraag' => 'Kan ChatGPT ook SEO-teksten schrijven?',
                    'antwoord' => '<p>ChatGPT kan een tekst schrijven, maar weet niet wat jouw klanten vragen of wat jij in de praktijk ziet. Die ervaring weegt voor Google zwaar mee. Een AI-tool weet ook niet welke zoekwoorden voor jouw site haalbaar zijn. Daarvoor is het zoekwoordonderzoek van een SEO-specialist nodig. Dit zou natuurlijk ook met AI kunnen, maar als je niet precies weet waar je mee bezig bent, kan het zomaar zijn dat je je tijd verkeerd besteedt.</p>',
                ],
                [
                    'vraag' => 'Kan ik SEO-teksten ook zelf schrijven?',
                    'antwoord' => '<p>Ja, als je weet welke woorden erin moeten en hoe je de tekst opbouwt. Schrijf je graag zelf, dan geeft Muriël aan welke zoekwoorden en vragen erin horen. Of zij checkt jouw teksten en optimaliseert ze op de zoekwoorden en de opbouw. Zo houd je je eigen stem.</p>',
                ],
                [
                    'vraag' => 'Heeft SEO nog zin nu iedereen AI gebruikt?',
                    'antwoord' => '<p>Ja. De AI-overzichten van Google gebruiken informatie uit de gewone zoekresultaten. Wie niet vindbaar is in Google, wordt daar ook niet genoemd. Een goede SEO-tekst helpt dus voor allebei.</p>',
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
            'tekst' => '<p>Vertel Muriël welke teksten je nodig hebt, dan kijkt ze eerlijk wat er te halen valt. Geen verkooppraatje en geen verplichtingen.</p>',
            'ontvanger' => 'marketing',
        ],
    ],
];
