# ---- Base PHP image with required extensions ----
FROM php:8.2-cli-alpine AS php_base

RUN apk add --no-cache \
    git \
    bash \
    libzip-dev \
    oniguruma-dev \
    icu-dev \
    autoconf \
    build-base \
 && docker-php-ext-configure intl \
 && docker-php-ext-install \
    pdo_mysql \
    mbstring \
    zip \
    intl

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --prefer-dist --no-interaction --no-progress \
 && php artisan config:cache \
 && php artisan route:cache \
 && php artisan view:cache || true

RUN chmod -R 775 storage bootstrap/cache || true

EXPOSE 8000

# Add entrypoint script and convert Windows line endings to Unix
COPY entrypoint.sh /entrypoint.sh
RUN dos2unix /entrypoint.sh 2>/dev/null || sed -i 's/\r$//' /entrypoint.sh \
 && chmod +x /entrypoint.sh

ENTRYPOINT ["/entrypoint.sh"]
