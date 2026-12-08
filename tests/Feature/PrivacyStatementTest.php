<?php

use Made\CmsPackage\Content\Actions\FindPage;
use Made\CmsPackage\Content\Data\PagePath;
use Made\CmsPackage\Content\Models\Page;

beforeEach(function () {
    $this->withoutVite();
});

/**
 * The migration that adds the privacy statement.
 */
function privacyStatementMigration(): object
{
    return require database_path('migrations/2026_12_08_150000_add_privacy_statement_page.php');
}

test('the migrations publish the privacy statement, without a seeder', function () {
    $page = htmlOf($this->get('/privacyverklaring')->assertOk()->getContent());

    expect(textsOf($page, 'title'))->toBe(['Privacyverklaring | MADE'])
        ->and(textsOf($page, 'h1'))->toBe(['Privacyverklaring'])
        ->and(textsOf($page, 'main h2'))->toBe([
            'Wie we zijn',
            'Welke gegevens we gebruiken, en waarom',
            'Cookies',
            'Wie je gegevens nog meer zien',
            'Je rechten',
            'Beveiliging en wijzigingen',
        ]);
});

test('the migration leaves a privacy statement that is already there as it is', function () {
    $statement = FindPage::make()->handle(PagePath::fromString('/privacyverklaring'));
    $pages = Page::query()->count();

    privacyStatementMigration()->up();

    expect(Page::query()->count())->toBe($pages)
        ->and($statement?->refresh()->strips)->toEqual($statement?->strips);
});
