# Despliegue gratis: InfinityFree (PHP + MySQL)

Vercel y GitHub Pages no ejecutan este sistema. Cloud Run tiene capa gratuita, pero **Cloud SQL no es gratis**. Para un despliegue realmente gratuito usa alojamiento compartido con PHP y MySQL: **InfinityFree** ofrece PHP 8.4, MySQL 8.0 / MariaDB 11.4, SSL gratuito, subdomain y `.htaccess`, sin tarjeta y sin fecha de caducidad.

## 1. Generar el paquete limpio

En PowerShell, desde la raíz del repo:

```powershell
powershell -ExecutionPolicy Bypass -File deploy\free-hosting\build-package.ps1
```

Se crea `luz-divina-infinityfree.zip` en la raíz. El ZIP **no incluye** `config.php` real, `install.php` real, `_chk2.php`, `.git`, `.env`, `data/` ni subidas. En su lugar incluye un `config.php` con valores de ejemplo y un `install.php` sanitizado.

### Deploy automático por FTP

Copia `deploy/free-hosting/ftp.example` como `.ftp` en tu escritorio, rellena tus datos y ejecuta:

```powershell
powershell -ExecutionPolicy Bypass -File deploy\free-hosting\deploy-ftp.ps1 -AccessFile C:\Users\Julian\Desktop\.ftp
```

El script sube el ZIP extraído, ejecuta el instalador si incluyes los datos de BD, borra `install.php` y verifica las URLs principales. No imprime contraseñas.

## 2. Crear cuenta y base de datos

1. Regístrate en https://www.infinityfree.com.
2. Crea un sitio con el subdominio gratuito o conecta tu dominio.
3. En el panel, entra en **MySQL Databases**.
4. Crea una base de datos. Anota exactamente:
   - DB Host (ej. `sqlxxx.infinityfree.com`)
   - DB Name (el panel puede prefijarlo, ej. `if0_12345678_luzdivina`)
   - DB User (ej. `if0_12345678`)
   - DB Password
5. Abre **phpMyAdmin** para esa base e importa `database-import.sql` desde el ZIP.

> `database-import.sql` es igual que `database.sql` pero sin `CREATE DATABASE` ni `USE`, porque en hosting compartido la base ya la crea el panel.

## 3. Subir los archivos

1. Abre el **File Manager** de InfinityFree o conecta por FTP.
2. Entra en la carpeta `htdocs` (o la carpeta pública del sitio).
3. Sube **todo el contenido del ZIP** a esa carpeta, no la carpeta ZIP completa.
4. Edita `config.php` con los datos reales de la base y tu URL pública:

```php
'app_url' => 'https://tu-subdominio.infinityfreeapp.com',
'db_host' => 'sqlxxx.infinityfree.com',
'db_port' => 3306,
'db_name' => 'if0_12345678_luzdivina',
'db_user' => 'if0_12345678',
'db_pass' => 'tu_password_real',
'admin_email' => 'tu-email-real',
'admin_password' => 'tu-password-admin-seguro',
'whatsapp_number' => '34000000000',
```

5. Activa **Free SSL** en el panel y usa `https://`.

## 4. Instalar el administrador (opcional)

Si importaste `database-import.sql`, puedes crear el admin de dos formas:

- **Recomendada:** visita `https://TU_DOMINIO/install.php`, completa el formulario con los mismos datos de BD y un password admin seguro. Luego **elimina `install.php`**.
- Si el instalador no puede crear la BD porque el panel ya la creó, no pasa nada: el instalador ignora ese error y continúa con `USE`.

También puedes dejar `install.php` fuera del sitio y crear el admin directamente en phpMyAdmin con `password_hash()`, pero el formulario es más fácil.

## 5. Verificación

Comprueba estas URLs:

- `/` → HOME
- `/admin/login.php` → login
- `/robots.txt` y `/sitemap.xml` → SEO dinámico
- `/services.php`, `/shop.php`, `/booking.php`, `/contact.php`
- `/api/chat.php` → asistente IA (con Groq si configuras la clave; si no, usa respuesta fallback)

## 6. Seguridad y límites

- Borra `install.php` después de instalar.
- Nunca subas `config.php` con credenciales a GitHub.
- El plan gratuito no incluye correo electrónico; para formularios puedes usar WhatsApp o un servicio externo.
- Las subidas de imágenes se guardan en `assets/img/uploads/`; en planes gratuitos pueden ser efímeras o limitadas.
- La sesión PHP usa archivos locales: mantén una sola instancia.
- InfinityFree tiene límite aproximado de 50.000 hits/día y 5 GB de disco; suficiente para un sitio espiritual pequeño.

## Solución rápida de errores

| Error | Causa probable | Solución |
|---|---|---|
| `No such database` | DB Name copiado mal | Copia el nombre exacto desde el panel, incluido el prefijo `if0_...`. |
| `Access denied` | Usuario/contraseña incorrectos | Copia usuario y password desde **MySQL Databases**. |
| Página en blanco | `config.php` con placeholders | Edita `config.php` con datos reales. |
| `Call to undefined function e()` | Instalador antiguo | Usa el `install.php` generado por el script; ya incluye el helper. |
| Error al importar SQL | Estás usando `database.sql` | Importa `database-import.sql`. |
