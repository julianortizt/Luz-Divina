<?php
declare(strict_types=1);
/*
 * Genera config.php a partir de variables de entorno en el contenedor.
 * Nunca guardes credenciales en el repositorio.
 */

function env_first(array $names, $default = null) {
    foreach ($names as $name) {
        $value = getenv($name);
        if ($value !== false) return $value;
    }
    return $default;
}

function env_bool(string $name, bool $default = false): bool {
    $value = getenv($name);
    if ($value === false) return $default;
    $parsed = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    return $parsed === null ? $default : $parsed;
}

function env_int(array $names, int $default, int $min = 0, int $max = 65535): int {
    $value = env_first($names, (string)$default);
    return max($min, min($max, (int)$value));
}

$config = require dirname(__DIR__) . '/config.example.php';

// DATABASE_URL tiene prioridad (Railway/Render suelen exponerla).
$databaseUrl = env_first(['DATABASE_URL', 'MYSQL_URL'], '');
if (is_string($databaseUrl) && $databaseUrl !== '') {
    $parts = parse_url($databaseUrl);
    if (is_array($parts)) {
        $config['db_host'] = $parts['host'] ?? $config['db_host'];
        $config['db_port'] = isset($parts['port']) ? (int)$parts['port'] : $config['db_port'];
        $config['db_name'] = isset($parts['path']) ? ltrim((string)$parts['path'], '/') : $config['db_name'];
        if (isset($parts['user'])) $config['db_user'] = urldecode((string)$parts['user']);
        if (isset($parts['pass'])) $config['db_pass'] = urldecode((string)$parts['pass']);
    }
}

// Variables alternativas de Railway MySQL y MySQL gestionado.
$config['db_host'] = env_first(['DB_HOST', 'MYSQLHOST'], $config['db_host']);
$config['db_port'] = env_int(['DB_PORT', 'MYSQLPORT'], (int)$config['db_port'], 1, 65535);
$config['db_name'] = env_first(['DB_NAME', 'MYSQLDATABASE'], $config['db_name']);
$config['db_user'] = env_first(['DB_USER', 'MYSQLUSER'], $config['db_user']);
$config['db_pass'] = env_first(['DB_PASS', 'MYSQLPASSWORD'], $config['db_pass']);
$config['db_socket'] = env_first(['DB_SOCKET', 'CLOUD_SQL_SOCKET'], $config['db_socket'] ?? '');
$config['db_charset'] = 'utf8mb4';

$appUrl = env_first(['APP_URL', 'RAILWAY_PUBLIC_DOMAIN', 'RENDER_EXTERNAL_URL'], '');
if (is_string($appUrl) && $appUrl !== '') {
    if (!preg_match('#^https?://#i', $appUrl)) $appUrl = 'https://' . $appUrl;
    $config['app_url'] = rtrim($appUrl, '/');
}

$config['app_name'] = env_first(['APP_NAME'], $config['app_name']);
$config['whatsapp_number'] = preg_replace('/\D+/', '', (string)env_first(['WHATSAPP_NUMBER'], $config['whatsapp_number']));
$config['whatsapp_message'] = env_first(['WHATSAPP_MESSAGE'], $config['whatsapp_message']);
$config['admin_email'] = env_first(['ADMIN_EMAIL'], $config['admin_email']);
$config['admin_password'] = env_first(['ADMIN_PASSWORD'], $config['admin_password']);
$config['groq_api_key'] = env_first(['GROQ_API_KEY'], $config['groq_api_key']);
$config['groq_model'] = env_first(['GROQ_MODEL'], $config['groq_model']);
$config['ga4_id'] = env_first(['GA4_ID'], $config['ga4_id']);
$config['meta_pixel_id'] = env_first(['META_PIXEL_ID'], $config['meta_pixel_id']);
$config['site_logo'] = env_first(['SITE_LOGO'], $config['site_logo']);

$config['cookie_notice_enabled'] = env_bool('COOKIE_NOTICE_ENABLED', (bool)$config['cookie_notice_enabled']);
$config['hide_prices'] = env_bool('HIDE_PRICES', (bool)($config['hide_prices'] ?? false));
$config['price_hidden_text'] = env_first(['PRICE_HIDDEN_TEXT'], $config['price_hidden_text'] ?? 'Consultar precio');
$config['layout_builder'] = env_bool('LAYOUT_BUILDER', (bool)$config['layout_builder']);
$config['text_bold'] = env_bool('TEXT_BOLD', (bool)$config['text_bold']);
$config['messenger_enabled'] = env_bool('MESSENGER_ENABLED', (bool)$config['messenger_enabled']);
$config['messenger_page'] = env_first(['MESSENGER_PAGE'], $config['messenger_page']);

$enabledLangs = env_first(['ENABLED_LANGS'], implode(',', $config['enabled_langs']));
$enabledLangs = array_values(array_filter(array_map('trim', explode(',', (string)$enabledLangs))));
$enabledLangs = array_values(array_intersect($config['supported_langs'], $enabledLangs));
if (!in_array('es', $enabledLangs, true)) array_unshift($enabledLangs, 'es');
$config['enabled_langs'] = $enabledLangs;

$config['float_whatsapp_order'] = env_int(['FLOAT_WHATSAPP_ORDER'], 1, 1, 6);
$config['float_messenger_order'] = env_int(['FLOAT_MESSENGER_ORDER'], 2, 1, 6);
$config['float_chat_order'] = env_int(['FLOAT_CHAT_ORDER'], 3, 1, 6);
$config['float_side'] = in_array(env_first(['FLOAT_SIDE'], 'right'), ['left', 'right'], true)
    ? env_first(['FLOAT_SIDE'], 'right') : 'right';
$floatPosition = env_first(['FLOAT_POSITION'], '');
if (in_array($floatPosition, ['bottom-right', 'bottom-left', 'top-right', 'top-left'], true)) {
    $config['float_position'] = $floatPosition;
    $config['float_side'] = str_ends_with($floatPosition, 'left') ? 'left' : 'right';
} else {
    $config['float_position'] = $config['float_side'] === 'left' ? 'bottom-left' : 'bottom-right';
}
foreach ([
    'float_whatsapp_position' => 'FLOAT_WHATSAPP_POSITION',
    'float_messenger_position' => 'FLOAT_MESSENGER_POSITION',
    'float_chat_position' => 'FLOAT_CHAT_POSITION',
] as $key => $envName) {
    $pos = env_first([$envName], '');
    $config[$key] = in_array($pos, ['bottom-right', 'bottom-left', 'top-right', 'top-left'], true)
        ? $pos : $config['float_position'];
}
$config['float_side'] = str_ends_with($config['float_whatsapp_position'], 'left') ? 'left' : 'right';

$modules = $config['modules'];
$enabledModules = env_first(['ENABLED_MODULES'], '');
if ($enabledModules !== '' && $enabledModules !== false) {
    $allowed = array_fill_keys(array_keys($modules), false);
    foreach (explode(',', (string)$enabledModules) as $key) {
        $key = trim($key);
        if (array_key_exists($key, $allowed)) $allowed[$key] = true;
    }
    $modules = $allowed;
}
$disabledModules = env_first(['DISABLED_MODULES'], '');
if ($disabledModules !== '' && $disabledModules !== false) {
    foreach (explode(',', (string)$disabledModules) as $key) {
        $key = trim($key);
        if (array_key_exists($key, $modules)) $modules[$key] = false;
    }
}
$config['modules'] = $modules;

$export = "<?php\ndeclare(strict_types=1);\nreturn " . var_export($config, true) . ";\n";
$target = dirname(__DIR__) . '/config.php';
if (file_put_contents($target, $export) === false) {
    fwrite(STDERR, "No se pudo escribir config.php\n");
    exit(1);
}
echo "config.php generado desde variables de entorno\n";
