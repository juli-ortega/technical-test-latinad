FROM php:8.2-fpm

# Extensiones y Composer
RUN apt-get update && apt-get install -y unzip git libzip-dev libpng-dev libjpeg-dev libwebp-dev curl \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo_mysql zip gd \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www

# Copiar proyecto primero (sin vendor)
COPY . .

# Instalar dependencias de PHP
RUN composer install --no-dev --optimize-autoloader

# Permisos
RUN mkdir -p storage/app/public/exports \
    && chmod -R 775 storage bootstrap/cache

# Puerto para Render
ENV PORT=10000
EXPOSE $PORT

# Levantar Laravel en el puerto que Render asigna
CMD php artisan serve --host=0.0.0.0 --port=${PORT}
