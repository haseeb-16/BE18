# BE18 - Query Builder, Scopes, Filtering, and Pagination

Advanced employee listing with name/email/code search; multi-select department, designation and status filters; joining date range; sorting by name, hire date or department; local scopes; `when()`; eager loading; validated parameters; pagination preserving query filters; and Query Builder join/aggregate examples.

## Setup
1. Extract to `C:\xampp\htdocs\BE18`.
2. Create database `be18_employee_management` in phpMyAdmin.
3. Copy `.env.example` to `.env`; set DB_DATABASE to `be18_employee_management`, DB_USERNAME to `root`, DB_PASSWORD blank (default XAMPP).
4. Run:

```powershell
composer install
New-Item -ItemType Directory -Force bootstrap\cache
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
5. Visit http://127.0.0.1:8000.

If APP_KEY is not found, save `.env`, ensure it contains `APP_KEY=`, run `php artisan config:clear`, and retry.

Pages: `/employees` and `/query-builder-demo`.

Multiple values within one filter use OR (`whereIn`); different filter groups combine using AND.
