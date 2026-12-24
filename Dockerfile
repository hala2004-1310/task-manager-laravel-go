# Base image for Laravel application
FROM php:8.3-apache

WORKDIR /var/www/html

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    unzip \
    libzip-dev \
    && docker-php-ext-install zip \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache rewrite module
RUN a2enmod rewrite

# Configure Apache document root for Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf

# Copy Composer from the official image
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy Composer dependency files
COPY composer.json composer.lock ./

# Install production dependencies
RUN composer install --no-dev --no-interaction \
    --prefer-dist --no-scripts --no-autoloader

# Copy Laravel application files
COPY . .

# Generate optimized autoload files
RUN composer dump-autoload --optimize --no-dev

# Set Laravel directory permissions
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Expose Apache HTTP port
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]