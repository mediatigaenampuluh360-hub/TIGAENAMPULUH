@echo off
TITLE Server TIGAENAMPULUH.ONLINE
echo ========================================================
echo          MENJALANKAN SERVER TIGAENAMPULUH.ONLINE
echo        Lihat Indonesia dari Semua Sudut - 360°
echo ========================================================
echo.
echo Pastikan MySQL di XAMPP sudah dalam kondisi ON (Running).
echo.
echo Server aktif pada:
echo   - Beranda     : http://127.0.0.1:8000
echo   - Admin Panel : http://127.0.0.1:8000/admin
echo.
echo Membuka browser otomatis...
start "" "http://127.0.0.1:8000"
echo.
echo Tekan CTRL+C pada jendela ini untuk mematikan server.
echo ========================================================
cd /d "%~dp0public"
C:\xampp\php\php.exe -d upload_max_filesize=1024M -d post_max_size=1048M -d memory_limit=1536M -d max_execution_time=600 -d max_input_time=600 -S 0.0.0.0:8000 ..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php
pause
