<?php

declare(strict_types=1);

namespace App\Navigation\Actions;

use App\Navigation\Data\Breadcrumb;
use App\Navigation\Data\MenuLink;
use Lorisleiva\Actions\Concerns\AsAction;
use Made\CmsPackage\Content\Models\Page;

final class BuildBreadcrumb
{
    use AsAction;

    /**
     * The way back to the page above, or null for a page at the top of the tree. A page above that is not published
     * yet is no way back either.
     */
    public function handle(Page $page): ?Breadcrumb
    {
        if ($page->parent_id === null) {
            return null;
        }

        $parent = Page::query()->published()->with('route')->find($page->parent_id);
        $path = $parent?->route?->path;

        if ($parent === null || $path === null) {
            return null;
        }

        return new Breadcrumb(
            parent: new MenuLink(title: $parent->title, url: url($path), isCurrent: false, isActive: true),
            current: $page->title,
        );
    }
}
