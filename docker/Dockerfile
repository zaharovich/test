FROM php:8.2-apache

# Установка зависимостей и PHP расширений
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    libxslt1-dev \
    libonig-dev \
    unzip \
    git \
    nano \
    libpq-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) gd mysqli pdo pdo_mysql zip intl xsl

# Включение mod_rewrite
RUN a2enmod rewrite headers
# Проверка наличия PSS_PADDING (опционально, можно удалить)
RUN php -r "echo 'OPENSSL_PKCS1_PSS_PADDING: '; var_dump(defined('OPENSSL_PKCS1_PSS_PADDING'));"

WORKDIR /var/www/html
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
