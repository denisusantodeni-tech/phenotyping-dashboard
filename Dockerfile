# Gunakan image PHP dengan ekstensi mysqli
FROM php:8.2-apache

# Install ekstensi mysqli dan pdo_mysql untuk koneksi ke MariaDB/MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Salin semua file proyek ke folder server Apache
COPY . /var/www/html/

# Set working directory
WORKDIR /var/www/html/

# Buka port 80
EXPOSE 80

# Jalankan server
CMD ["apache2-foreground"]
