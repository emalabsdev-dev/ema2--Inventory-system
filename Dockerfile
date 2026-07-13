FROM php:8.3-fpm-alpine AS base

RUN apk add --no-cache \
    postgresql-dev \
    postgresql-client \
    libzip-dev \
    unzip \
    curl \
    git \
    oniguruma-dev \
    && docker-php-ext-install \
    pdo_pgsql \
    zip \
    mbstring \
    pcntl \
    bcmath

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /var/www

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --optimize-autoloader --no-scripts

COPY . .

RUN composer install --no-dev --no-interaction --no-progress --optimize-autoloader

RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

FROM base AS dev

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN composer install --no-interaction --no-progress --optimize-autoloader

FROM node:26-alpine AS frontend

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund

COPY resources/ ./resources/
COPY vite.config.js tsconfig.json eslint.config.js ./
COPY public/ ./public/

RUN npm run build

FROM base AS production

COPY --from=frontend /app/public/build /var/www/public/build

USER www-data

HEALTHCHECK --interval=30s --timeout=3s --start-period=5s --retries=3 \
    CMD php artisan app:health-check --no-ansi || exit 1
