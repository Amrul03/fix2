@echo off
echo ===================================================
echo [STOPPING] Mematikan semua kontainer...
echo ===================================================
echo.

echo Menghentikan Booking Service...
cd UAS-IAE-booking-service
docker compose down
cd ..

echo Menghentikan Facility Service...
cd fasilitas-service
docker compose down
cd ..

echo Menghentikan User Service...
cd user-service
docker compose down
cd ..

echo Menghentikan Shared RabbitMQ...
cd sport-center
docker compose down
cd ..

echo.
echo ===================================================
echo [SUCCESS] Semua kontainer berhasil dihentikan.
echo ===================================================
pause
