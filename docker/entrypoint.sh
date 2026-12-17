#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-10000}"

# Ajusta Apache para escutar na porta dinâmica fornecida pelo Render/PaaS
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Define baseURL automaticamente usando RENDER_EXTERNAL_URL (garante HTTPS limpo)
if [ -z "${app_baseURL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export app_baseURL="${RENDER_EXTERNAL_URL%/}/"
fi

# Garante CI_ENVIRONMENT em produção se não informado
export CI_ENVIRONMENT="${CI_ENVIRONMENT:-production}"

# Garante permissões de escrita em writable/
mkdir -p /var/www/html/writable/cache \
         /var/www/html/writable/logs \
         /var/www/html/writable/session \
         /var/www/html/writable/uploads \
         /var/www/html/writable/contacts
chown -R www-data:www-data /var/www/html/writable

exec apache2-foreground
