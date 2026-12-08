<?php

declare(strict_types=1);

namespace App\View\Components\Layouts;

use App\Navigation\Actions\BuildNavigation;
use App\Navigation\Data\Navigation;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\View\Component;
use Made\CmsPackage\Content\Data\EditMode;
use Made\CmsPackage\Content\Models\Page;
use Made\CmsPackage\Http\Middleware\ResolvePage;

/**
 * The layout of every page: the header with the menus, the page and the footer. The menus are built once here, for
 * the header and the footer together, with the page the visitor is on marked.
 */
final class Site extends Component
{
    public readonly Navigation $navigation;

    /**
     * Whether the page comes in with motion (resources/css/components/beweging.css). Not in the edit mode of the CMS,
     * where a strip that waits to come in would hide what the editor is working on; the preview moves as the site does.
     */
    public readonly bool $moves;

    /**
     * The container of Google Tag Manager the cookie notice asks consent for, null without one. Not for a signed-in
     * editor, whose visits are no visits of the site.
     */
    public readonly ?string $tagManager;

    /**
     * @param  string|null  $title  the title of a page that does not come from the CMS, such as the 404
     */
    public function __construct(public readonly ?Page $page = null, public readonly ?string $title = null)
    {
        $this->navigation = BuildNavigation::make()->handle($page?->route?->path);
        $this->moves = ! (app(EditMode::class)->active && Request::query(ResolvePage::QUERY) === ResolvePage::EDIT);
        $this->tagManager = $this->tagManager();
    }

    private function tagManager(): ?string
    {
        $container = config('services.google_tag_manager.id');
        $guard = config('made-cms-package.auth.guard');
        $isEditor = is_string($guard) && Auth::guard($guard)->check();

        return is_string($container) && $container !== '' && ! $isEditor ? $container : null;
    }

    public function render(): View
    {
        return view('components.layouts.site');
    }
}
