FROM php:8.3-cli

RUN apt-get update && apt-get install -y libssl-dev pkg-config \
    && pecl install mongodb \
    && docker-php-ext-enable mongodb \
    && docker-php-ext-install sockets \
    && rm -rf /var/lib/apt/lists/*