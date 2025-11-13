FROM php:8.2-apache

# Cài extension cần thiết
RUN apt-get update -o Acquire::Retries=3 && \
    apt-get install -y --no-install-recommends \
    libpng-dev libonig-dev libxml2-dev zip unzip git curl libicu-dev && \
    docker-php-ext-install pdo pdo_mysql mbstring intl xml gd && \
    apt-get clean && rm -rf /var/lib/apt/lists/*

# Enable mod_rewrite cho Apache
RUN a2enmod rewrite

# Cài Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Set quyền thư mục
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

EXPOSE 80
CMD ["apache2-foreground"]
