FROM php:8.2-apache

# Instalar extensiones PDO MySQL y cURL (necesaria para subir imágenes a Cloudinary)
RUN docker-php-ext-install pdo_mysql curl

# Configurar zona horaria de Perú
RUN echo "date.timezone = America/Lima" > /usr/local/etc/php/conf.d/timezone.ini

WORKDIR /var/www/html
COPY . /var/www/html/
RUN rm -rf /var/www/html/database

RUN chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \;

EXPOSE 80
