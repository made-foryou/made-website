<?php

use App\Cms\Actions\FillPage;
use Illuminate\Database\Migrations\Migration;
use Made\CmsPackage\Content\Actions\CreatePage;
use Made\CmsPackage\Content\Actions\FindPage;
use Made\CmsPackage\Content\Actions\UpdatePageMeta;
use Made\CmsPackage\Content\Data\NewPage;
use Made\CmsPackage\Content\Data\PageMetaChanges;
use Made\CmsPackage\Content\Data\PagePath;

/**
 * The privacy statement at /privacyverklaring (site.privacy_path), which the cookie notice and the bottom line of the
 * footer link to: published, out of every menu, with its strips. A migration, as the seeders no longer run online.
 *
 * A site that has a page at that address already keeps it as it is, with what an editor changed in it.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (FindPage::make()->handle(PagePath::fromString('/privacyverklaring')) !== null) {
            return;
        }

        $page = CreatePage::make()->handle(new NewPage(
            title: 'Privacyverklaring',
            slug: 'privacyverklaring',
            parentId: null,
            inMenu: false,
        ));

        UpdatePageMeta::run($page, new PageMetaChanges(
            'Privacyverklaring | MADE',
            'Welke gegevens MADE van je gebruikt als je de website bezoekt of contact opneemt, waarom, hoe lang we ze bewaren en wat je rechten zijn.',
        ));

        FillPage::make()->handle($page, $this->strips());
    }

    /**
     * The page stays: an editor may have changed it since, and taking a page away, with a redirect for its address,
     * is work for the CMS.
     */
    public function down(): void {}

    /**
     * @return list<array{0: string, 1: array<string, mixed>}>
     */
    private function strips(): array
    {
        return [
            [
                'hero',
                [
                    'label' => 'Privacy',
                    'kop' => [
                        'text' => 'Privacyverklaring',
                    ],
                    'intro' => 'Hier lees je welke gegevens MADE van je gebruikt, waarom we dat doen, hoe lang we ze bewaren en wat je rechten zijn. We houden het zo kort en duidelijk mogelijk.',
                    'tekst' => 'Laatst bijgewerkt op 8 december 2026.',
                ],
            ],
            [
                'tekst',
                [
                    'kop' => [
                        'text' => 'Wie we zijn',
                    ],
                    'tekst' => '<p>MADE is het bedrijf van Muriël en Menno Tempelaar. Wij zijn verantwoordelijk voor de gegevens die via deze website en via onze opdrachten bij ons binnenkomen.</p><ul><li>MADE, van der Merckstraat 5, 3295 XW \'s-Gravendeel</li><li>KvK 89071484</li><li>E-mail: <a href="mailto:info@made-foryou.nl">info@made-foryou.nl</a></li></ul>',
                ],
            ],
            [
                'tekst',
                [
                    'achtergrond' => 'lichtbeige',
                    'kop' => [
                        'text' => 'Welke gegevens we gebruiken, en waarom',
                    ],
                    'tekst' => '<h3>Als je contact met ons opneemt</h3><p>Mail je ons of vul je het contactformulier in, dan krijgen we je naam, je e-mailadres en je bericht. Die gebruiken we om je vraag te beantwoorden. Dat mag omdat je ons zelf om een antwoord vraagt, en als het over een opdracht gaat, omdat we een overeenkomst voorbereiden. We bewaren je bericht tot je vraag is afgehandeld en daarna nog hooguit twee jaar, zodat we weten waar het over ging als je later weer contact opneemt.</p><h3>Als je klant bij ons bent</h3><p>Voor een opdracht gebruiken we je naam, je bedrijfsgegevens, je contactgegevens en wat we samen afspreken. Die hebben we nodig om het werk te doen en te factureren. Offertes, facturen en de administratie daarachter bewaren we zeven jaar, omdat de wet dat verplicht.</p><h3>Als je de website bezoekt</h3><p>Om de site goed en veilig te laten werken, legt de server per bezoek vast welke pagina je opent, wanneer, met welke browser en vanaf welk IP-adres. Dat gebruiken we alleen om fouten op te sporen, de site snel te houden en misbruik tegen te gaan. Daarvoor gebruiken we Laravel Nightwatch, dat deze gegevens na 30 dagen verwijdert.</p><p>Daarnaast telt ons CMS hoe vaak een adres per dag wordt bezocht, bijvoorbeeld om kapotte links te vinden. Dat zijn alleen aantallen: zonder IP-adres, browser of cookie.</p><h3>Statistieken met Google Analytics</h3><p>Ga je akkoord in de cookiemelding, dan meten we met Google Analytics hoe bezoekers de site gebruiken: welke pagina\'s ze bekijken, hoe ze binnenkomen en met wat voor apparaat. Zo zien we wat werkt en wat beter kan. Google Analytics plaatst daarvoor cookies en gebruikt je IP-adres om ongeveer te bepalen in welk land of welke regio je bent; je volledige IP-adres slaat het niet op. We gebruiken Google Analytics niet voor advertenties en delen de gegevens niet met andere diensten van Google. De gegevens blijven 14 maanden bewaard.</p><p>Ga je niet akkoord, dan laden we Google Analytics niet. Je kunt je keuze altijd aanpassen via "Cookie-instellingen" onderaan elke pagina.</p>',
                ],
            ],
            [
                'tekst',
                [
                    'kop' => [
                        'text' => 'Cookies',
                    ],
                    'tekst' => '<p>Een cookie is een klein bestand dat een website in je browser zet. Deze site gebruikt er een paar die nodig zijn om te werken, en alleen na je akkoord die van Google Analytics.</p><table><thead><tr><th>Cookie</th><th>Waarvoor</th><th>Hoe lang</th></tr></thead><tbody><tr><td>made-session</td><td>Onthoudt je bezoek van pagina tot pagina, bijvoorbeeld voor het contactformulier. Nodig om de site te laten werken.</td><td>2 uur</td></tr><tr><td>XSRF-TOKEN</td><td>Beschermt formulieren tegen misbruik. Nodig om de site te laten werken.</td><td>2 uur</td></tr><tr><td>_ga en _ga_…</td><td>Google Analytics: onderscheidt bezoekers en bezoeken. Alleen als je akkoord gaat.</td><td>2 jaar</td></tr></tbody></table><p>Je keuze in de cookiemelding onthouden we een jaar in je browser, in de lokale opslag en niet als cookie. Daarna vragen we het opnieuw.</p>',
                ],
            ],
            [
                'tekst',
                [
                    'achtergrond' => 'lichtbeige',
                    'kop' => [
                        'text' => 'Wie je gegevens nog meer zien',
                    ],
                    'tekst' => '<p>We verkopen je gegevens niet. We delen ze alleen met de partijen die we nodig hebben om de site en ons werk te laten draaien, en met hen hebben we afspraken over hoe ze je gegevens beschermen.</p><ul><li><strong>DigitalOcean</strong>: de server van de site en de opslag van de foto\'s, in een datacenter in Amsterdam.</li><li><strong>Laravel</strong>: het beheer van de server (Forge) en het bewaken van fouten en snelheid (Nightwatch).</li><li><strong>Postmark</strong>: het versturen van de e-mails van het contactformulier.</li><li><strong>Google</strong>: Google Analytics, alleen als je akkoord gaat.</li></ul><p>Komen gegevens buiten de Europese Unie terecht, bijvoorbeeld in de Verenigde Staten, dan alleen met de waarborgen die de AVG vraagt, zoals het EU-US Data Privacy Framework of de standaardcontractbepalingen van de Europese Commissie.</p>',
                ],
            ],
            [
                'tekst',
                [
                    'kop' => [
                        'text' => 'Je rechten',
                    ],
                    'tekst' => '<p>Het gaat om jouw gegevens. Je mag ons daarom vragen:</p><ul><li>welke gegevens we van je hebben;</li><li>om gegevens te verbeteren of aan te vullen;</li><li>om je gegevens te verwijderen;</li><li>om minder met je gegevens te doen, of bezwaar te maken tegen wat we ermee doen;</li><li>om je gegevens in een gangbaar bestand te krijgen, zodat je ze kunt meenemen.</li></ul><p>Gaf je toestemming, zoals voor Google Analytics, dan kun je die altijd intrekken via "Cookie-instellingen". Stuur je verzoek naar <a href="mailto:info@made-foryou.nl">info@made-foryou.nl</a>; we reageren binnen een maand.</p><p>Vind je dat we niet goed met je gegevens omgaan, laat het ons dan eerst weten, dan lossen we het samen op. Je mag ook een klacht indienen bij de <a href="https://www.autoriteitpersoonsgegevens.nl">Autoriteit Persoonsgegevens</a>.</p>',
                ],
            ],
            [
                'tekst',
                [
                    'achtergrond' => 'lichtbeige',
                    'kop' => [
                        'text' => 'Beveiliging en wijzigingen',
                    ],
                    'tekst' => '<p>We beschermen je gegevens zo goed als we kunnen. De site werkt alleen via een versleutelde verbinding, alleen wij kunnen bij de gegevens, en wie het CMS in wil, logt in met een code die per e-mail komt.</p><p>Verandert er iets aan hoe we met je gegevens omgaan, dan passen we deze verklaring aan. De datum bovenaan laat zien wanneer dat voor het laatst gebeurde.</p>',
                ],
            ],
        ];
    }
};
