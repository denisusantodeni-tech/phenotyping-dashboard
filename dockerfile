# Gunakan image resmi PHP dengan ekstensi GD (untuk analisis gambar)
FROM php:8.2-apache

# Install ekstensi yang diperlukan
RUN docker-php-ext-install mysqli gd

# Copy semua file ke dalam container
COPY . /var/www/html/

# Set working directory
WORKDIR /var/www/html/

# Pastikan permission folder upload aman
RUN mkdir -p uploads && chmod -R 777 uploads

EXPOSE 10000
CMD ["php", "-S", "0.0.0.0:10000", "-t", "/var/www/html"]
