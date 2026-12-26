# 1000dreams-website

Single-codebase, multi-domain **Laravel 13** application (`php ^8.3`, runtime PHP 8.4) serving two distinct brand websites (**Hotel** and **Restaurant**) and domain-scoped **Filament v5** admin panels, styled with **Tailwind CSS v4** (Vite 8) and tested with **Pest v5**.

## Multi-Domain Architecture

### 1. Domain Configuration
- `config/domain.php` defines the two domains backed by environment variables (`.env.example`):
  - `config('domain.hotel')` → `DOMAIN_HOTEL` (default: `1000dreamshotel.local`)
  - `config('domain.restaurant')` → `DOMAIN_RESTAURANT` (default: `1000dreamsrestaurant.local`)
- `SESSION_DOMAIN=null` in `.env.example` (via `config/session.php`) keeps session cookies host-scoped per domain rather than shared across domains.
- `app/Providers/AppServiceProvider.php` forces `URL::forceScheme('https')` in `production`.
- `app/Http/Middleware/ForceRootUrl.php` (prepended globally in `bootstrap/app.php`) calls `URL::forceRootUrl($request->getSchemeAndHttpHost())`, updates `config('filesystems.disks.public.url')` to `{rootUrl}/storage`, and calls `Storage::forgetDisk('public')` so `url()`, `route()`, `asset()`, and `Storage::disk('public')->url()` all match the active request host and port.
- `config/turnstile.php` — Cloudflare Turnstile configuration (`enabled`, `site_key`, `secret_key`, `verify_url`), controlled via `TURNSTILE_ENABLED`, `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET_KEY` env vars.
- `app/Support/Turnstile.php` — Turnstile verification helper; `Turnstile::verify(?string $token): bool` posts to Cloudflare's `/siteverify` endpoint and returns `true`/`false` (fail-closed when disabled or misconfigured).
- `app/Filament/Hotel/Pages/Auth/Login.php` — Custom Hotel login page with Turnstile hidden field + verification in `authenticate()`.
- `app/Filament/Restaurant/Pages/Auth/Login.php` — Custom Restaurant login page with Turnstile hidden field + verification in `authenticate()`.
- Both `HotelPanelProvider` and `RestaurantPanelProvider` use `->login(CustomLogin::class)` and register the Turnstile JS script via `FilamentView::registerRenderHook(PanelsRenderHook::HEAD_END, ...)`.

### 2. Public Web Routing
- `routes/web.php` registers all public web routes inside explicit `Route::domain(...)` groups:
  - `Route::domain(config('domain.hotel'))` loads `routes/web/hotel.php`
  - `Route::domain(config('domain.restaurant'))` loads `routes/web/restaurant.php`
- There are **no** domain-agnostic web routes in `routes/web.php`. Always place hotel routes in `routes/web/hotel.php` and restaurant routes in `routes/web/restaurant.php`.
- `bootstrap/app.php` configures `/up` for health checks and renders JSON exceptions for `api/*` or `expectsJson()` requests.

### 3. Filament Admin Panels (Domain-Scoped)
Both panels are registered in `bootstrap/providers.php` and share the `/manage` path prefix (`App\Enums\FilamentPanel::PagePrefix->value`), isolated by domain:

| Panel | Provider | Panel ID (`App\Enums\FilamentPanel`) | Domain | Discovery Namespace / Path | Notes |
| --- | --- | --- | --- | --- | --- |
| Hotel | `app/Providers/Filament/HotelPanelProvider.php` | `HotelPanelId` (`'hotel'`) | `config('domain.hotel')` | `App\Filament\Hotel\{Resources,Pages,Widgets}` (`app/Filament/Hotel/`) | Marked `->default()`; has `->login()` |
| Restaurant | `app/Providers/Filament/RestaurantPanelProvider.php` | `RestaurantPanelId` (`'restaurant'`) | `config('domain.restaurant')` | `App\Filament\Restaurant\{Resources,Pages,Widgets}` (`app/Filament/Restaurant/`) | Has `->login()` |

When creating Filament resources, pages, or widgets, place Hotel components in `app/Filament/Hotel/` and Restaurant components in `app/Filament/Restaurant/`.

### 4. Role-Based Cross-Domain Access Control
- `app/Enums/Role.php` defines backed string enum cases:
  - `Role::SuperAdmin` (`'super_admin'`)
  - `Role::Hotel` (`'hotel'`)
  - `Role::Restaurant` (`'restaurant'`)
- `app/Models/User.php` implements `FilamentUser::canAccessPanel(\Filament\Panel $panel): bool`:
  - `Role::SuperAdmin` has access to all panels across both domains.
  - `Role::Hotel` can access only the `hotel` panel (`FilamentPanel::HotelPanelId`).
  - `Role::Restaurant` can access only the `restaurant` panel (`FilamentPanel::RestaurantPanelId`).
- `User::$casts` casts `'role' => Role::class`, and `'role'` is in `#[Fillable([...])]`.
- `app/Console/Commands/InitAccount.php` (`php artisan app:init-account`) seeds/initializes the default `Role::SuperAdmin` user (`pointone@true.com`).

### 5. Conventions for Separating Hotel vs. Restaurant Features
- **Routes:** Add hotel routes only in `routes/web/hotel.php` and restaurant routes only in `routes/web/restaurant.php`.
- **Controllers:** Organize into `app/Http/Controllers/Hotel/...` and `app/Http/Controllers/Restaurant/...`.
- **Views & Assets:** Organize Blade views into `resources/views/hotel/...` and `resources/views/restaurant/...` with separate layouts and Vite entry points in `vite.config.js` when frontends diverge.
- **Admin Panels:** Place Filament classes under `app/Filament/Hotel/` or `app/Filament/Restaurant/`.

## Key Files & Structure
- `config/domain.php` — Domain environment bindings (`hotel`, `restaurant`)
- `routes/web.php` — Top-level `Route::domain(...)` router
- `routes/web/hotel.php` — Hotel public web routes
- `routes/web/restaurant.php` — Restaurant public web routes
- `app/Enums/FilamentPanel.php` — Shared panel path prefix (`manage`) and panel IDs (`hotel`, `restaurant`)
- `app/Enums/Role.php` — User role enum (`SuperAdmin`, `Hotel`, `Restaurant`)
- `app/Models/User.php` — Authenticatable user + `canAccessPanel()` authorization
- `app/Console/Commands/InitAccount.php` — `app:init-account` Artisan command to initialize the super-admin account
- `app/Providers/Filament/HotelPanelProvider.php` — Default Filament panel for hotel domain
- `app/Providers/Filament/RestaurantPanelProvider.php` — Filament panel for restaurant domain
- `app/Http/Middleware/ForceRootUrl.php` — Global middleware forcing root URL and `public` disk URL to the active request host
- `app/Support/WebpImageUpload.php` — Automatic WebP conversion helper for Filament image uploads
- `app/Support/Turnstile.php` — Cloudflare Turnstile verification helper
- `.husky/pre-push` — Git hook blocking direct pushes to `main` or `develop`

## Common Commands
- **Initial setup:** `composer run setup`
- **Initialize super-admin account:** `php artisan app:init-account` (options: `--email`, `--name`, `--password`, `--role`)
- **Reset a user password:** `php artisan app:reset-password --email=...` (options: `--email` required, `--password`, `--role`)
- **Dev server:** `composer run dev` (runs `php artisan dev`)
- **Frontend build / watch:** `npm run build` / `npm run dev` (Vite 8 + `@tailwindcss/vite`)
- **Run tests:** `composer run test` or `php artisan test --compact` / `vendor/bin/pest`
- **Format PHP:** `vendor/bin/pint --dirty --format agent`

## Known Caveats & Gotchas
1. **Domain-scoped routing in tests:** Because `routes/web.php` binds all web routes to `config('domain.hotel')` and `config('domain.restaurant')`, requests without a matching host (such as `$this->get('/')` targeting `localhost`) return `404`. Target a domain explicitly in tests (e.g. `'http://' . config('domain.hotel') . '/'` or `route(...)`), as seen in `tests/Feature/ExampleTest.php`.

<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.4. Always use the APIs that match the installed major version of each package — do not assume a version.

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
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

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
