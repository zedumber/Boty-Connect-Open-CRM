# Plan de implementación — Boty Connect Open CRM

## Objetivo

Construir un CRM autohospedado para una sola empresa que consuma exclusivamente
la API pública de Boty Connect.

El repositorio no incluye la infraestructura interna de Meta, créditos, tenants,
números ni procesamiento de campañas de Boty Connect. Laravel actúa como backend
seguro y Nuxt como interfaz de usuario.

## Arquitectura

```text
Nuxt 4
   │
   │ API propia + token de sesión
   ▼
Laravel 13
   ├── autenticación de la empresa
   ├── configuración global cifrada
   ├── cliente Boty Connect
   ├── persistencia CRM local
   └── recepción de webhooks HMAC
          │
          ▼
Boty Connect API pública
```

La API key de Boty Connect nunca llega al navegador.

## Modos de operación

- `fake`: respuestas simuladas y deterministas. No realiza tráfico externo.
- `live`: consume `https://api.botyconnect.com/api/v1/botyconnect`.

El modo `live` debe habilitarse explícitamente desde configuración y requiere una
API key válida.

## Alcance de la versión 1

### Autenticación

- Registro del primer usuario.
- Login y logout por token.
- Consulta del usuario autenticado.
- El registro público se cierra después de crear el administrador.

### Configuración

- URL base de la API.
- API key cifrada en base de datos.
- Signing secret de webhooks cifrado.
- Selector `fake/live`.
- Indicador de configuración completa.

### Integración Boty Connect

- Health check autenticado.
- Generar enlace de conexión coexistencial.
- Listar números conectados.
- Consultar detalle de un número.
- Listar plantillas aprobadas.
- Consultar saldo y movimientos de créditos.
- Crear, listar, consultar y cancelar campañas.
- Consultar destinatarios de campañas.
- Enviar mensajes individuales.

### Webhooks

- Un endpoint público global para la empresa.
- Verificación HMAC SHA-256.
- Rechazo de timestamps antiguos.
- Deduplicación mediante `X-Botyconnect-Event-Id`.
- Persistencia de eventos para auditoría.

### Frontend

- Login y registro.
- Layout privado con navegación.
- Dashboard.
- Números y conexión coexistencial.
- Plantillas.
- Créditos.
- Campañas.
- Mensajes individuales.
- Historial de webhooks.
- Configuración.

## Estructura backend

```text
app/
├── Contracts/BotyConnect/
├── Http/Controllers/Api/
├── Http/Requests/
├── Http/Resources/
├── Models/
└── Services/BotyConnect/
```

Los controladores coordinan peticiones. La comunicación y reglas de integración
viven en servicios y clientes especializados.

## Seguridad

- Credenciales con casts `encrypted`.
- Bearer tokens locales mediante Laravel Sanctum.
- Idempotency keys en todas las escrituras hacia Boty Connect.
- Firma HMAC calculada sobre `timestamp + "." + raw_body`.
- Comparación de firma en tiempo constante.
- API key y signing secret excluidos de respuestas JSON.
- Modo fake activado por defecto.

## Fases

- [x] Fase 0: monorepo Laravel, Nuxt, Tailwind y Docker.
- [x] Fase 1: autenticación y configuración cifrada.
- [x] Fase 2: cliente HTTP/fake y endpoints de integración.
- [x] Fase 3: interfaz Nuxt privada.
- [x] Fase 4: webhooks y persistencia de eventos.
- [x] Fase 5: pruebas, build y documentación.

## Criterios de aceptación

- El proyecto funciona sin una API key usando modo fake.
- Ninguna credencial se expone en Nuxt o respuestas de configuración.
- Todas las rutas privadas exigen autenticación.
- Las operaciones live usan Bearer token e idempotencia.
- Los webhooks inválidos son rechazados.
- Backend tests y frontend build terminan correctamente.

## Resultado de ejecución

- Laravel Sanctum configurado para autenticación por token.
- Configuración Boty Connect global y cifrada.
- Cliente fake y cliente live implementados.
- Adaptadores para cuentas, coexistencia, plantillas, campañas, mensajes,
  créditos y endpoints webhook.
- Validación HMAC, tolerancia temporal y deduplicación de eventos.
- Panel Nuxt con login, registro y todas las vistas del alcance.
- 9 pruebas backend aprobadas con 19 aserciones.
- Build de producción de Nuxt aprobado.
- Configuración de Docker Compose validada.
