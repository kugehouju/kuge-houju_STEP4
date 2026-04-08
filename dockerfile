FROM php:8.2-apache

COPY src/ /var/www/html/

COPY src/form.php /var/www/html/