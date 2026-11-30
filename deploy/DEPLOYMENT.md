# Despliegue con Docker + MySQL gestionado

Este proyecto **no se despliega directamente en Vercel**: Vercel no ofrece PHP oficialmente y este sistema necesita MySQL, sesiones PHP y subida de archivos. La opción soportada es un contenedor Docker con Apache + PHP 8.4 y una base MySQL gestionada.

## Qué hace el contenedor

Al arrancar, `deploy/entrypoint.sh`:

1. Crea directorios writables para sesiones y subidas.
2. Genera `config.php` desde variables de entorno (`deploy/generate-config.php`).
3. Importa `database.sql` de forma idempotente (`deploy/setup-db.php`).
4. Crea/actualiza el usuario administrador inicial.
5. Arranca Apache en el puerto que indique la plataforma (`PORT`).

> `config.php` no está en el repositorio. Se genera dentro del contenedor, así que no hay credenciales versionadas.

## Variables de entorno

| Variable | Descripción |
|---|---|
| `DATABASE_URL` | `mysql://usuario:password@host:3306/luz_divina`. Recomendado en Railway/Render. |
| `DB_HOST` / `DB_PORT` / `DB_NAME` / `DB_USER` / `DB_PASS` | Alternativa a `DATABASE_URL`. Railway también expone `MYSQLHOST`, `MYSQLPORT`, `MYSQLDATABASE`, `MYSQLUSER`, `MYSQLPASSWORD`. |
| `APP_URL` | URL pública. Si falta, se usa el dominio que expone la plataforma. |
| `ADMIN_EMAIL` / `ADMIN_PASSWORD` | Admin inicial. **Cámbialos en producción.** |
| `GROQ_API_KEY` | Clave de Groq para el asistente IA. Opcional. |
| `WHATSAPP_NUMBER` | Número solo dígitos con código de país. |
| `ENABLED_LANGS` | `es` por defecto. Ejemplo: `es,en,pt`. |
| `COOKIE_NOTICE_ENABLED` | `true`/`false`. |
| `ENABLED_MODULES` / `DISABLED_MODULES` | Listas separadas por coma para ajustar módulos. |

## Railway

1. Entra en https://railway.app y crea un proyecto desde `https://github.com/julianortizt/Luz-Divina`.
2. Railway detectará `Dockerfile` y `railway.toml`.
3. Añade un servicio **MySQL** al mismo proyecto.
4. En el servicio web, añade variables:
   - `DATABASE_URL` desde el servicio MySQL (o las variables `MYSQL*` que Railway inyecta).
   - `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `GROQ_API_KEY`, `WHATSAPP_NUMBER`, `APP_URL`.
5. Genera el dominio público en Settings → Networking.
6. Healthcheck configurado: `/robots.php`.

> Si el CLI está autorizado: `railway login`, `railway link`, `railway up`.

## Render

1. Crea una base MySQL en Render o usa una externa.
2. Crea un **Web Service** desde el repo, tipo **Docker**, `Dockerfile` en la raíz.
3. Healthcheck: `/robots.php`.
4. Añade variables de entorno con `DATABASE_URL` (o `DB_*`), `ADMIN_EMAIL`, `ADMIN_PASSWORD`, `GROQ_API_KEY`, `APP_URL`.
5. Si usas `render.yaml`, Render pedirá los secretos marcados con `sync: false`.

> Monta un disco persistente en `/var/www/html/assets/img/uploads` y `/var/sessions` si quieres conservar logos y sesiones entre redeploys.

## Local con Docker Compose

```powershell
copy .env.example .env
docker compose up --build
```

Abre `http://localhost:8080`. El admin se crea con `ADMIN_EMAIL` / `ADMIN_PASSWORD` del `.env`.

## Importante

- Usa una sola instancia web mientras las sesiones sean archivos locales. Para varias instancias, migrar sesiones a Redis.
- La subida de logos depende del volumen persistente en producción.
- Elimina cualquier instalador público del servidor; en Docker no hace falta `install.php`.
