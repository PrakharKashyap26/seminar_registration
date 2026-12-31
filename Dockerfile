FROM php:8.3-apache

COPY . /var/www/html/

RUN mkdir -p /var/www/html/storage \
    && chown -R www-data:www-data /var/www/html/storage \
    && chmod 0775 /var/www/html/storage \
    && printf '<Directory "/var/www/html/storage">\n    Require all denied\n</Directory>\n' > /etc/apache2/conf-enabled/storage-deny.conf
