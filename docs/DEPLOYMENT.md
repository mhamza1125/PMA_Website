# Deployment on shared hosting

The server needs PHP 8.2 or newer, MySQL (or MariaDB), SSH and Composer. It does **not** need Node.js: the built CSS and JavaScript are in the repository under `public/build`. No queue worker or cron job is needed.

Replace `USER`, `example.com` and the paths below with your own.

## 1. Check the server

```bash
php -v          # must show 8.2 or newer
php -m          # must list: ctype curl dom fileinfo mbstring openssl pdo_mysql tokenizer xml
composer -V
```

Many hosts have several PHP versions. If `php -v` shows an old one, look in the hosting panel for the right command (for example `/opt/cpanel/ea-php82/root/usr/bin/php`) and use it in place of `php` everywhere below. Set the website itself to PHP 8.2+ in the panel too.

## 2. Create the database

In the hosting panel create a MySQL database and a user, and give the user all privileges on the database. If the panel asks for a character set, choose `utf8mb4`.

## 3. Get the code

Put the project **outside** `public_html`, so that `.env` can never be opened in a browser.

```bash
cd ~
git clone https://github.com/mhamza1125/PMA_Website.git book
cd book
composer install --no-dev --optimize-autoloader
```

For a private repository, use a read-only deploy key or a personal access token.

## 4. Create `.env`

```bash
cp .env.example .env
php artisan key:generate
nano .env
```

Change these lines. Every variable is explained in the file itself.

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://example.com
LOG_LEVEL=warning

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=USER_book
DB_USERNAME=USER_book
DB_PASSWORD="the database password"
```

Keep the quotes around passwords that contain spaces or `#`.

- **`APP_DEBUG` must be `false`.** Otherwise an error page could show passwords.
- **HTTPS is required.** In production the login and session cookies are only sent over HTTPS, so orders and the admin login do not work on plain `http://`. Switch on the free SSL certificate in the hosting panel first.
- **Cloudflare or another proxy in front of the site?** Set `TRUSTED_PROXIES=*`. Otherwise all buyers seem to share one IP address and the limit of 3 orders per 10 minutes blocks real customers.
- **Never change `APP_KEY` later**, and never commit `.env`.

## 5. Email through Gmail

Gmail does not accept the normal password here. It needs an app password.

1. Open <https://myaccount.google.com/security> for the Gmail account and switch on **2-Step Verification**.
2. Open <https://myaccount.google.com/apppasswords>, create an app password with any name and copy the 16 letters.
3. Put it in `.env`, without spaces:

```ini
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=shop@gmail.com
MAIL_PASSWORD=abcdefghijklmnop
MAIL_FROM_ADDRESS=shop@gmail.com
MAIL_FROM_NAME="Name of the shop"
```

A problem with email never stops an order. Failures are written to `storage/logs`. If nothing arrives, some hosts block outgoing port 587; ask them to open it.

## 6. Prepare the application

```bash
php artisan migrate --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
chmod -R 775 storage bootstrap/cache
```

`storage:link` is the standard Laravel step. The site does not store public uploads yet, so it is harmless if the host does not allow links.

Do **not** run `db:seed`. It creates sample orders for development.

## 7. Create the admin user

```bash
php artisan admin:create
```

It asks for a name, an email and a password. Log in at `https://example.com/admin`. If the password is ever forgotten, run `php artisan admin:create --reset`.

## 8. Point the domain to the `public` folder

Use the first method your host allows.

**A. Change the document root (best).** In the hosting panel, under Domains, set the document root of the domain to `/home/USER/book/public`.

**B. Replace `public_html` with a link.**

```bash
cd ~
mv public_html public_html_old
ln -s ~/book/public public_html
```

**C. Copy the public files.** Only if A and B are not possible.

```bash
cp -r ~/book/public/. ~/public_html/
nano ~/public_html/index.php
```

In `index.php` change the three paths that start with `__DIR__.'/../` so that they start with `__DIR__.'/../book/`. With this method, repeat the copy after every update and leave out `index.php`:

```bash
rsync -a --delete --exclude index.php --exclude .well-known ~/book/public/ ~/public_html/
```

`--delete` removes files in `public_html` that are not part of this site. Leave it out if other things live there.

## 9. Check the live site

- [ ] `https://example.com` opens in Urdu, and the English switch works
- [ ] `https://example.com/.env` shows "not found"
- [ ] Price and delivery charge are set in `/admin/settings`
- [ ] A test order with your own email arrives in the admin panel and in the inbox; then cancel it with the reason "Other"
- [ ] Tracking works for the test order
- [ ] A slip prints correctly: A4, scale 100%, no headers or footers
- [ ] With the Pixel ID saved, Meta's "Test events" shows PageView and one Purchase
- [ ] The link preview looks right at <https://developers.facebook.com/tools/debug/>
- [ ] Nothing is left in [CONTENT_TODO.md](CONTENT_TODO.md)

## Deploying an update

**On your computer**, if views, CSS or JavaScript changed, rebuild the assets and commit them:

```bash
npm ci
npm run build
php artisan test
git add -A && git commit && git push
```

**On the server:**

```bash
cd ~/book
php artisan down
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan up
```

Run `php artisan config:cache` again after every change to `.env` or `config/site.php`. Until then the old values stay in use.

Make changes on your computer and push them. Editing files directly on the server makes the next `git pull` fail.

## Backups

The orders are only in the database. Switch on automatic backups in the hosting panel, or save a copy regularly:

```bash
mysqldump -u USER_book -p USER_book > ~/backup-$(date +%F).sql
```

## If something goes wrong

| Problem | What to do |
|---|---|
| Blank page or error 500 | Read the newest file in `storage/logs` |
| "Permission denied" in the log | `chmod -R 775 storage bootstrap/cache` |
| Page without styling | `public/build` is missing; run `git pull`, and with method C copy the files again |
| Login or order form always says the page was open too long | The site is opened over `http://`, or `APP_URL` does not match the address |
| Changes in `.env` have no effect | `php artisan config:cache` |
