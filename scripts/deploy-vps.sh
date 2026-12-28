#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

git pull origin main
export COMPOSER_ALLOW_SUPERUSER=1
php8.4 /usr/bin/composer install --no-dev --optimize-autoloader
php8.4 artisan migrate --force
php8.4 artisan db:seed --class='Database\Seeders\InvitationTemplateSeeder' --force
php8.4 artisan db:seed --class='Database\Seeders\PixabayMusicSeeder' --force
php8.4 artisan storage:link --force
php8.4 artisan optimize:clear
php8.4 artisan optimize

sudo chown -R www-data:www-data storage bootstrap/cache
sudo systemctl is-enabled --quiet undangan-bali-queue.service && sudo systemctl restart undangan-bali-queue.service || true
sudo systemctl reload php8.4-fpm
sudo systemctl reload nginx

echo "Deploy VPS selesai."
