# ==============================================================================
# Stage 1: Build Frontend Assets (Tailwind CSS + Alpine.js + Vite)
# ==============================================================================
FROM node:20-alpine AS frontend

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY resources/ resources/
COPY public/ public/
COPY tailwind.config.js postcss.config.js vite.config.js ./

RUN npm run build

# ==============================================================================
# Stage 2: PHP 8.2 + Apache Production Runtime for Laravel 12
# ==============================================================================
FROM php:8.2-apache

# Install system dependencies and PHP extensions (SQLite, PostgreSQL, Zip)
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    libsqlite3-dev \
    libzip-dev \
    && docker-php-ext-install pdo pdo_sqlite pdo_pgsql zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Point Apache DocumentRoot to Laravel's /public directory & allow .htaccess overrides
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
ENV APP_ENV=production
ENV LOG_CHANNEL=stderr
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy application source and compiled Vite assets
COPY . .
COPY --from=frontend /app/public/build ./public/build

# Install PHP production dependencies
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Prepare writable Laravel directories & SQLite database file
RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache bootstrap/cache database \
    && touch database/database.sqlite \
    && chown -R www-data:www-data storage bootstrap/cache database public \
    && chmod -R 775 storage bootstrap/cache database \
    && chmod -R 755 public

# Render sets $PORT dynamically (default 10000); bind Apache to $PORT on boot
EXPOSE 10000

CMD ["sh", "-c", "sed -ri \"s/Listen 80/Listen ${PORT:-10000}/g\" /etc/apache2/ports.conf && sed -ri \"s/:80>/:${PORT:-10000}>/g\" /etc/apache2/sites-available/000-default.conf && php artisan config:clear && php artisan migrate --force && php artisan db:seed --force && apache2-foreground"]
