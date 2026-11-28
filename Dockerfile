FROM php:8.3-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libcurl4-openssl-dev \
        libonig-dev \
        libpq-dev \
        libzip-dev \
    && docker-php-ext-install curl mbstring pdo_pgsql zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --prefer-dist \
    --optimize-autoloader

COPY --chown=www-data:www-data . .
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/start-apache.sh /usr/local/bin/start-apache.sh

RUN chmod 755 /usr/local/bin/start-apache.sh \
    && mkdir -p storage/logs \
    && chown -R www-data:www-data storage

EXPOSE 10000

CMD ["sh", "/usr/local/bin/start-apache.sh"]
