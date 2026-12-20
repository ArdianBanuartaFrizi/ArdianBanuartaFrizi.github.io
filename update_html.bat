@echo off
chcp 65001 >nul
title Sinkronisasi Portofolio PHP ke HTML
python "%~dp0sync_from_php.py"
echo.
if %errorlevel% neq 0 (
    echo Terjadi kesalahan saat membaca web_porto.php. Periksa tanda kutip atau koma yang Anda ubah.
) else (
    echo Silakan refresh browser (F5) pada index.html untuk melihat perubahan.
)
echo.
pause
