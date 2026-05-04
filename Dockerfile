FROM php:8.3-cli-bookworm

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    libbrotli-dev \
    libssl-dev \
    libpng-dev \
    libxml2-dev \
    libzip-dev \
    unzip \
    git \
    supervisor

# Install PHP extensions required by Laravel
RUN docker-php-ext-install pdo_mysql bcmath gd zip pcntl

RUN pecl install redis \
    && docker-php-ext-enable redis

# Install & Enable Swoole
RUN pecl install swoole \
    && docker-php-ext-enable swoole

WORKDIR /var/www/html

# Install Composer binary
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy composer files first (better layer caching)
COPY app/composer.json app/composer.lock ./

# Run composer install
RUN composer install --no-dev --optimize-autoloader --no-scripts

# Copy the rest of the app
COPY app/ .

COPY supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

EXPOSE 8001

# CMD ["php", "artisan", "octane:start", "--server=swoole", "--host=0.0.0.0", "--port=8000"]
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]