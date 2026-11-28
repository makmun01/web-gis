@echo off
echo Menjalankan PostgreSQL 16 + PostGIS di port 5432...
set "PATH=C:\Users\core\pgsql16\bin;C:\Users\core\pgsql16\lib;%PATH%"
"C:\Users\core\pgsql16\bin\pg_ctl.exe" -D "C:\Users\core\pgsql16\data" -l "C:\Users\core\pgsql16\postgres.log" -o "-p 5432" start
echo PostgreSQL aktif.
