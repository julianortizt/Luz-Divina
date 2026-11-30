<?php
require_once __DIR__ . '/includes/bootstrap.php';
$config = require __DIR__ . '/config.php';
$base = rtrim($config['app_url'] ?? ((isset($_SERVER['HTTPS'])?'https':'http').'://'.($_SERVER['HTTP_HOST']??'localhost')), '/');
header('Content-Type: application/xml; charset=utf-8');
$urls = [ ['/', 'daily', '1.0'] ];
if(module_enabled('services')) $urls[]=['/services.php','weekly','0.9'];
if(module_enabled('shop')) $urls[]=['/shop.php','weekly','0.8'];
if(module_enabled('booking_whatsapp')||module_enabled('booking_form')) $urls[]=['/booking.php','weekly','0.8'];
if(module_enabled('about')) $urls[]=['/about.php','monthly','0.6'];
if(module_enabled('contact')) $urls[]=['/contact.php','monthly','0.6'];
foreach(['/aviso-legal.php','/privacidad.php','/cookies.php'] as $p){ $urls[] = [$p,'yearly','0.3']; }
try{ $db=db();
  if(module_enabled('services')){ foreach($db->query("SELECT slug FROM services WHERE active=1")->fetchAll() as $r){ $urls[]=['/services.php#'.$r['slug'],'weekly','0.7']; } }
  if(module_enabled('shop')){ foreach($db->query("SELECT slug FROM products WHERE active=1")->fetchAll() as $r){ $urls[]=['/shop.php?product='.$r['slug'],'weekly','0.6']; } }
}catch(Throwable $e){}
echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
foreach($urls as $u){
  $loc = htmlspecialchars($base.$u[0], ENT_XML1, 'UTF-8');
  echo "<url><loc>{$loc}</loc><changefreq>{$u[1]}</changefreq><priority>{$u[2]}</priority></url>";
}
echo '</urlset>';
