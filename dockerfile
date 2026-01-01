FROM php:8.2-apache
# Install necessary PHP extensions for MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql
# Copy your website files to the container
COPY /public-html /var/www/html/
EXPOSE 80

