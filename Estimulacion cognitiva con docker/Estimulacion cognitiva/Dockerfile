# Usar una imagen oficial de PHP con Apache
FROM php:8.0-apache

# Instalar las extensiones de PHP necesarias
# En este caso, solo necesitamos mysqli para la conexión a la base de datos.
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli

# Establecer el directorio de trabajo en el servidor web
WORKDIR /var/www/html

# Copiar todos los archivos del proyecto al directorio de trabajo del contenedor
# El punto '.' se refiere al directorio actual donde está el Dockerfile
COPY . /var/www/html/

# Otorgar permisos correctos al directorio web (Apache se ejecuta como www-data)
RUN chown -R www-data:www-data /var/www/html
