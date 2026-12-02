FROM serversideup/php:8.4-fpm-nginx

USER root
WORKDIR /var/www/html

COPY . .
COPY docker/entrypoint.d/99-migrate.sh /etc/entrypoint.d/99-migrate.sh

RUN chmod +x /etc/entrypoint.d/99-migrate.sh \
    && composer install --no-dev --optimize-autoloader --no-interaction \
    && mkdir -p /tmp/unikonet_uploads storage/framework/sessions storage/framework/views storage/framework/cache bootstrap/cache \
    && chown -R www-data:www-data /var/www/html /tmp/unikonet_uploads \
    && chmod -R 775 storage bootstrap/cache /tmp/unikonet_uploads

ENV SSL_MODE=off
ENV PHP_OPCACHE_ENABLE=1
ENV AUTORUN_ENABLED=true
ENV AUTORUN_LARAVEL_MIGRATION=false

USER www-data