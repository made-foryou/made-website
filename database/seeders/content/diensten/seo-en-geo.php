<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Marketing / Muriël, met Menno voor de techniek',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Zoekmachine optimalisatie uitbesteden: SEO en *GEO* voor het mkb',
            ],
            'intro' => 'Zoekmachine optimalisatie uitbesteden betekent dat iemand anders zorgt dat je gevonden wordt. In Google, en inmiddels ook in AI-tools als ChatGPT, Gemini, Perplexity en Claude. Bij MADE doet Muriël het zoekwoordonderzoek, de teksten en de strategie. Menno voert de technische optimalisaties uit die alleen een developer kan doen.',
            'tekst' => 'Je wilt beter gevonden worden door de mensen die al naar je zoeken? Dan zit je hier goed. Wij noemen het SEO, de markt noemt het SEO én GEO. Voor ons is GEO geen los vak. Het is SEO die meebeweegt met hoe en waar mensen zoeken.',
            'fotos' => [
                [
                    'foto' => $site->photo('muriel-en-menno-bioscoopstoelen'),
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
                    'tekst' => 'Muriël voor SEO, Menno voor de techniek',
                ],
                [
                    'label' => 'Tarief',
                    'tekst' => '€70 – €90 per uur, excl. btw',
                ],
                [
                    'label' => 'Afname',
                    'tekst' => 'Vast aantal uren per maand, of losse onderdelen',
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
                'text' => 'Wanneer heeft SEO zin, en wanneer niet?',
            ],
            'tekst' => '<p>SEO heeft zin als er mensen zoeken naar wat jij aanbiedt, en als jouw website technisch in orde is. Dan levert een goede positie je klanten op zonder dat je per klik betaalt.</p><p>Heel zelden is het antwoord nee. Wordt er niet op jouw dienst gezocht, dan heb je meer aan je netwerk of aan LinkedIn. Heb je volgende maand omzet nodig, dan is SEO te traag. Advertenties zijn dan sneller. Dat is niet onze tak van sport, maar daarvoor hebben we goede mensen in ons netwerk.</p><p>Het komt ook voor dat iemand ons vraagt voor SEO, en dat we eerst iets anders adviseren. Bijvoorbeeld <a href="/diensten/websitebeheer">websitebeheer</a>, omdat de site traag is en niet wordt bijgehouden. SEO op zo\'n site is weggegooid geld. Dat zeggen we je liever vooraf dan na drie maanden.</p><p>Daarbij moet je ook weten dat SEO geen wondermiddel is en op zichzelf staand niet doet wat je hoopt. Net als SEA (adverteren in Google), social advertising of e-mailmarketing leidt SEO verkeer naar jouw website. Deze website moet wel goed werken, snel zijn en logisch zijn opgebouwd om daadwerkelijk tot meer omzet te leiden.</p><p>Kom je daarom met een SEO-vraagstuk, maar zien we dat je website eerst echt een opfrisbeurt kan gebruiken, dan zullen we dit eerlijk zeggen. En geen zorgen, je hoeft niet opnieuw op zoek naar een partij. Menno kan een <a href="/diensten/maatwerk-website">maatwerk website</a> voor jou bouwen.</p>',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'foto',
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Wat doen Muriël en Menno voor je?',
            ],
            'tekst' => '<p>Muriël doet het zoekwoordonderzoek, schrijft of verbetert je teksten, regelt de interne links en zet de technische punten klaar. Menno voert die technische optimalisaties uit, zoals snelheid, structuur, gestructureerde data en de instellingen voor AI-bots. Hij rekent daarvoor hetzelfde tarief als Muriël. Wie bij ons een SEO-specialist inhuurt, krijgt er dus eigenlijk een webdeveloper bij. Zo krijg je twee specialisten voor dezelfde prijs.</p><p>Heb je zelf een developer, dan zet Muriël een ticket voor die persoon klaar met alle benodigde informatie.</p><p>Teksten laten schrijven kan ook los, via <a href="/diensten/seo-teksten-laten-schrijven">SEO-teksten laten schrijven</a>. Schrijf je zelf graag? Dan geeft Muriël door middel van een briefing aan welke woorden erin moeten en waarom. Zo behoud je je eigen stem.</p><p>Ook een grote verhuizing kan. Met websitemigraties hebben zowel Muriël als Menno ervaring. Jouw huidige resultaten hoeven hier niet onder te lijden.</p>',
            'foto' => $site->photo('muriel-en-menno-aan-tafel'),
            'fotokant' => 'rechts',
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Hoe kun je SEO bij ons afnemen?',
            ],
            'tekst' => '<p>Je neemt SEO bij ons af als een vast aantal uren per maand, of als losse onderdelen zoals een technische scan en een zoekwoordonderzoek. Hoe we het inrichten, spreken we samen af.</p><p>Een technische scan is vrijwel altijd de eerste stap. Want jouw techniek draagt bij aan de vindbaarheid. Fantastische teksten, maar een trage website? Dan heeft Google niet eens de tijd om jouw hele website te lezen. Techniek en content zijn een samenspel.</p><p>Muriël draait een crawl (scan) van jouw website. Hieruit komen verbeterpunten. Deze legt ze uit en werkt ze zo uit dat een developer er direct mee verder kan. Dat kan Menno zijn, of je eigen webdeveloper.</p><p>Het zoekwoordonderzoek doet ze vooraf, of doorlopend terwijl ze schrijft. Zo verschillen ze:</p><table><thead><tr><th>Verschil</th><th>Zoekwoordonderzoek vooraf</th><th>Zoekwoordonderzoek doorlopend</th></tr></thead><tbody><tr><th>Voordeel</th><td>Je weet precies wat er aankomt, we kunnen een planning maken en je hoeft tussendoor nergens meer over na te denken.</td><td>Het optimaliseren begint vrijwel tegelijkertijd.</td></tr><tr><th>Nadeel</th><td>Het daadwerkelijke verbeteren begint twee weken later.</td><td>Gedurende het proces kan het vertraging oplopen, omdat er af en toe tussendoor goedkeuring nodig is voor onderwerpen of nieuwe pagina\'s.</td></tr></tbody></table><p>Kies dus wat bij je past.</p><p>Een eerlijk advies: neem in het begin wat meer uren af. De scan en het uitzoekwerk zijn hoe dan ook nodig, en zo zet je in één keer een grote stap.</p>',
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
                'text' => 'Lokale SEO: gevonden worden in je eigen regio',
            ],
            'tekst' => '<p>Lokale SEO zorgt dat mensen in de buurt je vinden als ze zoeken naar wat jij doet. Voor veel mkb\'ers is dat de snelste winst, want op een zoekopdracht met een plaatsnaam is minder concurrentie.</p><p>Muriël richt jouw Google Bedrijfsprofiel in of helpt je het zelf te doen. Ze zorgt dat je gegevens overal hetzelfde staan en schrijft pagina\'s die passen bij hoe mensen in jouw regio zoeken. Dat helpt overigens ook bij AI. Google noemt een actueel Bedrijfsprofiel als iets dat meetelt voor de AI-overzichten.</p><p>Wij werken vanuit \'s-Gravendeel en helpen graag ondernemers in de Hoeksche Waard, de Drechtsteden, regio Rotterdam en regio Breda. Klanten van verder weg helpen we net zo graag. Maar dan zullen we vaker online afspreken.</p>',
            'foto' => $site->photo('muriel-en-menno-in-een-oude-straat'),
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'SEO voor het mkb',
            ],
            'tekst' => '<p>SEO voor het mkb begint bij wat het snelst iets oplevert: de techniek op orde, je lokale vindbaarheid en een paar pagina\'s die op de juiste zoekwoorden mikken. Je hebt geen marketingafdeling en geen maanden om te wachten.</p><p>Daarom krijg je van ons geen rapport van veertig pagina\'s. Wel periodiek een kort overzicht van wat er is gedaan, wat het heeft opgeleverd en wat de volgende stap is. Per welke periode dit is, spreken we samen af. Het kan maandelijks, maar ook per kwartaal of half jaar.</p>',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'foto',
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'SEO voor webshops',
            ],
            'tekst' => '<p>Wil je voor jouw webshop SEO? Dan draait dit om je categoriepagina\'s, blogs en je productteksten. Een webshop heeft honderden pagina\'s die op elkaar lijken. Filters maken eindeloos veel varianten, en productteksten komen vaak rechtstreeks van de leverancier. Die staan dan ook bij al je concurrenten. Bij SEO wordt dit ook wel duplicate content genoemd.</p><p>Muriël bepaalt welke categoriepagina\'s het verkeer moeten binnenhalen en maakt je productteksten onderscheidend, zonder dat je er duizend hoeft te herschrijven. Een template met variabelen kan al helpen. Menno zorgt dat Google niet verdwaalt in je filters.</p><p>Heb je nog geen goede webshop, dan kan Menno hem ook bouwen en onderhouden. Meer informatie vind je via <a href="/diensten/maatwerk-website">maatwerk website</a>. Voor webshop marketing op social media kun je ook bij Muriël terecht. Meer informatie vind je via <a href="/diensten/social-media-beheer">social media beheer</a>.</p>',
            'foto' => $site->photo('muriel-trap-laptop'),
            'fotokant' => 'rechts',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'twee-teksten',
            'label' => 'Muriël + Menno',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'GEO-optimalisatie: vindbaar in ChatGPT en AI-overzichten',
            ],
            'tekst' => '<p>GEO-optimalisatie betekent dat je je website zo inricht dat AI-tools als ChatGPT, Claude en de AI-overzichten van Google hem kunnen lezen en als bron noemen. Je hoort er ook AI SEO, SEO voor AI, ChatGPT SEO of LLM SEO voor. Voor ons is het hetzelfde werk, en het bouwt voort op SEO. De AI-overzichten van Google halen hun bronnen namelijk uit dezelfde index als de gewone zoekresultaten.</p><h3>Hoe optimaliseer je voor GEO?</h3><p>Je optimaliseert voor GEO door AI-bots toegang te geven tot je site en je pagina\'s zo te schrijven dat ze een vraag direct beantwoorden. Muriël zet onder elke kop een concrete vraag met een concreet antwoord. Ze schrijft leesbare teksten met context en maakt je ervaring zichtbaar, want dat is wat een AI-tool niet zelf kan verzinnen. Menno bouwt gestructureerde data in die klopt met de tekst.</p><p>Ook je robots.txt hoort erbij. Daarin staat welke AI-bots je site mogen lezen. Muriël werkt dat uit, en Menno zet het erin.</p><p>Muriël is sinds 2019 SEO-specialist, en inmiddels ook GEO-specialist. Zoek je een GEO-specialist, kies dan iemand die SEO goed beheerst. Zonder die basis word je in AI ook niet gevonden.</p>',
            'tweede_tekst' => '<p><strong>Begrippen / kort uitgelegd</strong></p><ul><li><strong>GEO</strong>: Generative Engine Optimization: je website zo inrichten dat AI-tools hem kunnen lezen en als bron noemen.</li><li><strong>AI-overzichten</strong>: De samenvatting die Google soms bovenaan de zoekresultaten toont, gemaakt door AI.</li><li><strong>LLM</strong>: Large language model: de techniek achter AI-tools als ChatGPT en Claude.</li><li><strong>Gestructureerde data</strong>: Extra code op je pagina die zoekmachines vertelt wat er staat, zoals een adres, een prijs of een veelgestelde vraag.</li><li><strong>robots.txt</strong>: Een klein bestand op je website dat bepaalt welke bots je site mogen lezen.</li></ul>',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'twee-teksten',
            'achtergrond' => 'lichtbeige',
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Wat meten en rapporteren we?',
            ],
            'tekst' => '<p>Wat telt, is of er meer aanvragen binnenkomen. Posities in Google en vermeldingen in AI leiden naar die aanvragen. Of je website meer verkeer krijgt en of je meer wordt gezien, dat meten we.</p><p>We kijken in Search Console, Bing Webmaster Tools en GA4, en als je wilt ook in je bedrijfsprofiel in ChatGPT.</p><p>Daarnaast legt Muriël elke maand vijf tot tien vragen van jouw klanten voor aan ChatGPT, Claude en Perplexity. Per vraag noteert ze of je genoemd wordt. Deze vragen bepalen we samen en kunnen we gedurende de samenwerking bijsturen.</p>',
            'tweede_tekst' => '<p><strong>Begrippen / kort uitgelegd</strong></p><ul><li><strong>Search Console</strong>: Gratis tool van Google die laat zien op welke zoekwoorden je gevonden wordt en hoe vaak er wordt doorgeklikt.</li><li><strong>Bing Webmaster Tools</strong>: Hetzelfde, maar dan voor zoekmachine Bing. Ook een aantal AI-tools haalt daar zoekresultaten vandaan.</li><li><strong>GA4</strong>: Google Analytics 4: meet wat bezoekers op je website doen, zoals welke pagina’s ze bekijken en of ze contact opnemen.</li><li><strong>CTR</strong>: Click-through rate: het percentage mensen dat op je resultaat klikt nadat ze het zien.</li></ul>',
        ],
    ],
    [
        'tekst',
        [
            'label' => 'Muriël',
            'codes' => 'MA',
            'kop' => [
                'text' => 'Wat je van ons niet krijgt',
            ],
            'tekst' => '<p>Een garantie op een plek bovenaan Google of in een AI-antwoord krijg je van ons niet. Niemand kan dat beloven. Je kunt je positie namelijk niet kopen. AI-antwoorden verschillen bovendien per vraag en per persoon. Met dezelfde vraag zie je de ene keer jouw bedrijf staan, en de andere keer niet.</p><p>De vijf tot tien vragen die wij maandelijks testen in de verschillende tools, kunnen voor jou dus ook andere antwoorden geven dan bij ons. Jouw geschiedenis wordt namelijk onthouden. Momenteel is dit een van de weinige manieren om echt te meten of het werkt.</p><p>Google Search Console laat inmiddels zien hoe vaak je getoond wordt en hoeveel klikken en welke CTR (het percentage dat doorklikt) je krijgt uit AI-overzichten. In december 2026 staat er nog een uitrol op de planning waarbij ook zichtbaar wordt welk deel van de AI-antwoorden, binnen een groep zoekopdrachten, een link naar jouw site bevat. Hierdoor krijgen we ook meer inzicht in waar en hoe je getoond wordt.</p>',
        ],
    ],
    [
        'vragen',
        [
            'achtergrond' => 'lichtbeige',
            'kop' => [
                'text' => 'Vragen die we vaak horen over SEO en GEO',
            ],
            'vragen' => [
                [
                    'vraag' => 'Wat kost SEO uitbesteden per maand?',
                    'antwoord' => '<p>Wat SEO kost, spreken we per opdracht af. Het uurtarief van Muriël ligt tussen de €70 en €90 per uur. Hoeveel een technische scan kost, hangt af van de grootte van de website. Een tweede taal verdubbelt het aantal pagina\'s en vraagt extra techniek. Stichtingen betalen minder. Neem hiervoor contact met ons op. Met een vast aantal uren per maand weet je vooraf wat je maandelijks kwijt bent. Alle bedragen zijn exclusief btw.</p>',
                ],
                [
                    'vraag' => 'Kan ik zelf SEO-optimalisatie doen?',
                    'antwoord' => '<p>Voor een deel wel, en soms raden we dat ook aan. Teksten kun je prima zelf schrijven als je weet welke woorden erin moeten. De techniek en het onderzoek kun je beter aan een specialist overlaten. We weten dat je veel kunt met AI en dat deze tools suggesties doen. We zeggen ook niet dat wij die tools niet gebruiken. Maar ze adviseren ons ook heel regelmatig nog verkeerd. Dat zie je niet als je er geen verstand van hebt. Het is voor ons echt een middel, nooit een eindproduct.</p>',
                ],
                [
                    'vraag' => 'Waarom zou je SEO uitbesteden?',
                    'antwoord' => '<p>Omdat SEO tijd en vakkennis vraagt, en omdat Google en AI-tools blijven veranderen. Google voert meerdere keren per jaar een grote core update door (een aanpassing in hoe Google pagina’s beoordeelt), en elke AI-aanbieder komt met eigen bots. Dat houden wij voor je bij. Zo kun jij je bezighouden met je eigen werk.</p>',
                ],
                [
                    'vraag' => 'Hoe lang duurt het voordat je resultaat ziet?',
                    'antwoord' => '<p>Reken op een paar maanden voor de eerste beweging, en op een half jaar tot een jaar voor goede posities op de zoekwoorden waar het je om gaat. Lange zoekwoorden met weinig concurrentie gaan sneller. Een site die technisch in orde is, helpt daar ook enorm bij.</p>',
                ],
                [
                    'vraag' => 'Zit ik ergens aan vast?',
                    'antwoord' => '<p>Nee. Je neemt uren of een afgebakende opdracht af, en de teksten op je site blijven van jou. Stop je ermee, dan houd je leesrechten op je werkdocumenten, zoals het zoekwoordonderzoek. Je kunt er dus altijd in kijken en ze blijven gebruiken.</p>',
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
            'tekst' => '<p>Wij bouwen het én zorgen dat het gevonden wordt. Stuur jouw website, dan kijkt Muriël ernaar en vertelt ze eerlijk wat ze zou doen. Ook als het antwoord is dat je misschien niet met haar diensten moet beginnen.</p>',
            'ontvanger' => 'marketing',
        ],
    ],
];
