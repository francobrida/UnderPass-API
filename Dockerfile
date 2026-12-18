FROM php:8.4.27-fpm

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libicu-dev libpq-dev nginx \
    && docker-php-ext-install pdo_mysql pdo_pgsql zip gd intl bcmath pcntl

COPY --from=composer:2.10.3 /usr/bin/composer /usr/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1

ENV APP_ENV=production

WORKDIR /app
COPY . .

COPY docker/nginx.conf /etc/nginx/sites-available/default

RUN composer install --no-dev --optimize-autoloader
RUN chown -R www-data:www-data /app && chmod -R 775 /app/storage bootstrap/cache


CMD sh -c "sed -i 's/\${PORT}/'$PORT'/g' /etc/nginx/sites-available/default; \
    php artisan optimize:clear; \
    php artisan migrate --force; \
    [ -n \"\$PASSPORT_PRIVATE_KEY\" ] || php artisan passport:keys --force; \
    chown -R www-data:www-data /app/storage; \
    chmod 600 /app/storage/*.key 2>/dev/null; \
    php-fpm -D; \
    (while true; do php artisan schedule:run --no-interaction > /dev/null 2>&1; sleep 60; done) & \
    nginx -g 'daemon off;'"