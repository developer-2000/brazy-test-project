## Первый запуск после клонирования

Требования: установленный Docker Desktop (Windows/macOS) либо Docker Engine + Compose v2 (Linux).
После клонирования репозитория — в основном каталоге команды:

```bash
cp .env.example .env

DB_HOST=db
DB_PORT=3306
DB_DATABASE=brazy_test
DB_USERNAME=root
DB_PASSWORD=
```

```bash
docker compose build
docker compose up -d
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
```

