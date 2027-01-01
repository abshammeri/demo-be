FROM --platform=$BUILDPLATFORM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --no-dev --no-scripts --optimize

FROM --platform=$BUILDPLATFORM node:24-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
COPY --from=vendor /app/vendor ./vendor
RUN npm run build

# PHP, nginx and the PostgreSQL and MySQL drivers. Runs as www-data on port 8080.
FROM serversideup/php:8.4-fpm-nginx-alpine
USER root
RUN mkdir /data && chown www-data:www-data /data
USER www-data
COPY --chown=www-data:www-data --from=vendor /app ./
COPY --chown=www-data:www-data --from=assets /app/public/build ./public/build
RUN php artisan package:discover
ENV APP_ENV=production APP_DEBUG=false LOG_CHANNEL=stderr PHP_OPCACHE_ENABLE=1 SHOW_WELCOME_MESSAGE=false NGINX_LISTEN_IP_PROTOCOL=ipv4
ARG SOURCE_COMMIT=unknown
ENV SOURCE_COMMIT=$SOURCE_COMMIT
VOLUME /data
EXPOSE 8080
HEALTHCHECK --interval=10s --timeout=3s --start-period=40s CMD curl -fsS http://127.0.0.1:8080/up || exit 1
ENTRYPOINT ["docker/start.sh"]
CMD ["/init"]
