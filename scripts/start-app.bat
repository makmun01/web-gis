@echo off
set "PHP_BIN=C:\Users\core\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.3_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe"
if not exist "%PHP_BIN%" set "PHP_BIN=php"
echo Menjalankan JUMIANG GIS di http://127.0.0.1:8000 ...
"%PHP_BIN%" "%~dp0..\artisan" serve --host=127.0.0.1 --port=8000
