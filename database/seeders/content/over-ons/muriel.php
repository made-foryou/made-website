<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Marketing',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Muriël, organisch online *marketeer*',
            ],
            'intro' => 'Muriël werkt al sinds 2016 in de marketing en sinds 2019 in de online marketing als SEO-specialist. Binnen MADE zorgt ze voor de vindbaarheid, copywriting en organische socials. Vindbaarheid ziet ze breed: niet alleen in Google of AI, maar ook op social media. Zolang het maar om de organische kant gaat, dus zonder betaalde advertenties.',
            'acties' => [
                [
                    'knop' => [
                        'text' => 'muriel@made-foryou.nl',
                        'link' => [
                            'email' => 'muriel@made-foryou.nl',
                        ],
                    ],
                    'stijl' => 'tekstlink',
                ],
            ],
            'fotos' => [
                [
                    'foto' => $site->photo('muriel-witte-muur'),
                ],
            ],
            'fotokant' => 'links',
            'bijschrift' => 'Sinds 2016 / marketing',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'twee-teksten',
            'achtergrond' => 'lichtbeige',
            'label' => 'Wat kun je verwachten',
            'kop' => [
                'text' => 'Voor welk werk kun je bij haar terecht?',
            ],
            'tekst' => '<p>Eigenlijk is het heel eenvoudig. Alle werkzaamheden rondom marketing liggen bij Muriël. Daarnaast doet ze het beheer van websites, vooral op het gebied van teksten, afbeeldingen en nieuwsberichten.</p>',
            'tweede_tekst' => '<p><strong>Je hebt contact met Muriël als je iemand zoekt voor:</strong></p><ul><li>Het beter vindbaar maken van je webshop of website in Google of AI</li><li>Het beheer van je website op het gebied van content, nieuwsberichten en afbeeldingen</li><li>Het organisch plaatsen van content op je socialmediakanalen</li><li>Het maken van een contentkalender</li></ul><p><strong>Niet alleen marketing. Ze is ook inzetbaar voor:</strong></p><ul><li>Extra handen bij het organiseren van events</li><li>Het uitwerken van planningen en draaiboeken voor events en marketing</li></ul>',
            'knop' => [
                'text' => 'Bekijk alle diensten',
                'link' => $site->page('/diensten'),
            ],
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'foto',
            'kop' => [
                'text' => 'Wat mag je verwachten',
            ],
            'tekst' => '<p>Muriël begint elke aanvraag met de vraag wat je doel is. Als je het doel weet, weet je ook wat er nodig is.</p><p>Stel, je vraagt SEO aan, maar uit het gesprek blijkt dat je website vooral een digitaal visitekaartje of portfolio is. Dan kan het zomaar zijn dat ze adviseert om je website goed bij te houden. Een hele SEO-strategie is dan niet nodig.</p><p>Andersom gebeurt ook: je vraagt websitebeheer aan, maar je website kan qua gebruiksgemak en uiterlijk wel een opfrisbeurt gebruiken. Dan zeggen we dat eerlijk.</p>',
            'foto' => $site->photo('muriel-bioscoopstoel-laptop'),
            'bijschrift' => 'Eerst het doel / dan het plan',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'donkergroen',
            'label' => 'Advies',
            'kop' => [
                'text' => 'Eerlijk en *transparant* advies',
            ],
            'tekst' => '<p>Wat kun je nog meer verwachten? Dat je iemand krijgt die niet bluft. Ze is ook eerlijk over wat ze niet is. Ze is geen video-editor of grafisch vormgever. Ook voor advertising zijn er echt mensen die meer weten dan Muriël. Door hierover eerlijk te zijn, krijg je uiteindelijk kwaliteit in plaats van haar beste poging.</p>',
            'kopgrootte' => 'groot',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'foto',
            'label' => 'Hoe ze hier terechtgekomen is',
            'kop' => [
                'text' => 'Haar werkachtergrond',
            ],
            'tekst' => '<p>In 2015 liep ze stage op de marketingafdeling van Viscon Group in \'s-Gravendeel. Daar mocht ze blijven werken, ook tijdens haar vervolgopleiding. Zo leerde ze de offline marketing goed kennen: op een beurs staan en alles wat daarbij komt kijken, doelgroepen, bedrijfsevenementen organiseren en het administratieve werk.</p><p>In 2019 liep ze opnieuw stage, dit keer in de online marketing, als SEO-specialist bij Maatwerk Online. Daar ontstond de basis voor het bedrijf van vandaag.</p>',
            'foto' => $site->photo('muriel-kleermakerszit'),
            'fotokant' => 'rechts',
            'bijschrift' => '2015 / 2019 / nu',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Werkervaring',
            'kop' => [
                'text' => 'Meer dan een stage in de marketing',
            ],
            'tekst' => '<p>In 2019 ging Muriël aan de slag als content specialist bij PrintAbout in de e-commerce. Dit groeide al snel uit naar meer. Zo werd ze SEO-specialist, social marketeer en later zelfs campagnemanager. In die rol overzag ze alle kanalen en zorgde ze dat die op elkaar aansloten bij acties.</p><p>Eind 2023 besloot ze met Menno te gaan reizen. Daarna ging ze in 2024 als online marketeer aan de slag bij Van Hoorne Studios, merkeigenaar van Woezel &amp; Pip en Fien &amp; Teun. Daar werkte ze voor de dagattracties, de vakantieparken en de merken zelf. Samen met de webdevelopers en grafisch vormgevers bouwde ze de nieuwe website van Woezel &amp; Pip (woezelenpip.nl) en de websites van de Tovertuin.</p><p>Ondertussen schreef ze als freelance SEO-specialist teksten voor andere websites. Inmiddels werkt ze voor verschillende kleine ondernemers:</p><ul><li>Studio Denkvorm</li><li>Prouds26</li><li>Stichting Moz Kids</li><li>Vertrouwdag</li></ul>',
        ],
    ],
    [
        'paneel',
        [
            'paneel' => 'wit',
            'foto' => $site->photo('muriel-kijkt-naar-buiten'),
            'fotokant' => 'rechts',
            'label' => 'Doelgroep',
            'kop' => [
                'text' => 'Voor wie ze graag werkt',
            ],
            'tekst' => 'Door de jaren heen heeft ze gemerkt dat ze graag impact maakt met haar werk. Als zzp SEO-specialist werkt ze daarom het liefst voor stichtingen, kleine ondernemers en eenmanszaken, kleine webshops en bedrijven die iets terugdoen voor de samenleving. Ook voor attractie- en themaparken staat ze open.

Het voordeel van werken met Muriël? Zijn er technische aanpassingen nodig om je vindbaarheid te verbeteren? Dan voert Menno die uit voor hetzelfde tarief. Zo krijg je twee specialisten voor dezelfde prijs.

Heb je een leuke opdracht maar weet je niet of het matcht? Neem gerust contact op. Ze werkt ook als freelancer voor bureaus, bedrijven of organisaties die tijdelijk een SEO-specialist nodig hebben, bijvoorbeeld tijdens een zwangerschapsverlof of een drukke periode.',
            'knop' => [
                'text' => 'Neem contact op',
                'link' => $site->page('/contact'),
            ],
        ],
    ],
    [
        'contact',
        [
            'kop' => [
                'text' => 'Neem contact op met *Muriël*',
            ],
            'tekst' => '<p>Kun je hulp gebruiken met jouw marketing? Neem dan contact met haar op.</p>',
            'ontvanger' => 'marketing',
        ],
    ],
];
