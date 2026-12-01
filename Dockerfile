FROM php:8.3-cli

RUN apt update

RUN pecl install mongodb && docker-php-ext-enable mongodb

RUN docker-php-ext-install sockets