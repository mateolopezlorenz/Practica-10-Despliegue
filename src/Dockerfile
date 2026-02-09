#Imagen oficial de Apache
FROM php:8.2-apache

#Instala extensión mysqli
RUN docker-php-ext-install mysqli

#Copiamos el archivo a la configuración de Apache
COPY index.php /var/www/html/
COPY db_test.php /var/www/html/

#Exponemos el puerto 80
EXPOSE 80

#Comando para iniciar Apache
CMD ["apache2-foreground"]
