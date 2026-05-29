#!/bin/bash

echo "Démarrage en mode développement..."

docker run -d \
  --name client-service-dev \
  -p 8000:80 \
  -v $(pwd):/var/www/html \
  client-service:dev

echo "Application disponible sur http://localhost:8000"