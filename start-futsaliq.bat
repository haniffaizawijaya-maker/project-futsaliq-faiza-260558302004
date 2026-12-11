@echo off
title FUTSALIQ - Local Server
cd /d "%~dp0"
echo Menjalankan FUTSALIQ di http://127.0.0.1:8000 ...
start "" http://127.0.0.1:8000
php -d upload_max_filesize=20M -d post_max_size=25M -S 127.0.0.1:8000 -t public
pause
