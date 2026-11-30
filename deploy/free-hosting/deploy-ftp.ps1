param(
  [Parameter(Mandatory = $true)]
  [string]$AccessFile,
  [string]$ZipPath = 'luz-divina-infinityfree.zip',
  [switch]$SkipInstall
)

$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '..\..')).Path
$browserUa = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36'

function Read-AccessFile([string]$path) {
  $values = @{}
  foreach ($line in [System.IO.File]::ReadAllLines($path)) {
    $trimmed = $line.Trim()
    if ($trimmed -eq '' -or $trimmed.StartsWith('#') -or $trimmed.StartsWith(';')) { continue }
    $idx = $trimmed.IndexOf('=')
    if ($idx -lt 1) { continue }
    $key = $trimmed.Substring(0, $idx).Trim().ToUpperInvariant()
    $values[$key] = $trimmed.Substring($idx + 1).Trim()
  }
  return $values
}

function Require-Key($cfg, [string]$key) {
  if (-not $cfg.ContainsKey($key) -or [string]::IsNullOrWhiteSpace([string]$cfg[$key])) {
    throw "Falta $key en el archivo de acceso"
  }
  return [string]$cfg[$key]
}

function Invoke-Curl([string[]]$curlArgs, [string]$what) {
  $output = & curl.exe @curlArgs 2>&1
  if ($LASTEXITCODE -ne 0) {
    $safe = ($output | Out-String).Trim()
    throw "Error al $what`: $safe"
  }
  return ($output | Out-String).Trim()
}

function Encode-RemotePath([string]$relativePath) {
  $parts = $relativePath -split '/'
  return (($parts | ForEach-Object { [uri]::EscapeDataString($_) }) -join '/')
}

function Get-InfinityCookie([string]$url) {
  if (-not (Get-Command node -ErrorAction SilentlyContinue)) { return '' }
  $solver = Join-Path $PSScriptRoot 'solve-cookie.js'
  if (-not (Test-Path -LiteralPath $solver)) { return '' }
  $value = & node $solver $url 2>$null
  if ($LASTEXITCODE -eq 0 -and [string]$value -match '^[a-f0-9]{16,}$') { return ([string]$value).Trim() }
  return ''
}

$cfg = Read-AccessFile $AccessFile

$ftpHost = Require-Key $cfg 'FTP_HOST'
$ftpUser = Require-Key $cfg 'FTP_USER'
$ftpPass = Require-Key $cfg 'FTP_PASS'
$ftpDir = if ($cfg.ContainsKey('FTP_DIR')) { ([string]$cfg['FTP_DIR']).Trim().TrimEnd('/') } else { '/htdocs' }
if ($ftpDir -and -not $ftpDir.StartsWith('/')) { $ftpDir = '/' + $ftpDir }
$ftpPort = if ($cfg.ContainsKey('FTP_PORT')) { [int]$cfg['FTP_PORT'] } else { 21 }
$ftpSsl = $cfg.ContainsKey('FTP_SSL') -and ([string]$cfg['FTP_SSL']).ToLowerInvariant() -eq 'true'
$scheme = if ($ftpSsl) { 'ftps' } else { 'ftp' }
$authority = if ($ftpPort -eq 21) { $ftpHost } else { "$ftpHost`:$ftpPort" }
$siteUrl = ([string](Require-Key $cfg 'SITE_URL')).TrimEnd('/')
$antiCookie = Get-InfinityCookie $siteUrl
$cookieArgs = if ($antiCookie) { @('-b', "__test=$antiCookie") } else { @() }

if ([System.IO.Path]::IsPathRooted($ZipPath)) { $zipFull = $ZipPath } else { $zipFull = Join-Path $root $ZipPath }
if (-not (Test-Path -LiteralPath $zipFull)) {
  Write-Host 'Generando ZIP sanitizado...'
  & powershell -NoProfile -ExecutionPolicy Bypass -File (Join-Path $PSScriptRoot 'build-package.ps1') | Out-Host
}
if (-not (Test-Path -LiteralPath $zipFull)) { throw "No existe el ZIP: $zipFull" }

$stage = Join-Path ([System.IO.Path]::GetTempPath()) ('luzdivina-upload-' + [guid]::NewGuid().ToString('N'))
New-Item -ItemType Directory -Force -Path $stage | Out-Null

try {
  Add-Type -AssemblyName System.IO.Compression.FileSystem
  [System.IO.Compression.ZipFile]::ExtractToDirectory($zipFull, $stage)

  $files = @(Get-ChildItem -LiteralPath $stage -File -Recurse)
  Write-Host "Subiendo $($files.Count) archivos a $ftpHost$ftpDir ..."

  $i = 0
  foreach ($file in $files) {
    $i++
    $relative = $file.FullName.Substring($stage.Length + 1).Replace('\', '/')
    # config.php se genera con los datos reales al ejecutar install.php.
    # Subir la plantilla sanitizada lo sobrescribe y rompe el sitio.
    if ($relative -eq 'config.php') { continue }
    # En despliegues normales no se sube el instalador: ya no debe existir en el servidor.
    if ($SkipInstall -and $relative -eq 'install.php') { continue }
    $remote = Encode-RemotePath $relative
    $url = "${scheme}://$authority$ftpDir/$remote"
    $curlArgs = @('--silent', '--show-error', '--fail', '--ftp-create-dirs')
    if ($ftpSsl) { $curlArgs += '--ssl-reqd' }
    $curlArgs += @('--user', "$ftpUser`:$ftpPass", '--upload-file', $file.FullName, $url)
    [void](Invoke-Curl $curlArgs "subir $relative")
    if ($i % 10 -eq 0) { Write-Host "  $i/$($files.Count)" }
  }
  Write-Host "Upload completado: $($files.Count) archivos"

  if (-not $SkipInstall -and $cfg.ContainsKey('DB_NAME')) {
    Write-Host 'Ejecutando instalador remoto...'
    $postPairs = [ordered]@{
      app_name          = 'Luz Divina Consultas Espirituales'
      db_host           = if ($cfg.ContainsKey('DB_HOST')) { [string]$cfg['DB_HOST'] } else { '' }
      db_port           = if ($cfg.ContainsKey('DB_PORT')) { [string]$cfg['DB_PORT'] } else { '3306' }
      db_name           = [string]$cfg['DB_NAME']
      db_user           = if ($cfg.ContainsKey('DB_USER')) { [string]$cfg['DB_USER'] } else { $ftpUser }
      db_pass           = if ($cfg.ContainsKey('DB_PASS')) { [string]$cfg['DB_PASS'] } else { $ftpPass }
      whatsapp_number   = if ($cfg.ContainsKey('WHATSAPP_NUMBER')) { [string]$cfg['WHATSAPP_NUMBER'] } else { '34000000000' }
      whatsapp_message  = if ($cfg.ContainsKey('WHATSAPP_MESSAGE')) { [string]$cfg['WHATSAPP_MESSAGE'] } else { 'Hola, deseo reservar una consulta espiritual en Luz Divina.' }
      admin_email       = Require-Key $cfg 'ADMIN_EMAIL'
      admin_password    = Require-Key $cfg 'ADMIN_PASSWORD'
      groq_api_key      = if ($cfg.ContainsKey('GROQ_API_KEY')) { [string]$cfg['GROQ_API_KEY'] } else { '' }
      groq_model        = if ($cfg.ContainsKey('GROQ_MODEL')) { [string]$cfg['GROQ_MODEL'] } else { 'llama-3.3-70b-versatile' }
      default_lang      = if ($cfg.ContainsKey('DEFAULT_LANG')) { [string]$cfg['DEFAULT_LANG'] } else { 'es' }
    }

    $postArgs = @('--silent', '--show-error', '--fail', '-L', '--http1.1', '--user-agent', $browserUa) + $cookieArgs + @('-X', 'POST')
    foreach ($key in $postPairs.Keys) {
      $postArgs += @('--data-urlencode', "$key=$($postPairs[$key])")
    }
    $postArgs += "$siteUrl/install.php"
    $installOutput = Invoke-Curl $postArgs 'instalar'
    $installOk = ($installOutput -match 'Instalaci') -and ($installOutput -notmatch 'notice err')
    if ($installOk) {
      Write-Host 'Instalador OK'
      Write-Host 'Borrando install.php del servidor...'
      $deleteArgs = @('--silent', '--show-error', '--fail')
      if ($ftpSsl) { $deleteArgs += '--ssl-reqd' }
      $deleteArgs += @('--user', "$ftpUser`:$ftpPass", '--quote', "DELE $ftpDir/install.php", "${scheme}://$authority/")
      try {
        [void](Invoke-Curl $deleteArgs 'borrar install.php')
        Write-Host 'install.php eliminado'
      } catch {
        Write-Host 'AVISO: no se pudo borrar install.php automáticamente; bórralo desde el File Manager.'
      }
    } else {
      Write-Host 'AVISO: el instalador NO confirmó éxito. Se conserva install.php para reintentar.'
    }
  }

  Write-Host 'Verificando URLs...'
  foreach ($path in @('/', '/index.php', '/admin/login.php', '/robots.txt', '/sitemap.xml')) {
    $tmpOut = Join-Path ([System.IO.Path]::GetTempPath()) ('ld-http-' + [guid]::NewGuid().ToString('N'))
    $verifyArgs = @('--silent', '--show-error', '--http1.1', '--user-agent', $browserUa) + $cookieArgs + @('--output', $tmpOut, '--write-out', '%{http_code}', "$siteUrl$path")
    $code = & curl.exe @verifyArgs
    if (Test-Path -LiteralPath $tmpOut) { Remove-Item -LiteralPath $tmpOut -Force }
    Write-Host "  $path -> $code"
  }
}
finally {
  if (Test-Path -LiteralPath $stage) { Remove-Item -LiteralPath $stage -Recurse -Force }
}
