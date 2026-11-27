FROM php:8.2-apache

# Install MySQL PDO and MySQLi extensions
RUN docker-php-ext-install pdo pdo_mysql mysqli \
    && a2enmod rewrite headers

WORKDIR /var/www/html

# Copy application source
COPY . /var/www/html/

# Copy and prepare entrypoint for dynamic Render PORT binding
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/docker-entrypoint.sh"]
