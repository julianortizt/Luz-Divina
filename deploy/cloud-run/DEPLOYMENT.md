# Despliegue en Google Cloud Run + Cloud SQL MySQL

Este pipeline usa el `Dockerfile` del repo, construye la imagen con Cloud Build y despliega en Cloud Run conectando a MySQL mediante el socket de Cloud SQL.

> No subas claves ni JSON de service account al repo. Todo va en Secret Manager y GitHub Secrets.

## 1. Preparar Google Cloud

Con `gcloud` instalado y autenticado:

```powershell
gcloud auth login
gcloud config set project TU_PROJECT_ID
gcloud services enable run.googleapis.com cloudbuild.googleapis.com artifactregistry.googleapis.com secretmanager.googleapis.com sqladmin.googleapis.com iam.googleapis.com
gcloud artifacts repositories create luz-divina --repository-format=docker --location=us-central1
```

Crea una instancia **Cloud SQL for MySQL** y anota:

- `PROJECT:REGION:INSTANCE` (ej. `mi-proyecto:us-central1:luz-divina-db`)
- nombre de la BD: `luz_divina`
- usuario y contraseña

## 2. Secret Manager

Crea secretos con los valores reales:

```powershell
$project = "TU_PROJECT_ID"

"luzdivina" | gcloud secrets create luz-db-user --data-file=- --project $project
"TU_PASSWORD_BD" | gcloud secrets create luz-db-pass --data-file=- --project $project
"admin@tu-dominio.com" | gcloud secrets create luz-admin-email --data-file=- --project $project
"TU_PASSWORD_ADMIN" | gcloud secrets create luz-admin-password --data-file=- --project $project
"gsk_TU_KEY" | gcloud secrets create luz-groq-key --data-file=- --project $project
"https://TU_DOMINIO" | gcloud secrets create luz-app-url --data-file=- --project $project
"34000000000" | gcloud secrets create luz-whatsapp --data-file=- --project $project
```

Si un secreto ya existe, usa:

```powershell
echo -n "nuevo-valor" | gcloud secrets versions add luz-db-pass --data-file=- --project $project
```

## 3. Permisos

El service account de Cloud Build necesita, como mínimo:

- `roles/cloudbuild.builds.editor`
- `roles/run.admin`
- `roles/iam.serviceAccountUser`
- `roles/secretmanager.secretAccessor`
- `roles/cloudsql.client`

El service account que ejecuta Cloud Run necesita:

- `roles/secretmanager.secretAccessor`
- `roles/cloudsql.client`

## 4. GitHub Secrets

En GitHub → Settings → Secrets and variables → Actions, añade:

| Secret | Valor |
|---|---|
| `GCP_PROJECT` | ID del proyecto |
| `GCP_REGION` | `us-central1` |
| `CLOUDSQL_INSTANCE` | `PROJECT:REGION:INSTANCE` |
| `GCP_SA_KEY` | JSON del service account con permisos anteriores |

Al hacer push a `main`, el workflow `.github/workflows/deploy-cloud-run.yml` construye y despliega automáticamente.

## 5. Deploy manual alternativo

También puedes disparar el mismo pipeline desde local:

```powershell
gcloud builds submit --config cloudbuild.yaml --project TU_PROJECT_ID --substitutions="_REGION=us-central1,_CLOUDSQL_INSTANCE=PROJECT:REGION:INSTANCE"
```

## 6. Qué hace el contenedor

- Genera `config.php` desde variables de entorno.
- Usa `DB_SOCKET=/cloudsql/PROJECT:REGION:INSTANCE` para conectar a Cloud SQL.
- Importa `database.sql` de forma idempotente.
- Crea/actualiza el admin inicial con los secretos.
- Arranca Apache en el puerto que Cloud Run inyecta (`8080`).

## Limitaciones

- Cloud Run se configuró con `--max-instances=1` para conservar las sesiones PHP en archivos. Para escalar, migrar sesiones a Redis o Cloud SQL.
- Las subidas de logo son efímeras entre reinicios; para producción escalable, moverlas a Cloud Storage.
- El healthcheck público es `/robots.php`.
