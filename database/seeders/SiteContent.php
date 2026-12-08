<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Eloquent\Collection;
use Made\CmsPackage\Content\Actions\CropImage;
use Made\CmsPackage\Content\Actions\FindPage;
use Made\CmsPackage\Content\Actions\UpdateAltText;
use Made\CmsPackage\Content\Actions\UploadMedia;
use Made\CmsPackage\Content\Data\CropArea;
use Made\CmsPackage\Content\Data\CropMedia;
use Made\CmsPackage\Content\Data\PagePath;
use Made\CmsPackage\Content\Data\UploadedMedia;
use Made\CmsPackage\Content\Models\Media;
use RuntimeException;

/**
 * What the content of the pages (database/seeders/content) refers to: the photos of the design by name, and the pages
 * of the site by address.
 *
 * A photo goes into the media library the first time a page asks for it, with its alt text and the point a crop keeps
 * in view (the one the design uses most for it). A photo already in the library under its name is used as it is, so
 * the seeder can run again.
 */
final class SiteContent
{
    /**
     * The photos in database/seeders/photos, by the name of their file.
     *
     * @var array<string, array{alt: string, focal: array{0: float, 1: float}}>
     */
    private const array PHOTOS = [
        'muriel-en-menno-op-een-bank' => ['alt' => 'Muriël en Menno zitten ontspannen naast elkaar op een bank en kijken in de camera', 'focal' => [0.78, 0.5]],
        'muriel-en-menno-in-een-oude-straat' => ['alt' => 'Menno en Muriël lopen samen door een oude straat, van achteren gezien', 'focal' => [0.5, 0.6]],
        'muriel-portret-laptop' => ['alt' => 'Portret van Muriël, lachend met haar laptop op schoot', 'focal' => [0.5, 0.15]],
        'menno-portret-trap' => ['alt' => 'Portret van Menno, zittend op een trap met zijn laptop', 'focal' => [0.5, 0.2]],
        'muriel-en-menno-in-een-gang' => ['alt' => 'Muriël en Menno staan samen in een gang met houten vloer', 'focal' => [0.5, 0.34]],
        'muriel-en-menno-van-bovenaf' => ['alt' => 'Menno en Muriël van bovenaf gezien, naast elkaar werkend op hun laptops', 'focal' => [0.3, 0.5]],
        'muriel-bioscoopstoel-laptop' => ['alt' => 'Muriël zit met haar laptop op een bioscoopstoel en kijkt lachend op', 'focal' => [0.35, 0.5]],
        'menno-bioscoopstoel-laptop' => ['alt' => 'Menno zit lachend op een bioscoopstoel met zijn laptop op schoot', 'focal' => [0.38, 0.5]],
        'muriel-van-bovenaf-made-logo' => ['alt' => 'Muriël van bovenaf gezien met een laptop waarop het MADE-logo staat', 'focal' => [0.4, 0.5]],
        'muriel-en-menno-lachend-op-een-bank' => ['alt' => 'Muriël en Menno zitten lachend naast elkaar op een bank', 'focal' => [0.42, 0.5]],
        'menno-witte-muur' => ['alt' => 'Menno leunt lachend tegen een witte muur', 'focal' => [0.22, 0.5]],
        'menno-werkt-op-laptop' => ['alt' => 'Menno werkt geconcentreerd op zijn laptop', 'focal' => [0.6, 0.5]],
        'muriel-portret-bioscoopstoel' => ['alt' => 'Portret van Muriël, zittend op een bioscoopstoel', 'focal' => [0.5, 0.2]],
        'menno-trap-laptop' => ['alt' => 'Menno zit met zijn laptop op een trap en kijkt lachend op', 'focal' => [0.62, 0.5]],
        'muriel-en-menno-aan-tafel' => ['alt' => 'Menno en Muriël werken samen aan tafel, elk achter een laptop', 'focal' => [0.4, 0.5]],
        'muriel-trap-laptop' => ['alt' => 'Muriël zit met haar laptop op een trap en kijkt lachend op', 'focal' => [0.6, 0.5]],
        'muriel-en-menno-voor-een-raam' => ['alt' => 'Muriël en Menno zitten naast elkaar voor een raam en kijken in de camera', 'focal' => [0.5, 0.4]],
        'muriel-en-menno-bioscoopstoelen' => ['alt' => 'Menno en Muriël zitten naast elkaar op bioscoopstoelen en lachen naar de camera', 'focal' => [0.46, 0.5]],
        'menno-portret-bioscoopstoel' => ['alt' => 'Portret van Menno, zittend op een bioscoopstoel', 'focal' => [0.5, 0.3]],
        'muriel-witte-muur' => ['alt' => 'Muriël staat lachend naast een witte muur', 'focal' => [0.12, 0.5]],
        'muriel-kleermakerszit' => ['alt' => 'Muriël zit in kleermakerszit met haar laptop voor een oude houten deur', 'focal' => [0.5, 0.8]],
        'muriel-kijkt-naar-buiten' => ['alt' => 'Muriël zit op een bioscoopstoel en kijkt opzij naar buiten', 'focal' => [0.5, 0.3]],
    ];

    /**
     * The photos of the library by name, read once.
     *
     * @var Collection<string, Media>|null
     */
    private ?Collection $library = null;

    /**
     * The id of a photo of the design in the media library, put there first if it is not yet.
     */
    public function photo(string $name): int
    {
        $photo = self::PHOTOS[$name] ?? throw new RuntimeException("The design has no photo [{$name}].");
        $this->library ??= Media::query()->images()->get()->keyBy('name');

        $media = $this->library->get($name) ?? $this->upload($name, $photo['alt'], $photo['focal']);
        $this->library->put($name, $media);

        return $media->id;
    }

    /**
     * A link to the page at the address, as a Link field stores it.
     *
     * @return array{page: int}
     */
    public function page(string $path): array
    {
        $page = FindPage::make()->handle(PagePath::fromString($path))
            ?? throw new RuntimeException("The site has no page at [{$path}].");

        return ['page' => $page->id];
    }

    /**
     * @param  array{0: float, 1: float}  $focal
     */
    private function upload(string $name, string $alt, array $focal): Media
    {
        $media = UploadMedia::make()->handle(new UploadedMedia(database_path("seeders/photos/{$name}.jpg"), "{$name}.jpg"));
        $media = UpdateAltText::make()->handle($media, $alt);

        if ($media->original_width === null || $media->original_height === null) {
            return $media;
        }

        return CropImage::make()->handle($media, new CropMedia(
            CropArea::whole($media->original_width, $media->original_height),
            focalX: $focal[0],
            focalY: $focal[1],
        ));
    }
}
