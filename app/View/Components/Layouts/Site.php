<?php

declare(strict_types=1);

namespace App\View\Components\Layouts;

use App\Navigation\Actions\BuildNavigation;
use App\Navigation\Data\Navigation;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use Made\CmsPackage\Content\Models\Page;

/**
 * The layout of every page: the header with the menus, the page and the footer. The menus are built once here, for
 * the header and the footer together, with the page the visitor is on marked.
 */
final class Site extends Component
{
    public readonly Navigation $navigation;

    public function __construct(public readonly ?Page $page = null)
    {
        $this->navigation = BuildNavigation::make()->handle($page?->route?->path);
    }

    public function render(): View
    {
        return view('components.layouts.site');
    }
}
