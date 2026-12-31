# syntax=docker/dockerfile:1
FROM php:8.3-fpm
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype-dev \
    libwebp-dev \
    libicu-dev \
    libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
    pdo_mysql \
    mbstring \
    zip \
    bcmath \
    intl \
    gd \
    opcache \
    exif \
    pcntl \
    && rm -rf /var/lib/apt/lists/*

RUN apt-get update \
    && apt-get install -y --no-install-recommends $PHPIZE_DEPS \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apt-get purge -y --auto-remove $PHPIZE_DEPS \
    && rm -rf /var/lib/apt/lists/* /tmp/pear

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-laravel.ini

ARG UID=1000
ARG GID=1000
RUN groupadd -g "${GID}" laravel \
    && useradd -u "${UID}" -g "${GID}" -m -s /bin/bash laravel \
    && sed -i 's/^user = www-data/user = laravel/; s/^group = www-data/group = laravel/' \
    /usr/local/etc/php-fpm.d/www.conf \
    && mkdir -p /var/www \
    && chown laravel:laravel /var/www

ENV COMPOSER_HOME=/home/laravel/.composer

WORKDIR /var/www
USER laravel

EXPOSE 9000
CMD ["php-fpm"]
