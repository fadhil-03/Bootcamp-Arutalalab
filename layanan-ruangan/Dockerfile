# Stage 1: Builder - Install dependencies
FROM composer:2.6 AS builder

# Set working directory
WORKDIR /app

# Copy composer files first for better layer caching
COPY composer.json composer.lock ./

# Install production dependencies only (--no-dev)
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader --no-scripts

# Copy application code
COPY . .

# Generate optimized autoload files
RUN composer dump-autoload --optimize

# Stage 2: Final image - Runtime
FROM php:8.2-fpm-alpine

# Set working directory
WORKDIR /var/www

# Install dependensi sistem dan ekstensi PHP
RUN apk add --no-cache \
    git \
    curl \
    zip \
    unzip \
    libzip-dev \
    oniguruma-dev \
    autoconf \
    build-base \
    bash \
    mysql-client \
    mysql-dev \
    && docker-php-ext-install pdo pdo_mysql zip mbstring exif ctype

# Copy application code and vendor from builder stage
COPY --from=builder /app /var/www

# Pastikan folder storage dan bootstrap/cache dapat ditulis
RUN chmod -R 775 storage bootstrap/cache

# Ubah pengaturan PHP
RUN { \
        echo 'max_execution_time = 60'; \
        } > /usr/local/etc/php/conf.d/zz-custom.ini

EXPOSE 9000

# Jalankan PHP-FPM sebagai proses utama
CMD ["php-fpm"]