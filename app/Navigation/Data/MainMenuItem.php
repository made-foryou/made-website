<?php

declare(strict_types=1);

namespace App\Navigation\Data;

/**
 * A page at the top of the main menu, with what opens under it: the groups of services under the services page, the
 * page itself and the pages under it under any other page, and nothing for a page without pages under it.
 */
final readonly class MainMenuItem
{
    /**
     * @param  list<MenuLink>  $links
     * @param  list<MenuGroup>  $groups
     */
    public function __construct(
        public MenuLink $link,
        public array $links = [],
        public array $groups = [],
    ) {}
}
