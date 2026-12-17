FROM php:8.5-apache

# Dependências de sistema para extensões do CodeIgniter 4 (OPcache já é nativo no núcleo do PHP 8.5)
RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libicu-dev \
        libzip-dev \
        libpq-dev \
    && docker-php-ext-install -j"$(nproc)" \
        intl \
        pdo_mysql \
        mysqli \
        pdo_pgsql \
        zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Configuração PHP 8.5 de produção + OPcache (nativo no PHP 8.5)
RUN { \
        echo "expose_php=Off"; \
        echo "display_errors=Off"; \
        echo "log_errors=On"; \
        echo "error_log=/dev/stderr"; \
        echo "date.timezone=America/Fortaleza"; \
        echo "opcache.enable=1"; \
        echo "opcache.memory_consumption=128"; \
        echo "opcache.interned_strings_buffer=16"; \
        echo "opcache.max_accelerated_files=10000"; \
        echo "opcache.validate_timestamps=0"; \
    } > /usr/local/etc/php/conf.d/99-production.ini

# Composer oficial (multi-stage)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Instala dependências PHP antes de copiar o restante (melhor cache de build)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader

# Copia código da aplicação
COPY . .

# Configura VirtualHost do Apache apontando direto para /public
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

# Entrypoint (garante LF mesmo quando versionado no Windows)
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh \
    && chmod +x /usr/local/bin/entrypoint.sh \
    && mkdir -p /var/www/html/writable/cache \
                /var/www/html/writable/logs \
                /var/www/html/writable/session \
                /var/www/html/writable/uploads \
                /var/www/html/writable/contacts \
    && chown -R www-data:www-data /var/www/html/writable \
    && chmod -R 775 /var/www/html/writable

ENV PORT=10000
EXPOSE 10000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
