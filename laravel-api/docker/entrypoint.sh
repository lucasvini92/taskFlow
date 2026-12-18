#!/bin/sh
set -e

cd /app

if [ ! -f .env ]; then
  cp .env.example .env
fi

if [ ! -f vendor/autoload.php ]; then
  echo "[taskflow] Instalando dependências do Composer..."
  composer install --no-interaction --prefer-dist --optimize-autoloader
fi

if [ -z "$APP_KEY" ]; then
  php artisan key:generate --force
fi

echo "[taskflow] Aguardando o MySQL em ${DB_HOST}:${DB_PORT}..."
i=0
until php -r '
  $host = getenv("DB_HOST") ?: "mysql";
  $port = getenv("DB_PORT") ?: "3306";
  $db = getenv("DB_DATABASE") ?: "taskflow";
  $user = getenv("DB_USERNAME") ?: "taskflow";
  $pass = getenv("DB_PASSWORD") ?: "taskflow";
  new PDO(
    sprintf("mysql:host=%s;port=%s;dbname=%s", $host, $port, $db),
    $user,
    $pass
  );
' 2>/dev/null; do
  i=$((i + 1))
  if [ "$i" -ge 60 ]; then
    echo "[taskflow] MySQL não respondeu a tempo."
    exit 1
  fi
  sleep 2
done

echo "[taskflow] Rodando migrations..."
php artisan migrate --force

echo "[taskflow] Subindo a API..."
exec "$@"
