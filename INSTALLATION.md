# Installation

This repository is prepared for Microsoft SQL Server only. There are two Docker Compose modes:

- production: Snipe-IT connects to an external Microsoft SQL Server instance;
- test: Snipe-IT starts together with a containerized Microsoft SQL Server.

## Production With External SQL Server

Prepare a Microsoft SQL Server database and user before starting the application. The SQL Server must be reachable from the Docker host.

Required values:

```bash
APP_KEY=base64:...
APP_URL=https://assets.example.com
DB_HOST=10.0.0.10
DB_PORT=1433
DB_DATABASE=snipeit
DB_USERNAME=snipeit
DB_PASSWORD='change-me'
```

Start the production stack:

```bash
APP_KEY=base64:... \
APP_URL=https://assets.example.com \
DB_HOST=10.0.0.10 \
DB_PORT=1433 \
DB_DATABASE=snipeit \
DB_USERNAME=snipeit \
DB_PASSWORD='change-me' \
docker compose up --build -d
```

The application listens on `http://localhost:8000` by default. Override it with `APP_PORT`:

```bash
APP_PORT=8080 APP_KEY=base64:... APP_URL=https://assets.example.com DB_HOST=10.0.0.10 DB_DATABASE=snipeit DB_USERNAME=snipeit DB_PASSWORD='change-me' docker compose up --build -d
```

Useful production commands:

```bash
docker compose ps
docker compose logs -f snipeit
docker compose down
```

If the SQL Server uses a self-signed certificate, set:

```bash
DB_TRUST_SERVER_CERTIFICATE=true
```

## Test With Containerized SQL Server

The test stack starts:

- Snipe-IT on `http://localhost:8001`;
- Microsoft SQL Server on `localhost:1433`;
- Mailhog on `http://localhost:8026`;
- Redis.

Start the test stack:

```bash
docker compose -f docker-compose.test.sqlsrv.yml up --build
```

Run it in the background:

```bash
docker compose -f docker-compose.test.sqlsrv.yml up --build -d
```

Check status and logs:

```bash
docker compose -f docker-compose.test.sqlsrv.yml ps
docker compose -f docker-compose.test.sqlsrv.yml logs -f snipeit
docker compose -f docker-compose.test.sqlsrv.yml logs -f sqlserver
```

Stop the test stack:

```bash
docker compose -f docker-compose.test.sqlsrv.yml down
```

Remove the test database volume:

```bash
docker compose -f docker-compose.test.sqlsrv.yml down -v
```

The test stack uses `.env.dev.sqlsrv.docker`. The SQL Server database and user are initialized by `docker/sqlsrv-init.sql`.

## Generate APP_KEY

For production, generate a real application key:

```bash
docker compose run --rm snipeit php artisan key:generate --show
```

Use the generated value as `APP_KEY`.

## Troubleshooting

Render the production Compose configuration:

```bash
APP_KEY=base64:test APP_URL=https://assets.example.com DB_HOST=10.0.0.10 DB_DATABASE=snipeit DB_USERNAME=snipeit DB_PASSWORD=secret docker compose config
```

Render the test Compose configuration:

```bash
docker compose -f docker-compose.test.sqlsrv.yml config
```

Confirm the built image exists locally:

```bash
docker images | grep snipe-it
```