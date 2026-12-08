<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'opzet' => 'home',
            'label' => 'Marketing / Development',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Wij bouwen het én zorgen dat het *gevonden* wordt',
            ],
            'intro' => 'MADE bestaat uit Menno en Muriël Tempelaar. Menno bouwt websites en webapplicaties op maat, Muriël doet de SEO en de (online) marketing. Wij werken vanuit \'s-Gravendeel voor (startende) ondernemers, stichtingen en het mkb, in de regio en daarbuiten.',
            'tekst' => 'De meeste bedrijven hebben twee partijen: iemand die de website bouwt en iemand die de website vindbaar maakt. Onderling vergt dat veel mailverkeer, want marketing en development zijn toch een samenspel. Bij MADE komt dat samen en dat scheelt heel wat gedoe.',
            'acties' => [
                [
                    'knop' => [
                        'text' => 'Bekijk onze diensten',
                        'link' => $site->page('/diensten'),
                    ],
                    'stijl' => 'secundair',
                ],
                [
                    'knop' => [
                        'text' => 'Even kennismaken',
                        'link' => $site->page('/contact'),
                    ],
                    'stijl' => 'tekstlink',
                ],
            ],
            'fotos' => [
                [
                    'foto' => $site->photo('muriel-en-menno-bioscoopstoelen'),
                ],
            ],
            'bijschrift' => 'Twee mensen / één plan',
        ],
    ],
    [
        'opsomming',
        [
            'opzet' => 'home',
            'achtergrond' => 'lichtbeige',
            'label' => 'Development',
            'nummer' => '01',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Wat Menno *bouwt*',
            ],
            'rijen' => [
                [
                    'titel' => [
                        'text' => 'Maatwerk website',
                    ],
                    'tekst' => 'Een website die om jouw bedrijf heen gebouwd is, niet vast aan een thema, plugins of standaard blokken.',
                    'knop' => [
                        'text' => 'Lees meer over maatwerk websites',
                        'link' => $site->page('/diensten/maatwerk-website'),
                    ],
                ],
                [
                    'titel' => [
                        'text' => 'Webapplicatie laten maken',
                    ],
                    'tekst' => 'Software die een proces van je overneemt: een portaal, een planning, een koppeling met wat je al gebruikt. Samen kijken we wat nodig is en hoe het moet werken. Zo is de hele webapplicatie gemaakt voor jou.',
                    'knop' => [
                        'text' => 'Lees meer over webapplicaties',
                        'link' => $site->page('/diensten/webapplicatie'),
                    ],
                ],
                [
                    'titel' => [
                        'text' => 'AI-training voor developers',
                    ],
                    'tekst' => 'Als developer gebruikt Menno AI om sneller te werken. Vervangen kan AI hem nog niet. Wil jij ook sneller websites en applicaties ontwikkelen? Menno legt jou of je team graag uit hoe je AI slim inzet als developer.',
                    'knop' => [
                        'text' => 'Lees meer over de AI-training',
                        'link' => $site->page('/diensten/ai-training-voor-developers'),
                    ],
                ],
            ],
            'foto' => $site->photo('menno-trap-laptop'),
            'fotokant' => 'links',
        ],
    ],
    [
        'paneel',
        [
            'foto' => $site->photo('muriel-en-menno-aan-tafel'),
            'codes' => 'MA/DE',
            'label' => 'Marketing / Development',
            'kop' => [
                'text' => 'Website *beheer*',
            ],
            'tekst' => 'Updates, back-ups, beveiliging en je tekstwijzigingen. Voor een vast bedrag per maand houden we het bij. Menno doet de techniek, Muriël de teksten.',
            'knop' => [
                'text' => 'Lees meer over websitebeheer',
                'link' => $site->page('/diensten/websitebeheer'),
            ],
        ],
    ],
    [
        'stappen',
        [
            'opzet' => 'home',
            'label' => 'Aanpak',
            'kop' => [
                'text' => 'Ontmoeten, een plan, bouwen en dan *alles* onderhouden',
            ],
            'tekst' => 'Heb je al een website en zoek je vooral iemand die hem onderhoudt en vindbaar maakt? Of heb je enkel een plan, maar moet alles nog gedaan worden? Geen probleem, wij staan voor je klaar.',
            'stappen' => [
                [
                    'titel' => [
                        'text' => 'Ontmoeten',
                    ],
                    'tekst' => 'Elke samenwerking begint met een ontmoeting. Online of gewoon fysiek. Samen kijken we wat je nodig hebt en wat wij daarin kunnen doen. MADE staat voor eerlijk advies, zonder loze beloftes.',
                ],
                [
                    'titel' => [
                        'text' => 'Een plan',
                    ],
                    'tekst' => 'Alle goede ideeën beginnen met een plan. Hoe je nieuwe website eruit gaat zien, of hoe we je website beter vindbaar maken. Voor vindbaarheid doen we altijd eerst een audit: een grondige check van je website.',
                ],
                [
                    'titel' => [
                        'text' => 'Aan de slag',
                    ],
                    'tekst' => 'Dan gaan we voor je aan de slag. We houden je op de hoogte van de voortgang en je hebt regelmatig persoonlijk contact met een van ons. Zo krijg je de juiste informatie direct van de persoon die het werk levert.',
                ],
            ],
        ],
    ],
    [
        'opsomming',
        [
            'opzet' => 'home',
            'achtergrond' => 'lichtbeige',
            'label' => 'Marketing',
            'nummer' => '02',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Wat Muriël *regelt*',
            ],
            'rijen' => [
                [
                    'titel' => [
                        'text' => 'SEO / GEO',
                    ],
                    'tekst' => 'Je wilt beter gevonden worden door de mensen die al naar je zoeken? Dan zoek je een SEO- en GEO-specialist: iemand die je vindbaar maakt in Google én in AI-tools als ChatGPT. Muriël gaat aan de slag met je website. Daar kunnen technische aanpassingen bij komen kijken. Heb je (nog) geen webdeveloper? Dan kan Menno dit uitvoeren.',
                    'knop' => [
                        'text' => 'Lees meer over SEO en GEO',
                        'link' => $site->page('/diensten/seo-en-geo'),
                    ],
                ],
                [
                    'titel' => [
                        'text' => 'Copywriting',
                    ],
                    'tekst' => 'Teksten voor alle soorten kanalen, online en offline. Creatief geschreven, en als je wilt ook vindbaar in Google en AI.',
                    'knop' => [
                        'text' => 'Lees meer over copywriting',
                        'link' => $site->page('/diensten/copywriter'),
                    ],
                ],
                [
                    'titel' => [
                        'text' => 'Social media beheer',
                    ],
                    'tekst' => 'Heb je een contentkalender nodig, of wil je dat iemand je social media bijhoudt? Dan zit je goed. Muriël schrijft de teksten voor jouw kanalen, zoekt er een juiste foto of video bij en plaatst dit volgens planning voor jou. Voor bedrijven (B2B) en consumenten (B2C). Zoek je iemand voor je persoonlijke branding? Dat is niet onze tak van sport.',
                    'knop' => [
                        'text' => 'Lees meer over social media beheer',
                        'link' => $site->page('/diensten/social-media-beheer'),
                    ],
                ],
            ],
            'foto' => $site->photo('muriel-trap-laptop'),
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'donkergroen',
            'label' => 'Wat de naam zegt',
            'kop' => [
                'text' => 'Twee specialisaties in *één* naam.',
            ],
            'tekst' => '<p>Techniek en SEO kunnen ongrijpbaar voelen. Je krijgt een factuur, een rapport dat je niet direct begrijpt en je moet er maar op vertrouwen dat het wel goed zal zijn. Dat doen wij niet. Wij vertellen waarom we een keuze maken, wat er precies gebeurt, en wat het kost. Ook als het antwoord is dat je iets beter niet kunt doen.</p>',
            'kopgrootte' => 'groot',
        ],
    ],
    [
        'personen',
        [
            'personen' => [
                [
                    'foto' => $site->photo('muriel-portret-bioscoopstoel'),
                    'groep' => 'marketing',
                    'naam' => [
                        'text' => 'Muriël Tempelaar-Baars',
                    ],
                    'rollen' => 'SEO / GEO / Online marketing',
                    'tekst' => 'Werkt ruim zeven jaar in de marketing, in verschillende branches, en is allround SEO-specialist en online marketeer. Ze denkt net zo makkelijk mee over je social media als het vindbaar maken van je website.',
                    'link' => $site->page('/over-ons/muriel'),
                ],
                [
                    'foto' => $site->photo('menno-portret-bioscoopstoel'),
                    'groep' => 'development',
                    'naam' => [
                        'text' => 'Menno Tempelaar',
                    ],
                    'rollen' => 'Full stack webdeveloper',
                    'tekst' => 'Bouwt al ruim 16 jaar websites en webapplicaties. Hij is full stack developer en gebruikt AI om sneller en nauwkeuriger te werken. Wil jij met het team ook beter gebruik gaan maken van de mogelijkheden van AI? Hij komt het je graag praktisch uitleggen.',
                    'link' => $site->page('/over-ons/menno'),
                ],
            ],
        ],
    ],
    [
        'contact',
        [
            'tekst' => '<p>Vertel ons wat je doel is, dan kijken wij eerlijk of wij hiervoor de juiste mensen zijn. Geen verkooppraatje en geen verplichtingen. Je kunt direct de juiste persoon benaderen of het algemene mailadres.</p>',
        ],
    ],
];
