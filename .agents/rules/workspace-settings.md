---
trigger: always_on
description: Workspace attribution settings, Bootstrap 5 + jQuery stack requirement, and local dev server launch configurations
---

# Workspace Settings & Launch Configurations

## Frontend Stack for New Work
- Use **Bootstrap 5 (RTL)** (`resources/landing/bootstrap/app.js`) and **jQuery** (`import $ from 'jquery'`) for all new pages and features, bundled through `vite.landing.config.js`.
- Leave existing legacy Tailwind pages untouched unless explicitly asked to modify them.

## Git & PR Attribution Policy
- Commit attribution: disabled (`""`)
- PR attribution: disabled (`""`)
- `Co-Authored-By` trailer: disabled (`false`)
- Never include AI/agent attribution or co-author lines in git commits, PRs, or issues.

## Local Dev Server Launch Configurations
- **laravel**: `php artisan serve --port=8000` (port `8000`, public site `http://localhost:8000`, admin panel `http://localhost:8000/admin`, coordinator portal `http://localhost:8000/coordinator/login`)
- **vite**: `npm run dev` (runs `vite --config vite.landing.config.js`, port `5174` / `5173`)
- **both**: `npm run dev:all` (runs Laravel and Vite concurrently)
