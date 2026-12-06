@echo off
cd /d "%~dp0"
start "MIPS Insurance Server" python -m http.server 5600
start "" "http://localhost:5600"
