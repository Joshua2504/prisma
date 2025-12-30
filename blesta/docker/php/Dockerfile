FROM php:8.2-fpm

# Install system dependencies and PHP extensions required by Blesta
RUN set -eux; \
    apt-get update && apt-get install -y --no-install-recommends \
        ca-certificates \
        wget \
        unzip \
        git \
        libzip-dev \
        libpng-dev \
        libjpeg-dev \
        libfreetype6-dev \
        libonig-dev \
        libxml2-dev \
        zlib1g-dev \
        libgmp-dev \
        libc-client-dev \
        libkrb5-dev \
        libsasl2-dev \
        libldap2-dev \
        libcurl4-openssl-dev \
        pkg-config \
        libssl-dev \
        libicu-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_mysql \
        mysqli \
        bcmath \
        gmp \
        soap \
        xml \
        mbstring \
        zip \
        exif \
        gd \
        intl \
    && pecl install mailparse || true \
    && docker-php-ext-enable mailparse || true \
    && rm -rf /var/lib/apt/lists/*

# Install ionCube Loader for PHP 8.2 (ensure curl/wget present, use curl to download)
RUN set -eux; \
    apt-get update && apt-get install -y --no-install-recommends curl wget ca-certificates && \
    cd /tmp && \
    curl -fsSL -o ioncube_loaders_lin_x86-64.tar.gz https://downloads.ioncube.com/loader_downloads/ioncube_loaders_lin_x86-64.tar.gz && \
    tar xzf ioncube_loaders_lin_x86-64.tar.gz && \
    cp ioncube/ioncube_loader_lin_8.2.so /usr/local/lib/php/extensions/ || true && \
    echo "zend_extension=/usr/local/lib/php/extensions/ioncube_loader_lin_8.2.so" > /usr/local/etc/php/conf.d/00-ioncube.ini && \
    rm -rf /tmp/ioncube* /tmp/ioncube_loaders_lin_x86-64.tar.gz && \
    rm -rf /var/lib/apt/lists/*

# Add small custom php config
COPY ./docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini

WORKDIR /var/www/blesta

# Ensure default www-data UID is writeable by host users if needed
RUN usermod -u 1000 www-data || true

EXPOSE 9000
CMD ["php-fpm"]
