FROM php:8.2-apache

# Instalar extensión PDO MySQL necesaria para la conexión a MySQL / TiDB Cloud
RUN docker-php-ext-install pdo_mysql

# Configurar zona horaria de Perú para sesiones, logs y fechas de pedidos
RUN echo "date.timezone = America/Lima" > /usr/local/etc/php/conf.d/timezone.ini

# Establecer directorio de trabajo público de Apache
WORKDIR /var/www/html

# Copiar los archivos del proyecto al contenedor
COPY . /var/www/html/

# No exponer el archivo SQL dentro del servidor web público
RUN rm -rf /var/www/html/database

# Asignar propietario y permisos seguros para Apache
RUN chown -R www-data:www-data /var/www/html \
    && find /var/www/html -type d -exec chmod 755 {} \; \
    && find /var/www/html -type f -exec chmod 644 {} \;

EXPOSE 80