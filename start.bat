@echo off
echo Starting GMAO Project with Docker...
echo.

REM Check if .env file exists, if not copy from .env.example
if not exist .env (
    echo Creating .env file from .env.example...
    copy .env.example .env
    echo .env file created.
    echo.
)

REM Start Docker containers
echo Starting Docker containers...
docker-compose up -d

echo.
echo Waiting for services to be ready...
timeout /t 10 /nobreak >nul

echo.
echo Project is now running!
echo Access your application at: http://localhost:8000
echo Access phpMyAdmin at: http://localhost:8080
echo.
echo To stop the containers, run: docker-compose down
echo To view logs, run: docker-compose logs -f
echo.
pause
