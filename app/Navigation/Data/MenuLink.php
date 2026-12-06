<?php

declare(strict_types=1);

namespace App\Navigation\Data;

/**
 * A link in a menu of the site, to a page of the CMS.
 */
final readonly class MenuLink
{
    /**
     * @param  bool  $isCurrent  the visitor is on this page
     * @param  bool  $isActive  the visitor is on this page or on a page under it
     * @param  string|null  $description  the line under the link in a submenu, with " / " for the amber slash
     */
    public function __construct(
        public string $title,
        public string $url,
        public bool $isCurrent,
        public bool $isActive,
        public ?string $description = null,
    ) {}
}
