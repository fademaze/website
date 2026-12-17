FROM docker.io/library/php:8.5-apache

RUN docker-php-ext-install pdo_mysql
# WORKDIR /var/www/html
# COPY --chown=www-data:www-data ./public /var/www/html
# USER www-data