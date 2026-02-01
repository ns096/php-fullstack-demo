#!/usr/bin/env bash
set -e

echo "Starting containers"
docker compose -f ".devcontainer/docker-compose.yml" up -d --build

echo ""
echo "Starting Symfony server"
docker exec php-backend bash -c "cd /workspaces/backend && symfony server:start --listen-ip=0.0.0.0"

echo "Waiting for Symfony server to be ready"
for i in {1..30}; do
    if docker exec php-backend curl -s -o /dev/null http://localhost:8000 2>/dev/null; then
        break
    fi
    sleep 2
done

echo ""
echo "=========================================="
echo "  Project is running:"
echo ""
echo "    Frontend  → http://localhost:80"
echo "    Backend   → http://localhost:8000"
