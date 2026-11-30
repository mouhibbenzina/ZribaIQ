FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    git curl libxml2-dev libonig-dev zip unzip \
    && docker-php-ext-install mbstring xml ctype iconv \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

ENV APP_ENV=prod
# Build-time placeholder only — override at runtime, e.g. `fly secrets set APP_SECRET=...`
ARG APP_SECRET=build-time-placeholder-override-me
ENV APP_SECRET=$APP_SECRET

RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

RUN mkdir -p var/cache var/log && chmod -R 777 var/

RUN php bin/console cache:clear --env=prod --no-warmup
RUN php bin/console cache:warmup --env=prod

EXPOSE 8080

CMD ["php", "-S", "0.0.0.0:8080", "-t", "public/"]
