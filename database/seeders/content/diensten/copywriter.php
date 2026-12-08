<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Marketing / Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Copywriter en *tekstschrijver* voor je website, online en offline',
            ],
            'intro' => 'Muriël is copywriter en tekstschrijver voor je website en voor al jouw andere teksten, online en offline. Ze schrijft teksten die passen bij je doelgroep, bij je bedrijf en de intentie van de zoeker.',
            'tekst' => 'Als je wilt, schrijft ze ze zo dat ze ook gevonden worden in Google en AI-tools. Kijk hiervoor bij SEO-teksten laten schrijven.',
            'fotos' => [
                [
                    'foto' => $site->photo('muriel-portret-bioscoopstoel'),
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
                    'tekst' => 'Muriël, copywriter en tekstschrijver',
                ],
                [
                    'label' => 'Tarief',
                    'tekst' => '€70 – €90 per uur, excl. btw',
                ],
                [
                    'label' => 'Kanalen',
                    'tekst' => 'Website, e-mail, social media, pers en drukwerk',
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
                'text' => 'Welke teksten schrijft Muriël?',
            ],
            'tekst' => '<table><thead><tr><th>Kanaal</th><th>Teksten</th></tr></thead><tbody><tr><th>Website</th><td>webteksten, landingspagina\'s, over ons, productteksten voor je webshop</td></tr><tr><th>Vindbaarheid</th><td>SEO-teksten en blogs, zie <a href="/diensten/seo-teksten-laten-schrijven">SEO-teksten laten schrijven</a></td></tr><tr><th>E-mail</th><td>nieuwsbrieven en mailings</td></tr><tr><th>Social media</th><td>posts voor LinkedIn, Instagram en Facebook</td></tr><tr><th>Pers en werving</th><td>persberichten en vacatureteksten</td></tr><tr><th>Drukwerk</th><td>flyers, folders en brochures</td></tr></tbody></table><p>Posts in jouw naam schrijft Muriël niet. Het is jouw verhaal en jouw mening. Ze kan je posts wel controleren en je tips geven. Moet iemand je posts ook plannen en plaatsen, dan valt dat onder <a href="/diensten/social-media-beheer">social media beheer</a>.</p>',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Wat doet een copywriter?',
            ],
            'tekst' => '<p>Een copywriter schrijft teksten met een doel: een bezoeker overtuigen, een vraag beantwoorden of iemand laten bellen. Een tekstschrijver schrijft ook informatieve teksten. In de praktijk lopen die twee woorden door elkaar, en Muriël doet allebei. Wat telt, is dat de tekst doet wat hij moet doen.</p><p>Muriël heeft een marketing- en communicatieachtergrond. Ze heeft dus geleerd om teksten te schrijven die verkopen, en teksten die ingewikkelde onderwerpen eenvoudiger uitleggen.</p>',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'foto',
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Webteksten laten schrijven: hier let Muriël op',
            ],
            'tekst' => '<p>Een goede webtekst heeft per pagina één doel en leest makkelijk. Bij het schrijven van je webteksten let Muriël op deze punten:</p><ul><li>elke pagina heeft een duidelijk doel en een logische vervolgstap, zoals een knop om contact op te nemen</li><li>de tekst bevat de woorden die je klanten gebruiken, zonder dat het onnatuurlijk leest</li><li>korte alinea\'s en duidelijke tussenkoppen, want online lezers scannen</li><li>de tekst klinkt als jouw bedrijf: dat heet je tone of voice</li><li>onder elke vraagkop staat eerst het antwoord, zodat Google en AI-tools het kunnen citeren in hun antwoorden</li></ul><p>Laat je een nieuwe website bouwen bij Menno, dan staat het teksten schrijven als extra optie in de offerte. Dan kun jij zelf bepalen of je dit wilt en hoe. Jouw site kan dus helemaal gevuld opgeleverd worden. Lees de pagina over de <a href="/diensten/maatwerk-website">maatwerk website</a> als je hier meer over wilt weten.</p>',
            'foto' => $site->photo('muriel-van-bovenaf-made-logo'),
        ],
    ],
    [
        'stappen',
        [
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Zo werkt het',
            ],
            'stappen' => [
                [
                    'tekst' => 'We beginnen met een kennismaking over wat de tekst moet doen, en voor wie. Tijdens de kennismaking kletsen we over jouw doelgroep, jouw werk, diensten of product. Dit gesprek neem ik met jouw toestemming op. Zodat ik bij het schrijven van de teksten jouw woorden en uitleg kan gebruiken.',
                ],
                [
                    'tekst' => 'Als de kennismaking voor beiden goed voelt, start Muriël met het verder verzamelen van overige input. Dit doet ze normaliter door middel van een vragenlijst. Als het voor jou makkelijker is om het mondeling te doen, kan dit ook. Bij mensen in de regio kan het fysiek, maar het mag ook online.',
                ],
                [
                    'tekst' => 'Ze schrijft de tekst in jouw tone of voice, gebruikt jouw uitleg en levert de eerste tekst op.',
                ],
                [
                    'tekst' => 'De eerste tekst krijg je opgestuurd. Daarop zijn in principe twee feedbackrondes mogelijk. Dan zou de tekst moeten staan. Daarna worden de overige teksten geschreven.',
                ],
                [
                    'tekst' => 'Bij alle teksten kun je vanaf het begin meelezen. Er is altijd een feedbackronde voordat ze eventueel ook de teksten voor je plaatst.',
                ],
            ],
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Wat kost een copywriter?',
            ],
            'tekst' => '<p>Een tekstschrijver kost bij MADE tussen de €70 en €90 per uur, exclusief btw. Stichtingen betalen minder. Voor deze tarieven raden we aan om contact op te nemen. Dan bespreken we de wensen en een bijpassend kostenplaatje.</p><p>Je kiest zelf hoe je afrekent:</p><table><thead><tr><th>Prijsmodel</th><th>Handig voor</th></tr></thead><tbody><tr><th>Per uur</th><td>doorlopend werk, of teksten waar veel overleg bij komt kijken</td></tr><tr><th>Vaste prijs per project</th><td>een hele website of een reeks teksten, vooraf afgesproken</td></tr></tbody></table>',
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Heb je een tekstschrijver nodig voor je website?',
            ],
            'tekst' => '<p>Niet altijd. Schrijf je zelf goed en graag, dan kan Muriël je teksten nalezen en aanvullen met de woorden waarop gezocht wordt. Zo houd je je eigen stem. Een tekstschrijver inhuren loont vooral als je een nieuwe website laat maken, als je teksten geen aanvragen opleveren of als je er de tijd niet voor hebt. Want het is wel belangrijk om een website regelmatig te updaten.</p>',
        ],
    ],
    [
        'vragen',
        [
            'achtergrond' => 'lichtbeige',
            'vragen' => [
                [
                    'vraag' => 'Wat is het verschil tussen een copywriter en een tekstschrijver?',
                    'antwoord' => '<p>Een copywriter schrijft vooral teksten die moeten overtuigen, een tekstschrijver schrijft ook informatieve teksten. In Nederland worden de twee woorden vaak door elkaar gebruikt. Bij MADE maakt het niet uit welk woord je kiest: Muriël schrijft allebei.</p>',
                ],
                [
                    'vraag' => 'Kun je ook alleen mijn bestaande teksten verbeteren?',
                    'antwoord' => '<p>Ja, dat is geen enkel probleem. Muriël leest je teksten na, maakt ze korter (of langer) en duidelijker en voegt toe wat mist. Dat is vaak sneller en goedkoper dan alles opnieuw laten schrijven. Wil je dat er ook meer verkeer komt naar je website? Of dat jouw website wordt genoemd als bron voor AI? Dan kan ze ook je huidige teksten optimaliseren op vindbaarheid.</p>',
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
            'tekst' => '<p>Vertel Muriël welke teksten je nodig hebt, dan kijkt ze wat past. Geen verkooppraatje en geen verplichtingen.</p>',
            'ontvanger' => 'marketing',
        ],
    ],
];
