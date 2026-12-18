FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libsqlite3-dev \
        libzip-dev \
        libonig-dev \
        default-mysql-client \
    && docker-php-ext-install \
        pdo_mysql \
        pdo_sqlite \
        mbstring \
        zip \
        bcmath \
        pcntl \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY docker/entrypoint.sh /usr/local/bin/taskflow-entrypoint
RUN chmod +x /usr/local/bin/taskflow-entrypoint

EXPOSE 8000

ENTRYPOINT ["taskflow-entrypoint"]
# --no-reload: passa as env vars do Docker (DB_*, APP_KEY, etc.) ao processo php -S.
# Sem isso, o artisan serve filtra o ambiente e a API cai no sqlite do .env montado.
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000", "--no-reload"]
