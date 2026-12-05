FROM php:8.3-apache
RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev libxml2-dev libcurl4-openssl-dev libzip-dev libpng-dev \
 && docker-php-ext-install -j2 pdo_mysql mbstring bcmath curl xml gd zip pcntl \
 && a2enmod rewrite headers \
 && rm -rf /var/lib/apt/lists/*
WORKDIR /var/www/namspe
COPY . .
RUN test -f vendor/autoload.php && test -f public/build/manifest.json \
 && mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache /opt/namspe-setup \
 && cp deploy/setup.html /opt/namspe-setup/index.html \
 && chown -R www-data:www-data storage bootstrap/cache \
 && php -l app/Http/Controllers/AutoPayController.php \
 && php -l app/Http/Controllers/OrderController.php \
 && php -l routes/web.php \
 && php -l routes/console.php \
 && chmod +x deploy/start.sh
ENV APP_ENV=production APP_DEBUG=false APP_NAME=NamsPe LOG_CHANNEL=stderr DB_CONNECTION=mysql SESSION_DRIVER=database CACHE_STORE=database QUEUE_CONNECTION=database
EXPOSE 10000
CMD ["./deploy/start.sh"]
