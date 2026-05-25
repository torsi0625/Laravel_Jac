FROM php:8.4-fpm

# Install dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy PHP configuration
COPY docker/php.ini /usr/local/etc/php/php.ini

# Set temp directory
ENV TMPDIR /tmp

# Set working directory
WORKDIR /var/www

# Change ownership to www-data
RUN chown -R www-data:www-data /var/www

# Switch to www-data user
USER www-data
