# MADE-website

MADE's eigen website. Het ontwerp staat in het Artifact-canvas "MADE website — herontwerp" (https://claude.ai/code/artifact/a949cb74-cf73-4c54-b553-ff9f9af27069), met het designsysteem "MADE". De vorige versie (Next.js met Storyblok) staat in de git-geschiedenis van `main`.

## Stack

- Laravel 13 op PHP 8.5+ (dat vraagt het CMS vanaf 0.6), beheerbaar met `made-foryou/made-cms-package` (privérepo, via de `vcs`-repository in `composer.json`).
- Blade, gewone CSS en losse JavaScript-modules in `resources/js/modules`, gebundeld met Vite. Geen Tailwind, Inertia, Livewire of Alpine.
- De CSS: `resources/css/app.css` importeert eerst `tokens.css`, met de designtokens als custom properties uit `ds/made/tokens.json` van het canvas, dan `base.css`, dan de onderdelen in `components/` (knoppen, labels, logo), de layout in `layout/` (header, mobiel menu, footer) en per strook een bestand in `strips/`. Een thema is een klasse: licht op de pagina, donker binnen `.op-donker`, en weer licht binnen `.op-licht` (het formulier op een donkere strook). Gebruik de semantische tokens (`--made-inhoud`, `--made-link`, …) waar het designsysteem er een heeft. Klassennamen volgen het canvas (`k2`, `lbl`, `wrap`, `g`, `kn--primair`), zodat je een strook naast zijn artboard kunt leggen. Het breekpunt is 760px.
- De fonts (Nunito voor koppen, Instrument Sans voor tekst) komen via `laravel-vite-plugin/fonts` en worden bij de build zelf gehost; de layout laadt ze met `@fonts`.
- Het favicon is het beeldmerk (`<x-site.brand-mark>`): `public/favicon.svg`, met daaruit gemaakt `favicon.ico` (16, 32 en 48 px) en `apple-touch-icon.png` (180 px, zonder ronde hoeken: iOS rondt hem zelf af). Verandert het beeldmerk, maak ze dan opnieuw.
- Monitoring met Laravel Nightwatch (`laravel/nightwatch`). Online staan `NIGHTWATCH_ENABLED=true`, `NIGHTWATCH_TOKEN` en `nightwatch` in `LOG_STACK`, en draait de agent als daemon op Forge (`php artisan nightwatch:agent`). Lokaal en in de tests staat hij uit (`NIGHTWATCH_ENABLED=false`), want zonder agent kan hij nergens heen. Instellen: skill `configure-nightwatch`.
- Google Analytics komt via Google Tag Manager (`GOOGLE_TAG_MANAGER_ID`, online `GTM-KDQPQ752`), en pas na toestemming. Met een container zet de layout een cookiemelding in de pagina (`<x-site.cookie-notice>`, `resources/js/modules/cookies.js`); niet voor een ingelogde redacteur. De container laadt pas na Akkoord, met toestemming voor statistieken en niet voor advertenties. De keuze blijft een jaar in `localStorage` staan; "Cookie-instellingen" in de footer vraagt het opnieuw. De melding en de onderste regel van de footer linken naar de privacyverklaring (`site.privacy_path`, een pagina van het CMS die de migratie `add_privacy_statement_page` maakt). Past de site aan wat hij met gegevens doet (een nieuwe dienst, cookie of verwerker), werk die verklaring dan bij. Zet GTM nooit rechtstreeks in de `<head>`.
- Mail via Postmark (`MAIL_MAILER=postmark`, `POSTMARK_API_KEY`, en `MAIL_FROM_ADDRESS` op een domein dat in Postmark geverifieerd is; zonder `POSTMARK_MESSAGE_STREAM_ID` gaat het via de standaardstream `outbound`). Lokaal vangt Herd de mail op (`MAIL_MAILER=smtp`, poort 2626). Media via de mediabibliotheek van het CMS (lokaal de `public`-disk, online DigitalOcean Spaces met de `s3`-disk; `AWS_ROOT` is de map in de bucket).

## Het CMS

- Elke pagina komt uit het CMS: `Route::madeCms()` is de laatste route in `routes/web.php`, ook voor `/`. Een vaste route moet erboven staan. Daarom staat `serve` van de `local`-disk uit: die route kwam erna en werd nooit bereikt.
- Een strook is een striptype in `app/Cms/Strips` met een view in `resources/views/strips/{key}.blade.php`; paginatypes staan in `app/Cms/PageTypes`. Gebruik de skills `made-cms-package-development` en `made-cms-package-site-conversion`.
- De stroken volgen de artboards Elementen / … -stroken van het canvas: `hero`, `feiten`, `tekst`, `foto`, `paneel`, `opsomming`, `stappen`, `vragen`, `personen`, `alle-diensten` en `contact`. Een verschil in uiterlijk is een `Choice` (`opzet`, `fotokant`, `paneel`), geen nieuw type. Voeg geen type toe en verander geen `key()` zonder overleg: de key staat bij elke strook in de database.
  - Velden die meer stroken delen komen uit `App\Cms\Fields\StripFields`: `achtergrond` (beige, lichtbeige of donkergroen), `codes` (het blokje MA, DE of MA/DE voor het label) en `label`.
  - De groepen in de catalogus van het CMS staan in `config/made-cms-package.php` (`strips.categories`). Elk type toont daar een voorbeeld: `public/cms/strips/{key}.webp` (`preview()`), een screenshot van de strook op 1440 px breed zonder beweging en zonder header. Een strook hoger dan 12:5 is verkleind tot 1440×600 met de achtergrond van de strook ernaast, want zo toont de catalogus een afbeelding. Maak het voorbeeld opnieuw als een strook er anders uit gaat zien.
  - De view zet de strook in `<x-site.strip>`; dat geeft de achtergrond, `data-cms-strip`, het anker van de strook als `id` (daar landt een link naar de strook, onder de sticky header dankzij `scroll-margin-top`) en de `.wrap`. Kleine bouwstenen staan in `resources/views/components/site` (`photo`, `rich-text`, `strip-label`, `actions`, `breadcrumb`, `service-groups`).
  - Een foto staat in `<x-site.photo>` met de vorm van zijn kader (`:ratio="4 / 5"`) en de breedte van het kader in `sizes`. De component (`App\View\Components\Site\Photo`) geeft het kader die vorm en vergroot `sizes` voor een foto die breder is dan het kader (`object-fit: cover` tekent hem breder), zodat de browser een groot genoeg bestand kiest. Zet de vorm van een kader dus niet in de CSS. Zo staat het kader er al voor de foto binnen is (artboard Elementen / Foto's laden): het ademt tot de foto binnen is, en dan fadet de foto in (`is-geladen`). Een foto die niet laadt laat het kader staan met zijn alt-tekst (`is-mislukt`, `.foto-mislukt`). Die klassen zet een script in de `<head>` van de layout, dat luistert van voor de eerste foto; een module draait te laat, als de foto op een trage verbinding al half staat. Het verbergen en ademen gebeurt alleen met `.js` en `.beweging`, dus niet zonder JavaScript en niet in de bewerkmodus.
  - De header ligt over de eerste strook heen: `--kop-hoogte` (in `layout/kop.css`) geeft de eerste strook van `main` haar ruimte bovenin.
  - Een pagina onder een andere pagina krijgt in de hero een kruimelpad terug naar die pagina (`BuildBreadcrumb`).
  - Een adres zonder gepubliceerde pagina toont `resources/views/errors/404.blade.php` (artboard 404 / Pagina niet gevonden): `<x-site.not-found>` in de layout, die dan zijn titel uit `title` haalt. De 404 opent als een hero. De zoekresultaten op het scherm van de laptop staan per pad in `lang/nl/site.php` (`not_found.results`); een resultaat verschijnt alleen als die pagina in het menu van een dienstengroep staat, met de codes van die groep. CSS: `layout/niet-gevonden.css`.
  - De contactstrook haalt de mensen en mailadressen uit `config/site.php` (`ListContactPeople` in `app/Contact`). Het formulier staat in `<x-site.contact-form>`.
  - Het formulier post naar `contact.send` (`/contactformulier`, boven `Route::madeCms()`). `SendContactMessage` mailt het bericht naar de gekozen persoon (`ContactMessageReceived`, views in `resources/views/mail`), met een Reply-To naar de bezoeker. Het adres van de ontvanger komt nooit uit het formulier: dat stuurt alleen de sleutel.
  - Elk antwoord gaat terug naar het formulier op de pagina waar het vandaan kwam, op `#contact-{strip}` (`ContactFormResponse`): verstuurd, of met wat het tegenhield en wat de bezoeker had ingevuld. Alleen het formulier dat verstuurd is laat dat zien.
  - Tegen misbruik: het veld `website` dat alleen een bot invult, en tien berichten per IP per tien minuten (`RateLimiter` `contact` in `AppServiceProvider`). Neemt Postmark de mail niet aan, dan wordt `ContactMessageNotSent` gelogd en houdt de bezoeker zijn bericht, met het algemene adres om direct te mailen.
  - Tijdelijk, tot made-cms-package zijn formulieren zelf beschermt: Cloudflare Turnstile. Alles staat bij elkaar, zodat het er in één keer uit kan: `app/Turnstile`, `<x-site.turnstile>`, de tweede controle in `after()` van `SendContactMessageRequest`, `.contactform-turnstile` in `strips/contact.css`, `services.turnstile`, de tekst `not_verified` en `tests/Feature/TurnstileTest.php`. Het staat alleen aan met `TURNSTILE_SITE_KEY` én `TURNSTILE_SECRET_KEY`; lokaal en in de tests staat het uit. Lokaal testen kan met de testsleutels van Cloudflare (`1x00000000000000000000AA` en `1x0000000000000000000000000000000AA`). Cloudflare controleert het token alleen als de rest van het formulier klopt. Kan Cloudflare niet antwoorden of weigert het de geheime sleutel, dan wordt `TurnstileUnavailable` gelogd en gaat er geen bericht door; de bezoeker kan dan direct mailen.
- De inhoud moet zichtbaar zijn zonder JavaScript en in de bewerkmodus van het CMS (`?made-cms=edit`): een animatie mag een strook nooit verborgen laten.
  - De in-animaties staan in `components/beweging.css`. Een view markeert wat beweegt met een klasse `an-…` (`an-op`, `an-rust`, `an-fade`, `an-kop`, …); lopende tekst met `an-tekst` beweegt per alinea, lijstitem en tabelrij.
  - De hero bovenaan speelt bij het openen, met een vertraging per onderdeel (`--d`). Elke andere strook beweegt mee met het scrollen (`resources/js/modules/strips.js` zet `.scrub` en per onderdeel `--t`); `data-fase` en `data-tijdlijn` laten onderdelen op een breed scherm na elkaar komen.
  - Alles beweegt alleen met `.beweging` op `<html>`, die de layout weglaat in de bewerkmodus (niet in de voorvertoning), en zonder "minder beweging".
- De navigatie komt uit de menu's van het CMS (`BuildNavigation` in `app/Navigation`, gebruikt door de layout-component `App\View\Components\Layouts\Site`):
  - Het hoofdmenu volgt de paginaboom. Een pagina met pagina's eronder krijgt een submenu met zichzelf bovenaan.
  - De pagina op `site.services_path` (`/diensten`) opent het megamenu: een kolom per dienstengroep (`marketing`, `development`, `samen`). Elke groep is een eigen CMS-menu.
  - De footer toont dezelfde groepen, plus de menu's `paginas` en `werkgebied`.
  - Een groep zonder gepubliceerde pagina's valt weg.
  - Codes, mensen en mailadressen per groep, het contactadres en de bedrijfsgegevens staan in `config/site.php`. De menunamen staan in `config/made-cms-package.php`.
  - De teksten staan in `lang/nl/site.php`. Een regel onder een link in een submenu (`menu_descriptions`) en een andere titel in het menu (`menu_titles`) staan daar per pad.
- Een Action wordt aangeroepen als `Action::run(...)`. Heb je de returnwaarde nodig, gebruik dan `Action::make()->handle(...)` (zoals in `made-cms`): `run()` geeft `mixed` terug en PHPStan draait hier op max.

## Commando's

- `composer test`, `composer analyse` (PHPStan op max over `app`, `bootstrap`, `database/factories`, `database/seeders` en `routes`), `composer lint`.
- `npm run dev` / `npm run build`.
- `php artisan db:seed` vult de site met het ontwerp, en kan opnieuw draaien:
  - `SiteSeeder` zet de pagina's gepubliceerd in de database, in de menu's van het ontwerp en met hun titel en omschrijving in Google. Een pagina die al op haar adres staat, blijft zoals ze is.
  - `SiteContentSeeder` zet er de stroken op, met de teksten en foto's van het ontwerp. De stroken van een pagina staan in `database/seeders/content`, in een bestand op het adres van de pagina (`home.php` voor `/`). Alleen een pagina zonder stroken wordt gevuld, dus het werk van een redacteur blijft staan.
  - De foto's staan in `database/seeders/photos`; hun alt-tekst en brandpunt staan in `SiteContent`. Een foto gaat de mediabibliotheek in als een pagina erom vraagt, tenzij hij er onder zijn naam al in staat.
- Online draaien de seeders niet meer. Een nieuwe pagina komt er met een migratie, zoals `add_privacy_statement_page`: die laat een pagina die al op het adres staat zoals ze is, en vult een nieuwe met `FillPage` (`app/Cms/Actions`), net als `SiteContentSeeder`.
  - Zo'n migratie werkt met het CMS zoals het nu geïnstalleerd is. Geef de migraties van een nieuwe CMS-versie daarom na `vendor:publish` een datum vóór de eerste migratie die een pagina maakt (nu `2026_12_08_150000`), zoals de migraties van 0.6 (`2026_12_07_…`) en 0.7 (`2026_12_08_0000…`). Anders draait die migratie op een lege database, zoals in de tests, tegen een schema dat nog niet bijgewerkt is.
- Een CMS-account maak je met `php artisan made-cms:editor <e-mail>`. Lokaal komt de inlogcode in `storage/logs/laravel.log`.
- Lokaal draait de site in Herd op https://made-website.test (MySQL, database `made_website`). Online op Laravel Forge met een DigitalOcean-droplet; het CMS heeft de cron voor `php artisan schedule:run` nodig.

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.5. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain — don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== herd rules ===

# Laravel Herd

- The application is served by Laravel Herd at `https?://[kebab-case-project-dir].test`. Use the `get-absolute-url` tool to generate valid URLs. Never run commands to serve the site. It is always available.
- Use the `herd` CLI to manage services, PHP versions, and sites (e.g. `herd sites`, `herd services:start <service>`, `herd php:list`). Run `herd list` to discover all available commands.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== laravel/v13 rules ===

# Laravel 13

- Use `search-docs` for version-specific Laravel documentation and code examples before changes that depend on Laravel APIs or behavior.
- This project uses the streamlined Laravel 11+ structure: register middleware, exceptions, and routing in `bootstrap/app.php` and service providers in `bootstrap/providers.php`. There is no `app/Http/Kernel.php` or `app/Console/Kernel.php`, and commands in `app/Console/Commands/` auto-register.

## Database

- When modifying a column, the migration must include all of the attributes that were previously defined on the column. Otherwise, they will be dropped and lost.

- Laravel allows limiting eagerly loaded records natively, without external packages: `$query->latest()->limit(10);`.

### Models

- Casts can and likely should be set in a `casts()` method on a model rather than the `$casts` property. Follow existing conventions from other models.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
