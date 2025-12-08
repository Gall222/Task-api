FROM php:8.3-fpm

ARG user
ARG uid

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git curl zip unzip libpq-dev libzip-dev \
    libpng-dev libjpeg-dev libfreetype6-dev libssl-dev \
    libonig-dev libxml2-dev \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_pgsql pgsql zip exif pcntl bcmath gd mbstring xml

# Install xdebug
RUN pecl install xdebug-3.3.2 && docker-php-ext-enable xdebug

# Install composer
COPY --from=composer:2.6.6 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Create system user
RUN useradd -G www-data,root -u $uid -d /home/$user $user \
    && mkdir -p /home/$user/.composer \
    && chown -R $user:$user /home/$user

# Copy project code
COPY ../ /var/www

# Set ownership for entire project
RUN chown -R $user:www-data /var/www

# --- Настройка storage и public ---
USER root
RUN mkdir -p /var/www/storage/app/public \
    && mkdir -p /var/www/public \
    && php /var/www/artisan storage:link || true \
    && chmod -R 777 /var/www/storage \
    && chmod -R 777 /var/www/public \
    && chown -R $user:www-data /var/www/storage \
    && chown -R $user:www-data /var/www/public

# Switch to application user
USER $user

EXPOSE 9000

CMD ["php-fpm"]
