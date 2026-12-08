<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Cms\Actions\FillPage;
use Closure;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Made\CmsPackage\Content\Actions\FindPage;
use Made\CmsPackage\Content\Data\PagePath;

/**
 * The strips of the design on the pages of SiteSeeder, with the copy and the photos of the design (canvas "MADE
 * website — herontwerp").
 *
 * The strips of a page are in database/seeders/content, in a file at the address of the page (home.php for "/"):
 * a closure that gets SiteContent, for the photos and the links to other pages, and returns the strips in order, each
 * the key of its type and its values. Only a page without strips is filled, and then published, so the seeder can run
 * again and never undoes the work of an editor.
 */
final class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $site = new SiteContent;
        $folder = database_path('seeders/content');

        foreach (File::allFiles($folder) as $file) {
            $path = '/'.str_replace('\\', '/', substr($file->getPathname(), strlen($folder) + 1, -strlen('.php')));
            $page = FindPage::make()->handle(PagePath::fromString($path === '/home' ? PagePath::HOME : $path));

            if ($page === null || $page->strips !== [] || $page->draft_strips !== null) {
                continue;
            }

            /** @var Closure(SiteContent): list<array{0: string, 1: array<string, mixed>}> $content */
            $content = require $file->getPathname();

            FillPage::make()->handle($page, $content($site));
        }
    }
}
