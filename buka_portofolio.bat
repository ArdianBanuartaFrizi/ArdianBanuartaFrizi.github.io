@echo off
chcp 65001 >nul
title Portofolio Auto-Sync Preview (Edit web_porto.php Saja)
python "%~dp0sync_from_php.py" --serve
if %errorlevel% neq 0 (
    echo.
    echo Gagal menjalankan preview. Pastikan Python tersedia dan cek web_porto.php.
    pause
)
