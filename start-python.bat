@echo off
title SiPahang Python Processing Service
cd /d "%~dp0"
echo Menjalankan SiPahang Python Processing Service (127.0.0.1:5000)...
python python-service\main.py
pause

