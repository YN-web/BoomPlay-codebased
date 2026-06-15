# Use the official PHP image with Apache pre-installed
FROM php:8.2-apache

# Install MySQL extensions required for PDO database connections
RUN docker-php-ext-install pdo pdo_mysql

# Enable Apache mod_rewrite for clean URL handling if needed
RUN a2enmod rewrite

# Copy all your e-commerce source code into the web server directory
COPY . /var/www/html/

# Set correct permissions for the web server files
RUN chown -R www-data:www-data /var/www/html/

# Expose port 80 to access the storefront via the browser
EXPOSE 80