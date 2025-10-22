FROM php:8.2-fpm

# Instalar extensiones PHP necesarias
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
    && docker-php-ext-enable redis

# Instalar Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Establecer directorio de trabajo
WORKDIR /var/www

# Copiar archivos del proyecto
COPY . .

COPY docker/app-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

COPY docker/queue-entrypoint.sh /usr/local/bin/docker-queue-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-queue-entrypoint.sh

# Crear directorios necesarios
RUN mkdir -p /var/www/storage/app/public/exports && \
    chmod -R 775 /var/www/storage

# Instalar dependencias
RUN composer install --no-interaction --prefer-dist

# Dar permisos a storage y bootstrap/cache
RUN chmod -R 775 storage bootstrap/cache

# Crear el symlink de storage
RUN php artisan storage:link --force || true

# Exponer puerto de PHP-FPM
EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
# Comando por defecto
CMD ["php-fpm"]
