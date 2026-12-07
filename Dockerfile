FROM php:8.3-apache

WORKDIR /var/www/html

COPY . /var/www/html

RUN mkdir -p /var/www/html/database /var/www/html/Uploads \
    && chown -R www-data:www-data /var/www/html/database /var/www/html/Uploads \
    && a2enmod rewrite \
    && printf "ServerName localhost\n<Directory /var/www/html>\n    AllowOverride All\n</Directory>\n" > /etc/apache2/conf-available/mrc.conf \
    && a2enconf mrc

EXPOSE 80

CMD ["sh", "-c", "sed -i \"s/Listen 80/Listen ${PORT:-80}/g\" /etc/apache2/ports.conf && sed -i \"s/:80/:${PORT:-80}/g\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
