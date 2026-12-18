# Production deployment (Hostinger or equivalent PHP hosting)
Requires PHP 8.2+, Composer, PDO MySQL, mbstring, XML, HTTPS and ability to set document root to the Laravel public directory. Verify plan support first. Never expose the project root.
1. Back up the existing database and .env. Upload source outside the public web root; point the domain document root at project/public. On shared hosting without this option ask support before deploying.
2. Create a MySQL database and least-privilege database user using the hosting panel. Set actual credentials in .env; APP_ENV=production, APP_DEBUG=false, APP_URL=https://your-domain, SESSION_SECURE_COOKIE=true. Keep existing APP_KEY on upgrades; generate one only for new installations.
3. Run composer install --no-dev --optimize-autoloader, then php artisan migrate --force, php artisan optimize. Ensure storage and bootstrap/cache are writable by PHP, not world-writable. Never seed demo data in production.
4. Enable HTTPS, verify /up, registration, login, CRUD, ownership, API and mobile layout. Configure backups and review logs. Do not use artisan serve in production.
5. If deployment fails, restore previous code and database backup as appropriate; do not blindly roll back migrations. Never publish .env, credentials or tokens.
