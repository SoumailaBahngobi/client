#!/bin/bash

echo "Construction des images Docker..."

# Construire l'image de développement
docker build -t client-service:dev -f Dockerfile .

# Construire l'image de production
docker build -t client-service:prod -f Dockerfile.prod .

echo "Images construites avec succès !"