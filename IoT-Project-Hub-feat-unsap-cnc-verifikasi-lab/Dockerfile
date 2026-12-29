FROM dunglas/frankenphp:1-php8.4-bookworm
WORKDIR /app
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
RUN install-php-extensions pdo_pgsql mbstring dom curl zip intl
ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr CACHE_STORE=file SESSION_DRIVER=file SESSION_SECURE_COOKIE=true QUEUE_CONNECTION=sync COMPOSER_ALLOW_SUPERUSER=1
COPY . .
RUN mkdir -p bootstrap/cache storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    && composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader \
    && if [ -d public/storage ] && [ ! -L public/storage ]; then cp -a public/storage/. storage/app/public/ && rm -r public/storage; fi \
    && php artisan storage:link
# Render listens on a high port, so the binary needs no file capabilities.
RUN setcap -r /usr/local/bin/frankenphp \
    && frankenphp validate --config /app/Caddyfile --adapter caddyfile
EXPOSE 10000
CMD ["sh", "-c", "php artisan schedule:work & exec frankenphp run --config /app/Caddyfile --adapter caddyfile"]
