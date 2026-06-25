# Boty Connect Open CRM

CRM autohospedado para una sola empresa, construido sobre la API pública de
Boty Connect.

La aplicación incluye autenticación, modo simulado, conexión coexistencial,
números, plantillas, campañas, mensajes, créditos y recepción de webhooks.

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
make setup
```

Servicios disponibles:

- Frontend: <http://localhost:3000>
- Backend: <http://localhost:8000>
- API health: <http://localhost:8000/api/health>

Al abrir el frontend:

1. Crea la cuenta administradora de la empresa.
2. Ingresa a Configuración.
3. Mantén el modo `fake` para recorrer el sistema sin tráfico externo.
4. Cambia a `live` únicamente cuando tengas una API key válida.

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

La API key y el signing secret de Boty Connect se guardan cifrados en Laravel.
Nuxt nunca recibe esos valores; solo consulta si están configurados.

## Integración con Boty Connect

La configuración por defecto utiliza:

```env
BOTYCONNECT_BASE_URL=https://api.botyconnect.com/api/v1/botyconnect
BOTYCONNECT_TIMEOUT=30
BOTYCONNECT_WEBHOOK_TOLERANCE=300
```

El endpoint público para webhooks se muestra en la pantalla Configuración. El
backend valida:

- `X-Botyconnect-Event-Id`
- `X-Botyconnect-Timestamp`
- `X-Botyconnect-Signature`

La firma esperada es HMAC SHA-256 de `timestamp + "." + raw_body`.

## Documentación

- [Plan técnico](./docs/PLAN.md)
- [Guía operativa](./docs/OPERACION.md)

## Licencia

MIT. Consulta [LICENSE](./LICENSE).
