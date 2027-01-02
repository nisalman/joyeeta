FROM php:8.4-apache
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && docker-php-ext-install pdo_mysql opcache \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
ENV COMPOSER_ALLOW_SUPERUSER=1
WORKDIR /var/www/html

# The demo data needs Faker, which is a development package.
ARG INSTALL_DEV=false
COPY composer.json composer.lock ./
RUN if [ "$INSTALL_DEV" = "true" ]; then dev=; else dev=--no-dev; fi; \
    composer install $dev --no-scripts --no-autoloader --no-interaction --prefer-dist
COPY . .
RUN if [ "$INSTALL_DEV" = "true" ]; then dev=; else dev=--no-dev; fi; \
    composer dump-autoload $dev --optimize

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/entrypoint.sh /usr/local/bin/joyeeta-entrypoint
RUN sed -i 's/\r$//' /usr/local/bin/joyeeta-entrypoint
EXPOSE 80
HEALTHCHECK --interval=10s --timeout=5s --start-period=60s CMD curl -fsS http://127.0.0.1/up >/dev/null || exit 1
ENTRYPOINT ["sh", "/usr/local/bin/joyeeta-entrypoint"]
CMD ["apache2-foreground"]
