# Stage 1: Builder (Composer dependencies + autoload optimization)
FROM php:8.4.8-cli-alpine AS builder

RUN apk add --no-cache git unzip

COPY --from=composer:2.8.9 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --no-autoloader --prefer-dist

COPY . .
RUN composer dump-autoload --optimize --no-dev

# Stage 2: Minimal Runtime (Alpine, Non-Root USER, HEALTHCHECK)
FROM php:8.4.8-cli-alpine

WORKDIR /var/www/html

RUN adduser -D -u 1000 appuser

COPY --from=builder --chown=appuser:appuser /app /var/www/html

RUN cp .env.example .env \
    && php artisan key:generate \
    && touch database/database.sqlite \
    && php artisan migrate --seed --force \
    && chown -R appuser:appuser /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/database

USER appuser

EXPOSE 8000

HEALTHCHECK --interval=10s --timeout=3s --start-period=5s --retries=3 \
    CMD wget --spider -q http://127.0.0.1:8000/api/peralatan || exit 1

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
