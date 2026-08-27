FROM wordpress:php8.3-apache

COPY uploads.ini /usr/local/etc/php/conf.d/propress-uploads.ini
RUN a2enmod headers expires rewrite
