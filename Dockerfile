# Gunakan image resmi PHP 8.3 CLI
FROM php:8.3-cli

# Install dependency sistem dan ekstensi PHP untuk PostgreSQL & MySQL
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql pdo_mysql

# Install Composer terbaru
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set direktori kerja aplikasi
WORKDIR /var/www/html

# Salin seluruh file proyek ke dalam container
COPY . .

# Install package Laravel (mode production)
RUN composer install --no-dev --optimize-autoloader

# Berikan izin tulis ke folder storage dan bootstrap/cache
RUN chmod -R 775 storage bootstrap/cache

# Expose port default
EXPOSE 8000

# Jalankan migrasi database otomatis lalu nyalakan server Laravel
CMD php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=${PORT:-8000}