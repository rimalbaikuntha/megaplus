# ---------------------------------------------------------------------------
# Mega Plus Tours and Travels — container image
#
# Built for Vercel's container runtime, and equally usable on any host that
# runs a Docker image (Railway, Render, Fly.io, a VPS). FrankenPHP bundles PHP
# with the Caddy web server, so one process serves both the PHP and the static
# files — no nginx, no php-fpm pool to tune.
#
# Local check (needs Docker):
#   docker build -t megaplus .
#   docker run --rm -p 8080:80 --env-file .env megaplus
# ---------------------------------------------------------------------------
# PHP 8.4 is the version in Vercel's own PHP-on-Docker guide. The code is
# written for 8.1+, so dropping to 1-php8.3-alpine also works if you prefer.
FROM dunglas/frankenphp:1-php8.4-alpine

WORKDIR /app

# Production php.ini, plus the two extensions this app needs beyond the
# defaults. pdo_sqlite stays so the same image can run a local SQLite copy.
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions pdo_mysql opcache

# Upload limits have to agree with config('uploads.max_bytes').
RUN { \
      echo 'upload_max_filesize = 8M'; \
      echo 'post_max_size = 10M'; \
      echo 'memory_limit = 256M'; \
      echo 'expose_php = Off'; \
      echo 'opcache.enable = 1'; \
      echo 'opcache.validate_timestamps = 0'; \
    } > "$PHP_INI_DIR/conf.d/zz-megaplus.ini"

COPY Caddyfile /etc/caddy/Caddyfile
COPY app       /app/app
COPY database  /app/database
COPY public    /app/public

# The app writes nothing to disk in this configuration — sessions and uploads
# live in the database — but the directory is referenced, so create it empty.
RUN mkdir -p /app/storage/logs /app/storage/cache \
    && chown -R www-data:www-data /app/storage

# Vercel routes to port 80 unless PORT says otherwise.
ENV PORT=80
ENV LOG_DRIVER=stderr

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
