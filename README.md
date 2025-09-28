# Laravel Assessment — Project Scaffold

This repository contains a **scaffolded Laravel 11** project implementing:

- **Task A:** Bulk CSV import (Users by email) + chunked/resumable image upload with variants.
- **Task B:** A reusable Laravel package `packages/user-discounts` implementing user-level discounts.

**Important:** This scaffold contains code files only. To run the project you must run these commands locally:

1. Install PHP (>=8.1), Composer, and required PHP extensions (gd or imagick).
2. In project root:
   - `composer install`
   - Copy `.env.example` to `.env` and set DB credentials.
   - `php artisan key:generate`
   - `php artisan migrate`
   - `php artisan storage:link`
   - `php artisan serve` (or use your server)

The package `packages/user-discounts` is already PSR-4 ready — add to composer `repositories` or include via path repository in composer.json.

See `/docs/SETUP.md` for full instructions.

