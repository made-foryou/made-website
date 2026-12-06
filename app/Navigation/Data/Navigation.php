<?php

declare(strict_types=1);

namespace App\Navigation\Data;

/**
 * Every menu of the header and the footer.
 */
final readonly class Navigation
{
    /**
     * @param  list<MainMenuItem>  $main  the main menu of the header
     * @param  list<MenuGroup>  $services  the groups of services, in the header and in the footer
     * @param  list<MenuGroup>  $siteMenus  the columns of the footer after the services
     * @param  string  $contactUrl  where every "Contact" and "Neem contact op" goes
     */
    public function __construct(
        public array $main,
        public array $services,
        public array $siteMenus,
        public string $contactUrl,
    ) {}
}
