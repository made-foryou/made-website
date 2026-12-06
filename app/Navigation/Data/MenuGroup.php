<?php

declare(strict_types=1);

namespace App\Navigation\Data;

/**
 * A menu of the CMS as a group of links: a group of services, or a column of the footer.
 */
final readonly class MenuGroup
{
    /**
     * @param  string  $key  the key of the menu in made-cms-package.menus
     * @param  list<MenuLink>  $links
     * @param  list<string>  $codes  the letters in the pill of a group of services, such as MA and DE
     * @param  string|null  $person  who does the services of the group
     * @param  string|null  $email  the address to mail that person
     */
    public function __construct(
        public string $key,
        public string $label,
        public array $links,
        public array $codes = [],
        public ?string $person = null,
        public ?string $email = null,
    ) {}
}
