docker rm -f gestion_hotel
docker build -t gestion_hotel .
# docker run --name gestion_hotel -p 8000:8000 --env-file .env  gestion_hotel

docker compose down
docker compose up

# docker compose exec app php artisan migrate --force --seed


