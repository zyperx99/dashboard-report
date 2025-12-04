# Dashboard Report (Laravel)

Small Laravel 8 app that produces a Product Order Report with:
- Date filter
- Summary cards (total orders, revenue, avg order)
- Top products list
- Paginated / searchable table of order items
- Excel export

---

## Quick installation (Windows + Laragon)

Requirements:
- PHP 7.4.x
- Composer
- Node 14.x (npm 6.x)
- MySQL (or MariaDB)
- Laragon (optional but recommended on Windows)

1. Clone or unzip the project into your Laragon `www` folder, e.g.:

2. Copy `.env.example` to `.env` and edit database credentials:
```bash
copy .env.example .env
# open .env and set DB_DATABASE, DB_USERNAME, DB_PASSWORD
3. composer install

The project includes factories and a seeder which will create:

6 categories, ~50 products per category

~50 customers

~400 orders with order items

You can adjust factory counts in database/seeders/DatabaseSeeder.php.

To reseed:
php artisan migrate:fresh --seed"# dashboard-report" 
