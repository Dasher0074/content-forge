# Content Forge - obraz do uruchomienia lokalnie albo na własnym serwerze.
FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql \
 && a2enmod rewrite headers \
 && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

COPY app/ /var/www/html/
COPY narzedzia/ /var/www/narzedzia/

# Zadania w tle generatorów (content-forge/api/logs/jobs) muszą mieć gdzie pisać.
RUN mkdir -p /var/www/html/content-forge/api/logs/jobs \
 && chown -R www-data:www-data /var/www/html/content-forge/api/logs \
 && cp /var/www/html/config.example.php /var/www/html/config.php
