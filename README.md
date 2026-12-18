# BlogCraft — Final Project (Modules 01–06)
Cumulative Laravel 12 project: responsive UI, REST APIs, MySQL, web CRUD, authentication and final testing/deployment configuration.

## Android / GitHub Codespaces
Upload extracted project files to a GitHub repository, open Codespaces in Chrome desktop mode, then open Terminal. PHP 8.2+, Composer and MySQL 8 are required. If Docker is available, start a development database:
```bash
docker run --name blogcraft-db -e MYSQL_ROOT_PASSWORD=local-root-change -e MYSQL_DATABASE=blogcraft -e MYSQL_USER=blogcraft -e MYSQL_PASSWORD=local-app-change -p 127.0.0.1:3306:3306 -d mysql:8.4
```
Wait until `docker logs blogcraft-db` reports ready for connections. If Docker is unavailable, use an existing MySQL server and its credentials. Verify `php -m | grep pdo_mysql`; install the matching PHP MySQL extension if missing.
```bash
composer install
cp .env.example .env
php artisan key:generate
```
Edit `.env`: DB_HOST=127.0.0.1, DB_PORT=3306, DB_DATABASE=blogcraft, DB_USERNAME=blogcraft, DB_PASSWORD=local-app-change (for the example container only). Never commit .env. For an existing Module 02 installation keep your existing .env and data.
```bash
php artisan config:clear
php artisan migrate
php artisan db:seed
php artisan migrate:status
php artisan serve --host=0.0.0.0 --port=8000
```
Open forwarded port 8000 privately. Seed data is local only; demo author has a random password. Register your own account for write tests. Existing Module 02 tables are preserved by the new migration. Do not import schema.sql alongside migrations; it is a reference only.

## API smoke test (second terminal)
```bash
curl -i http://127.0.0.1:8000/api/posts
curl -i -X POST http://127.0.0.1:8000/api/register -H 'Accept: application/json' -H 'Content-Type: application/json' -d '{"name":"Test User","email":"test@example.test","password":"TestPassword123!","password_confirmation":"TestPassword123!"}'
```
Copy the returned token privately into TOKEN in your terminal, then:
```bash
curl -i -X POST http://127.0.0.1:8000/api/posts -H "Authorization: Bearer $TOKEN" -H 'Accept: application/json' -H 'Content-Type: application/json' -d '{"title":"My first post","category":"Laravel","content":"Database integration test"}'
```
Expect 200 for list and 201 for registration and creation. Verify records with `php artisan tinker` only if Tinker is installed, or use MySQL client. API ownership checks are retained. PHP lint is not a substitute for live MySQL testing.

## Module 04 — Web CRUD
The existing API and database schema remain unchanged. Register a new account in the browser, then create, read, edit and delete your own posts. Public search and category filters query the database. Session authentication and CSRF protection are now used by web forms. Image uploads are not implemented; posts contain title, category and text. Bootstrap assets require internet access.

For an existing Module 03 database, retain your .env and run `php artisan migrate` (do not use migrate:fresh). For a new setup follow the MySQL instructions above. In Codespaces use `php artisan serve --host=0.0.0.0 --port=8000` and open the private forwarded port.

Manual acceptance checks: register two accounts; create a post as account A; verify public reading and search; edit it; verify account B receives 403 on edit/update/delete; return to A and delete; verify the post returns 404. Verify empty fields and duplicate emails produce validation errors. API endpoints remain available independently. Runtime tests require Composer dependencies and a running database.

## Module 05 upgrade
Keep the existing .env and APP_KEY when upgrading Module 04. Back up MySQL first. Replace source files, run composer install, php artisan migrate and php artisan optimize:clear. No new database columns are required. Account settings are at /account. Profile changes require the current password; password changes revoke the existing API token. Existing browser sessions on other devices are not explicitly revoked. Email verification and email-based password recovery are not implemented.

Manual acceptance checks: register two users; create posts under each; verify dashboard counts and search are scoped to the signed-in user; verify cross-user edit/delete returns 403; verify guest account access redirects to login; verify duplicate email and incorrect current password are rejected; change password and confirm old password fails on a fresh login; verify old API token returns 401; check mobile layout. These checks require a running Laravel/MySQL environment.

## Module 06 — Final testing and deployment
This cumulative project retains Modules 01–05. See docs/TESTING.md and docs/DEPLOYMENT.md. Automated feature tests and GitHub Actions MySQL CI are included. Run `vendor/bin/phpunit` only with a dedicated test database and credentials as documented. Production hosting is not performed by this package. Email verification, password reset and image upload remain outside the implemented scope. API tokens are single-token-per-user without expiry; use HTTPS and revoke via logout/password change.
