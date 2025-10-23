# Usar PHP 8.2 con FPM
FROM php:8.2-fpm

# Instalar dependencias del sistema y extensiones PHP necesarias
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
    && rm -rf /var/lib/apt/lists/*

# Instalar Composer global
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Establecer directorio de trabajo
WORKDIR /var/www

# Copiar archivos del proyecto
COPY . .

# Copiar y configurar .env si no existe
COPY .env.example .env.example
RUN cp -n .env.example .env || true

# Permisos para storage y bootstrap/cache
RUN mkdir -p storage/app/public/exports \
    && chmod -R 775 storage bootstrap/cache

# Variables de entorno para Render
ENV PORT=10000

# Exponer puerto (Render detecta automáticamente PORT)
EXPOSE $PORT

# Comando final para iniciar Laravel en el puerto que Render asigna
CMD php artisan serve --host=0.0.0.0 --port=${PORT}
