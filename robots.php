<?php
require_once __DIR__ . '/includes/bootstrap.php';
$config = require __DIR__ . '/config.php';
$base = rtrim($config['app_url'] ?? '', '/');
header('Content-Type: text/plain; charset=utf-8');
echo "User-agent: *\n";
echo "Allow: /\n";
echo "Disallow: /admin/\n";
echo "Disallow: /api/\n";
echo "Disallow: /config.php\n";
echo "Disallow: /install.php\n";
if($base) echo "Sitemap: {$base}/sitemap.xml\n";
