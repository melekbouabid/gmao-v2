@echo off
echo Restarting GMAO Project Docker containers...
docker-compose restart
echo.
echo Containers restarted successfully.
echo Access your application at: http://localhost:8000
pause
