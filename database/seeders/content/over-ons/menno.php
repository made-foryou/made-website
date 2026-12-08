<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Development',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Menno, full-stack *webdeveloper*',
            ],
            'intro' => 'Menno werkt al sinds 2010 als full-stack webdeveloper. Binnen MADE is Menno verantwoordelijk voor het bouwen en onderhouden van websites en (web)applicaties. Ook voert hij de technische aanpassingen uit die belangrijk zijn voor je vindbaarheid.',
            'tekst' => 'Daarnaast werkt hij bij het bouwen veel met AI. Die kennis deelt hij ook met andere developmentteams die meer met AI willen gaan werken.',
            'acties' => [
                [
                    'knop' => [
                        'text' => 'menno@made-foryou.nl',
                        'link' => [
                            'email' => 'menno@made-foryou.nl',
                        ],
                    ],
                    'stijl' => 'tekstlink',
                ],
            ],
            'fotos' => [
                [
                    'foto' => $site->photo('menno-witte-muur'),
                ],
            ],
            'bijschrift' => 'Sinds 2010 / full-stack',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'twee-teksten',
            'achtergrond' => 'lichtbeige',
            'label' => 'Wat kun je verwachten',
            'kop' => [
                'text' => 'Dit kan Menno voor jou betekenen',
            ],
            'tekst' => '<p>Het zal je niet verbazen, maar alles wat te maken heeft met de technische kant van een website, webapplicatie of app, dat kan Menno uitdenken en uitvoeren. Het ontwerp van je website hoort daar niet bij. Dat kunnen we met behulp van AI maken, maar wil je liever een menselijke touch? Dan hebben we genoeg ontwerpers in ons netwerk.</p>',
            'tweede_tekst' => '<p><strong>Samengevat:</strong></p><ul><li>Back-end development (alles wat achter de schermen werkt)</li><li>Front-end development (alles wat je op het scherm ziet)</li><li>Webapplicaties bouwen</li><li>Apps bouwen</li><li>Technische optimalisaties doorvoeren op de website</li><li>Beheer van de server en hosting</li><li>SEO-technische optimalisaties doorvoeren</li></ul>',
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
                'text' => 'Zo verloopt (de start van) een samenwerking',
            ],
            'tekst' => '<p>Elke aanvraag is anders, maar de basis is altijd hetzelfde. Menno gaat met je in gesprek over je wensen: wat er al staat en hoe je het voor je ziet. Daarna maakt hij een offerte. Laat je een website of applicatie bouwen? Dan staat er in de offerte ook altijd een deel over de content.</p><p>In de offerte staat ook altijd een tijdsindicatie, zodat je precies weet wanneer je wat kunt verwachten. Open communiceren vinden wij belangrijk.</p>',
            'foto' => $site->photo('menno-bioscoopstoel-laptop'),
            'bijschrift' => 'Gesprek / offerte / bouwen',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'foto',
            'label' => 'Van stage tot lead',
            'kop' => [
                'text' => 'Voor hij freelance webdeveloper werd',
            ],
            'tekst' => '<p>Menno begon zijn werkleven als stagiair bij Fourdesign. In 2010 kwam hij daar in vaste dienst. Hij werkte zich op van full-stack webdeveloper naar projectmanager en uiteindelijk lead developer, de developer die het team technisch aanstuurt.</p><p>Medio 2021 begon het te kriebelen. Naast zijn baan begon hij als freelancer, onder de naam MenToD.</p>',
            'foto' => $site->photo('menno-werkt-op-laptop'),
            'fotokant' => 'rechts',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Klanten',
            'kop' => [
                'text' => 'Vanaf 2021',
            ],
            'tekst' => '<p>Vanaf 2021 is er veel veranderd en heeft Menno voor verschillende klanten gewerkt. Fourdesign is nog steeds een klant van hem, maar inmiddels werkte hij ook voor namen als:</p><ul><li>Quintens Advies &amp; Management</li><li>Interly</li><li>Digitaal bureau Congos</li><li>Digitaal bureau Elephant</li><li>Syntec-IT in samenwerking met PON</li><li>Tafeltennisvereniging Merwestad</li><li>Stichting Moz Kids</li><li>Vertrouwdag</li></ul><p>Sinds 2023 bestaat MenToD niet meer en gaan we verder onder de naam MADE. Zo werken we samen, ieder vanuit ons eigen vak. Want zeg nou zelf: als een marketeer en een developer in één huis wonen én dezelfde klanten voor zich zien, is het bijna een gemiste kans om niet samen te werken.</p>',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'donkergroen',
            'label' => 'Voor wie',
            'kop' => [
                'text' => 'Voor wie hij *graag* werkt',
            ],
            'tekst' => '<p>Menno werkte de afgelopen jaren voor allerlei soorten bedrijven, van communicatiebureaus tot dataverwerkingsbedrijven. Toch is er binnen MADE een gezamenlijke passie voor het maken van impact.</p><p>Bijvoorbeeld door stichtingen en sportverenigingen te helpen met het bouwen en verbeteren van hun website. Of door te werken voor kleine ondernemers en webshops, omdat wat je dan doet echt iets toevoegt. Waar Muriël het leuk vindt om in de hele breedte te ondersteunen, vindt Menno het vooral leuk om het technisch zo mooi en goed mogelijk neer te zetten.</p><p>Heb je een mooi project maar weet je niet 100% zeker of het aansluit? Neem gerust contact op. Menno werkt ook als freelancer voor bureaus, bedrijven of organisaties die tijdelijk een webdeveloper nodig hebben, bijvoorbeeld tijdens een ziekteperiode of een drukke tijd.</p>',
            'kopgrootte' => 'groot',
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
                'text' => 'Neem contact op met *Menno*',
            ],
            'tekst' => '<p>Kun je hulp gebruiken met jouw website? Neem dan contact met Menno op.</p>',
            'ontvanger' => 'development',
        ],
    ],
];
