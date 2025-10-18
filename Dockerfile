FROM php:8.1-apache

# Install ekstensi pdo_mysql
RUN docker-php-ext-install pdo pdo_mysql

# Copy semua file ke container
COPY ./src /var/www/html/

EXPOSE 80
