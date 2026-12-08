<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Development / Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => '*Maatwerk* website laten maken voor zzp en mkb',
            ],
            'intro' => 'Een maatwerk website is een website die speciaal voor jouw bedrijf wordt gebouwd, zonder standaardtemplate. Bij MADE bouwt Menno hem. Hij bouwt al ruim 16 jaar websites en webapplicaties. Muriël zorgt voor de structuur en de teksten, zodat je nieuwe site ook gevonden wordt. Zo bouwen wij het én zorgen we dat het gevonden wordt.',
            'tekst' => 'We kunnen jouw huidige design opfrissen. Dat doen we met AI. Wil je een persoonlijk design, dan vragen we hiervoor iemand uit ons netwerk.',
            'fotos' => [
                [
                    'foto' => $site->photo('muriel-en-menno-aan-tafel'),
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
                    'tekst' => 'Menno bouwt, Muriël zorgt voor teksten en vindbaarheid',
                ],
                [
                    'label' => 'Prijs',
                    'tekst' => 'Vanaf €2.000, excl. btw',
                ],
                [
                    'label' => 'Ervaring',
                    'tekst' => 'Ruim 16 jaar websites en webapplicaties',
                ],
            ],
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'twee-teksten',
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Wat is het verschil tussen maatwerk en een template?',
            ],
            'tekst' => '<p>Een template is een kant-en-klaar ontwerp dat je invult, een maatwerk website wordt gebouwd rond wat jij nodig hebt. De verschillen op een rij:</p><table><thead><tr><th>Verschil</th><th>Template</th><th>Maatwerk</th></tr></thead><tbody><tr><th>Opbouw</th><td>een vast ontwerp met standaard blokken</td><td>gebouwd rond jouw bedrijf en doelen</td></tr><tr><th>Functies</th><td>wat het thema en de plugins bieden</td><td>wat jij nodig hebt, ook koppelingen met andere systemen</td></tr><tr><th>Snelheid</th><td>vaak veel code die je niet gebruikt</td><td>alleen de code die nodig is</td></tr><tr><th>Kosten bij de start</th><td>lager</td><td>hoger</td></tr><tr><th>Past bij</th><td>een eenvoudige site met weinig wensen en weinig toevoegingen (zoals formulieren en betaalsystemen)</td><td>een site die moet groeien, iets bijzonders moet kunnen of er uniek uit moet zien</td></tr></tbody></table><p>Een plugin is een uitbreiding op een standaard website, bijvoorbeeld voor een formulier of een agenda. Soms volstaat een template prima. Dan zeggen we dat eerlijk, liever dan je te veel te laten betalen.</p>',
            'tweede_tekst' => '<p><strong>Begrippen / kort uitgelegd</strong></p><ul><li><strong>Template</strong>: Een kant-en-klaar ontwerp dat je invult met je eigen teksten en foto’s.</li><li><strong>Thema</strong>: Een complete vormgeving voor een CMS als WordPress, met vaste blokken en opmaak.</li><li><strong>Plugin</strong>: Een uitbreiding voor je CMS die een extra functie toevoegt, zoals een formulier of een webshop.</li><li><strong>CMS</strong>: Content management systeem: het systeem waarmee je zelf teksten en foto’s op je website aanpast, zoals WordPress.</li></ul>',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Wanneer kies je voor een website op maat?',
            ],
            'tekst' => '<p>Een website op maat is zinvol als je site meer moet kunnen dan een standaard thema biedt. Bijvoorbeeld als:</p><ul><li>je bedrijf niet in een vast ontwerp past</li><li>je website moet koppelen met software die je al gebruikt, zoals een planning of boekhouding</li><li>je verwacht te groeien en je site mee moet kunnen groeien</li><li>snelheid en vindbaarheid voor jou zwaar wegen</li><li>je een webshop hebt waarin je flexibel wilt zijn</li><li>je niet hetzelfde wilt als iedereen</li></ul><p>Moet jouw website vooral een proces van je overnemen, zoals een klantportaal, dan is een <a href="/diensten/webapplicatie">webapplicatie</a> misschien wat je zoekt.</p>',
        ],
    ],
    [
        'stappen',
        [
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Zo maken we je maatwerk website',
            ],
            'stappen' => [
                [
                    'tekst' => 'Menno gaat met je in gesprek over wat er al staat en hoe je het voor je ziet.',
                ],
                [
                    'tekst' => 'Je krijgt een offerte met een tijdsindicatie. Daarin staat ook altijd een optie voor de content, zodat je teksten niet vergeten worden.',
                ],
                [
                    'tekst' => 'Het ontwerp: dat kan met AI, of door een ontwerper uit ons netwerk als je een menselijke touch wilt.',
                ],
                [
                    'tekst' => 'Menno bouwt de website. Muriël zorgt ondertussen voor de structuur en de teksten als je bij de offerte hebt aangegeven dit te willen.',
                ],
                [
                    'tekst' => 'We sturen je de website in staging (testomgeving) en het bestand met de teksten ook los, voor een check.',
                ],
                [
                    'tekst' => 'Je website gaat live. Wil je dat we hem daarna bijhouden, dan kan dat via websitebeheer.',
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
                'text' => 'Wat kost een maatwerk website?',
            ],
            'tekst' => '<p>Een maatwerk website laten maken kost bij MADE vanaf €2.000, exclusief btw. De precieze prijs hangt vooral af van deze punten:</p><ul><li>het aantal pagina\'s en talen</li><li>de functies, zoals formulieren, een boekingssysteem of een webshop</li><li>koppelingen met andere software</li><li>of het ontwerp met AI gebeurt of door een ontwerper</li><li>of Muriël ook de teksten schrijft</li></ul><p>Na het eerste gesprek krijg je een offerte. Dan weet je vooraf wat het kost en wanneer je wat kunt verwachten. Kies je uiteindelijk voor iemand anders of voel je de klik niet? Dan is dat jammer, maar geen enkel probleem.</p>',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Website vernieuwen',
            ],
            'tekst' => '<p>Je website vernieuwen kan ook zonder dat je helemaal opnieuw begint. Soms is een nieuwe site nodig, soms is je huidige site prima en kun je beter investeren in vindbaarheid. Menno en Muriël kijken samen wat het meeste oplevert voor jou.</p>',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'foto',
            'label' => 'Menno',
            'codes' => 'DE',
            'kop' => [
                'text' => 'Website laten maken als zzp\'er of mkb\'er',
            ],
            'tekst' => '<p>De meeste bedrijven hebben twee partijen: iemand die de website bouwt en iemand die hem vindbaar maakt. Dat levert veel ge-mail op, want bouwen en vindbaarheid zijn een samenspel. Bij MADE zit dat bij elkaar. Je spreekt altijd de persoon die het werk doet.</p>',
            'foto' => $site->photo('menno-werkt-op-laptop'),
        ],
    ],
    [
        'vragen',
        [
            'achtergrond' => 'lichtbeige',
            'kop' => [
                'text' => 'Vragen die we vaak horen over maatwerk websites',
            ],
            'vragen' => [
                [
                    'vraag' => 'Wat moet ik zelf aanleveren?',
                    'antwoord' => '<p>Meestal je logo, je huisstijl en foto\'s, en informatie over je bedrijf. Teksten hoef je niet zelf te schrijven: dat kan Muriël doen. Wil je dit wel zelf doen? Dan is dit geen probleem. Wat er nodig is, staat in de offerte.</p>',
                ],
                [
                    'vraag' => 'Kan ik mijn website daarna zelf aanpassen?',
                    'antwoord' => '<p>Ja, dat kan. Een CMS is het systeem waarmee je je website beheert. Doe je dit liever niet zelf, dan kan het ook via <a href="/diensten/websitebeheer">websitebeheer</a>. Wij hebben met MADE ook een eigen CMS. Hiervoor betaal je niets extra. Dat zit al in de supportkosten. Door dit eigen CMS kunnen we ook alles tweaken zodat het voor jou makkelijker is te gebruiken.</p>',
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
            'tekst' => '<p>Vertel Menno wat je website moet kunnen. Hij kijkt eerlijk of maatwerk nodig is, of dat iets eenvoudigers volstaat. Je krijgt altijd een eerlijk advies.</p>',
            'ontvanger' => 'development',
        ],
    ],
];
