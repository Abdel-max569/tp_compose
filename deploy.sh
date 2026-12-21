docker rm -f gestion_hotel
docker build -t gestion_hotel .

docker compose down
docker compose up

## c' est dans le  .env que j ai configurer la base de donnees que je charge dans le docker-compose.yml avec env_file 



w