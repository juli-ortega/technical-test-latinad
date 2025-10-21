FROM php:8.2-fpm

# Instalar extensiones PHP necesarias
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    libzip-dev \
    curl \
    bash \
    && docker-php-ext-install pdo_mysql zip

# Instalar Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Establecer directorio de trabajo
WORKDIR /var/www

# Copiar archivos del proyecto
COPY . .

# Copiar el entrypoint que ejecutará migraciones y seeders
COPY docker/app-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Instalar dependencias
RUN composer install --no-interaction --prefer-dist

# Dar permisos a storage y bootstrap/cache
RUN chmod -R 775 storage bootstrap/cache

# Crear el symlink de storage
RUN php artisan storage:link --force || true

# Exponer puerto de PHP-FPM
EXPOSE 9000

# Usar el entrypoint que espera la DB y ejecuta migraciones/seeders, luego arranca php-fpm
ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
CMD ["php-fpm"]
