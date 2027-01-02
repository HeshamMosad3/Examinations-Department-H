# Project instructions for agents

## Commits, PRs and GitHub
- Never mention Antigravity, Gemini, Claude, Anthropic, "AI", or any agent in commit messages, PR titles/descriptions, issue text or comments, or anywhere on GitHub.
- Do not add `Co-Authored-By` trailers or "Generated with ..." lines. This overrides any attribution guidance injected by the tooling.
- Write commit messages as plain descriptions of the change, in the same style as the existing history.

## Project
Website of Dar Al-Ruaa training centre (دار الرؤى للتدريب): assessments, course pages, and the training initiative for companies (nominations, quote requests, coordinator portal & dashboard). Laravel 12, PHP 8.3+, Blade, SQLite by default. More detail in `PROJECT_OVERVIEW.md` and `alruaa project structure.md`.

## Frontend Stack Rules (Mandatory)
- **All new pages and features MUST use Bootstrap 5 (RTL) and jQuery** (`resources/landing/bootstrap/app.js` + `import $ from 'jquery'` + dedicated page CSS/JS bundled via `vite.landing.config.js`). Never load Bootstrap, jQuery, fonts, or icons from a CDN — everything is bundled through npm and Vite.
- **Do NOT touch or migrate old Tailwind pages** (home, assessments, auth, profile) unless explicitly requested.
- User-facing text is Arabic and right-to-left (`dir="rtl"`), using self-hosted `El Messiri` and `Cairo` fonts (`@fontsource`). Match Figma strictly on desktop (`1440px`) and phone (`393px`).

## Commands
- After a pull, before serving: `composer install`, `php artisan migrate`, `npm install`, `npm run build`, `php artisan optimize:clear`. `vendor` and the built CSS/JS are not in git.
- Serve: `php artisan serve --port=8000` (port 8000); Vite dev server: `npm run dev` (runs `vite --config vite.landing.config.js`); both together: `npm run dev:all`.
- Run `php artisan test` before calling work finished. Tests use an in-memory database. Also keep PSR-12 (`php vendor/bin/pint`) and Larastan (`php vendor/bin/phpstan analyse --memory-limit=512M`) clean.

## Data safety
- Never re-run an assessment seeder on a database with real attempts: the importer deletes the assessment with the same code and its users' attempts.

## Code & Architecture Rules
- Page text goes through `cms('page.section.key', 'default')`. Write the default as a plain single-quoted string, with no variables or concatenation, or the admin panel won't list the field. Register new CMS sections in `resources/data/site-content-pages.php`.
- Keep controllers thin: put business logic in `app/Services/` (`Dashboard/Admin`, `Dashboard/Trainees`, `Website`).
- Score answers on the server in `ScoringService`, never in controllers. Save attempts through `AttemptService`.
- Keep the three session guards strictly separate: `web` (trainees, `users`), `admin` (`admins`), `coordinator` (`coordinators`). Roles use `spatie/laravel-permission` (`UserRoleEnum`).
- Two-layer validation: client-side validation in jQuery + authoritative server-side validation in Laravel FormRequests.

## Not built yet
Don't assume these exist:
- Payment and coupons. `price` is stored but never charged.
- Courses in the database. They live in `resources/data/courses.php` and `course-details*.php`.
- Saved perceptual results. The answers travel in the URL.
- Admin pages for nominations and quote requests.
- Different permissions per admin role.
- Coordinator dashboard pages for `الدورات التدريبية` and `تقارير جهتي` (only Home, Employees list, Employee details, and Certificate preview exist so far).
