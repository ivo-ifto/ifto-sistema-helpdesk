FROM php:8.3-fpm

# Arguments defined in docker-compose.yml
ARG user
ARG uid

# Install system dependencies
RUN apt-get update --fix-missing

RUN apt-get install -y \
  git curl zip libzip-dev unzip zlib1g apt-utils \
  libpng-dev libfreetype6-dev libjpeg62-turbo-dev \
  libonig-dev libxml2-dev libsodium-dev libnss3-dev libdbus-1-dev \
  openssl

RUN apt-get install -y gnupg2

# Clear cache
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Image extenions
RUN docker-php-ext-configure gd --with-jpeg=/usr/include/ --with-freetype=/usr/include/

# Install PHP extensions
RUN docker-php-ext-install mbstring zip pcntl bcmath
RUN docker-php-ext-install exif gd pdo_mysql sockets
RUN docker-php-ext-configure zip

# Get latest Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY php.ini /usr/local/etc/php/php.ini

# Create system user to run Composer and Artisan Commands
RUN useradd -G www-data,root -u $uid -d /home/$user $user
RUN mkdir -p /home/$user/.composer && \
    chown -R $user:$user /home/$user

# Install redis
RUN pecl install -o -f redis \
  && rm -rf /tmp/pear && docker-php-ext-enable redis

# Set working directory
WORKDIR /var/www

USER $user

#RUN composer install

