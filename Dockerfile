# Use the official PHP CLI image as the base
FROM php:8.2-cli

# Install required PHP extensions and system dependencies
# - unzip: Required for Composer and Laravel dependencies
# - git: Required for Composer to clone repositories
# - libzip-dev: Required for the PHP zip extension
# - docker-php-ext-install: Installs PDO MySQL and zip extensions for Laravel
RUN apt-get update && apt-get install -y \
    unzip \
    git \
    libzip-dev \
    && docker-php-ext-install pdo_mysql zip

# Install Composer globally for dependency management
# --install-dir: Sets the installation directory to /usr/local/bin
# --filename: Names the executable as 'composer' for easy access
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Set the working directory for the application
# /var/www is a common choice for web applications in Docker
WORKDIR /var/www

# Copy the application source code into the container
# This assumes the Dockerfile is in the root of the Laravel project
COPY . .

# Set proper permissions for Laravel storage and cache directories
# 775: Allows the web server user to read/write/execute
RUN chmod -R 775 storage bootstrap/cache

# Expose port 8000 for the Laravel development server
# Note: In production, use a web server like Nginx or Apache instead
EXPOSE 8000

# Default command to start the Laravel development server
# --host=0.0.0.0: Allows external connections to the container
# --port=8000: Matches the exposed port
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]

