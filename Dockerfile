FROM php:8.2-fpm

# Instalar extensiones necesarias y Composer
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    libwebp-dev \
    curl \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo_mysql zip gd \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www

# Copiar todo el proyecto
COPY . .

# Instalar dependencias de PHP (sin dev)
RUN composer install --no-dev --optimize-autoloader

# Permisos para Laravel
RUN mkdir -p storage/app/public/exports \
    && chmod -R 775 storage bootstrap/cache

# Puerto que Render asigna
ENV PORT=10000
EXPOSE $PORT

# Comando de inicio (clave, migraciones, seeders y servidor)
CMD sh -c "php artisan key:generate --force && php artisan migrate --force && php artisan db:seed --force && php artisan queue:work --daemon & php artisan serve --host=0.0.0.0 --port=${PORT}"
