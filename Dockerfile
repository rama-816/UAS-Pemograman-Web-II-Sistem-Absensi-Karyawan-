# Railway deployment: PHP native (Apache) + MySQL
FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod rewrite \
    && printf '<Directory /var/www/html>\n    AllowOverride All\n    Require all granted\n</Directory>\n' \
        > /etc/apache2/conf-available/app.conf \
    && a2enconf app

WORKDIR /var/www/html

COPY . /var/www/html/
COPY docker/init-db.php /usr/local/bin/init-db.php
COPY docker/entrypoint.sh /usr/local/bin/railway-entrypoint.sh

RUN rm -rf /var/www/html/docker \
    && chmod +x /usr/local/bin/railway-entrypoint.sh \
    && chown -R www-data:www-data /var/www/html

ENTRYPOINT ["/usr/local/bin/railway-entrypoint.sh"]
CMD ["apache2-foreground"]
