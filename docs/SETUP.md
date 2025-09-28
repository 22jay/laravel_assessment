# Setup Instructions (summary)

1. Ensure PHP 8.1+, Composer installed.
2. From repository root:
   - `composer install`
   - Copy `.env.example` to `.env` and set DB configuration.
   - `php artisan key:generate`
   - `php artisan migrate`
   - `php artisan storage:link`
3. Prepare large CSV and images:
   - Put CSV(s) in storage/imports/
   - Put images in storage/imports/images/
4. Use routes:
   - `/import/csv` (POST) for CSV import (multipart/form-data file field `csv`)
   - `/upload/chunk` (POST) for chunked image upload (see controller comments)
5. Run tests:
   - `php artisan test`

Notes:
- This is scaffold code; run composer to fetch dependencies like intervention/image if you add them.
