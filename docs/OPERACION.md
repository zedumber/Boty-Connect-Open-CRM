# Guía operativa

Esta instalación corresponde a una sola empresa. No usa tenants ni planes SaaS.

## Instalación

```bash
make setup
```

El comando:

1. crea los archivos locales de entorno;
2. construye las imágenes;
3. genera una clave privada de Laravel;
4. inicia MySQL, Redis, backend, colas y frontend;
5. ejecuta las migraciones automáticamente.

Abre `http://localhost:3000` y completa:

1. creación de la cuenta administradora;
2. configuración de Boty Connect;
3. conexión del número de WhatsApp;
4. registro del webhook.

## Modo demostración

Es el modo inicial. Todas las pantallas funcionan con información simulada y no
se realizan peticiones hacia Boty Connect.

## Modo operativo

Antes de activarlo:

- configura un dominio HTTPS para el backend;
- establece `PUBLIC_BACKEND_URL` con ese dominio;
- establece `PUBLIC_FRONTEND_URL` con el dominio del panel;
- cambia `APP_ENV=production` y `APP_DEBUG=false`;
- introduce la API key de la empresa;
- guarda la configuración;
- pulsa `Verificar conexión`;
- conecta el número;
- registra el webhook desde la pantalla Eventos técnicos.

La URL del webhook debe ser pública y HTTPS.

## Operación diaria

```bash
make up
make logs
make down
```

## Copias de seguridad

Respaldar:

- volumen MySQL;
- archivo `backend/.env`;
- cualquier almacenamiento de archivos que se incorpore.

El `APP_KEY` de Laravel es necesario para descifrar la API key y el secreto de
webhooks almacenados en la base de datos. No debe cambiarse después de guardar
credenciales.

## Actualizaciones

```bash
git pull
docker compose build
docker compose up -d
docker compose exec backend php artisan migrate --force
```
