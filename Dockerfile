FROM php:8.2-apache

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    libcurl4-openssl-dev \
    && docker-php-ext-install curl

# Enable Apache mod_rewrite if needed (optional for this simple app but good practice)
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Copy application source
COPY src/ /var/www/html/

# Set permissions (if needed)
RUN chown -R www-data:www-data /var/www/html

# Expose port 80
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]
