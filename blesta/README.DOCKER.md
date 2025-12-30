# Blesta Docker stack (PHP 8.2 + MariaDB 10.5.27) 🔧

This project provides a simple Docker setup for running Blesta locally with PHP 8.2 (required extensions + ionCube) and MariaDB 10.5.27.

Quick start ✅
1. Copy `.env.example` to `.env` and edit credentials if desired.
2. Build and start the stack:

   docker compose up -d --build

3. Visit http://localhost:8080 to run the Blesta web installer.
   PHP-FPM is available as the `php` service, and phpMyAdmin on http://localhost:8081.

What was added:
- `docker/php/Dockerfile` — PHP 8.2 FPM image with required extensions + ionCube loader
- `docker/php/php.ini` — small custom PHP configuration
- `docker/nginx/default.conf` — nginx config to serve Blesta
- `docker-compose.yml` — defines `php`, `web` (nginx), `db` (mariadb:10.5.27), and `phpmyadmin`
- `.env.example` — example environment variables

Permissions & file ownership ⚠️
Blesta needs writable directories (cache, tmp, logs, uploads). On macOS you may need to make them writable using the php container:

  docker compose run --rm php bash -lc "chown -R www-data:www-data /var/www/blesta && find /var/www/blesta -type d -exec chmod 775 {} +"

Or from host (if you prefer):

  sudo chown -R 1000:1000 blesta
  chmod -R 775 blesta

Verify ionCube and extensions 🔍
- After starting: docker compose exec php php -v
  You should see ionCube reported in the output.
- Check installed extensions: docker compose exec php php -m

Notes / tips 💡
- Ioncube loaders are downloaded at build-time for PHP 8.2. If you need a different version, update the Dockerfile.
- Adjust PHP configuration (`docker/php/php.ini`) for your needs (timezone, memory, upload limits).
- For production use, secure credentials, enable TLS and tune the images further.

If you'd like, I can add a healthcheck, supervisor for async tasks, or an automated init SQL script for a sample DB user. ✅
