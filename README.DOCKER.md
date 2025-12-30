# Blesta Docker stack (PHP 8.2 + MariaDB 10.5.27) — Root docker setup 🔧

This repository now contains the Docker stack in the repository root. The stack mounts the `./blesta` folder into the PHP webroot (`/var/www/blesta`).

Quick start ✅
1. Make sure the `./blesta` folder contains the Blesta files.
2. Copy `.env.example` to `.env` and edit credentials if desired.
3. Build and start the stack from the **repository root**:

   docker compose up -d --build

4. Visit http://localhost:${WEB_PORT:-8080} to run the Blesta web installer.
   PHP-FPM is available as the `php` service, and phpMyAdmin on http://localhost:${PHPMYADMIN_PORT:-8081}.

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

Note about old docker files
If you previously had the Docker stack inside `./blesta/` (e.g., `./blesta/docker-compose.yml`), you can remove or archive them now if you don't need duplicates.

Notes & tips 💡
- IonCube loaders are downloaded at build-time for PHP 8.2. If you need a different version, update the Dockerfile.
- Adjust PHP configuration (`docker/php/php.ini`) for your needs (timezone, memory, upload limits).
- For production use, secure credentials, enable TLS and tune the images further.

If you'd like, I can add a healthcheck, a startup SQL seed, or a `Makefile` with convenience targets. ✅
