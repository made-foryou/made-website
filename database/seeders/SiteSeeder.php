<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Made\CmsPackage\Content\Actions\CreatePage;
use Made\CmsPackage\Content\Actions\FindPage;
use Made\CmsPackage\Content\Actions\MovePage;
use Made\CmsPackage\Content\Actions\PublishPage;
use Made\CmsPackage\Content\Actions\UpdatePageMeta;
use Made\CmsPackage\Content\Data\NewPage;
use Made\CmsPackage\Content\Data\PageMetaChanges;
use Made\CmsPackage\Content\Data\PagePath;
use Made\CmsPackage\Content\Data\PageSlug;
use Made\CmsPackage\Content\Models\Page;

/**
 * The pages of the design (canvas "MADE website — herontwerp"), published and in the menus of the design, with the
 * title and description in Google the design gives them. The pages hold no strips yet.
 *
 * They are created in the order of the menus: a page goes last in every menu it is put in. A page that is already at
 * its address is left as it is, so the seeder can run again.
 */
final class SiteSeeder extends Seeder
{
    public function run(): void
    {
        $this->homePage();

        $services = $this->page('Diensten', menus: ['paginas'],
            metaTitle: 'Website en organische online marketing bij één partij | MADE');

        $this->page('SEO en GEO', $services, ['marketing'],
            metaTitle: 'SEO en GEO: zoekmachine optimalisatie uitbesteden | MADE',
            metaDescription: 'Zoekmachine optimalisatie uitbesteden? SEO en GEO voor het mkb. Muriël en Menno maken je vindbaar in Google en AI, met eerlijk advies vooraf.');
        $this->page('SEO-teksten laten schrijven', $services, ['marketing'],
            metaTitle: 'SEO-teksten laten schrijven door een specialist | MADE',
            metaDescription: 'SEO-teksten laten schrijven? Muriël schrijft teksten voor je lezer, Google en AI. Met zoekwoordonderzoek, heldere opbouw en een eerlijke prijs.');
        $this->page('Copywriter', $services, ['marketing'],
            metaTitle: 'Copywriter en tekstschrijver voor je website | MADE',
            metaDescription: 'Tekstschrijver voor je website nodig? Muriël is copywriter voor webteksten, nieuwsbrieven, LinkedIn, persberichten en drukwerk. Vanaf €70 per uur.');
        $this->page('Social media beheer', $services, ['marketing'],
            metaTitle: 'Social media beheer uitbesteden aan een specialist | MADE',
            metaDescription: 'Social media beheer voor zzp, mkb en stichtingen: strategie, contentkalender, teksten en plaatsen op LinkedIn, Instagram en Facebook. Organisch.');
        $this->page('Content marketing uitbesteden', $services, ['marketing'],
            metaTitle: 'Content marketing uitbesteden vanaf €70 per uur | MADE',
            metaDescription: 'Content marketing uitbesteden? Muriël maakt je contentstrategie, planning, blogs, posts en nieuwsbrieven. Jij levert de kennis, zij maakt er content van.');
        $this->page('Online marketeer inhuren', $services, ['marketing'],
            metaTitle: 'Freelance online marketeer inhuren vanaf €70 per uur | MADE',
            metaDescription: 'Online marketeer inhuren? Muriël denkt mee over je marketing en voert alles uit wat organisch is: SEO, GEO, content en social media. Vanaf €70 per uur.');

        $this->page('Maatwerk website', $services, ['development'],
            metaTitle: 'Maatwerk website laten maken voor zzp en mkb | MADE',
            metaDescription: 'Maatwerk website laten maken? Menno bouwt je website op maat, zonder standaardtemplate. Muriël zorgt voor de teksten en vindbaarheid.');
        $this->page('Webapplicatie', $services, ['development'],
            metaTitle: 'Webapplicatie laten maken | Maatwerk software | MADE',
            metaDescription: 'Webapplicatie laten maken? Menno bouwt maatwerk software die een proces van je overneemt: een klantportaal, planning of koppeling. Vraag een gesprek aan.');
        $this->page('AI-training voor developers', $services, ['development'],
            metaTitle: 'AI-training voor developers en development-teams | MADE',
            metaDescription: 'AI-training voor developers: Menno leert jou of je team AI efficiënt inzetten bij het bouwen van websites en apps. Praktisch en afgestemd op jullie werk.');

        $this->page('Websitebeheer', $services, ['samen'],
            metaTitle: 'Websitebeheer voor een vast bedrag per maand | MADE',
            metaDescription: 'Websitebeheer door twee specialisten: Menno doet updates, back-ups en beveiliging, Muriël houdt je teksten actueel. Voor een vast bedrag per maand.');

        $about = $this->page('Over ons', menus: ['paginas'],
            metaTitle: 'Over MADE: Marketing en Development!');
        $this->page('Muriël', $about, ['paginas'],
            metaTitle: 'Muriël | Allround SEO en organisch specialist | Strategie | MADE');
        $this->page('Menno', $about, ['paginas'],
            metaTitle: 'Menno | Full Stack Webdeveloper | Applicatie ontwikkelaar | MADE');

        // Contact is the button at the end of the main menu, not an item of it.
        $this->page('Contact', menus: ['paginas'], inMenu: false);

        // The cookie notice and the bottom line of the footer link to the privacy statement, no menu does.
        $this->page('Privacyverklaring', inMenu: false,
            metaTitle: 'Privacyverklaring | MADE',
            metaDescription: 'Welke gegevens MADE van je gebruikt als je de website bezoekt of contact opneemt, waarom, hoe lang we ze bewaren en wat je rechten zijn.');

        $this->page('Dordrecht', slug: 'website-laten-maken-dordrecht', menus: ['werkgebied'], inMenu: false,
            metaTitle: 'Website laten maken Dordrecht | Bouw, SEO en teksten | MADE',
            metaDescription: "Website laten maken in Dordrecht? Menno bouwt hem op maat, Muriël zorgt voor de teksten en de vindbaarheid. Vanuit 's-Gravendeel, net over de Kiltunnel.");
        $this->page('Hoeksche Waard', slug: 'website-laten-maken-hoeksche-waard', menus: ['werkgebied'], inMenu: false,
            metaTitle: "Website laten maken Hoeksche Waard | 's-Gravendeel | MADE",
            metaDescription: "Website laten maken in de Hoeksche Waard? Menno bouwt hem op maat, Muriël zorgt voor teksten en vindbaarheid. Vanuit 's-Gravendeel, dus we komen langs.");
    }

    /**
     * The home page. CreatePage makes an address from a slug and cannot make "/", and the package has no Action for
     * it yet, so it is created here and then moved to the top, as the conversion skill of the package describes.
     */
    private function homePage(): void
    {
        if (FindPage::make()->handle(PagePath::fromString(PagePath::HOME)) !== null) {
            return;
        }

        $home = Page::query()->create(['title' => 'Home', 'slug' => 'home', 'in_menu' => false]);
        $home->route()->create(['path' => PagePath::HOME]);

        MovePage::run($home, null, 0);
        $this->describeAndPublish($home, "Website en SEO uit 's-Gravendeel | Dordrecht en omgeving", null);
    }

    /**
     * A page under the given parent, made from its title unless a slug is given.
     *
     * @param  list<string>  $menus  the menus next to the main menu it goes in, last
     */
    private function page(
        string $title,
        ?Page $parent = null,
        array $menus = [],
        bool $inMenu = true,
        ?string $slug = null,
        ?string $metaTitle = null,
        ?string $metaDescription = null,
    ): Page {
        $path = PagePath::fromString((string) $parent?->route?->path)->child(PageSlug::fromString($slug ?? $title)->value);
        $existing = FindPage::make()->handle($path);

        if ($existing !== null) {
            return $existing;
        }

        $page = CreatePage::make()->handle(new NewPage(
            title: $title,
            slug: $slug,
            parentId: $parent?->id,
            inMenu: $inMenu,
            menus: $menus,
        ));

        $this->describeAndPublish($page, $metaTitle, $metaDescription);

        return $page;
    }

    private function describeAndPublish(Page $page, ?string $metaTitle, ?string $metaDescription): void
    {
        if ($metaTitle !== null || $metaDescription !== null) {
            UpdatePageMeta::run($page, new PageMetaChanges($metaTitle, $metaDescription));
        }

        PublishPage::run($page);
    }
}
