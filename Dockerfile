FROM composer

WORKDIR /app

COPY . /app/

RUN composer install

EXPOSE 8000

ENTRYPOINT  ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]


