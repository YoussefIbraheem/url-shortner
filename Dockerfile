# ---------- Stage 1: PHP dependencies ----------
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY . .
RUN composer dump-autoload --optimize --no-dev --classmap-authoritative

# ---------- Stage 2: runtime (php-fpm) ----------
# Same image is used by: app1, app2, queue worker, scheduler
FROM php:8.5-fpm-alpine
ARG INSTALL_XDEBUG=false

# fcgi: provides cgi-fcgi for the compose healthcheck (php-fpm /ping)
# OPcache is built into PHP 8.5, so it is not installed as an extension.
RUN apk add --no-cache fcgi \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS linux-headers \
    && docker-php-ext-install pdo_mysql bcmath pcntl \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && if [ "$INSTALL_XDEBUG" = "true" ]; then \
        pecl install xdebug \
        && docker-php-ext-enable xdebug \
        && { \
            echo 'xdebug.mode=debug'; \
            echo 'xdebug.start_with_request=trigger'; \
            echo 'xdebug.client_host=host.docker.internal'; \
            echo 'xdebug.client_port=9003'; \
        } > /usr/local/etc/php/conf.d/zz-xdebug.ini; \
    fi \
    && apk del .build-deps

RUN { \
      echo 'opcache.enable=1'; \
      echo 'opcache.memory_consumption=128'; \
      echo 'opcache.max_accelerated_files=20000'; \
      echo 'opcache.validate_timestamps=0'; \
      echo 'expose_php=Off'; \
    } > /usr/local/etc/php/conf.d/zz-app.ini \
    && { \
      echo '[www]'; \
      echo 'pm = dynamic'; \
      echo 'pm.max_children = 20'; \
      echo 'pm.start_servers = 4'; \
      echo 'pm.min_spare_servers = 2'; \
      echo 'pm.max_spare_servers = 6'; \
      echo 'ping.path = /ping'; \
      echo 'ping.response = pong'; \
    } > /usr/local/etc/php-fpm.d/zz-pool.conf

WORKDIR /var/www/html
COPY --from=vendor --chown=www-data:www-data /app /var/www/html

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

USER www-data
EXPOSE 9000
CMD ["php-fpm"]
