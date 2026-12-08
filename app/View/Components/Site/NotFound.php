<?php

declare(strict_types=1);

namespace App\View\Components\Site;

use App\Navigation\Actions\BuildNavigation;
use App\Navigation\Data\MenuGroup;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Request;
use Illuminate\View\Component;

/**
 * The page for an address without a page: a laptop with search results for some services, Muriël and Menno beside
 * it, and every service in its group below.
 */
final class NotFound extends Component
{
    /** @var list<MenuGroup> */
    public readonly array $services;

    /**
     * The results on the screen: only services that are in the menu of a group, with the codes of that group.
     *
     * @var list<array{codes: list<string>, trail: string, title: string, url: string, text: string}>
     */
    public readonly array $results;

    /**
     * The people beside the laptop, each with what they say about the missing page.
     *
     * @var list<array{codes: list<string>, name: string, note: string}>
     */
    public readonly array $people;

    /** The host of the site, without www, as the address bar and the results show it. */
    public readonly string $host;

    /** The address the visitor asked for, without the slash in front. */
    public readonly string $path;

    public readonly string $servicesUrl;

    public function __construct()
    {
        $this->services = BuildNavigation::make()->handle(null)->services;
        $this->host = (string) preg_replace('/^www\./', '', (string) parse_url(Config::string('app.url'), PHP_URL_HOST));
        $this->path = Request::path();
        $this->servicesUrl = url(Config::string('site.services_path'));
        $this->results = $this->results();
        $this->people = $this->people();
    }

    public function render(): View
    {
        return view('components.site.not-found');
    }

    /**
     * @return list<array{codes: list<string>, trail: string, title: string, url: string, text: string}>
     */
    private function results(): array
    {
        /** @var array<string, array{title: string, text: string}> $results */
        $results = Lang::get('site.not_found.results');
        $found = [];

        foreach ($results as $path => $result) {
            $group = $this->groupLinkingTo(url($path));

            if ($group === null) {
                continue;
            }

            $found[] = [
                'codes' => $group->codes,
                'trail' => implode(' › ', [$this->host, ...explode('/', trim($path, '/'))]),
                'title' => $result['title'],
                'url' => url($path),
                'text' => $result['text'],
            ];
        }

        return $found;
    }

    private function groupLinkingTo(string $url): ?MenuGroup
    {
        foreach ($this->services as $group) {
            foreach ($group->links as $link) {
                if ($link->url === $url) {
                    return $group;
                }
            }
        }

        return null;
    }

    /**
     * @return list<array{codes: list<string>, name: string, note: string}>
     */
    private function people(): array
    {
        /** @var array<string, string> $notes */
        $notes = Lang::get('site.not_found.notes');
        /** @var array<string, array{codes: list<string>, person?: string}> $groups */
        $groups = Config::array('site.services');
        $people = [];

        foreach ($notes as $key => $note) {
            if (isset($groups[$key]['person'])) {
                $people[] = ['codes' => $groups[$key]['codes'], 'name' => $groups[$key]['person'], 'note' => $note];
            }
        }

        return $people;
    }
}
