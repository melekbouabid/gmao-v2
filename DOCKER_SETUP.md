# GMAO Project - Docker Setup

This Docker setup allows you to run the GMAO project with a single click.

## Quick Start

### Windows Users

Simply double-click the `start.bat` file to start the entire project.

### Manual Start

```bash
docker-compose up -d
```

## What's Included

The Docker setup includes:

- **App Container**: PHP 8.2 with Laravel 12
- **Nginx**: Web server running on port 8000
- **MySQL 8.0**: Database server
- **phpMyAdmin**: Database management interface on port 8080

## Access Points

- **Application**: http://localhost:8000
- **phpMyAdmin**: http://localhost:8080
  - Username: `root`
  - Password: `root`

## Database Configuration

The application is configured to use MySQL with these credentials:

- Host: `mysql`
- Database: `gmao_installations_poc`
- Username: `root`
- Password: `root`

## Commands

### Start the project
```bash
docker-compose up -d
```
Or double-click `start.bat`

### Stop the project
```bash
docker-compose down
```
Or double-click `stop.bat`

### Restart the project
```bash
docker-compose restart
```
Or double-click `restart.bat`

### View logs
```bash
docker-compose logs -f
```

### Run artisan commands
```bash
docker-compose exec app php artisan [command]
```

### Access the application container
```bash
docker-compose exec app bash
```

## First Run

On the first run, the setup will:

1. Create a `.env` file from `.env.example` if it doesn't exist
2. Generate an application key
3. Run database migrations
4. Build frontend assets
5. Start all services

## Troubleshooting

### Port already in use
If port 8000 or 8080 is already in use, you can change the ports in `docker-compose.yml`:
```yaml
ports:
  - "8001:80"  # Change 8000 to 8001
```

### Database connection issues
Make sure the MySQL container is running:
```bash
docker-compose ps
```

### Permission issues
The setup includes automatic permission fixes, but if you encounter issues:
```bash
docker-compose exec app chmod -R 755 storage bootstrap/cache
```

## Stopping the Project

To completely stop and remove all containers:
```bash
docker-compose down
```

To also remove the database volume (deletes all data):
```bash
docker-compose down -v
```
