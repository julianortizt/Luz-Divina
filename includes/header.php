<?php
require_once __DIR__ . '/bootstrap.php';
$config = require __DIR__ . '/../config.php';
$lang = current_lang();
$langs = function_exists('enabled_langs') ? enabled_langs() : ($config['supported_langs'] ?? ['es']);
$uri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
function nav_active(string $path, string $uri): string { return $uri === $path ? 'active' : ''; }
function lang_name(string $l): string { return ['es'=>'ES','en'=>'EN','pt'=>'PT','fr'=>'FR','it'=>'IT'][$l] ?? strtoupper($l); }
?>
<!doctype html>
<html lang="<?= e($lang) ?>">
<head>
  <meta charset="utf-8">
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
<?php
  $seoTitle = $pageTitle ?? ($config['app_name'] . ' | Lectura de Baraja Española');
  $seoDesc = $pageDesc ?? 'Lectura de baraja española, guía espiritual, reservas y orientación con amor, claridad y propósito.';
  $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
  $host = $_SERVER['HTTP_HOST'] ?? parse_url($config['app_url'] ?? '', PHP_URL_HOST) ?? 'localhost';
  $baseUrl = rtrim($config['app_url'] ?? ($scheme.'://'.$host), '/');
  $reqUri = strtok($_SERVER['REQUEST_URI'] ?? '/', '?') ?: '/';
  $canon = $canonical ?? ($baseUrl . $reqUri);
  $ogImg = $ogImage ?? ($baseUrl . (!empty($config['site_logo']) ? $config['site_logo'] : '/assets/img/hero.jpg'));
  $fontBody = $config['font_body'] ?? 'Manrope';
  $fontHead = $config['font_heading'] ?? 'Cinzel';
?>
  <title><?= e($seoTitle) ?></title>
  <meta name="description" content="<?= e($seoDesc) ?>">
  <meta name="robots" content="index,follow,max-image-preview:large">
  <link rel="canonical" href="<?= e($canon) ?>">
  <meta property="og:locale" content="<?= e($lang) ?>_ES">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e($config['app_name']) ?>">
  <meta property="og:title" content="<?= e($seoTitle) ?>">
  <meta property="og:description" content="<?= e($seoDesc) ?>">
  <meta property="og:url" content="<?= e($canon) ?>">
  <meta property="og:image" content="<?= e($ogImg) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($seoTitle) ?>">
  <meta name="twitter:description" content="<?= e($seoDesc) ?>">
  <meta name="twitter:image" content="<?= e($ogImg) ?>">
  <link rel="icon" href="<?= e(!empty($config['site_logo']) ? $config['site_logo'] : '/assets/img/card.jpg') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php $gfam = urlencode($fontBody.':wght@400;500;600;700;800|'.$fontHead.':wght@500;700;800'); ?>
  <link href="https://fonts.googleapis.com/css2?family=<?= $gfam ?>&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/style.css">
  <?php
    $ld = [
      '@context'=>'https://schema.org',
      '@type'=>'ProfessionalService',
      'name'=>$config['app_name'],
      'url'=>$baseUrl,
      'image'=>$ogImg,
      'description'=>$seoDesc,
      'areaServed'=>['ES','Latinoamérica'],
      'availableLanguage'=>array_values(enabled_langs()),
      'sameAs'=>array_values(array_filter([$config['social_facebook']??'', $config['social_instagram']??'', $config['social_youtube']??'', $config['social_tiktok']??'', $config['social_x']??''])),
    ];
    $waNum = preg_replace('/\D+/','', $config['whatsapp_number'] ?? '');
    if($waNum) $ld['contactPoint']=[['@type'=>'ContactPoint','contactType'=>'customer support','telephone'=>'+'.$waNum,'availableLanguage'=>['es','en','pt','fr','it']]];
  ?>
  <script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?></script>
  <?php if(!empty($schemaJsonLd)) echo '<script type="application/ld+json">'.$schemaJsonLd.'</script>'; ?>
</head>
<?php
$themeMode = $config['theme_mode'] ?? 'celestial';
$bar = preg_match('/^#[0-9a-fA-F]{6}$/',$config['theme_bar'] ?? '') ? $config['theme_bar'] : '#2a1b45';
$gf = preg_match('/^#[0-9a-fA-F]{6}$/',$config['theme_grad_from'] ?? '') ? $config['theme_grad_from'] : '#8fd3ff';
$gt = preg_match('/^#[0-9a-fA-F]{6}$/',$config['theme_grad_to'] ?? '') ? $config['theme_grad_to'] : '#2b184a';
$textAlign = (string)($config['text_align'] ?? 'left'); if(!in_array($textAlign,['left','center','justify'],true)) $textAlign='left';
$textBold = !empty($config['text_bold']) ? '600' : '400';
$btnAlign = (string)($config['layout_buttons_align'] ?? 'left'); if(!in_array($btnAlign,['left','center','right'],true)) $btnAlign='left';
$heroImg = (string)($config['layout_hero_image'] ?? 'right'); if(!in_array($heroImg,['left','right'],true)) $heroImg='right';
$aboutImg = (string)($config['layout_about_image'] ?? 'left'); if(!in_array($aboutImg,['left','right'],true)) $aboutImg='left';
$svcImg = (string)($config['layout_service_images'] ?? 'top'); if(!in_array($svcImg,['top','left'],true)) $svcImg='top';
$bodyStyle = "--bar-color:".e($bar).";--grad-from:".e($gf).";--grad-to:".e($gt).";--font-body:'".e($fontBody)."',sans-serif;--font-heading:'".e($fontHead)."',serif;--text-align:".e($textAlign).";--text-weight:".e($textBold).";";
$layoutClass = 'layout-btn-'.$btnAlign.' layout-hero-'.$heroImg.' layout-about-'.$aboutImg.' layout-service-'.$svcImg;
?>
<body class="theme-<?= e($themeMode) ?> <?= e($layoutClass) ?>" style="<?= $bodyStyle ?>">
<div class="bg-orb orb-a"></div><div class="bg-orb orb-b"></div><div class="bg-stars"></div>
<header class="site-header">
  <div class="container nav-wrap">
    <a class="brand" href="/index.php?lang=<?= e($lang) ?>">
      <?php if(!empty($config['site_logo'])): ?><img src="<?= e($config['site_logo']) ?>" alt="<?= e($config['app_name']) ?>" class="brand-logo"><?php else: ?><span class="brand-mark">✦</span><?php endif; ?>
      <div><strong><?= e($config['app_name'] ?: 'Luz Divina') ?></strong><small>Guía espiritual</small></div>
    </a>
    <button class="menu-toggle" id="menuToggle" aria-label="Menu">☰</button>
    <nav class="nav" id="mainNav">
      <a class="<?= nav_active('/index.php',$uri) ?>" href="/index.php?lang=<?= e($lang) ?>"><?= e(t('nav.home')) ?></a>
      <?php if(module_enabled('services')): ?><a class="<?= nav_active('/services.php',$uri) ?>" href="/services.php?lang=<?= e($lang) ?>"><?= e(t('nav.services')) ?></a><?php endif; ?>
      <?php if(module_enabled('shop')): ?><a class="<?= nav_active('/shop.php',$uri) ?>" href="/shop.php?lang=<?= e($lang) ?>"><?= e(t('nav.shop')) ?></a><?php endif; ?>
      <?php if(module_enabled('booking_whatsapp') || module_enabled('booking_form')): ?><a class="<?= nav_active('/booking.php',$uri) ?>" href="/booking.php?lang=<?= e($lang) ?>"><?= e(t('nav.booking')) ?></a><?php endif; ?>
      <?php if(module_enabled('about')): ?><a class="<?= nav_active('/about.php',$uri) ?>" href="/about.php?lang=<?= e($lang) ?>"><?= e(t('nav.about')) ?></a><?php endif; ?>
      <?php if(module_enabled('contact')): ?><a class="<?= nav_active('/contact.php',$uri) ?>" href="/contact.php?lang=<?= e($lang) ?>"><?= e(t('nav.contact')) ?></a><?php endif; ?>
      <?php if(module_enabled('shop')): ?><a class="cart-link <?= nav_active('/cart.php',$uri) ?>" href="/cart.php?lang=<?= e($lang) ?>"><?= e(t('nav.cart')) ?> <span id="cartCount" class="cart-count">0</span></a><?php endif; ?>
    </nav>
    <?php if(count($langs) > 1): ?>
    <div class="lang-switch">
      <?php foreach ($langs as $l): ?>
        <a class="<?= $l===$lang?'active':'' ?>" href="?lang=<?= e($l) ?>"><?= e(lang_name($l)) ?></a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</header>
<main>
