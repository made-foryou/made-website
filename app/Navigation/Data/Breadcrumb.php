<?php

declare(strict_types=1);

namespace App\Navigation\Data;

/**
 * The way back from a page to the page above it, as the hero shows it: "Diensten / SEO en GEO".
 */
final readonly class Breadcrumb
{
    /**
     * @param  MenuLink  $parent  the page above, to go back to
     * @param  string  $current  the title of the page itself
     */
    public function __construct(
        public MenuLink $parent,
        public string $current,
    ) {}
}
