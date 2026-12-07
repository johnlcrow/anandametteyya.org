# AnandaMetteyya.org

Source for the AnandaMetteyya.org website. The site is a plain PHP 8 + MySQL app with no framework.

## Requirements

- PHP 8.1 or newer, with the `pdo_mysql` extension
- MySQL 8 (or MariaDB 10.6+)
- Apache with `mod_rewrite`, or any web server that can send all requests to `public/index.php`
- Composer (optional, but recommended for autoloading and future packages)

## Layout

```
public/            Web root: point the server's document root here
  index.php        Front controller: every request comes through this file
  .htaccess        Apache rewrite rules
  assets/          CSS, JavaScript, images
src/               Application code (namespace App\)
  bootstrap.php    Loads config, autoloader, error handling
  Database.php     PDO connection (lazy, one per request)
  Router.php       Small path-based router
  View.php         Renders templates inside the layout
  Controllers/     One class per area of the site
config/            Settings, read from .env
templates/         HTML templates (layout, pages, partials)
sql/               Database schema and seed data
storage/logs/      Error log (not committed)
```

Only `public/` should be reachable from the web. Everything else sits above the document root.

## Local setup

1. Copy the environment file and fill in your database details:
   ```
   cp .env.example .env
   ```
2. Create the database and load the schema:
   ```
   mysql -u root -p -e "CREATE DATABASE anandametteyya CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   mysql -u root -p anandametteyya < sql/schema.sql
   mysql -u root -p anandametteyya < sql/seed.sql
   ```
3. (Optional) Install the Composer autoloader:
   ```
   composer install
   ```
   Without it, `src/bootstrap.php` falls back to a built-in autoloader.
4. Start PHP's built-in server:
   ```
   php -S localhost:8000 -t public public/index.php
   ```
5. Open http://localhost:8000

The home page loads even without a database. Pages stored in the `pages` table show up at `/page-slug`.

## Adding a page or route

- **Static page:** add a template in `templates/pages/` and a route in `public/index.php`.
- **Database page:** insert a row into `pages`. The catch-all route serves it at `/{slug}`.

## Conventions

- Escape all output with `e()` (defined in `src/bootstrap.php`).
- Send all SQL through prepared statements (`Database::query()`), never string concatenation.
- Templates use semantic HTML and meet WCAG 2.2 AA: headings in order, alt text on images, visible focus states, and a skip link.
- Never commit `.env`; its credentials stay out of git.
