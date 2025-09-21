FROM php:8.2-apache

# Installer extensions PHP nécessaires
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copier les fichiers PHP dans le conteneur
COPY ./jdid/ /var/www/html/

# Droits Apache
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
