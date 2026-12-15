#!/bin/bash
set -e

echo "=== Memulai Proses Deployment LabInventory ==="

# 1. Aktifkan mode maintenance
echo "[1/7] php artisan down"
php artisan down || true

# 2. Tarik kode terbaru dari branch main
echo "[2/7] git pull origin main"
git pull origin main

# 3. Install dependensi Composer untuk production
echo "[3/7] composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev"
composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev

# 4. Jalankan migrasi database
echo "[4/7] php artisan migrate --force"
php artisan migrate --force

# 5. Cache konfigurasi aplikasi
echo "[5/7] php artisan config:cache"
php artisan config:cache

# 6. Cache routing aplikasi
echo "[6/7] php artisan route:cache"
php artisan route:cache

# 7. Nonaktifkan mode maintenance
echo "[7/7] php artisan up"
php artisan up

echo "=== Deployment LabInventory Berhasil ==="
