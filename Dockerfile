FROM php:8.2-apache

RUN a2enmod rewrite

RUN { \
    echo "output_buffering=4096"; \
    echo "upload_max_filesize=10M"; \
    echo "post_max_size=12M"; \
    echo "display_errors=Off"; \
    echo "log_errors=On"; \
} > /usr/local/etc/php/conf.d/render.ini

WORKDIR /var/www/html

COPY ["Online School Noticed Board/onliine_school_management_system/", "/var/www/html/"]

RUN chown -R www-data:www-data /var/www/html/images \
    && chmod -R 775 /var/www/html/images

EXPOSE 10000

CMD ["sh", "-c", "PORT=${PORT:-10000}; sed -ri \"s/^Listen [0-9]+/Listen ${PORT}/g\" /etc/apache2/ports.conf && sed -ri \"s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:${PORT}>/g\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
