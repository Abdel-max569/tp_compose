FROM composer

RUN apk add --no-cache postgresql-dev &&  docker-php-ext-install  pdo_pgsql

WORKDIR /app

COPY . /app/

RUN composer install

EXPOSE 8000

RUN php artisan migrate --force 

ENTRYPOINT  ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]


