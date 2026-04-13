FROM php:8.1-apache

RUN apt-get update && apt-get install -y git \
    && docker-php-ext-install mysqli pdo_mysql \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html

RUN git clone --depth 1 https://github.com/azerothcore/playermap.git . \
    && rm -f config/playermap_config.php

COPY playermap_config.php /var/www/html/config/playermap_config.php

EXPOSE 80
