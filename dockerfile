FROM php:8.1-fpm-alpine

RUN docker-php-ext-install pdo pdo_mysql mysqli

ENV COMPOSER_ALLOW_SUPERUSER=1

COPY --from=composer:2.4 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY ./app/composer.* ./

RUN composer install --prefer-dist --no-dev --no-scripts --no-progress --no-interaction

COPY ./app /var/www/html

RUN composer dump-autoload --optimize