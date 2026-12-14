FROM dunglas/frankenphp:php8.3

RUN install-php-extensions pdo_mysql mbstring bcmath opcache

WORKDIR /app
COPY . /app
COPY Caddyfile /etc/caddy/Caddyfile

RUN composer install --no-dev --optimize-autoloader \
    && mkdir -p storage/framework/{sessions,views,cache} bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]