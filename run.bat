@echo off
title MENEMACA - Toko Buku Online
echo ==============================================================
echo            MENEMACA - Toko Buku Online
echo      "Temukan Makna di Setiap Halaman."
echo ==============================================================
echo.
echo Menjalankan web server lokal di http://localhost:8000 ...
echo Tekan CTRL + C di jendela ini untuk menghentikan server.
echo.

if exist "C:\laragon\bin\php\php-8.3.36-Win32-vs16-x64\php.exe" (
    "C:\laragon\bin\php\php-8.3.36-Win32-vs16-x64\php.exe" -S localhost:8000 -t public public/router.php
) else (
    php -S localhost:8000 -t public public/router.php
)
pause
