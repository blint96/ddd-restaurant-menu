# Wybierz stabilny obraz PHP-FPM (np. 8.2)
FROM php:8.4-fpm as base

# Instalacja podstawowych narzędzi i rozszerzeń PHP wymaganych przez Symfony
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libonig-dev \
    libicu-dev \
    libpng-dev \
    libjpeg-dev \
    && rm -rf /var/lib/apt/lists/*

# Install phpredis (and igbinary for better performance)
RUN pecl install igbinary \
    && pecl install redis \
    && docker-php-ext-enable igbinary redis

# Instalacja rozszerzeń PHP
RUN docker-php-ext-install pdo_mysql opcache zip intl gd bcmath

# Przekierowanie logów PHP-FPM do stdout/stderr
RUN sed -i 's/listen = 127.0.0.1:9000/listen = 9000/' /usr/local/etc/php-fpm.d/www.conf && \
    echo "php_admin_flag[log_errors] = on" >> /usr/local/etc/php-fpm.d/www.conf && \
    echo "php_admin_value[error_log] = /proc/self/fd/2" >> /usr/local/etc/php-fpm.d/www.conf && \
    echo "access.log = /proc/self/fd/2" >> /usr/local/etc/php-fpm.d/www.conf && \
    echo "catch_workers_output = yes" >> /usr/local/etc/php-fpm.d/www.conf && \
    echo "decorate_workers_output = no" >> /usr/local/etc/php-fpm.d/www.conf

# Ustawienie katalogu roboczego
WORKDIR /var/www/symfony

RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Opcjonalnie: Ustawienie użytkownika (dla uniknięcia problemów z uprawnieniami)
RUN usermod -u 1000 www-data

FROM base as dev

ENV APP_ENV=dev
COPY ./symfony .
RUN composer install --no-interaction

FROM base as prod

ENV APP_ENV=prod
COPY ./symfony .

# Permission fix
RUN chown -R www-data:www-data /var/www/symfony

# Install dependencies without dev packages and optimize autoloader
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Instalacja zależności PHP (bez dev)
RUN composer install --no-dev --optimize-autoloader

# Creeate cache and log directories with proper permissions
RUN mkdir -p /var/www/symfony/var/cache && \
    mkdir -p /var/www/symfony/var/log && \
    chown -R www-data:www-data /var/www/symfony/var/cache /var/www/symfony/var/log