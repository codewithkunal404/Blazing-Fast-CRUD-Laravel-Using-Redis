# Use official PHP FPM image with composer
FROM php:8.2-fpm

# Arguments
ARG user=www-data
ARG uid=1000

# Set working directory
WORKDIR /var/www/html

# Install system deps
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libldap2-dev \
    libicu-dev \
    libxml2-dev \
    libssl-dev \
    pkg-config \
    gnupg2 \
    ca-certificates \
    && rm -rf /var/lib/apt/lists/*

# Install php extensions required by Laravel and Redis
RUN docker-php-ext-install pdo pdo_mysql mbstring zip exif pcntl bcmath intl opcache

# Install Redis extension via pecl (phpredis)
RUN pecl install redis \
    && docker-php-ext-enable redis

# Install composer (already available in some images but ensure latest)
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

# Create system user to run composer & artisan
RUN useradd -G www-data,root -u ${uid} -d /home/${user} ${user} \
    && mkdir -p /home/${user}/.composer \
    && chown -R ${user}:${user} /home/${user}

# Copy existing application files
COPY . /var/www/html

# Set permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Switch to non-root user (optional)
USER ${user}

# Expose PHP-FPM socket port (used by nginx)
EXPOSE 9000

# Default command
CMD ["php-fpm"]
