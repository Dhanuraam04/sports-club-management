#!/usr/bin/env bash
set -e

PORT_TO_USE="${PORT:-80}"

# Configure Apache to listen on Render's dynamic $PORT
sed -i "s/Listen 80/Listen ${PORT_TO_USE}/g" /etc/apache2/ports.conf
sed -i "s/:80/:${PORT_TO_USE}/g" /etc/apache2/sites-available/000-default.conf

# Allow .htaccess overrides inside /var/www/html
if ! grep -q "AllowOverride All" /etc/apache2/apache2.conf; then
    sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf
fi

# Optional: write inline CA certificate from DB_SSL_CA_PEM for cloud MySQL (e.g., Aiven/TiDB)
if [ -n "${DB_SSL_CA_PEM:-}" ]; then
    printf "%b\n" "$DB_SSL_CA_PEM" > /tmp/db-ca.pem
    export DB_SSL_CA="/tmp/db-ca.pem"
fi

exec apache2-foreground
