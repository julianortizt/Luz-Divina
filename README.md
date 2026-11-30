# Luz Divina Consultas Espirituales

Sitio web espiritual para lectura de baraja española, con tienda/ecommerce básico, reservas, contacto, asistente IA, multiidioma y panel de administración. Diseñado para **hosting compartido de Hostinger** (PHP + MySQL), sin Node.js en runtime.

## Stack compatible con Hostinger (shared hosting)
- **Frontend:** HTML5, CSS3, JavaScript vanilla (moderno, rápido, sin build obligatorio)
- **Backend:** PHP 8+ (compatible con hosting compartido)
- **Base de datos:** MySQL / MariaDB
- **Asistente IA:** endpoint PHP `api/chat.php` que llama a la API de Groq si configuras `groq_api_key` (fallback local si no hay clave)
- **Traducción multiidioma:** sistema i18n por archivos `lang/*.json` + selector ES/EN/PT/FR/IT

## Funcionalidades incluidas
- Página de inicio con eslogan, estética espiritual/angelical, secciones y CTA
- Servicios espirituales y reservas
- Tienda con carrito (localStorage) y checkout/pedido
- Botón flotante de WhatsApp
- Asistente espiritual (chat)
- Panel admin: dashboard, pedidos, reservas, productos, servicios, contactos, ajustes
- Plantilla de instalador `install.example.php` (cópiala como `install.php`, instala y elimínala)
- SQL base: `database.sql`

## Estructura
```text
/
├─ admin/               # Panel backend
├─ api/                 # Endpoints (chat, contacto)
├─ assets/              # CSS, JS, imágenes
├─ includes/            # bootstrap, header, footer
├─ lang/                # Traducciones ES/EN/PT/FR/IT
├─ deploy/              # Entrypoint, generación de config y guía Docker
├─ Dockerfile           # Apache + PHP 8.4 para Railway/Render
├─ docker-compose.yml   # Desarrollo local con MySQL
├─ config.example.php   # Plantilla de configuración (copiar a config.php)
├─ database.sql         # Esquema y datos iniciales
├─ install.example.php  # Plantilla del instalador (copiar a install.php)
├─ index.php            # Inicio
├─ services.php         # Servicios
├─ shop.php             # Tienda
├─ cart.php             # Carrito + checkout
├─ booking.php          # Reservas
├─ about.php            # Sobre nosotros
└─ contact.php          # Contacto
```

> **Seguridad:** `config.php`, `install.php`, `_chk2.php`, `/data/` y `/assets/img/uploads/` están excluidos por `.gitignore`. Usa `config.example.php` e `install.example.php` como plantillas; nunca subas credenciales reales.

## Instalación en Hostinger (compartido)
1. **Sube los archivos** al `public_html` (o subcarpeta) desde el Administrador de Archivos o FTP.
2. Crea una base de datos MySQL en hPanel (Base de datos MySQL) y anota host, nombre, usuario y contraseña.
3. Copia `install.example.php` como `install.php` y entra a `https://tu-dominio.com/install.php`.
4. Completa los datos de BD, WhatsApp, admin y (opcional) Groq API key.
5. Pulsa **Instalar / Configurar**.
6. Inicia sesión en `https://tu-dominio.com/admin/login.php`.
7. **Elimina `install.php`** por seguridad.

## Configuración manual (alternativa)
1. Copia `config.example.php` como `config.php` y edita credenciales de BD, WhatsApp y claves.
2. Importa `database.sql` en phpMyAdmin.
3. Crea/actualiza el admin con hash de contraseña (el instalador lo hace automáticamente).

## Configurar WhatsApp
- En `config.php` o Admin > Ajustes:
  - `whatsapp_number`: solo dígitos con código país (España: `34...`)
  - `whatsapp_message`: mensaje inicial

## Configurar precios
- En Admin > Ajustes > **Tienda y precios** puedes marcar **Ocultar precios en el sitio**.
- Cuando está activo, en portada, servicios, tienda y carrito se muestra el texto configurado (por defecto `Consultar precio`) en lugar del importe.
- Los pedidos siguen guardando el precio real en la base de datos para gestionarlo desde Admin > Pedidos.

## Configurar botones flotantes
- En Admin > Ajustes > **Botones flotantes** elige la esquina de WhatsApp, Messenger y Chat IA por separado.
- Los botones que comparten esquina se apilan automáticamente sin superponerse; el campo **Pila** define el orden (1 = más cerca de la esquina).
- El botón de Messenger solo aparece si **Activar chat Messenger** está marcado y hay un usuario/enlace de Messenger o una URL de Facebook configurada.

## Configurar Asistente IA
- En Admin > Ajustes, agrega tu `groq_api_key` de Groq.
- El endpoint `api/chat.php` usa `https://api.groq.com/openai/v1/chat/completions`.
- Modelo por defecto: `llama-3.3-70b-versatile`.
- Si no hay API key, responde con fallback espiritual básico (sin IA externa).

## Multiidioma / Traducción simultánea
- Selector de idioma en el header (ES/EN/PT/FR/IT).
- Textos de interfaz en `lang/*.json`.
- Contenido de productos/servicios tiene campos por idioma en BD.
- Para “traducción simultánea” automática total de contenido dinámico personalizado, se recomienda integrar una API de traducción (DeepL/Google) en una fase posterior; la base multiidioma ya está preparada.

## Seguridad recomendada (producción)
- Usa una contraseña admin fuerte y cámbiala en cuanto instales.
- Eliminar `install.php` tras instalar.
- Usar HTTPS (SSL en Hostinger).
- Configurar permisos adecuados en `config.php`.
- Añadir protección anti-spam (reCAPTCHA/honeypot) y rate limit al chat/contacto.
- Validar y sanear entradas adicionales según necesidades legales/GDPR.

## Personalización rápida
- Colores/estilo: `assets/css/style.css`
- Textos: `lang/*.json`
- Logo/nombre: `includes/header.php` y `config.php`
- Imágenes: URLs en BD o assets locales

## Despliegue gratuito (InfinityFree)

Si necesitas **PHP + MySQL gratis**, usa InfinityFree. Genera un ZIP limpio con:

```powershell
powershell -ExecutionPolicy Bypass -File deploy\free-hosting\build-package.ps1
```

El paquete incluye `config.php` e `install.php` sanitizados, `database-import.sql` y `INSTRUCCIONES.txt`. Guía completa: [`deploy/free-hosting/DEPLOYMENT.md`](deploy/free-hosting/DEPLOYMENT.md).

Deploy por FTP desde un archivo local `.ftp` (plantilla en `deploy/free-hosting/ftp.example`):

```powershell
powershell -ExecutionPolicy Bypass -File deploy\free-hosting\deploy-ftp.ps1 -AccessFile C:\Users\Julian\Desktop\.ftp
```


> Vercel, GitHub Pages y Cloud SQL no son opciones gratuitas válidas para este sistema completo.

## Despliegue Docker (Cloud Run / Railway / Render)

Vercel no ejecuta PHP de forma oficial; para el sistema completo usa Docker con Apache + PHP 8.4 y MySQL gestionado:

- `Dockerfile`, `docker-compose.yml`, `cloudbuild.yaml`, `railway.toml`, `render.yaml` y `.env.example` están en la raíz.
- `config.php` se genera automáticamente desde variables de entorno al arrancar.
- La base se inicializa con `database.sql` de forma idempotente.
- Healthcheck: `/robots.php`.
- Guía Docker general: [`deploy/DEPLOYMENT.md`](deploy/DEPLOYMENT.md).
- Guía Google Cloud Run: [`deploy/cloud-run/DEPLOYMENT.md`](deploy/cloud-run/DEPLOYMENT.md).

```powershell
copy .env.example .env
docker compose up --build
```

## Nota sobre pagos
El checkout crea pedidos en BD y se coordina pago/envío por contacto/WhatsApp. Para pagos automáticos (Stripe/PayPal/Redsys), integrar pasarela en una fase siguiente.
