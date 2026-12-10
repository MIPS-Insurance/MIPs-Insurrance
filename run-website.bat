@echo off
cd /d "%~dp0"
start "MIPS Insurance PHP Server" php -S 127.0.0.1:8000 router.php
start "" "http://localhost:8000/index.html"
