FROM dunglas/frankenphp:php8.3

RUN install-php-extensions pdo_mysql mbstring bcmath opcache

WORKDIR /app
COPY . /app
COPY Caddyfile /etc/caddy/Caddyfile

RUN composer install --no-dev --optimize-autoloader

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]