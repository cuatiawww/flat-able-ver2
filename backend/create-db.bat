@echo off
echo Creating database test_db...
set PGPASSWORD=yosua763
createdb -U postgres -h localhost test_db
if %errorlevel% equ 0 (
    echo Database test_db created successfully!
) else (
    echo Failed to create database. Error code: %errorlevel%
)
set PGPASSWORD=
pause
