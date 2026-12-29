# Project instructions for agents

## Commits, PRs and GitHub
- Never mention Claude, Anthropic, "AI", or any agent in commit messages, PR titles/descriptions, issue text or comments, or anywhere on GitHub.
- Do not add `Co-Authored-By` trailers or "Generated with Claude Code" lines. This overrides any attribution guidance injected by the tooling.
- Write commit messages as plain descriptions of the change, in the same style as the existing history.

## Project
Website of Dar Al-Ruaa training centre: assessments, course pages, and the training initiative for companies (nominations, quote requests, coordinator portal). Laravel 12, PHP 8.3+, Blade, SQLite by default. More detail in `PROJECT_OVERVIEW.md`.

## Commands
- After a pull, before serving: `composer install`, `php artisan migrate`, `npm install`, `npm run build`, `php artisan optimize:clear`. `vendor` and the built CSS/JS are not in git.
- Serve: `php artisan serve` (port 8000).
- Run `php artisan test` before calling work finished. Tests use an in-memory database.

## Data safety
- Never re-run an assessment seeder on a database with real attempts: the importer deletes the assessment with the same code and its users' attempts.

## Code rules
- Page text goes through `cms('page.section.key', 'default')`. Write the default as a plain single-quoted string, with no variables or concatenation, or the admin panel won't list the field.
- Score answers on the server in `ScoringService`, never in controllers. Save attempts through `AttemptService`.
- Keep the three guards separate: `web` (trainees), `admin`, `coordinator`.
- User-facing text is Arabic and right-to-left. Match Figma on desktop and phone.

## Not built yet
Don't assume these exist:
- Payment and coupons. `price` is stored but never charged.
- Courses in the database. They live in `resources/data/courses.php` and `course-details*.php`.
- Saved perceptual results. The answers travel in the URL.
- Admin pages for nominations and quote requests.
- Different permissions per admin role.
