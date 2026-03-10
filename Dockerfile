# ── Symfony Quiz — Dockerfile ──────────────────────────────
# Structure: .env, bin/, config/, public/, src/, templates/, var/, vendor/
# No Node.js / Webpack Encore needed

FROM php:8.3-fpm-alpine

# ── System dependencies ─────────────────────────────────────
RUN apk add --no-cache \
    nginx \
    supervisor \
    curl \
    bash \
    icu-dev \
    oniguruma-dev \
    libzip-dev \
    unzip

# ── PHP extensions ──────────────────────────────────────────
RUN docker-php-ext-install \
    intl \
    mbstring \
    zip \
    opcache

# ── PHP config ──────────────────────────────────────────────
COPY docker/php.ini      /usr/local/etc/php/conf.d/app.ini
COPY docker/opcache.ini  /usr/local/etc/php/conf.d/opcache.ini

# ── Nginx config ────────────────────────────────────────────
COPY docker/nginx.conf   /etc/nginx/http.d/default.conf

# ── Supervisor config ───────────────────────────────────────
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# ── Install Composer ────────────────────────────────────────
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# ── App files ───────────────────────────────────────────────
WORKDIR /var/www/html

COPY . .

# ── Install PHP dependencies ────────────────────────────────
RUN composer install \
    --no-dev \
    --optimize-autoloader \
    --no-interaction \
    --prefer-dist

# ── Symfony production setup ────────────────────────────────
RUN mkdir -p var/cache var/log \
    && chown -R www-data:www-data var public \
    && APP_ENV=prod APP_DEBUG=0 php bin/console cache:warmup --no-debug || true

EXPOSE 8080

CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
