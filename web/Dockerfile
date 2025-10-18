FROM php:8.2-apache

# Instalar extensiones necesarias para PHP + MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Habilitar mod_rewrite si lo necesitas
RUN a2enmod rewrite

# Copiar tu sitio web al servidor Apache
COPY . /var/www/html/

# Dar permisos correctos
RUN chown -R www-data:www-data /var/www/html
