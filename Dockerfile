FROM richarvey/nginx-php-fpm:3.1.6

COPY . /var/www/html

ENV WEBROOT=/var/www/html/public
ENV PHP_ERRORS_STDERR=1
ENV RUN_SCRIPTS=1
ENV SKIP_COMPOSER=0
ENV REAL_IP_HEADER=1

RUN mkdir -p /tmp/unikonet_uploads storage/framework/sessions storage/framework/views storage/framework/cache bootstrap/cache \
    && chown -R www-data:www-data /var/www/html /tmp/unikonet_uploads \
    && chmod -R 775 storage bootstrap/cache /tmp/unikonet_uploads