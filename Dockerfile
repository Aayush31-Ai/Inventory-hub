# ---- Base PHP image with required extensions ----
FROM php:8.2-cli-alpine AS php_base

# Install system dependencies and PHP extensions needed by Laravel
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

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy application source (excluding files via .dockerignore)
COPY . .

# Install PHP dependencies
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress \
 && php artisan config:cache \
 && php artisan route:cache \
 && php artisan view:cache || true

# Make sure storage and bootstrap/cache are writable
RUN chmod -R 775 storage bootstrap/cache || true

# Expose the default Laravel dev port
EXPOSE 8000


# Run Laravel's built-in server (good for dev and simple demos)
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
