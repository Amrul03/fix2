@echo off
echo ===================================================
echo [STARTING] Sport Center Microservices Stack
echo ===================================================
echo.

echo [1/5] Membuat network 'sports-network' jika belum ada...
docker network create sports-network 2>nul

echo [2/5] Menyalakan Shared RabbitMQ...
cd sport-center
docker compose up -d
cd ..

echo [3/5] Menyalakan User Service...
cd user-service
docker compose up -d
cd ..

echo [4/5] Menyalakan Facility Service...
cd fasilitas-service
docker compose up -d
cd ..

echo [5/5] Menyalakan Booking Service...
cd UAS-IAE-booking-service
docker compose up -d
cd ..

echo.
echo ===================================================
echo [SUCCESS] Semua service telah dijalankan!
echo ===================================================
echo.
docker ps
pause
