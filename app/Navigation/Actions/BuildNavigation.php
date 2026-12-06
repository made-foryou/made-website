<?php

declare(strict_types=1);

namespace App\Navigation\Actions;

use App\Navigation\Data\MainMenuItem;
use App\Navigation\Data\MenuGroup;
use App\Navigation\Data\MenuLink;
use App\Navigation\Data\Navigation;
use Illuminate\Support\Facades\Config;
use Lorisleiva\Actions\Concerns\AsAction;
use Made\CmsPackage\Content\Actions\ListMenuPages;
use Made\CmsPackage\Content\Data\PageNode;
use Made\CmsPackage\Content\Data\PagePath;

final class BuildNavigation
{
    use AsAction;

    /**
     * The menus of the header and the footer, read from the menus of the CMS, with the page at $currentPath marked.
     * A menu holds only the published pages visitors see; a group without any is left out.
     */
    public function handle(?string $currentPath = null): Navigation
    {
        $services = $this->services($currentPath);

        return new Navigation(
            main: $this->mainMenu($services, $currentPath),
            services: $services,
            siteMenus: $this->siteMenus($currentPath),
            contactUrl: url(Config::string('site.contact_path')),
        );
    }

    /**
     * @param  list<MenuGroup>  $services
     * @return list<MainMenuItem>
     */
    private function mainMenu(array $services, ?string $currentPath): array
    {
        $items = [];

        foreach (ListMenuPages::make()->handle()->roots as $node) {
            $link = $this->link($node, $currentPath);

            if ($link === null) {
                continue;
            }

            $items[] = $node->path?->value === Config::string('site.services_path')
                ? new MainMenuItem($link, groups: $services)
                : new MainMenuItem($link, links: $this->submenu($node, $currentPath));
        }

        return $items;
    }

    /**
     * The page itself and the pages under it, or nothing for a page without pages under it.
     *
     * @return list<MenuLink>
     */
    private function submenu(PageNode $node, ?string $currentPath): array
    {
        if ($node->children === []) {
            return [];
        }

        return $this->links([$node, ...$node->children], $currentPath, inSubmenu: true);
    }

    /**
     * @return list<MenuGroup>
     */
    private function services(?string $currentPath): array
    {
        /** @var array<string, array{codes: list<string>, person?: string, email?: string}> $settings */
        $settings = Config::array('site.services');
        $groups = [];

        foreach ($settings as $key => $group) {
            $links = $this->links(ListMenuPages::make()->handle($key)->roots, $currentPath);

            if ($links !== []) {
                $groups[] = new MenuGroup(
                    key: $key,
                    label: $this->label($key),
                    links: $links,
                    codes: $group['codes'],
                    person: $group['person'] ?? null,
                    email: $group['email'] ?? null,
                );
            }
        }

        return $groups;
    }

    /**
     * @return list<MenuGroup>
     */
    private function siteMenus(?string $currentPath): array
    {
        /** @var list<string> $keys */
        $keys = Config::array('site.site_menus');
        $menus = [];

        foreach ($keys as $key) {
            $links = $this->links(ListMenuPages::make()->handle($key)->roots, $currentPath);

            if ($links !== []) {
                $menus[] = new MenuGroup($key, $this->label($key), $links);
            }
        }

        return $menus;
    }

    /**
     * @param  list<PageNode>  $nodes
     * @return list<MenuLink>
     */
    private function links(array $nodes, ?string $currentPath, bool $inSubmenu = false): array
    {
        $links = [];

        foreach ($nodes as $node) {
            $link = $this->link($node, $currentPath, $inSubmenu);

            if ($link !== null) {
                $links[] = $link;
            }
        }

        return $links;
    }

    /**
     * A page in a submenu may go by another name and has a line under it (lang/nl/site.php).
     */
    private function link(PageNode $node, ?string $currentPath, bool $inSubmenu = false): ?MenuLink
    {
        $path = $node->path?->value;

        if ($path === null) {
            return null;
        }

        return new MenuLink(
            title: ($inSubmenu ? $this->text("site.menu_titles.{$path}") : null) ?? $node->title,
            url: url($path),
            isCurrent: $currentPath === $path,
            isActive: $currentPath !== null && $this->isAtOrUnder($currentPath, $path),
            description: $inSubmenu ? $this->text("site.menu_descriptions.{$path}") : null,
        );
    }

    private function isAtOrUnder(string $currentPath, string $path): bool
    {
        return $currentPath === $path
            || ($path !== PagePath::HOME && str_starts_with($currentPath, $path.'/'));
    }

    private function label(string $menu): string
    {
        return $this->text("site.menus.{$menu}") ?? $menu;
    }

    /**
     * The translation of $key, or null when there is none.
     */
    private function text(string $key): ?string
    {
        $text = __($key);

        return is_string($text) && $text !== $key ? $text : null;
    }
}
