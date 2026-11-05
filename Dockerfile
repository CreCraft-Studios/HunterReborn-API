FROM php:8.2.35-apache

LABEL org.opencontainers.image.source=https://github.com/CreCraft-Studios/HunterReborn-API

WORKDIR /var/www

RUN docker-php-ext-install pdo pdo_mysql

RUN a2enmod rewrite

RUN sed -i 's/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

COPY . /var/www/
COPY public/ /var/www/html/
