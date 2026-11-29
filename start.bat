@echo off
cd /d "%~dp0"
start "PHP Server" "C:\xampp\php\php.exe" -d upload_max_filesize=5M -d post_max_size=30M -S localhost:8000
timeout /t 2 /nobreak >nul
start "" http://localhost:8000/slideshow.php
start "" http://localhost:8000/