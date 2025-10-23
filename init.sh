#!/bin/bash
set -e

# Copiar .env si no existe
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Crear la red si no existe
docker network create latinAd-network || true

# Iniciar los contenedores
docker compose up -d --build
