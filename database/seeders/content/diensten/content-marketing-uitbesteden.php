<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Marketing / Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Content marketing uitbesteden: van strategie tot *publicatie*',
            ],
            'intro' => 'Content marketing uitbesteden betekent dat iemand anders je content bedenkt, maakt en publiceert, op basis van jouw kennis. Bij MADE doet Muriël dat.',
            'tekst' => 'Ze maakt je contentstrategie, de planning en de content zelf: blogs, posts en nieuwsbrieven. Alles organisch, dus zonder betaalde advertenties.',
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
                    'tekst' => 'Muriël',
                ],
                [
                    'label' => 'Tarief',
                    'tekst' => '€70 – €90 per uur, excl. btw',
                ],
                [
                    'label' => 'Eigendom',
                    'tekst' => 'Alle content is van jou',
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
                'text' => 'Wat valt er allemaal onder content marketing?',
            ],
            'tekst' => '<p>Onder content marketing valt alle content die je maakt om je klanten verder te helpen, zodat ze jou leren kennen en vertrouwen. Content geeft antwoord op een vraag. Reclame vraagt om aandacht. Dit valt eronder, en zo pakken we het op:</p><table><thead><tr><th>Onderdeel</th><th>Wat het is</th><th>Bij MADE</th></tr></thead><tbody><tr><th>Contentstrategie</th><td>waarover je schrijft, voor wie en op welke kanalen</td><td>Muriël</td></tr><tr><th>Contentkalender</th><td>een planning van wat je wanneer publiceert</td><td>Muriël</td></tr><tr><th>Blogs en kennisartikelen</th><td>antwoorden op de vragen van je klanten</td><td>Muriël, zie <a href="/diensten/seo-teksten-laten-schrijven">SEO-teksten laten schrijven</a></td></tr><tr><th>Social media posts</th><td>posts voor LinkedIn, Instagram, Facebook, YouTube en TikTok</td><td>Muriël, zie <a href="/diensten/social-media-beheer">social media beheer</a></td></tr><tr><th>Nieuwsbrief</th><td>de tekst van je nieuwsbrief</td><td>Muriël schrijft de tekst, versturen en automation via ons netwerk</td></tr><tr><th>Beeld</th><td>foto\'s en video bij je content</td><td>bestaand beeld, Canva of AI; nieuwe foto\'s en video via ons netwerk</td></tr><tr><th>SEO en GEO</th><td>gevonden worden in Google en AI-tools</td><td>Muriël, zie <a href="/diensten/seo-en-geo">SEO en GEO</a></td></tr></tbody></table>',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Contentstrategie: hier begint Muriël',
            ],
            'tekst' => '<p>Een contentstrategie bepaalt waarover je schrijft, voor wie en op welke kanalen. Muriël begint bij de vragen die je klanten stellen en de woorden waarop ze zoeken. Zo maak je content waar vraag naar is. Een helder antwoord op een vraag maakt ook de kans groter dat Google of een AI-tool als ChatGPT jouw tekst laat zien.</p><p>Eén onderwerp kun je op meerdere kanalen gebruiken: als blog, als post en in je nieuwsbrief. Zo haal je meer uit dezelfde kennis.</p>',
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Wat lever jij aan?',
            ],
            'tekst' => '<p>Jij levert de kennis, Muriël maakt er content van. Niemand kent je vak en je klanten zo goed als jij. Dit heeft Muriël van je nodig:</p><ul><li>je kennis en voorbeelden uit de praktijk</li><li>de vragen die klanten je stellen</li><li>feedback op de eerste teksten, zodat de toon klopt</li><li>je akkoord voordat iets online gaat</li></ul><p>Dat kan in een gesprek, maar ook met een paar notities per mail. Wanneer we dit doen in een gesprek, dan kan dit online of fysiek. Met jouw toestemming neemt Muriël het gesprek op, zodat ze zo dicht mogelijk bij jouw eigen woorden kan blijven.</p>',
        ],
    ],
    [
        'stappen',
        [
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Zo werkt content marketing uitbesteden',
            ],
            'tekst' => 'Moet er SEO-technisch iets veranderen aan je website, dan voert Menno het uit, voor hetzelfde tarief als Muriël. Wil je echt een hele nieuwe website of nieuwe technische elementen, dan maken we hier een aparte offerte voor.',
            'stappen' => [
                [
                    'tekst' => 'Je maakt kennis met Muriël. Jullie bespreken je doelen, je doelgroep en wat er al is.',
                ],
                [
                    'tekst' => 'Muriël maakt de contentstrategie en de contentkalender.',
                ],
                [
                    'tekst' => 'Ze haalt je kennis op en maakt de content.',
                ],
                [
                    'tekst' => 'Jij keurt goed, Muriël publiceert op je website en social media.',
                ],
                [
                    'tekst' => 'Ze kijkt wat werkt en stuurt bij.',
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
                'text' => 'Wat kost content marketing uitbesteden?',
            ],
            'tekst' => '<p>Content marketing uitbesteden kost bij MADE tussen de €70 en €90 per uur, exclusief btw. Stichtingen betalen minder. Neem hiervoor contact met ons op. Je kiest zelf wat je uitbesteedt: alles, of alleen de strategie en de kalender. Voor een grotere opdracht spreken we vooraf af wat het wordt.</p><p>Wil je geen doorlopende uren en enkel in een korte periode of op projectbasis iets afnemen, dan kunnen we hiervoor een vast bedrag afspreken.</p>',
        ],
    ],
    [
        'vragen',
        [
            'kop' => [
                'text' => 'Vragen die we vaak horen over content marketing uitbesteden',
            ],
            'vragen' => [
                [
                    'vraag' => 'Kan ik alleen de contentstrategie uitbesteden?',
                    'antwoord' => '<p>Ja. Muriël maakt dan de strategie en de contentkalender, en jij schrijft en plaatst zelf. Zo kun je vooruit plannen en hoef je er niet steeds opnieuw over na te denken.</p>',
                ],
                [
                    'vraag' => 'Kan ik ook alleen bloggen uitbesteden?',
                    'antwoord' => '<p>Ja, Muriël kan ook alleen je blogs schrijven. Ze kijkt eerst op welke vragen genoeg wordt gezocht, zodat je blogs gelezen worden.</p>',
                ],
                [
                    'vraag' => 'Wat is het verschil tussen content marketing en social media beheer?',
                    'antwoord' => '<p>Social media beheer gaat over je social kanalen, content marketing over al je content. Bij content marketing horen ook je website, je blogs en je nieuwsbrief. Wil je alleen hulp met je posts, kijk dan bij <a href="/diensten/social-media-beheer">social media beheer</a>.</p>',
                ],
                [
                    'vraag' => 'Van wie is de content?',
                    'antwoord' => '<p>Alle content die Muriël voor je maakt, is van jou. Dat blijft zo als we stoppen. Werkdocumenten kun je na afloop blijven inzien.</p>',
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
            'tekst' => '<p>Vertel Muriël wat je met content wilt bereiken. Dan kijken jullie samen of het klikt en wat het beste past.</p>',
            'ontvanger' => 'marketing',
        ],
    ],
];
