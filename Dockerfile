FROM php:8.4-apache-bookworm AS php-base

ENV APACHE_DOCUMENT_ROOT=/app/public
WORKDIR /app
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libonig-dev libsqlite3-dev libxml2-dev \
    && for ext in mbstring pdo_sqlite dom; do \
        php -r 'exit(extension_loaded($argv[1]) ? 0 : 1);' "$ext" || docker-php-ext-install "$ext"; \
    done \
    && rm -rf /var/lib/apt/lists/* \
    && a2enmod rewrite setenvif \
    && printf '%s\n' \
       '<VirtualHost *:8080>' \
       '    DocumentRoot /app/public' \
       '    SetEnvIf X-Forwarded-Proto "^https$" HTTPS=on' \
       '    <Directory /app/public>' \
       '        AllowOverride All' \
       '        Require all granted' \
       '    </Directory>' \
       '    ErrorLog /proc/self/fd/2' \
       '    CustomLog /proc/self/fd/1 combined' \
       '</VirtualHost>' > /etc/apache2/sites-available/000-default.conf \
    && sed -i 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf

FROM composer:2 AS composer-bin

FROM php-base AS dependencies
COPY --from=composer-bin /usr/bin/composer /usr/local/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1
COPY . .
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

FROM node:22-bookworm-slim AS assets
WORKDIR /app
COPY --from=dependencies /app /app
RUN npm install --include=dev --no-audit --no-fund && npm run build

FROM php-base AS runtime
ENV PORT=8080
COPY --from=dependencies /app /app
COPY --from=assets /app/public/build /app/public/build
COPY docker/start.sh /usr/local/bin/helpdesk-start
RUN chmod +x /usr/local/bin/helpdesk-start \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache
EXPOSE 8080
CMD ["/usr/local/bin/helpdesk-start"]
