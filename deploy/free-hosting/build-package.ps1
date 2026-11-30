param(
  [string]$Output = 'luz-divina-infinityfree.zip'
)

$ErrorActionPreference = 'Stop'

$root = (Resolve-Path (Join-Path $PSScriptRoot '..\..')).Path
$stage = Join-Path ([System.IO.Path]::GetTempPath()) ('luzdivina-free-' + [guid]::NewGuid().ToString('N'))
New-Item -ItemType Directory -Force -Path $stage | Out-Null

try {
  # Directorios del sitio. Se excluyen data/ y assets/img/uploads/.
  foreach ($dir in @('admin', 'api', 'assets', 'includes', 'lang')) {
    $src = Join-Path $root $dir
    if (Test-Path -LiteralPath $src) {
      Copy-Item -LiteralPath $src -Destination (Join-Path $stage $dir) -Recurse -Force
    }
  }

  # PHP de la raíz, salvo credenciales/depuración.
  Get-ChildItem -LiteralPath $root -File -Filter '*.php' | Where-Object {
    $_.Name -notin @('config.php', 'install.php', '_chk2.php')
  } | ForEach-Object {
    Copy-Item -LiteralPath $_.FullName -Destination (Join-Path $stage $_.Name) -Force
  }

  # Archivos estáticos y de soporte.
  foreach ($name in @('.htaccess', 'database.sql', 'config.example.php', 'install.example.php', 'README.md', 'fondo celestial.jpg', 'san miguel.jpg')) {
    $src = Join-Path $root $name
    if (Test-Path -LiteralPath $src) {
      Copy-Item -LiteralPath $src -Destination (Join-Path $stage $name) -Force
    }
  }

  # config.php sanitizado: el usuario debe editarlo con sus datos reales.
  Copy-Item -LiteralPath (Join-Path $root 'config.example.php') -Destination (Join-Path $stage 'config.php') -Force

  # Instalador sanitizado: ya no depende de bootstrap.php para e().
  Copy-Item -LiteralPath (Join-Path $root 'install.example.php') -Destination (Join-Path $stage 'install.php') -Force

  # SQL listo para importar en phpMyAdmin de hosting compartido.
  $sqlPath = Join-Path $root 'database.sql'
  $sql = [System.Text.Encoding]::UTF8.GetString([System.IO.File]::ReadAllBytes($sqlPath))
  if ($sql.Length -gt 0 -and $sql[0] -eq [char]0xFEFF) { $sql = $sql.Substring(1) }
  $regexOptions = [System.Text.RegularExpressions.RegexOptions]::IgnoreCase -bor [System.Text.RegularExpressions.RegexOptions]::Singleline
  $sql = [regex]::Replace($sql, 'CREATE DATABASE.*?;\s*', '', $regexOptions)
  $sql = [regex]::Replace($sql, 'USE\s+.*?;\s*', '', $regexOptions)
  $utf8NoBom = New-Object System.Text.UTF8Encoding($false)
  [System.IO.File]::WriteAllText((Join-Path $stage 'database-import.sql'), $sql, $utf8NoBom)

  $instructions = @'
INSTRUCCIONES RAPIDAS - LUZ DIVINA (INFINITYFREE / PHP GRATIS)
=============================================================

1. Crea una cuenta en https://www.infinityfree.com y un sitio web.
2. En MySQL Databases crea una base de datos y copia: DB Host, DB Name, DB User y DB Password.
3. Abre phpMyAdmin e importa database-import.sql.
4. Sube TODO el contenido de este ZIP a la carpeta publica (htdocs).
5. Edita config.php con tus datos reales:
   - app_url: https://TU_DOMINIO
   - db_host / db_port / db_name / db_user / db_pass
   - admin_email / admin_password
   - whatsapp_number (solo digitos, con codigo de pais)
6. Opcional: abre /install.php, completa el formulario y BORRA install.php.
7. Activa SSL gratis en el panel y verifica:
   /, /admin/login.php, /services.php, /shop.php, /booking.php, /robots.txt

NO subas config.php con credenciales a GitHub.
NO dejes install.php en el servidor despues de instalar.

Guia completa: deploy/free-hosting/DEPLOYMENT.md
'@
  [System.IO.File]::WriteAllText((Join-Path $stage 'INSTRUCCIONES.txt'), $instructions, $utf8NoBom)

  # Blindaje: elimina cualquier copia accidental de datos/subidas.
  foreach ($relative in @('assets\img\uploads', 'uploads', 'data')) {
    $target = Join-Path $stage $relative
    if (Test-Path -LiteralPath $target) {
      Remove-Item -LiteralPath $target -Recurse -Force
    }
  }

  if ([System.IO.Path]::IsPathRooted($Output)) {
    $outFull = $Output
  } else {
    $outFull = Join-Path $root $Output
  }
  $outDir = Split-Path -Parent $outFull
  if ($outDir -and -not (Test-Path -LiteralPath $outDir)) {
    New-Item -ItemType Directory -Force -Path $outDir | Out-Null
  }
  if (Test-Path -LiteralPath $outFull) {
    Remove-Item -LiteralPath $outFull -Force
  }

  Get-ChildItem -LiteralPath $stage -Force | Compress-Archive -DestinationPath $outFull -CompressionLevel Optimal

  Write-Host "Paquete listo: $outFull"
  Write-Host "Incluye config.php e install.php SANITIZADOS. Editalos antes de usarlos."
}
finally {
  if (Test-Path -LiteralPath $stage) {
    Remove-Item -LiteralPath $stage -Recurse -Force
  }
}
