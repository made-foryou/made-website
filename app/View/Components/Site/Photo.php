<?php

declare(strict_types=1);

namespace App\View\Components\Site;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Made\CmsPackage\Content\Data\MediaFile;

/**
 * A photo of the media library in a frame of the design (.foto) with the shape the strip gives it, cut to the frame
 * around its focal point (object-fit: cover). Without an image there is no frame either.
 *
 * @phpstan-import-type RenderedImage from MediaFile
 */
final class Photo extends Component
{
    /**
     * The sizes attribute of the <img>: how wide the photo is drawn, so the browser takes a file of the srcset that is
     * wide enough for it.
     */
    public readonly string $drawnSizes;

    /**
     * @param  RenderedImage|null  $image
     * @param  float  $ratio  the shape of the frame, its width by its height (4 / 5 stands)
     * @param  string  $sizes  the width of the frame, as a sizes attribute of an <img> gives it
     */
    public function __construct(
        public readonly ?array $image,
        public readonly float $ratio,
        string $sizes = '100vw',
        public readonly ?string $field = null,
        public readonly bool $eager = false,
    ) {
        $this->drawnSizes = $this->drawnSizes($sizes);
    }

    public function render(): View
    {
        return view('components.site.photo');
    }

    /**
     * A photo wider than its frame fills the frame from top to bottom and is drawn wider than the frame by as much.
     * Each width of the frame grows by that factor; asked for the frame alone, the browser would stretch a file that is
     * too small.
     */
    private function drawnSizes(string $sizes): string
    {
        $width = $this->image['width'] ?? null;
        $height = $this->image['height'] ?? null;

        if ($width === null || $height === null || $height === 0 || $width / $height <= $this->ratio) {
            return $sizes;
        }

        $factor = round($width / $height / $this->ratio, 3);

        return implode(', ', array_map(
            static fn (string $size): string => (string) preg_replace('/^(\([^)]*\)\s+)?(.+)$/', "\$1calc(\$2 * {$factor})", trim($size)),
            explode(',', $sizes),
        ));
    }
}
