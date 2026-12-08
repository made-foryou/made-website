<?php

use Database\Seeders\SiteContent;

return static fn (SiteContent $site): array => [
    [
        'hero',
        [
            'label' => 'Marketing / Development',
            'codes' => 'MA/DE',
            'kop' => [
                'text' => 'Over *MADE*',
            ],
            'intro' => 'MADE ontstond in 2022 tijdens een vakantie op Zanzibar, waar Menno en Muriël droomden van reizen en werken op afstand. Menno werkte al voor zichzelf en Muriël zag dat ook wel zitten. Alleen werkte Menno onder de naam MenToD (Menno To Develop, klinkt als ‘meant to be’), en daar paste haar marketing niet onder.',
            'tekst' => 'Na een brainstorm bij een goed restaurant aan zee kwamen we op MADE: MArketing / DEvelopment. En vooral: gemaakt voor jou. Geen standaard template, geen advies van dertien in een dozijn. Eerlijk, transparant en altijd bereid om mee te denken.

Goed om te weten: MADE is een vof en valt in principe niet onder de beoogde Zelfstandigenwet. Die wet is nu nog een voorstel en zou pas in 2028 gaan gelden.',
            'fotos' => [
                [
                    'foto' => $site->photo('muriel-en-menno-op-een-bank'),
                ],
            ],
            'bijschrift' => 'Gemaakt voor jou.',
        ],
    ],
    [
        'tekst',
        [
            'achtergrond' => 'lichtbeige',
            'label' => 'Waar het ooit begon',
            'kop' => [
                'text' => 'Jarenlange ervaring',
            ],
            'tekst' => '<p>Muriël groeide op in een familie met veel ondernemers. Menno kwam uit een gezin waar vastigheid en stabiliteit centraal stonden. Toen ze elkaar ontmoetten, vroeg Muriël al snel waarom Menno met zoveel ervaring en kennis nog in loondienst was. Het was een spannende stap, maar hij begon al snel voor zichzelf. Vooral omdat hij als ondernemer dingen anders wilde aanpakken.</p><p>Muriël wilde vanaf het begin al voor stichtingen werken, in of vanuit het buitenland. Toch koos ze eerst voor loondienst, om ervaring op te doen in Nederland. Zo begon ze in de e-commerce. Toen ze daar binnen haar vak alles had geleerd, was het tijd voor een nieuwe stap: samen ondernemen met Menno. Onze vakgebieden sluiten namelijk naadloos op elkaar aan.</p>',
        ],
    ],
    [
        'tekst',
        [
            'opzet' => 'foto',
            'kop' => [
                'text' => 'En toen?',
            ],
            'tekst' => '<p>Tijdens onze reis werkte Menno een paar uur per week vanuit Zuidoost-Azië. Terug in Nederland besloot Muriël dat ze nog verder wilde leren en ging ze weer in loondienst. Daarnaast deed ze alleen freelance opdrachten rond content of opdrachten die aansloten op het werk van Menno. In 2026 nam ook zij de grote stap en ging ze volledig voor MADE.</p>',
            'foto' => $site->photo('muriel-en-menno-in-een-oude-straat'),
            'bijschrift' => '2022 / Zanzibar / het idee',
        ],
    ],
    [
        'stappen',
        [
            'label' => 'Aanpak',
            'kop' => [
                'text' => 'Hoe wij *werken*',
            ],
            'tekst' => 'Zo transparant, oprecht en eerlijk mogelijk. Her en der een tikkeltje eigenwijs. We claimen niet de beste te zijn of dat wij de enigen zijn met wie je moet werken. Maar we zijn wel goed in wat we doen.',
            'stappen' => [
                [
                    'titel' => [
                        'text' => 'Wij leggen uit wat we doen',
                    ],
                    'tekst' => 'Techniek en marketing worden vaak verkocht als iets dat je maar moet geloven. Je krijgt een offerte, een factuur en een rapport, en ergens daartussen gebeurt iets. Bij ons hoor je waarom we een keuze maken en wat die kost. Dat vinden we wel zo eerlijk.',
                ],
                [
                    'titel' => [
                        'text' => 'Wij zeggen als iets niet nodig is',
                    ],
                    'tekst' => 'Soms is het antwoord op ‘ik wil een nieuwe website’ dat je huidige site prima is en je beter in vindbaarheid kunt investeren. Of dat een sjabloon volstaat waar je om maatwerk vroeg. Liever eerlijk dan je te veel laten betalen.',
                ],
                [
                    'titel' => [
                        'text' => 'Wij werken samen',
                    ],
                    'tekst' => 'Je spreekt degene die het werk uitvoert. Omdat we maar met z\'n tweeën zijn, betekent dat ook dat we niet alles kunnen. Voor ontwerp, video en fotografie werken we met mensen uit ons netwerk. Zodat je echte vakmensen krijgt, in plaats van onze beste poging.',
                ],
            ],
        ],
    ],
    [
        'personen',
        [
            'label' => 'Wie wij zijn',
            'kop' => [
                'text' => 'Even *voorstellen*…',
            ],
            'personen' => [
                [
                    'foto' => $site->photo('muriel-portret-laptop'),
                    'groep' => 'marketing',
                    'naam' => [
                        'text' => 'Muriël',
                    ],
                    'rollen' => 'SEO / GEO / Online marketing',
                    'tekst' => 'Muriël werkte zeven jaar in de online marketing. Ze begon bij PrintAbout in de e-commerce, met SEO en content. Social advertising kwam er al snel bij en ze eindigde als campagnemanager én SEO-specialist. Na vier jaar ging ze verder als online marketeer bij Van Hoorne Studios, in vakantieparken, dagjes uit en theater. Sinds 2026 werkt ze volledig zelfstandig.',
                    'link' => $site->page('/over-ons/muriel'),
                ],
                [
                    'foto' => $site->photo('menno-portret-trap'),
                    'groep' => 'development',
                    'naam' => [
                        'text' => 'Menno',
                    ],
                    'rollen' => 'Full-stack webdeveloper / Applicatieontwikkelaar',
                    'tekst' => 'Menno werkte al 12,5 jaar in loondienst als lead developer bij Fourdesign, voor hij voor zichzelf begon in 2022. Toen typte hij alle code nog zelf, nu werkt hij veel met AI. Dat kan nog niet zonder goede controle en een menselijke touch. Door zijn nieuwsgierigheid maakt hij zich nieuwe dingen snel eigen. De afgelopen jaren werkte hij voor veel verschillende branches.',
                    'link' => $site->page('/over-ons/menno'),
                ],
            ],
        ],
    ],
    [
        'paneel',
        [
            'paneel' => 'wit',
            'foto' => $site->photo('muriel-en-menno-in-een-gang'),
            'label' => 'Hier vind je ons',
            'kop' => [
                'text' => 'Waar wij *werken*',
            ],
            'tekst' => 'Wij werken vanuit \'s-Gravendeel. Kom je uit de Drechtsteden, de Hoeksche Waard, Breda of Rotterdam? Dan kunnen we altijd fysiek kennismaken, regelmatig langskomen of op locatie werken. Verder werken we vanuit ons eigen kantoor.',
        ],
    ],
    [
        'contact',
        [
            'kop' => [
                'text' => 'Neem *contact* met ons op',
            ],
            'tekst' => '<p>Wil je meer weten over ons of onze werkwijze? Vul het formulier in of mail ons direct.</p>',
        ],
    ],
];
