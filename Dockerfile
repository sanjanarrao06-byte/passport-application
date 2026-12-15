FROM php:8.2-apache

WORKDIR /var/www/html

COPY index.php application.php success.php /var/www/html/
COPY css/ /var/www/html/css/
COPY js/ /var/www/html/js/

RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

# Support both local Docker (port 80) and Render ($PORT)
CMD ["sh", "-c", "PORT=${PORT:-80}; sed -i -E \"s/^Listen [0-9]+/Listen $PORT/\" /etc/apache2/ports.conf && sed -i -E \"s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:$PORT>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
