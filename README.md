# Boty Connect Open CRM

Starter kit open source para construir un CRM de WhatsApp sobre Boty Connect.

## Stack

- Backend: Laravel 13 y PHP 8.3.
- Frontend: Nuxt 4 y Tailwind CSS.
- Infraestructura local: Docker Compose, MySQL 8.4 y Redis 7.

## Estructura

```text
.
├── backend/      # API Laravel
├── frontend/     # Aplicación Nuxt
└── compose.yml   # Entorno local completo
```

## Inicio rápido con Docker

```bash
cp .env.example .env
cp backend/.env.example backend/.env
docker compose run --rm backend php artisan key:generate
docker compose up --build
```

Servicios disponibles:

- Frontend: <http://localhost:3000>
- Backend: <http://localhost:8000>
- API health: <http://localhost:8000/api/health>

Para detener los servicios:

```bash
docker compose down
```

Para borrar también los datos locales:

```bash
docker compose down -v
```

## Desarrollo sin Docker

Backend:

```bash
cd backend
cp .env.example .env
composer install
php artisan key:generate
php artisan migrate
php artisan serve
```

Frontend:

```bash
cd frontend
cp .env.example .env
npm install
npm run dev
```

## Seguridad

Los archivos `.env` están ignorados por Git. No publiques API keys, tokens de
Meta, credenciales SMTP ni claves privadas. Cada instalación debe generar su
propio `APP_KEY`.

## Licencia

MIT. Consulta [LICENSE](./LICENSE).
