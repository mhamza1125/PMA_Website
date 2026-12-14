# Book website

A bilingual (Urdu and English) single-page website that sells one book with cash on delivery, with a private admin panel for handling the orders.

Laravel 12, Blade, Tailwind CSS, Alpine.js and Vite. MySQL in production, SQLite for development.

## Run it locally

You need PHP 8.2+, Composer and Node.js 20+.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate          # answer "yes" to create the SQLite file
npm install
npm run build                # or: npm run dev
php artisan admin:create     # asks for an email and password
php artisan serve
```

Open <http://localhost:8000> for the site and <http://localhost:8000/admin> for the admin panel.

`php artisan db:seed` adds sample orders. Emails are written to `storage/logs` until SMTP is set up in `.env`.

## Check your changes

```bash
php artisan test
vendor/bin/pint
npm run build
```

Commit `public/build` together with any change to views, CSS or JavaScript. The server has no Node.js and Tailwind only includes the classes it finds during the build.

## Where things are

| What | Where |
|---|---|
| Text in both languages | `lang/en`, `lang/ur` |
| Book title, author, delivery time and other facts | `lang/*/book.php` |
| Videos, gallery, phone, WhatsApp, order limits | `config/site.php` |
| Price, delivery charge, Meta Pixel ID | `/admin/settings` |
| Page sections | `resources/views/home` |
| Placing an order: limits, one-time token, duplicates | `app/Http/Controllers/OrderController.php`, `app/Services` |

## Documents

- [docs/CONTENT_TODO.md](docs/CONTENT_TODO.md): what the client must fill in before launch
- [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md): putting the site on shared hosting, and updating it
- [docs/PLAN.md](docs/PLAN.md): tables, routes, milestones and the decisions taken
